<?php

namespace Rector\Tests\Php71\Rector\FuncCall\RemoveExtraParametersRector\Fixture;

final class SkipArgWithSideEffect
{
    private int $position = 0;

    public function run(array $lines)
    {
        while ($lines !== []) {
            // the loop would never end
            $this->parseLine($lines[0], array_shift($lines));
        }

        $this->parseLine('', $this->position++);
        $this->parseLine('', $last = end($lines));

        return $last;
    }

    private function parseLine(string $line)
    {
        return $line;
    }
}
