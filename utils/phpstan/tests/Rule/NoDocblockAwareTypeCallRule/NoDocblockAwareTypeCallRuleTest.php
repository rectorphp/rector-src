<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoDocblockAwareTypeCallRule;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use Rector\Utils\PHPStan\Rule\NoDocblockAwareTypeCallRule;

/**
 * @extends RuleTestCase<NoDocblockAwareTypeCallRule>
 */
final class NoDocblockAwareTypeCallRuleTest extends RuleTestCase
{
    public function testDocblockAwareTypeCall(): void
    {
        $this->analyse([__DIR__ . '/Source/DocblockAwareTypeCall.php'], [
            ['Method getType() includes PHPDoc types, that can be wrong. Use getNativeType() instead.', 17],
            ['Method isNullableType() includes PHPDoc types, that can be wrong. Use getNativeType() instead.', 18],
            ['Method getType() includes PHPDoc types, that can be wrong. Use getNativeType() instead.', 19],
        ]);
    }

    public function testSkipSafeArgs(): void
    {
        $this->analyse([__DIR__ . '/Source/SkipSafeArgs.php'], []);
    }

    protected function getRule(): Rule
    {
        return new NoDocblockAwareTypeCallRule();
    }
}
