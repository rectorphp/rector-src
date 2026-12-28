<?php

declare(strict_types=1);

namespace Rector\Tests\Php84\NodeManipulator;

use Iterator;
use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\Return_;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Php84\NodeManipulator\ForeachCommentsKeeper;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;

final class ForeachCommentsKeeperTest extends AbstractLazyTestCase
{
    #[DataProvider('provideData')]
    public function test(Comment $comment, bool $isKept): void
    {
        $foreachCommentsKeeper = $this->make(ForeachCommentsKeeper::class);

        $foreach = new Foreach_(new Variable('items'), new Variable('item'), [
            'keyVar' => new Variable('key'),
        ], [
            'comments' => [$comment],
        ]);

        $return = new Return_();
        $foreachCommentsKeeper->keep($return, $foreach, new If_(new Variable('item')), null, null);

        $this->assertSame($isKept ? [$comment] : [], $return->getComments());
    }

    /**
     * @return Iterator<string, array{Comment, bool}>
     */
    public static function provideData(): Iterator
    {
        yield 'value variable' => [new Doc('/** @var string $item */'), false];
        yield 'key variable' => [new Doc('/** @var array<int, string> $key */'), false];
        yield 'multi line' => [new Doc("/**\n * @var string \$item\n */"), false];
        yield 'other variable' => [new Doc('/** @var string[] $items */'), true];
        yield 'with description' => [new Doc('/** @var string $item name of cat */'), true];
        yield 'with text' => [new Doc("/**\n * Look for a cat\n * @var string \$item\n */"), true];
        yield 'plain comment' => [new Comment('// look for a cat'), true];
    }
}
