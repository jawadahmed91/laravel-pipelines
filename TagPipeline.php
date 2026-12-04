<?php

declare(strict_types=1);

namespace LaravelExamples\Pipelines;

use Illuminate\Contracts\Container\Container;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Str;

final class TagPipeline
{
    public function __construct(private readonly Container $container)
    {
    }

    public function normalize(array $tags): array
    {
        return (new Pipeline($this->container))
            ->send($tags)
            ->through([
                static fn (array $input, $next) => $next(array_map([Str::class, 'slug'], $input)),
                static fn (array $input, $next) => $next(array_values(array_unique(array_filter(
                    $input, static fn (string $tag): bool => $tag !== '',
                )))),
            ])
            ->thenReturn();
    }
}
