<?php

declare(strict_types=1);

namespace Rector\Php72\Rector\FuncCall;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\ClosureUse;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Scalar\InterpolatedString;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Return_;
use Rector\Exception\ShouldNotHappenException;
use Rector\Php\ReservedKeywordAnalyzer;
use Rector\Php72\NodeFactory\AnonymousFunctionFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\PhpParser\Parser\InlineCodeParser;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\ValueObject\PhpVersion;
use Rector\VersionBonding\Contract\MinPhpVersionInterface;

/**
 * @see \Rector\Tests\Php72\Rector\FuncCall\CreateFunctionToAnonymousFunctionRector\CreateFunctionToAnonymousFunctionRectorTest
 */
final class CreateFunctionToAnonymousFunctionRector extends AbstractRector implements MinPhpVersionInterface
{
    public function __construct(
        private readonly InlineCodeParser $inlineCodeParser,
        private readonly AnonymousFunctionFactory $anonymousFunctionFactory,
        private readonly ReservedKeywordAnalyzer $reservedKeywordAnalyzer,
        private readonly BetterNodeFinder $betterNodeFinder,
    ) {
    }

    public function provideMinPhpVersion(): int
    {
        return PhpVersion::PHP_72;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Use anonymous functions instead of deprecated create_function()',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
class ClassWithCreateFunction
{
    public function run()
    {
        $callable = create_function('$matches', "return '$delimiter' . strtolower(\$matches[1]);");
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
class ClassWithCreateFunction
{
    public function run()
    {
        $callable = function($matches) use ($delimiter) {
            return $delimiter . strtolower($matches[1]);
        };
    }
}
CODE_SAMPLE
                ),
            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    /**
     * @param FuncCall $node
     * @return Closure|null
     */
    public function refactor(Node $node): ?Node
    {
        if (! $this->isName($node, 'create_function')) {
            return null;
        }

        if ($node->isFirstClassCallable()) {
            return null;
        }

        if (count($node->getArgs()) < 2) {
            return null;
        }

        $firstArg = $node->getArg('args', 0);
        if (! $firstArg instanceof Arg) {
            return null;
        }

        $secondArg = $node->getArg('code', 1);
        if (! $secondArg instanceof Arg) {
            return null;
        }

        $firstExpr = $firstArg->value;
        $secondExpr = $secondArg->value;

        if ($secondExpr instanceof Concat && $this->hasUnsafeSplice($secondExpr)) {
            return null;
        }

        // variables spliced into the code string are read from the caller scope,
        // any other variable in the code is a local of the created function
        $outerVariableNames = $this->resolveOuterVariableNames($secondExpr);

        $params = $this->createParamsFromString($firstExpr);
        foreach ($params as $param) {
            if (in_array($this->getName($param->var), $outerVariableNames, true)) {
                return null;
            }
        }

        $stmts = $this->parseStringToBody($secondExpr);

        // call-time pass-by-reference is a compile error since PHP 5.4
        $byRefArg = $this->betterNodeFinder->findFirst(
            $stmts,
            static fn (Node $node): bool => $node instanceof Arg && $node->byRef
        );
        if ($byRefArg instanceof Arg) {
            return null;
        }

        $refactored = $this->anonymousFunctionFactory->create($params, $stmts, null);
        $refactored->uses = array_values(array_filter(
            $refactored->uses,
            fn (ClosureUse $closureUse): bool => $this->isOuterVariable($closureUse, $outerVariableNames)
        ));

        return $refactored;
    }

    /**
     * A spliced expression is evaluated once, at creation time, and its value becomes code.
     * Moving it into the closure body is wrong when it has side effects,
     * or when it is glued to a variable in the code, e.g. "($v' . $args . ')"
     */
    private function hasUnsafeSplice(Concat $concat): bool
    {
        $parts = $this->flattenConcat($concat);

        foreach ($parts as $key => $part) {
            if ($part instanceof String_) {
                continue;
            }

            $sideEffectNode = $this->betterNodeFinder->findFirst(
                $part,
                static fn (Node $node): bool => $node instanceof PreInc
                    || $node instanceof PostInc
                    || $node instanceof PreDec
                    || $node instanceof PostDec
                    || $node instanceof Assign
                    || $node instanceof AssignOp
                    || $node instanceof AssignRef
            );
            if ($sideEffectNode instanceof Node) {
                return true;
            }

            $previousPart = $parts[$key - 1] ?? null;
            if ($previousPart instanceof String_ && preg_match('#\$\w+$#', $previousPart->value) === 1) {
                return true;
            }

            $nextPart = $parts[$key + 1] ?? null;
            if ($nextPart instanceof String_ && str_starts_with($nextPart->value, '$')) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return Expr[]
     */
    private function flattenConcat(Expr $expr): array
    {
        if (! $expr instanceof Concat) {
            return [$expr];
        }

        return [...$this->flattenConcat($expr->left), ...$this->flattenConcat($expr->right)];
    }

    /**
     * @param string[] $outerVariableNames
     */
    private function isOuterVariable(ClosureUse $closureUse, array $outerVariableNames): bool
    {
        $variableName = $this->getName($closureUse->var);
        if ($variableName === null) {
            return true;
        }

        if ($this->reservedKeywordAnalyzer->isNativeVariable($variableName)) {
            return false;
        }

        return in_array($variableName, $outerVariableNames, true);
    }

    /**
     * @return string[]
     */
    private function resolveOuterVariableNames(Expr $expr): array
    {
        $variableNames = [];

        /** @var Variable[] $variables */
        $variables = $this->betterNodeFinder->findInstanceOf($expr, Variable::class);
        foreach ($variables as $variable) {
            $variableName = $this->getName($variable);
            if ($variableName !== null) {
                $variableNames[] = $variableName;
            }
        }

        return $variableNames;
    }

    /**
     * @return Param[]
     */
    private function createParamsFromString(Expr $expr): array
    {
        $content = $this->inlineCodeParser->stringify($expr);
        $content = '<?php $value = function(' . $content . ') {};';

        $nodes = $this->inlineCodeParser->parseString($content);

        /** @var Expression $expression */
        $expression = $nodes[0];

        /** @var Assign $assign */
        $assign = $expression->expr;

        $function = $assign->expr;
        if (! $function instanceof Closure) {
            throw new ShouldNotHappenException();
        }

        return $function->params;
    }

    /**
     * @return Stmt[]
     */
    private function parseStringToBody(Expr $expr): array
    {
        if (! $expr instanceof String_ && ! $expr instanceof InterpolatedString && ! $expr instanceof Concat) {
            // special case of code elsewhere
            return [$this->createEval($expr)];
        }

        $content = $this->inlineCodeParser->stringify($expr);
        return $this->inlineCodeParser->parseString($content);
    }

    private function createEval(Expr $expr): Return_
    {
        $evalFuncCall = new FuncCall(new Name('eval'), [new Arg($expr)]);

        // return inside eval() only ends the eval(), pass its value on
        return new Return_($evalFuncCall);
    }
}
