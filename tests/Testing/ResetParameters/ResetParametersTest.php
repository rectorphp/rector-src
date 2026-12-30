<?php

declare(strict_types=1);

namespace Rector\Tests\Testing\ResetParameters;

use PHPUnit\Framework\TestCase;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;
use Rector\ValueObject\PhpVersion;

final class ResetParametersTest extends TestCase
{
    public function testPolyfillCeilingDoesNotLeakToNextTestClass(): void
    {
        SimpleParameterProvider::setParameter(Option::POLYFILL_CEILING_PHP_VERSION, PhpVersion::PHP_85);

        AbstractRectorTestCase::tearDownAfterClass();

        $this->assertSame(0, SimpleParameterProvider::provideIntParameter(Option::POLYFILL_CEILING_PHP_VERSION));
    }
}
