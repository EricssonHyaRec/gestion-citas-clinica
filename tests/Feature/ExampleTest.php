<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_redirects_and_login_loads(): void
    {
        // La raíz redirige al panel de cupos (que exige login)
        $this->get('/')->assertRedirect('/cupos');
        $this->get('/login')->assertStatus(200);
    }
}
