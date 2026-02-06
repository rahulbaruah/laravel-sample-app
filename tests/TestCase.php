<?php
declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\Concerns\InteractsWithAuthentication;
use Illuminate\Foundation\Testing\Concerns\MakesHttpRequests;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * @mixin InteractsWithAuthentication
 * @mixin MakesHttpRequests
 * @mixin CreatesApplication
 *
 * @method $this assertDatabaseHas(string|\Illuminate\Database\Eloquent\Model|class-string<\Illuminate\Database\Eloquent\Model> $table, array $data = [], ?string $connection = null)
 * @method $this assertDatabaseMissing(string|\Illuminate\Database\Eloquent\Model|class-string<\Illuminate\Database\Eloquent\Model> $table, array $data = [], ?string $connection = null)
 * @method $this assertSoftDeleted(string|\Illuminate\Database\Eloquent\Model|class-string<\Illuminate\Database\Eloquent\Model> $table, array $data = [], ?string $connection = null, ?string $deletedAtColumn = 'deleted_at')
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
}
