<?php

declare(strict_types=1);

namespace Rector\Tests\Reporting\Source;

use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use Rector\Exception\ShouldNotHappenException;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class NeverEndingRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Test rule that changes the class on every run', [
            new CodeSample('class SomeClass {}', 'class SomeClass { function method0() {} }'),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    public function refactor(Node $node): Node
    {
        // fail instead of hanging the test
        if (count($node->stmts) > 5) {
            throw new ShouldNotHappenException('The rule was run until a fixed point it never reaches');
        }

        $node->stmts[] = new ClassMethod('method' . count($node->stmts));
        return $node;
    }
}
