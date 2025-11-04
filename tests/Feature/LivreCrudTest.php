<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LivreCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_read_update_delete_livre(): void
    {
        // create
        $response = $this->post(route('livres.store'), [
            'titre' => 'Test Livre',
            'auteur' => 'Auteur Test',
            'resume' => 'Description',
        ]);
        $response->assertRedirect(route('livres.index'));
        $this->assertDatabaseHas('livres', ['titre' => 'Test Livre']);

        $livre = Livre::first();

        // read
        $this->get(route('livres.show', $livre->id))->assertSee('Test Livre');

        // update
        $this->put(route('livres.update', $livre), [
            'titre' => 'Livre Modifié',
            'auteur' => 'Auteur Test',
        ]);
        $this->assertDatabaseHas('livres', ['titre' => 'Livre Modifié']);

        // delete
        $this->delete(route('livres.destroy', $livre));
        $this->assertDatabaseMissing('livres', ['titre' => 'Livre Modifié']);
    }
}
