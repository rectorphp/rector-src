<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

use Nette\Application\UI\Presenter;

final class SkipPublicPresenterMethodWithDummyAnnotation extends Presenter
{
    /**
     * @param int $one
     */
    public function letItGo($one)
    {
    }
}
