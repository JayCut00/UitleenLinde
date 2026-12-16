<?php

namespace Tests\Feature;

use Tests\TestCase;

class VueRouterFallbackTest extends TestCase
{
    public function test_unknown_paths_serve_the_vue_app(): void
    {
        $response = $this->get('/een/vue/pagina');

        $response->assertOk()->assertViewIs('welcome');
    }
}
