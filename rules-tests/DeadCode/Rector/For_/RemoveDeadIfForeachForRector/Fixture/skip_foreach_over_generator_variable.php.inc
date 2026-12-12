<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadIfForeachForRector\Fixture;

final class SkipForeachOverGeneratorVariable
{
    public function run(iterable $rows)
    {
        $importedRows = $this->import($rows);
        foreach ($importedRows as $importedRow) {
        }
    }

    private function import(iterable $rows): \Generator
    {
        foreach ($rows as $row) {
            yield file_put_contents('rows.txt', $row, FILE_APPEND);
        }
    }
}
