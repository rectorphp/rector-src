<?php

declare(strict_types=1);

namespace Rector\Tests\Application\ChangedNodeScopeRefresher\Source;

final class SomeClassWithElse
{
    public function run(array $items): mixed
    {
        if ($items === []) {
            return null;
        } else {
            $count = count($items);
            $last = null;
            foreach ($items as $item) {
                $last = $item;
            }

            return $last;
        }
    }

    public function runClosure(): void
    {
        (function (): void {
            echo 'inside';
        })();
    }
}
