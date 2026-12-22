<?php

function is_demo(): bool
{
    return request()->routeIs('demo.*');
}

function portal_route(string $name, mixed $parameters = []): string
{
    $prefix = is_demo() && ! str_starts_with($name, 'demo.') ? 'demo.' : '';

    return route($prefix.$name, $parameters);
}

function staff_portal(): string
{
    return request()->route()?->getAction('portal') ?? 'teknisi';
}
