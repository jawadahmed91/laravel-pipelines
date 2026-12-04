<?php

declare(strict_types=1);

namespace LaravelExamples\Pipelines\Tests;

use LaravelExamples\Pipelines\TagPipeline;
use Illuminate\Contracts\Container\Container;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;

final class TagPipelineTest extends TestCase
{
    public function test_slugs_deduplicates_and_removes_empty_tags(): void
    {
        $pipeline = new TagPipeline(new \Illuminate\Container\Container());
        self::assertSame(['laravel-13', 'php'], $pipeline->normalize(['Laravel 13', 'laravel-13', '', 'PHP']));
    }
}
