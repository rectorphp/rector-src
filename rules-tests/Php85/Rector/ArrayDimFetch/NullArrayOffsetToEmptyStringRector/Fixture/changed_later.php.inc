<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class ChangedLater
{
    private ?string $section = null;

    public function byReference(array $draft)
    {
        $touched = [];
        $section = null;

        $plan = function () use (&$touched, &$section): void {
            $touched[$section] = true;
        };

        $from = function (string $part) use (&$section): void {
            $section = $part;
        };

        foreach ($draft as $part) {
            $from($part);
            $plan();
        }

        return $touched;
    }

    public function byMethodCall(string $line, array $values)
    {
        $this->section = null;
        if ($this->readSection($line)) {
            return [$this->section => $values];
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

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class ChangedLater
{
    private ?string $section = null;

    public function byReference(array $draft)
    {
        $touched = [];
        $section = null;

        $plan = function () use (&$touched, &$section): void {
            $touched[$section ?? ''] = true;
        };

        $from = function (string $part) use (&$section): void {
            $section = $part;
        };

        foreach ($draft as $part) {
            $from($part);
            $plan();
        }

        return $touched;
    }

    public function byMethodCall(string $line, array $values)
    {
        $this->section = null;
        if ($this->readSection($line)) {
            return [$this->section ?? '' => $values];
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
