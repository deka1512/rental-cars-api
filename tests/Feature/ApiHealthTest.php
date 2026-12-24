<?php
namespace Tests\Feature;

use Tests\TestCase;

class ApiHealthTest extends TestCase
{
    public function test_health_endpoint_returns_success(): void
    {
        $this->getJson('/up')->assertOk()->assertJson(['status' => 'ok']);
    }
}
