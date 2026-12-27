<?php

it('registers only existing classes for package discovery', function () {
    $composer = json_decode(file_get_contents(__DIR__.'/../composer.json'), true, flags: JSON_THROW_ON_ERROR);
    $discovery = $composer['extra']['laravel'];

    $classes = [...$discovery['providers'], ...array_values($discovery['aliases'] ?? [])];

    $missing = array_filter($classes, fn (string $class) => ! class_exists($class));

    expect($missing)->toBeEmpty();
});
