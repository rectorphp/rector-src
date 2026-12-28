<?php

declare(strict_types=1);

namespace Rector\Tests\Application\ChangedNodeScopeRefresher;

use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Else_;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\Return_;
use PHPStan\Analyser\MutatingScope;
use PHPStan\Type\VerbosityLevel;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Application\ChangedNodeScopeRefresher;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use Rector\Testing\TestingParser\TestingParser;

final class ChangedNodeScopeRefresherTest extends AbstractLazyTestCase
{
    private const string FILE_PATH = __DIR__ . '/Source/SomeClassWithElse.php';

    private ChangedNodeScopeRefresher $changedNodeScopeRefresher;

    private ClassMethod $closureClassMethod;

    private If_ $if;

    /**
     * @var Stmt[]
     */
    private array $elseStmts = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->changedNodeScopeRefresher = $this->make(ChangedNodeScopeRefresher::class);

        $nodes = $this->make(TestingParser::class)->parseFileToDecoratedNodes(self::FILE_PATH);
        [$elseClassMethod, $this->closureClassMethod] = $this->make(BetterNodeFinder::class)->findInstanceOf(
            $nodes,
            ClassMethod::class
        );

        $if = $elseClassMethod->stmts[0] ?? null;
        $this->assertInstanceOf(If_::class, $if);
        $this->assertInstanceOf(Else_::class, $if->else);

        $this->if = $if;
        $this->elseStmts = $if->else->stmts;
        $if->else = null;
    }

    public function testKeepScopeOfMovedStmts(): void
    {
        $formerScopes = array_map($this->getScope(...), $this->elseStmts);

        $this->refreshNodes([$this->if, ...$this->elseStmts], $this->if);

        $this->assertSame($formerScopes, array_map($this->getScope(...), $this->elseStmts));
    }

    /**
     * @param Stmt[] $stmtsBefore
     */
    #[DataProvider('provideStmtsBefore')]
    public function testRefreshMovedStmtsWhenScopeBeforeThemChanged(array $stmtsBefore): void
    {
        $this->refreshNodes([...$stmtsBefore, ...$this->elseStmts], $this->if);

        foreach ($this->elseStmts as $elseStmt) {
            $this->assertSame('1', $this->describeVariable($elseStmt, 'items'));
        }
    }

    /**
     * @return iterable<string, array{Stmt[]}>
     */
    public static function provideStmtsBefore(): iterable
    {
        $assign = new Assign(new Variable('items'), new Int_(1));

        yield 'reachable' => [[new Expression($assign)]];
        yield 'unreachable' => [[new Expression($assign), new Return_()]];
    }

    public function testRefreshMovedStmtWithNewNodeInside(): void
    {
        $newStmt = new Expression(new Variable('last'));

        $foreach = $this->elseStmts[2];
        $this->assertInstanceOf(Foreach_::class, $foreach);
        $foreach->stmts[] = $newStmt;

        $this->refreshNodes([$this->if, ...$this->elseStmts], $this->if);

        $this->assertSame('mixed', $this->describeVariable($newStmt, 'last'));
    }

    public function testRefreshMovedStmtWithChangedDoc(): void
    {
        $return = $this->elseStmts[3];
        $this->assertInstanceOf(Return_::class, $return);
        $return->setDocComment(new Doc('/** @var int $last */'));

        $lastVariable = $return->expr;
        $this->assertInstanceOf(Variable::class, $lastVariable);

        $this->refreshNodes([$this->if, ...$this->elseStmts], $this->if);

        $this->assertSame('int', $this->describeVariable($lastVariable, 'last'));
    }

    public function testRefreshStmtsMovedWithoutOneBetweenThem(): void
    {
        [$countAssign, , $foreach] = $this->elseStmts;
        $this->assertTrue($this->getScope($foreach)->hasVariableType('last')->yes());

        // without $last = null;
        $this->refreshNodes([$this->if, $countAssign, $foreach], $this->if);

        $this->assertTrue($this->getScope($foreach)->hasVariableType('last')->no());
    }

    public function testRefreshStmtsMovedOutOfClosure(): void
    {
        $closureCall = $this->closureClassMethod->stmts[0] ?? null;
        $this->assertInstanceOf(Expression::class, $closureCall);

        $closure = $this->make(BetterNodeFinder::class)->findFirstInstanceOf($closureCall, Closure::class);
        $this->assertInstanceOf(Closure::class, $closure);

        [$echo] = $closure->stmts;
        $this->assertTrue($this->getScope($echo)->isInAnonymousFunction());

        $this->refreshNodes([$echo], $closureCall);

        $this->assertFalse($this->getScope($echo)->isInAnonymousFunction());
    }

    public function testRefreshNewNodeBelowExhaustiveSwitch(): void
    {
        $filePath = __DIR__ . '/Source/SomeClassWithExhaustiveSwitch.php';
        $nodes = $this->make(TestingParser::class)->parseFileToDecoratedNodes($filePath);

        $betterNodeFinder = $this->make(BetterNodeFinder::class);
        $classMethod = $betterNodeFinder->findFirstInstanceOf($nodes, ClassMethod::class);
        $this->assertInstanceOf(ClassMethod::class, $classMethod);

        $throw = $betterNodeFinder->findFirstInstanceOf($classMethod, Throw_::class);
        $this->assertInstanceOf(Throw_::class, $throw);

        $newVariable = new Variable('items');
        $throw->expr = new New_(new FullyQualified('LogicException'), [new Arg($newVariable)]);

        $this->changedNodeScopeRefresher->refresh($classMethod, $filePath, $this->getScope($classMethod));

        $this->assertTrue($this->getScope($newVariable)->hasVariableType('items')->yes());
    }

    /**
     * @param Stmt[] $stmts
     */
    private function refreshNodes(array $stmts, Stmt $replacedStmt): void
    {
        $this->changedNodeScopeRefresher->refreshNodes(
            $stmts,
            self::FILE_PATH,
            $this->getScope($replacedStmt),
            $replacedStmt
        );
    }

    private function describeVariable(Node $node, string $variableName): string
    {
        return $this->getScope($node)
            ->getVariableType($variableName)
            ->describe(VerbosityLevel::precise());
    }

    private function getScope(Node $node): MutatingScope
    {
        $scope = $node->getAttribute(AttributeKey::SCOPE);
        $this->assertInstanceOf(MutatingScope::class, $scope);

        return $scope;
    }
}
