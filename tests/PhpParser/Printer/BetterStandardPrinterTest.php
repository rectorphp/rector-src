<?php

declare(strict_types=1);

namespace Rector\Tests\PhpParser\Printer;

use Iterator;
use PhpParser\Comment;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\BinaryOp\Coalesce;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\BooleanNot;
use PhpParser\Node\Expr\Cast\Bool_;
use PhpParser\Node\Expr\Instanceof_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Expr\UnaryMinus;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Expr\Yield_;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Return_;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\CloningVisitor;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Parser\RectorParser;
use Rector\PhpParser\Printer\BetterStandardPrinter;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;

final class BetterStandardPrinterTest extends AbstractLazyTestCase
{
    private BetterStandardPrinter $betterStandardPrinter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->betterStandardPrinter = $this->make(BetterStandardPrinter::class);
    }

    public function testAddingCommentOnSomeNodesFail(): void
    {
        $methodCall = new MethodCall(new Variable('this'), 'run');

        // cannot be on MethodCall, must be Expression
        $methodCallExpression = new Expression($methodCall);
        $methodCallExpression->setAttribute(AttributeKey::COMMENTS, [new Comment('// todo: fix')]);

        $classMethod = new ClassMethod('run');
        $classMethod->stmts = [$methodCallExpression];

        $printed = str_replace("\n", PHP_EOL, $this->betterStandardPrinter->print($classMethod) . "\n");
        $this->assertStringEqualsFile(
            __DIR__ . '/Source/expected_code_with_non_stmt_placed_nested_comment.php.inc',
            $printed
        );
    }

    public function testKeepBlankLinesBetweenMethodsWhenImplementsRemoved(): void
    {
        $fileContent = <<<'PHP'
<?php

class SomeClass implements \SomeInterface
{
    public function first()
    {
    }

    public function second()
    {
    }
}
PHP;

        $printed = $this->printWithRemovedImplements($fileContent);

        // the interface is gone...
        $this->assertStringNotContainsString('implements', $printed);

        // ...but the blank line between methods is kept
        $this->assertStringContainsString("    }\n\n    public function second()", $printed);
    }

    public function testStringWithAddedComment(): void
    {
        $string = new String_('hey');
        $string->setAttribute(AttributeKey::COMMENTS, [new Comment('// todo: fix')]);

        $printed = str_replace("\n", PHP_EOL, $this->betterStandardPrinter->print($string) . "\n");
        $this->assertStringEqualsFile(__DIR__ . '/Source/expected_code_with_comment.php.inc', $printed);
    }

    #[DataProvider('provideDataForDoubleSlashEscaping')]
    public function testDoubleSlashEscaping(string $content, string $expectedOutput): void
    {
        $printed = $this->betterStandardPrinter->print(new String_($content));
        $this->assertSame($expectedOutput, $printed);
    }

    /**
     * @return Iterator<string[]>
     */
    public static function provideDataForDoubleSlashEscaping(): Iterator
    {
        yield ['Vendor\Name', "'Vendor\Name'"];
        yield ['Vendor\\', "'Vendor\\\\'"];
        yield ["Vendor'Name", "'Vendor\'Name'"];
    }

    #[DataProvider('provideDataForYield')]
    public function testYield(Node $node, string $expectedPrintedNode): void
    {
        $printedNode = $this->betterStandardPrinter->print($node);
        $this->assertSame($expectedPrintedNode, $printedNode);
    }

    public function testPerNodeNewlineOnFluentCallAttribute(): void
    {
        SimpleParameterProvider::setParameter(Option::NEW_LINE_ON_FLUENT_CALL, false);

        $innerCall = new MethodCall(new Variable('foo'), 'bar');
        $outerCall = new MethodCall($innerCall, 'baz');
        $outerCall->setAttribute(AttributeKey::NEWLINE_ON_FLUENT_CALL, true);

        $printed = $this->betterStandardPrinter->print($outerCall);
        $this->assertSame('$foo->bar()' . "\n    ->baz()", $printed);
    }

    public function testNewlineOnFluentCallIndentsMultilineArgument(): void
    {
        SimpleParameterProvider::setParameter(Option::NEW_LINE_ON_FLUENT_CALL, false);

        $innerItem = new MethodCall(new MethodCall(new Variable('rules'), 'string'), 'required');
        $innerItem->setAttribute(AttributeKey::NEWLINE_ON_FLUENT_CALL, true);

        $array = new Array_([new ArrayItem($innerItem, new String_('name'))]);
        $array->setAttribute(AttributeKey::NEWLINED_ARRAY_PRINT, true);

        $outerCall = new MethodCall(new MethodCall(new Variable('rules'), 'array'), 'each', [new Arg($array)]);
        $outerCall->setAttribute(AttributeKey::NEWLINE_ON_FLUENT_CALL, true);

        $returnedArray = new Array_([new ArrayItem($outerCall, new String_('items'))]);
        $returnedArray->setAttribute(AttributeKey::NEWLINED_ARRAY_PRINT, true);

        $return = new Return_($returnedArray);

        $printed = $this->betterStandardPrinter->print($return);

        $expected = <<<'PHP'
return [
    'items' => $rules->array()
        ->each([
            'name' => $rules->string()
                ->required(),
        ]),
];
PHP;

        $this->assertSame(str_replace("\r\n", "\n", $expected), $printed);
    }

    public function testNoNewlineOnFluentCallWithoutAttribute(): void
    {
        SimpleParameterProvider::setParameter(Option::NEW_LINE_ON_FLUENT_CALL, false);

        $innerCall = new MethodCall(new Variable('foo'), 'bar');
        $outerCall = new MethodCall($innerCall, 'baz');

        $printed = $this->betterStandardPrinter->print($outerCall);
        $this->assertSame('$foo->bar()->baz()', $printed);
    }

    public function testKeepChainFormattingWhenArgsRemoved(): void
    {
        $fileContent = <<<'PHP'
<?php

$response
    ->assertStatus(301)
    ->assertSee('foo');
PHP;

        $rectorParser = $this->make(RectorParser::class);
        $stmtsAndTokens = $rectorParser->parseFileContentToStmtsAndTokens($fileContent);

        $oldStmts = $stmtsAndTokens->getStmts();
        $newStmts = (new NodeTraverser(new CloningVisitor()))->traverse($oldStmts);

        /** @var Expression $expression */
        $expression = $newStmts[0];

        /** @var MethodCall $outerCall */
        $outerCall = $expression->expr;

        /** @var MethodCall $assertStatusCall */
        $assertStatusCall = $outerCall->var;
        $assertStatusCall->name = new Identifier('assertMovedPermanently');
        $assertStatusCall->args = [];

        $printed = $this->betterStandardPrinter->printFormatPreserving($newStmts, $oldStmts, $stmtsAndTokens->getTokens());

        $expected = <<<'PHP'
<?php

$response
    ->assertMovedPermanently()
    ->assertSee('foo');
PHP;

        $this->assertSame(str_replace("\r\n", "\n", $expected), str_replace("\r\n", "\n", $printed));
    }

    /**
     * @param callable(Expr $ternary): Expr $wrapTernary
     */
    #[DataProvider('provideDataForReusedTernary')]
    public function testReusedTernaryKeepsParentheses(callable $wrapTernary, string $expectedExpr): void
    {
        $this->assertSame($expectedExpr, $this->printWrappedExpr('$a ? $b : $c', $wrapTernary));
    }

    /**
     * @return Iterator<string, array{callable(Expr $ternary): Expr, string}>
     */
    public static function provideDataForReusedTernary(): Iterator
    {
        $variable = new Variable('x');

        yield 'not' => [
            static fn (Expr $expr): Expr => new BooleanNot($expr),
            '!($a ? $b : $c)',
        ];
        yield 'cast' => [
            static fn (Expr $expr): Expr => new Bool_($expr),
            '(bool) ($a ? $b : $c)',
        ];
        yield 'left operand' => [
            static fn (Expr $expr): Expr => new Identical($expr, $variable),
            '($a ? $b : $c) === $x',
        ];
        yield 'right operand' => [
            static fn (Expr $expr): Expr => new Coalesce($variable, $expr),
            '$x ?? ($a ? $b : $c)',
        ];
        yield 'ternary condition' => [
            static fn (Expr $expr): Expr => new Ternary($expr, $variable, $variable),
            '($a ? $b : $c) ? $x : $x',
        ];
        yield 'ternary else' => [
            static fn (Expr $expr): Expr => new Ternary($variable, $variable, $expr),
            '$x ? $x : ($a ? $b : $c)',
        ];
        yield 'no parentheses needed' => [
            static fn (Expr $expr): Expr => new Assign($variable, $expr),
            '$x = $a ? $b : $c',
        ];
    }

    /**
     * @param callable(Expr $expr): Expr $wrapExpr
     */
    #[DataProvider('provideDataForReusedExpr')]
    public function testReusedExprKeepsParentheses(string $expr, callable $wrapExpr, string $expectedExpr): void
    {
        $this->assertSame($expectedExpr, $this->printWrappedExpr($expr, $wrapExpr));
    }

    /**
     * @return Iterator<string, array{string, callable(Expr $expr): Expr, string}>
     */
    public static function provideDataForReusedExpr(): Iterator
    {
        $variable = new Variable('x');

        $wrapToLeft = static fn (Expr $expr): Expr => new Identical($expr, $variable);
        $wrapToRight = static fn (Expr $expr): Expr => new Identical($variable, $expr);

        yield 'include' => ['include $file', $wrapToLeft, '(include $file) === $x'];
        yield 'nested include' => ['@include $file', $wrapToLeft, '(@include $file) === $x'];
        yield 'nested include in parentheses' => ['@(include $file)', $wrapToLeft, '@(include $file) === $x'];
        yield 'last include' => ['@include $file', $wrapToRight, '$x === @include $file'];
        yield 'print' => ['print $a', $wrapToLeft, '(print $a) === $x'];
        yield 'yield' => ['yield $a', $wrapToLeft, '(yield $a) === $x'];
        yield 'yield from' => ['yield from $a', $wrapToLeft, '(yield from $a) === $x'];
        yield 'assign' => ['$a = $b', $wrapToLeft, '($a = $b) === $x'];
        yield 'assign op' => ['$a ??= $b', $wrapToLeft, '($a ??= $b) === $x'];
        yield 'assign in instanceof' => [
            '$a = $b',
            static fn (Expr $expr): Expr => new Instanceof_($expr, new Name('SomeClass')),
            '($a = $b) instanceof SomeClass',
        ];
        yield 'arrow function' => ['fn () => $a', $wrapToLeft, '(fn () => $a) === $x'];
        yield 'instanceof' => ['$a instanceof $b', $wrapToLeft, '$a instanceof $b === $x'];
        yield 'instanceof in unary minus' => [
            '$a instanceof $b',
            static fn (Expr $expr): Expr => new UnaryMinus($expr),
            '-($a instanceof $b)',
        ];
        yield 'assign in cast' => [
            '$a = $b',
            static fn (Expr $expr): Expr => new Identical(new Bool_($expr), $variable),
            '(bool) ($a = $b) === $x',
        ];
        yield 'method call' => ['$a->b()', $wrapToLeft, '$a->b() === $x'];
    }

    public function testReusedTernaryMovedToExistingNode(): void
    {
        $rectorParser = $this->make(RectorParser::class);
        $stmtsAndTokens = $rectorParser->parseFileContentToStmtsAndTokens('<?php return foo($a ? $b : $c, !$x);');

        $oldStmts = $stmtsAndTokens->getStmts();
        $nodeTraverser = new NodeTraverser(new CloningVisitor());
        $newStmts = $nodeTraverser->traverse($oldStmts);

        $nodeFinder = new NodeFinder();
        $ternary = $nodeFinder->findFirstInstanceOf($newStmts, Ternary::class);
        $booleanNot = $nodeFinder->findFirstInstanceOf($newStmts, BooleanNot::class);
        $this->assertInstanceOf(Ternary::class, $ternary);
        $this->assertInstanceOf(BooleanNot::class, $booleanNot);

        $booleanNot->expr = $ternary;

        $printed = $this->betterStandardPrinter->printFormatPreserving(
            $newStmts,
            $oldStmts,
            $stmtsAndTokens->getTokens()
        );
        $this->assertSame('<?php return foo($a ? $b : $c, !($a ? $b : $c));', $printed);
    }

    public function testReusedTernaryIsNotWrappedTwiceInPlainPrint(): void
    {
        $rectorParser = $this->make(RectorParser::class);
        $stmtsAndTokens = $rectorParser->parseFileContentToStmtsAndTokens('<?php return $a ? $b : $c;');

        $nodeTraverser = new NodeTraverser(new CloningVisitor());
        $newStmts = $nodeTraverser->traverse($stmtsAndTokens->getStmts());

        $ternary = (new NodeFinder())->findFirstInstanceOf($newStmts, Ternary::class);
        $this->assertInstanceOf(Ternary::class, $ternary);

        // used by NodeComparator to compare nodes
        $this->assertSame('!($a ? $b : $c)', $this->betterStandardPrinter->print(new BooleanNot($ternary)));
    }

    /**
     * @param callable(Expr $expr): Expr $wrapExpr
     */
    private function printWrappedExpr(string $expr, callable $wrapExpr): string
    {
        $rectorParser = $this->make(RectorParser::class);
        $stmtsAndTokens = $rectorParser->parseFileContentToStmtsAndTokens('<?php return ' . $expr . ';');

        $oldStmts = $stmtsAndTokens->getStmts();
        $nodeTraverser = new NodeTraverser(new CloningVisitor());
        $newStmts = $nodeTraverser->traverse($oldStmts);

        $return = (new NodeFinder())->findFirstInstanceOf($newStmts, Return_::class);
        $this->assertInstanceOf(Return_::class, $return);
        $this->assertInstanceOf(Expr::class, $return->expr);

        $return->expr = $wrapExpr($return->expr);

        $printed = $this->betterStandardPrinter->printFormatPreserving(
            $newStmts,
            $oldStmts,
            $stmtsAndTokens->getTokens()
        );

        return substr($printed, strlen('<?php return '), -1);
    }

    private function printWithRemovedImplements(string $fileContent): string
    {
        $rectorParser = $this->make(RectorParser::class);
        $stmtsAndTokens = $rectorParser->parseFileContentToStmtsAndTokens($fileContent);

        $oldStmts = $stmtsAndTokens->getStmts();
        $tokens = $stmtsAndTokens->getTokens();

        $nodeTraverser = new NodeTraverser(new CloningVisitor());
        $newStmts = $nodeTraverser->traverse($oldStmts);

        foreach ($newStmts as $newStmt) {
            if ($newStmt instanceof Class_) {
                $newStmt->implements = [];
            }
        }

        $printed = $this->betterStandardPrinter->printFormatPreserving($newStmts, $oldStmts, $tokens);

        return str_replace("\r\n", "\n", $printed);
    }

    /**
     * @return Iterator<array<int, (Yield_|Expression|string)>>
     */
    public static function provideDataForYield(): Iterator
    {
        $yield = new Yield_(new String_('value'));
        yield [$yield, "yield 'value'"];

        yield [new Yield_(), 'yield'];

        $expression = new Expression($yield);
        yield [$expression, "yield 'value';"];

        $assignedToYield = clone $yield;
        $assignedToYield->setAttribute(AttributeKey::IS_ASSIGNED_TO, true);
        yield [$assignedToYield, "(yield 'value')"];
    }
}
