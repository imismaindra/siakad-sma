<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('favicon.svg', false)
            ->assertSee('favicon.ico', false);

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('favicon.svg', false)
            ->assertSee('apple-touch-icon.png', false);
    }
}
