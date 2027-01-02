<?php

declare(strict_types=1);

namespace Rector\Tests\Privatization\Rector\Class_\FinalizeTestCaseClassRector\Source;

use Rector\Tests\Privatization\Rector\Class_\FinalizeTestCaseClassRector\Fixture\ExtendedByAliasTest as BaseAliasedTest;

final class ChildOfAliased extends BaseAliasedTest
{
}
