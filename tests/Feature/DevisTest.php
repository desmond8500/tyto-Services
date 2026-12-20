<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DevisTest extends TestCase
{
    use RefreshDatabase;

    public function test_devis(): void
    {
        $this->postJson('/devis', [])->assertUnprocessable();
        $data = ['ville'=>'Dakar', 'service'=>'Domotique', 'projet'=>'Maison', 'client'=>'Test'];
        $this->postJson('/devis', $data)->assertCreated();
        $this->assertDatabaseHas('demandes_devis', $data);
    }
}
