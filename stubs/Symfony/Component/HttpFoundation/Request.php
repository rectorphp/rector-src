<?php

namespace Symfony\Component\HttpFoundation;

if (class_exists('Symfony\Component\HttpFoundation\Request')) {
    return;
}

class Request
{
    public InputBag $query;

    public HeaderBag $headers;

    public function get(string $key, mixed $default = null): mixed
    {
    }
}
