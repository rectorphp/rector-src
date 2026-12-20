<?php

declare(strict_types=1);

namespace Rector\Tests\NodeAnalyzer\Source;

final class SomeMixin
{
    public function closure(): \Closure
    {
        return function (string $table): string {
            return $table;
        };
    }

    public function arrowFunction(): \Closure
    {
        return fn (string $table): string => $table;
    }

    public function closureOrArrowFunction(bool $isShort): \Closure
    {
        if ($isShort) {
            return fn (string $table): string => $table;
        }

        return function (string $table): string {
            return $table;
        };
    }

    public function closureOrValue(bool $isClosure): \Closure|string
    {
        if ($isClosure) {
            return function (string $table): string {
                return $table;
            };
        }

        return 'table';
    }

    public function value(): string
    {
        return 'table';
    }

    public function noReturn(): void
    {
    }
}
