<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadIfForeachForRector\Fixture;

final class SkipLoopWithEffect extends \SplDoublyLinkedList
{
    private int $position = 0;

    private static int $count = 0;

    public function seek(int $offset): void
    {
        $this->rewind();
        for ($i = 0; $i < $offset; $i++, $this->next());
    }

    public function skipLines($handle): void
    {
        for ($i = 0; $i < 3; $i++, fgets($handle));
    }

    public function skipSpaces(string $text): void
    {
        for (; $text[$this->position] === ' '; $this->position++);
    }

    public function skipSpacesByReference(string $text, int &$position): void
    {
        for (; $text[$position] === ' '; $position++);
    }

    public function countUp(int $limit): void
    {
        for (; self::$count < $limit; self::$count++);
    }

    public function useStatic(): void
    {
        static $number = 0;
        for (; $number < 5; $number++);
    }

    public function useGlobal(): void
    {
        global $number;
        for (; $number < 5; $number++);
    }

    public function lastItem(array $items, &$last): void
    {
        foreach ($items as $last);
    }

    public function lastPosition(array $positions): void
    {
        foreach ($positions as $this->position);
    }
}
