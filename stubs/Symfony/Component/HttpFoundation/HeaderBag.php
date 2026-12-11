<?php

namespace Symfony\Component\HttpFoundation;

if (class_exists('Symfony\Component\HttpFoundation\HeaderBag')) {
    return;
}

class HeaderBag
{
    public function get(string $key, ?string $default = null): ?string
    {
    }
}
