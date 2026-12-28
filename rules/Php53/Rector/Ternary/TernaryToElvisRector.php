<?php

declare(strict_types=1);

namespace Rector\Php53\Rector\Ternary;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\Clone_;
use PhpParser\Node\Expr\Eval_;
use PhpParser\Node\Expr\Exit_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Include_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\Print_;
use PhpParser\Node\Expr\ShellExec;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Expr\Yield_;
use PhpParser\Node\Expr\YieldFrom;
use PhpParser\Node\Identifier;
use Rector\DeadCode\SideEffect\PureFunctionDetector;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\Util\StringUtils;
use Rector\ValueObject\PhpVersion;
use Rector\VersionBonding\Contract\MinPhpVersionInterface;

/**
 * @see \Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\TernaryToElvisRectorTest
 */
final class TernaryToElvisRector extends AbstractRector implements MinPhpVersionInterface
{
    private const string GETTER_NAME_REGEX = '#^(get|is|has)[A-Z]#';

    /**
     * @var array<class-string<Node>>
     */
    private const array SIDE_EFFECT_NODE_TYPES = [
        CallLike::class,
        Clone_::class,
        Assign::class,
        AssignOp::class,
        AssignRef::class,
        PreInc::class,
        PostInc::class,
        PreDec::class,
        PostDec::class,
        Yield_::class,
        YieldFrom::class,
        Include_::class,
        Eval_::class,
        Print_::class,
        ShellExec::class,
        Exit_::class,
        Throw_::class,
    ];

    public function __construct(
        private readonly BetterNodeFinder $betterNodeFinder,
        private readonly PureFunctionDetector $pureFunctionDetector
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Use `?:` instead of `?`, where useful', [
            new CodeSample(
                <<<'CODE_SAMPLE'
function elvis()
{
    $value = $a ? $a : false;
}
CODE_SAMPLE
                ,
                <<<'CODE_SAMPLE'
function elvis()
{
    $value = $a ?: false;
}
CODE_SAMPLE
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Ternary::class];
    }

    /**
     * @param Ternary $node
     */
    public function refactor(Node $node): ?Node
    {
        if (! $this->nodeComparator->areNodesEqual($node->cond, $node->if)) {
            return null;
        }

        // cond is evaluated twice in "$cond ? $cond : $else", but only once in "$cond ?: $else"
        if ($this->hasSideEffect($node->cond)) {
            return null;
        }

        $node->setAttribute(AttributeKey::ORIGINAL_NODE, null);

        /** @var Expr $nodeIf */
        $nodeIf = $node->if;

        if ($node->else instanceof Ternary && $this->isParenthesized($nodeIf, $node->else)) {
            $node->else->setAttribute(AttributeKey::WRAPPED_IN_PARENTHESES, true);
        }

        $node->if = null;
        return $node;
    }

    public function provideMinPhpVersion(): int
    {
        return PhpVersion::PHP_53;
    }

    private function hasSideEffect(Expr $expr): bool
    {
        return (bool) $this->betterNodeFinder->findFirst($expr, function (Node $node): bool {
            if ($node instanceof FuncCall) {
                return ! $this->pureFunctionDetector->detect($node);
            }

            if ($node instanceof MethodCall || $node instanceof NullsafeMethodCall) {
                return ! $this->isGetterCall($node);
            }

            return array_any(self::SIDE_EFFECT_NODE_TYPES, fn (string $type): bool => $node instanceof $type);
        });
    }

    /**
     * Method purity is unknown, so rely on naming, e.g. $user->getName()
     */
    private function isGetterCall(MethodCall|NullsafeMethodCall $node): bool
    {
        if (! $node->name instanceof Identifier || $node->args !== []) {
            return false;
        }

        return StringUtils::isMatch($node->name->toString(), self::GETTER_NAME_REGEX);
    }

    private function isParenthesized(Expr $ifExpr, Expr $elseExpr): bool
    {
        $tokens = $this->getFile()
            ->getOldTokens();

        $ifExprTokenEnd = $ifExpr->getEndTokenPos();
        $elseExprTokenStart = $elseExpr->getStartTokenPos();

        if ($ifExprTokenEnd < 0 || $elseExprTokenStart < 0 || $elseExprTokenStart <= $ifExprTokenEnd) {
            return false;
        }

        while (isset($tokens[$ifExprTokenEnd])) {
            ++$ifExprTokenEnd;

            if ($elseExprTokenStart === $ifExprTokenEnd) {
                break;
            }

            if ((string) $tokens[$ifExprTokenEnd] === '(') {
                return true;
            }
        }

        return false;
    }
}
