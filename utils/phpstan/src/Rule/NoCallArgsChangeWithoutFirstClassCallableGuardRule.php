<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Rule;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\CollectedDataNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use Rector\Utils\PHPStan\Collector\CallArgsChangeCollector;
use Rector\Utils\PHPStan\Collector\FirstClassCallableGuardCollector;
use Rector\Utils\PHPStan\Collector\RectorClassCollector;

/**
 * In Rector rules, changing args of "foo(...)" removes or replaces the "..." and turns a closure into a call
 *
 * @implements Rule<CollectedDataNode>
 * @see \Rector\Utils\PHPStan\Tests\Rule\NoCallArgsChangeWithoutFirstClassCallableGuardRule\NoCallArgsChangeWithoutFirstClassCallableGuardRuleTest
 */
final class NoCallArgsChangeWithoutFirstClassCallableGuardRule implements Rule
{
    private const string ERROR_MESSAGE = 'Call args are changed, but first-class callables are not skipped. Add "if ($node->isFirstClassCallable()) { return null; }" first.';

    public function getNodeType(): string
    {
        return CollectedDataNode::class;
    }

    /**
     * @param CollectedDataNode $node
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $rectorFiles = $node->get(RectorClassCollector::class);
        $guardedFiles = $node->get(FirstClassCallableGuardCollector::class);

        $ruleErrors = [];
        foreach ($node->get(CallArgsChangeCollector::class) as $file => $collectedLines) {
            if (! isset($rectorFiles[$file]) || isset($guardedFiles[$file])) {
                continue;
            }

            foreach ($collectedLines as $lines) {
                foreach ($lines as $line) {
                    $ruleErrors[] = RuleErrorBuilder::message(self::ERROR_MESSAGE)
                        ->identifier('rector.callArgsChangeWithoutFirstClassCallableGuard')
                        ->file($file)
                        ->line($line)
                        ->build();
                }
            }
        }

        return $ruleErrors;
    }
}
