<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule;

use Iterator;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Utils\PHPStan\Rule\NoBranchOnlyVariableBeforeIfRule;

/**
 * @extends RuleTestCase<NoBranchOnlyVariableBeforeIfRule>
 */
final class NoBranchOnlyVariableBeforeIfRuleTest extends RuleTestCase
{
    public function testBranchOnlyVariable(): void
    {
        $this->analyse([__DIR__ . '/Source/BranchOnlyVariable.php'], [
            [sprintf(NoBranchOnlyVariableBeforeIfRule::ERROR_MESSAGE, 'name'), 11],
            [sprintf(NoBranchOnlyVariableBeforeIfRule::ERROR_MESSAGE, 'length'), 22],
            [sprintf(NoBranchOnlyVariableBeforeIfRule::ERROR_MESSAGE, 'nextItem'), 41],
            [sprintf(NoBranchOnlyVariableBeforeIfRule::ERROR_MESSAGE, 'prefix'), 54],
        ]);
    }

    #[DataProvider('provideSkippedFiles')]
    public function testSkip(string $filePath): void
    {
        $this->analyse([$filePath], []);
    }

    /**
     * @return Iterator<array<string>>
     */
    public static function provideSkippedFiles(): Iterator
    {
        yield [__DIR__ . '/Source/SkipUsedAfterIf.php'];
        yield [__DIR__ . '/Source/SkipUsedInCondition.php'];
        yield [__DIR__ . '/Source/SkipUsedInTwoBranches.php'];
        yield [__DIR__ . '/Source/SkipUsedInNextLoopIteration.php'];
        yield [__DIR__ . '/Source/SkipSourceChangedBeforeIf.php'];
        yield [__DIR__ . '/Source/SkipCompact.php'];
    }

    protected function getRule(): Rule
    {
        return new NoBranchOnlyVariableBeforeIfRule();
    }
}
