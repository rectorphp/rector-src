<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

use Nette\Application\UI\Presenter;

final class SkipPublicPresenterMethod extends Presenter
{
    public function letItGo()
    {
    }
}
