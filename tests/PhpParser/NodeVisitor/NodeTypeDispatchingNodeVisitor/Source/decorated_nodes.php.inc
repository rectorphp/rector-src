<?php

namespace Rector\Tests\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor\Source;

#[SomeAttribute(['a' => 1], static function () {})]
final class DecoratedNodes extends \ArrayObject implements \JsonSerializable
{
    public const NAMES = ['first'];

    public const CONST_CLOSURE = static function () {};

    private array $items = [1, 2];

    private $callback = [self::class, 'run'];

    private $propertyClosure = static function () {};

    public function __construct(private int $value = 5 + 1)
    {
    }

    public function events()
    {
        return ['event' => [$this, 'run']];
    }

    public function &run(array &$byRef, int $count = self::COUNT): array
    {
        global $globalVariable;
        static $static = 1, $closure = static function () {};

        $globalVariable = $static;
        $first = $second = $count;
        $isSame = $first === $second;
        $byRef[1][2] += 5;
        $reference = &$byRef[3];
        $this->items[$count][] = $reference;
        [$left, [$right]] = $byRef;
        $references = [&$byRef[1][2], function () {}];

        foreach ($byRef[1] as $key => &$item) {
            if ($key) {
                $item = 1;
                $sum += 1;
                $alias = &$sum;
                break;
            }

            unset($byRef[$key][1], $item);
            ++$count;
            $count--;
        }

        foreach ($this->items as $this->value => [$a, $b[1]]) {
            continue;
        }

        for ($i = 0; $i < 10; $i++) {
            while ($i) {
                do {
                    --$i;
                    $i++;
                } while ($i && isset($byRef[$i][0]));
            }
        }

        switch ($count) {
            case 1:
                if ($i) {
                    break;
                } elseif ($a) {
                    break;
                } else {
                    break;
                }
        }

        try {
            $nested = function () use (&$byRef) {
                return fn (int $x = 1) => $byRef;
            };

            try {
                echo $nested;
            } catch (\Exception $exception) {
                throw $exception;
            } finally {
                $done = true;
            }
        } catch (\Exception) {
            $done = false;
        }

        if (version_compare(PHP_VERSION, '8.0', '>=')) {
            $done = strlen('a');
        }

        $done = PHP_VERSION_ID >= 80000 ? function () {} : fn () => 1;
        $done = version_compare(PHP_VERSION, '8.0', '<') ? 1 : 2;
        $done ??= function () {};
        $done = $done ?? function () {};
        $done = match ($count) { 1 => function () {}, default => fn &() => $byRef };

        (function () {})->call($this);
        preg_replace_callback('#a#', fn ($match) => $match, 'b');
        array_map([$this, 'run'], ...$byRef);
        $object?->on('click', [$this, 'run']);
        SomeEvent::on('click', [$this, 'run']);
        $this->setFactory([$this, 'run']);
        $mock->expects('call')->with([$this, 'run']);
        new SomeService(['callback' => [$this, 'run']], $done);

        $this->acceptArray([$this, 'run']);
        $nestedArrow = fn () => fn () => 1;

        yield 'key' => function () {};

        return $byRef[5];
    }

    private function acceptArray(array $callback): void
    {
    }
}

const SOME_CONSTANT = [1, 2];
