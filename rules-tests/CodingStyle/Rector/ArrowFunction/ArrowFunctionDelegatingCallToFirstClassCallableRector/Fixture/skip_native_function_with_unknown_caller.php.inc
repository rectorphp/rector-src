<?php

namespace Rector\Tests\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector\Fixture;

final class SkipNativeFunctionWithUnknownCaller
{
    public function inArray()
    {
        // called with 3 args, but ucfirst() accepts only one
        return ['choice_label' => static fn ($choice) => ucfirst($choice)];
    }

    public function inTernary(?\Closure $translate)
    {
        // called with 3 args, but strtr() uses them in another way
        $translate = $translate ? $translate(...) : static fn ($message, $parameters) => strtr($message, $parameters);

        return $translate('Hello name', ['name' => 'Tom'], 'messages');
    }

    public function inCoalesce(?\Closure $normalize)
    {
        return ($normalize ?? static fn ($value) => trim($value))(' value ', 'e');
    }

    public function inCoalesceAssign(?\Closure $normalize)
    {
        $normalize ??= static fn ($value) => trim($value);

        return $normalize(' value ', 'e');
    }

    public function inMatch(string $type)
    {
        $normalize = match ($type) {
            'left' => static fn ($value) => ltrim($value),
            default => static fn ($value) => trim($value),
        };

        return $normalize(' value ', 'e');
    }

    public function inReturn()
    {
        return static fn ($value) => trim($value);
    }

    public function inArrowFunctionBody()
    {
        return static fn () => static fn ($value) => trim($value);
    }

    public function inYield()
    {
        yield static fn ($value) => trim($value);
    }
}
