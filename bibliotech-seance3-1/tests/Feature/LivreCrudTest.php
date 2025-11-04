<?php

namespace Tests\Feature;

use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivreCrudTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_livre()
    {
        $response = $this->post('/livres', [
            'title' => 'Nouveau Livre',
            'author' => 'Auteur Test',
            'description' => 'Description du livre.',
            'category' => 'Fiction',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('livres', [
            'title' => 'Nouveau Livre',
        ]);
    }

    /** @test */
    public function it_can_read_a_livre()
    {
        $livre = Livre::factory()->create();

        $response = $this->get('/livre/' . $livre->id);

        $response->assertStatus(200);
        $response->assertSee($livre->title);
    }

    /** @test */
    public function it_can_update_a_livre()
    {
        $livre = Livre::factory()->create();

        $response = $this->put('/livres/' . $livre->id, [
            'title' => 'Livre Modifié',
            'author' => 'Auteur Modifié',
            'description' => 'Nouvelle description.',
            'category' => 'Non-Fiction',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('livres', [
            'title' => 'Livre Modifié',
        ]);
    }

    /** @test */
    public function it_can_delete_a_livre()
    {
        $livre = Livre::factory()->create();

        $response = $this->delete('/livres/' . $livre->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('livres', [
            'id' => $livre->id,
        ]);
    }
}