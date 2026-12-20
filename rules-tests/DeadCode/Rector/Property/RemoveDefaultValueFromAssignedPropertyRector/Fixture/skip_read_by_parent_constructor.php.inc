<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

class ParentOfSkipReadByParentConstructor
{
    public function __construct(string $locale)
    {
        $this->setLocale($locale);
    }

    public function setLocale(string $locale): void
    {
    }
}

final class SkipReadByParentConstructor extends ParentOfSkipReadByParentConstructor
{
    private bool $constructed = false;

    public function __construct(string $locale)
    {
        parent::__construct($locale);
        $this->constructed = true;
    }

    public function setLocale(string $locale): void
    {
        if ($this->constructed) {
            throw new \LogicException('The locale cannot be changed.');
        }

        parent::setLocale($locale);
    }
}
