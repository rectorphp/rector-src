<?php

namespace Rector\Tests\Php81\Rector\FuncCall\NullToStrictStringFuncCallArgRector\Fixture;

final class ChangedLater
{
    private ?string $section = null;

    public function run(string $line, array $values)
    {
        $this->section = null;
        if ($this->readSection($line)) {
            return [strtolower($this->section) => $values];
        }

        return $values;
    }

    private function readSection(string $line): bool
    {
        $this->section = trim($line, '[]');

        return $this->section !== $line;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\FuncCall\NullToStrictStringFuncCallArgRector\Fixture;

final class ChangedLater
{
    private ?string $section = null;

    public function run(string $line, array $values)
    {
        $this->section = null;
        if ($this->readSection($line)) {
            return [strtolower($this->section ?? '') => $values];
        }

        return $values;
    }

    private function readSection(string $line): bool
    {
        $this->section = trim($line, '[]');

        return $this->section !== $line;
    }
}

?>
