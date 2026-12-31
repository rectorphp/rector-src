<?php

namespace Rector\Tests\Php85\Rector\FuncCall\ArrayKeyExistsNullToEmptyStringRector\Fixture;

final class ChangedLater
{
    private ?string $section = null;

    public function run(string $line, array $sections)
    {
        $this->section = null;

        return $this->readSection($line) && array_key_exists($this->section, $sections);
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

namespace Rector\Tests\Php85\Rector\FuncCall\ArrayKeyExistsNullToEmptyStringRector\Fixture;

final class ChangedLater
{
    private ?string $section = null;

    public function run(string $line, array $sections)
    {
        $this->section = null;

        return $this->readSection($line) && array_key_exists($this->section ?? '', $sections);
    }

    private function readSection(string $line): bool
    {
        $this->section = trim($line, '[]');

        return $this->section !== $line;
    }
}

?>
