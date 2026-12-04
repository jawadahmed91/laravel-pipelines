# Transform article tags through ordered Laravel pipeline stages

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer.
2. Copy `TagPipeline.php` to `app/Services/TagPipeline.php`. Change its namespace to `App\Services` and import `App\Services\TagPipeline` wherever you use it.
3. Inject TagPipeline into your article service. Laravel resolves the container contract automatically.
4. Validate incoming tags as an array of strings, then normalize before writing the relationship. Add future stages in composition order.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $tags = app(TagPipeline::class)->normalize(['Laravel 13', 'laravel-13', 'PHP']);
   ~~~

6. Send a repeated tag in different capitalization and verify only one canonical slug is saved. Copy `TagPipelineTest.php` to `tests/Unit/TagPipelineTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=TagPipelineTest`.

[Laravel documentation](https://laravel.com/docs/13.x/helpers)
