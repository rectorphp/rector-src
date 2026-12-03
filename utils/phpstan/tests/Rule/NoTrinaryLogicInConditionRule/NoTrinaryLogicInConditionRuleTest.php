<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoTrinaryLogicInConditionRule;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use Rector\Utils\PHPStan\Rule\NoTrinaryLogicInConditionRule;

/**
 * @extends RuleTestCase<NoTrinaryLogicInConditionRule>
 */
final class NoTrinaryLogicInConditionRuleTest extends RuleTestCase
{
    public function testTrinaryLogicInCondition(): void
    {
        $expectedErrorMessage = 'TrinaryLogic object is always true in a condition. Call ->yes(), ->no() or ->maybe() on it.';

        $this->analyse([__DIR__ . '/Source/TrinaryLogicInCondition.php'], [
            [$expectedErrorMessage, 13],
            [$expectedErrorMessage, 16],
            [$expectedErrorMessage, 19],
            [$expectedErrorMessage, 22],
            [$expectedErrorMessage, 24],
        ]);
    }

    public function testSkipExtractedBool(): void
    {
        $this->analyse([__DIR__ . '/Source/SkipExtractedBool.php'], []);
    }

    protected function getRule(): Rule
    {
        return new NoTrinaryLogicInConditionRule();
    }
}
