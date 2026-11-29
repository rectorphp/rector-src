<?php

declare(strict_types=1);

namespace Rector\Tests\Bin\Fixture;

use Nette\Utils\FileSystem;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * Stores data in the cache directory while the container builds it, the way a rule that
 * prepares something for the parallel workers does.
 */
final class CacheWritingRector extends AbstractRector
{
    public const string MARKER_FILE_NAME = 'written-while-the-container-was-built';

    public function __construct()
    {
        $cacheDirectory = SimpleParameterProvider::provideStringParameter(Option::CACHE_DIR);

        FileSystem::write($cacheDirectory . '/' . self::MARKER_FILE_NAME, 'marker');
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Store a file in the cache directory while being constructed', [
            new CodeSample('', ''),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    public function refactor(Node $node): ?Node
    {
        return null;
    }
}
