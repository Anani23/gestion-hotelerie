<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesComptesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_ne_peut_plus_s_inscrire()
    {
        $this->get('/register')->assertNotFound();

        $this->post('/register', [
            'name' => 'Inconnu',
            'email' => 'inconnu@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'role' => 'receptionniste',
        ])->assertStatus(404);

        $this->assertDatabaseMissing('users', ['email' => 'inconnu@example.com']);
        $this->assertGuest();
    }

    public function test_un_visiteur_ne_voit_ni_factures_ni_clients()
    {
        $this->get('/factures')->assertRedirect('/login');
        $this->get('/clients')->assertRedirect('/login');
        $this->get('/securite')->assertRedirect('/login');
        $this->get('/comptes')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_un_serveur_ne_voit_pas_les_factures_ni_les_comptes()
    {
        $serveur = User::factory()->create(['role' => 'serveur']);

        $this->actingAs($serveur)->get('/factures')->assertForbidden();
        $this->actingAs($serveur)->get('/clients')->assertForbidden();
        $this->actingAs($serveur)->get('/comptes')->assertForbidden();
        $this->actingAs($serveur)->get('/dashboard')->assertOk()->assertDontSee('Revenu du jour');
    }

    public function test_un_receptionniste_ne_peut_pas_creer_de_compte()
    {
        $reception = User::factory()->create(['role' => 'receptionniste']);

        $this->actingAs($reception)->post('/comptes', [
            'name' => 'Nouveau',
            'email' => 'nouveau@example.com',
            'role' => 'admin',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'nouveau@example.com']);
    }

    public function test_un_admin_peut_creer_un_compte_receptionniste()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/comptes')->assertOk();
        $this->actingAs($admin)->get('/comptes/create')->assertOk();
        $this->actingAs($admin)->get("/comptes/{$admin->id}/edit")->assertOk();
        $this->actingAs($admin)->get('/dashboard')->assertOk();

        $this->actingAs($admin)->post('/comptes', [
            'name' => 'Nouvelle réception',
            'email' => 'reception2@example.com',
            'role' => 'receptionniste',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ])->assertRedirect('/comptes');

        $this->assertDatabaseHas('users', ['email' => 'reception2@example.com', 'role' => 'receptionniste']);
    }

    public function test_un_admin_ne_peut_pas_se_supprimer_ni_se_retirer_le_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->delete("/comptes/{$admin->id}");
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)->put("/comptes/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'serveur',
        ]);
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_la_commande_cree_un_administrateur_sans_mot_de_passe_dans_le_code()
    {
        $this->artisan('hotel:creer-admin', ['--email' => 'chef@example.com', '--nom' => 'Chef'])
            ->expectsQuestion('Mot de passe (8 caractères minimum)', 'unMotDePasseSolide')
            ->expectsQuestion('Confirmer le mot de passe', 'unMotDePasseSolide')
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', ['email' => 'chef@example.com', 'role' => 'admin']);
    }
}
