<?php

declare(strict_types=1);

namespace Rector\Tests\CodeQuality\NodeAnalyzer\UnsetPropertyNamesResolver;

use Rector\CodeQuality\NodeAnalyzer\UnsetPropertyNamesResolver;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;

final class UnsetPropertyNamesResolverTest extends AbstractLazyTestCase
{
    private UnsetPropertyNamesResolver $unsetPropertyNamesResolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->unsetPropertyNamesResolver = $this->make(UnsetPropertyNamesResolver::class);
    }

    protected function tearDown(): void
    {
        SimpleParameterProvider::setParameter(Option::SOURCE, []);
    }

    public function testDirectory(): void
    {
        SimpleParameterProvider::setParameter(Option::SOURCE, [__DIR__ . '/Source']);

        $this->assertTrue($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('decoded'));
        $this->assertTrue($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('signer'));

        // dynamic name, an array item of the property and a variable item do not remove the property
        $this->assertFalse($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('name'));
        $this->assertFalse($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('items'));
        $this->assertFalse($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('kept'));
    }

    public function testOnlyProcessedFiles(): void
    {
        SimpleParameterProvider::setParameter(Option::SOURCE, [__DIR__ . '/Source/Nested/UnsetSigner.php']);

        $this->assertTrue($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('signer'));
        $this->assertFalse($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('decoded'));

        // the processed paths change, e.g. between test fixtures
        SimpleParameterProvider::setParameter(Option::SOURCE, [__DIR__ . '/Source/UnsetDecoded.php']);
        $this->assertTrue($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('decoded'));
        $this->assertFalse($this->unsetPropertyNamesResolver->isUnsetInProcessedPaths('signer'));
    }
}
