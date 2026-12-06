<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoCallArgsChangeWithoutFirstClassCallableGuardRule;

use PhpParser\Node;
use PHPStan\Collectors\Collector;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use Rector\Utils\PHPStan\Collector\CallArgsChangeCollector;
use Rector\Utils\PHPStan\Collector\FirstClassCallableGuardCollector;
use Rector\Utils\PHPStan\Collector\RectorClassCollector;
use Rector\Utils\PHPStan\Rule\NoCallArgsChangeWithoutFirstClassCallableGuardRule;

/**
 * @extends RuleTestCase<NoCallArgsChangeWithoutFirstClassCallableGuardRule>
 */
final class NoCallArgsChangeWithoutFirstClassCallableGuardRuleTest extends RuleTestCase
{
    public function testChangeArgsWithoutGuard(): void
    {
        $expectedErrorMessage = 'Call args are changed, but first-class callables are not skipped. Add "if ($node->isFirstClassCallable()) { return null; }" first.';

        $this->analyse([__DIR__ . '/Source/ChangeArgsWithoutGuard.php'], [[$expectedErrorMessage, 14]]);
    }

    public function testSkip(): void
    {
        $this->analyse([
            __DIR__ . '/Source/SkipChangeArgsWithGuard.php',
            __DIR__ . '/Source/SkipNonRectorClass.php',
            __DIR__ . '/Source/SkipAttributeArgs.php',
            __DIR__ . '/Source/SkipNewArgs.php',
            __DIR__ . '/Source/SkipFirstClassCallableCreation.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new NoCallArgsChangeWithoutFirstClassCallableGuardRule();
    }

    /**
     * @return array<Collector<Node, mixed>>
     */
    protected function getCollectors(): array
    {
        return [
            new CallArgsChangeCollector(),
            new FirstClassCallableGuardCollector(),
            new RectorClassCollector(),
        ];
    }
}
