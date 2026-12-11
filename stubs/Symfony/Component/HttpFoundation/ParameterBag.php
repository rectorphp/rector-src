<?php

namespace Symfony\Component\HttpFoundation;

if (class_exists('Symfony\Component\HttpFoundation\ParameterBag')) {
    return;
}

class ParameterBag
{
    public function get(string $key, mixed $default = null): mixed
    {
    }
}
