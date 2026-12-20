<?php

declare(strict_types=1);

namespace Rector\Tests\NodeAnalyzer;

use PHPStan\Reflection\ReflectionProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\NodeAnalyzer\MixinClosureAnalyzer;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use Rector\Tests\NodeAnalyzer\Source\SomeMixin;

final class MixinClosureAnalyzerTest extends AbstractLazyTestCase
{
    private MixinClosureAnalyzer $mixinClosureAnalyzer;

    private ReflectionProvider $reflectionProvider;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mixinClosureAnalyzer = $this->make(MixinClosureAnalyzer::class);
        $this->reflectionProvider = $this->make(ReflectionProvider::class);
    }

    #[DataProvider('provideData')]
    public function test(string $methodName, bool $expected): void
    {
        $methodReflection = $this->reflectionProvider->getClass(SomeMixin::class)->getNativeMethod($methodName);

        $this->assertSame($expected, $this->mixinClosureAnalyzer->returnsOnlyClosures($methodReflection));
    }

    /**
     * @return iterable<array{string, bool}>
     */
    public static function provideData(): iterable
    {
        yield ['closure', true];
        yield ['arrowFunction', true];
        yield ['closureOrArrowFunction', true];

        yield ['closureOrValue', false];
        yield ['value', false];
        yield ['noReturn', false];
    }
}
