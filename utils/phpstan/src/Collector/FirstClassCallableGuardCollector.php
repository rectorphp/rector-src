<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Collector;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Collectors\Collector;

/**
 * Collects "isFirstClassCallable()" and "isPartialFunctionApplication()" calls
 *
 * @implements Collector<MethodCall, true>
 */
final class FirstClassCallableGuardCollector implements Collector
{
    /**
     * @var string[]
     */
    private const array GUARD_METHOD_NAMES = ['isFirstClassCallable', 'isPartialFunctionApplication'];

    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    /**
     * @param MethodCall $node
     */
    public function processNode(Node $node, Scope $scope): ?bool
    {
        if (! $node->name instanceof Identifier) {
            return null;
        }

        if (! in_array($node->name->toString(), self::GUARD_METHOD_NAMES, true)) {
            return null;
        }

        return true;
    }
}
