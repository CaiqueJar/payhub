<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class InfrastructureTest extends TestCase
{
    public function test_connects_to_postgres(): void
    {
        $response = DB::select('SELECT 1');

        $this->assertSame('pgsql', DB::connection()->getDriverName());
        $this->assertNotEmpty($response);
    }

    public function test_connects_to_redis(): void
    {
        $response = Redis::ping();

        $this->assertTrue($response);
    }
}
