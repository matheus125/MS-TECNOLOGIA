<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteContractTest extends TestCase
{
    public function test_resources_without_destroy_actions_do_not_publish_delete_routes(): void
    {
        $deleteUris = collect(Route::getRoutes())
            ->filter(fn ($route) => in_array('DELETE', $route->methods(), true))
            ->map(fn ($route) => $route->uri())
            ->values();

        $this->assertNotContains('api/knowledge-base-articles/{knowledge_base_article}', $deleteUris);
        $this->assertNotContains('api/proposals/{proposal}', $deleteUris);
        $this->assertNotContains('api/client-pipeline/{client_pipeline}', $deleteUris);
    }
}
