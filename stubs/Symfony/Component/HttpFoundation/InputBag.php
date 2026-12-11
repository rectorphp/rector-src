<?php

namespace Symfony\Component\HttpFoundation;

if (class_exists('Symfony\Component\HttpFoundation\InputBag')) {
    return;
}

final class InputBag extends ParameterBag
{
    public function get(string $key, mixed $default = null): string|int|float|bool|null
    {
    }
}
