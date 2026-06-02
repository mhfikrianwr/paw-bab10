<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\User;
use App\Models\Item;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_anyone_can_view_items_list()
    {
        $item = Item::create([
            'title' => 'Barang A',
            'description' => 'Deskripsi Barang A',
        ]);

        $response = $this->get('/items');

        $response->assertStatus(200);
        $response->assertSee('Barang A');
    }

    public function test_anyone_can_view_single_item()
    {
        $item = Item::create([
            'title' => 'Barang B',
            'description' => 'Deskripsi Barang B',
        ]);

        $response = $this->get("/items/{$item->id}");

        $response->assertStatus(200);
        $response->assertSee('Barang B');
        $response->assertSee('Deskripsi Barang B');
    }

    public function test_guest_cannot_access_create_form()
    {
        $response = $this->get('/items/create');

        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_store_item()
    {
        $response = $this->post('/items', [
            'title' => 'Barang Baru',
            'description' => 'Deskripsi Baru',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseMissing('items', ['title' => 'Barang Baru']);
    }

    public function test_guest_cannot_access_edit_form()
    {
        $item = Item::create([
            'title' => 'Barang C',
            'description' => 'Deskripsi C',
        ]);

        $response = $this->get("/items/{$item->id}/edit");

        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_update_item()
    {
        $item = Item::create([
            'title' => 'Barang C',
            'description' => 'Deskripsi C',
        ]);

        $response = $this->put("/items/{$item->id}", [
            'title' => 'Updated Title',
            'description' => 'Updated Desc',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('items', ['title' => 'Barang C']);
        $this->assertDatabaseMissing('items', ['title' => 'Updated Title']);
    }

    public function test_guest_cannot_delete_item()
    {
        $item = Item::create([
            'title' => 'Barang D',
            'description' => 'Deskripsi D',
        ]);

        $response = $this->delete("/items/{$item->id}");

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('items', ['id' => $item->id]);
    }

    public function test_authenticated_user_can_create_item()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/items', [
            'title' => 'Barang E',
            'description' => 'Deskripsi E',
        ]);

        $response->assertRedirect('/items');
        $this->assertDatabaseHas('items', ['title' => 'Barang E']);
    }

    public function test_authenticated_user_can_update_item()
    {
        $user = User::factory()->create();
        $item = Item::create([
            'title' => 'Barang F',
            'description' => 'Deskripsi F',
        ]);

        $response = $this->actingAs($user)->put("/items/{$item->id}", [
            'title' => 'Updated Title F',
            'description' => 'Updated Desc F',
        ]);

        $response->assertRedirect('/items');
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'title' => 'Updated Title F',
        ]);
    }

    public function test_authenticated_user_can_delete_item()
    {
        $user = User::factory()->create();
        $item = Item::create([
            'title' => 'Barang G',
            'description' => 'Deskripsi G',
        ]);

        $response = $this->actingAs($user)->delete("/items/{$item->id}");

        $response->assertRedirect('/items');
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_user_registration()
    {
        $response = $this->post('/register', [
            'name' => 'Fikri',
            'email' => 'fikri@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/items');
        $this->assertDatabaseHas('users', ['email' => 'fikri@example.com']);
        $this->assertAuthenticated();
    }

    public function test_user_login()
    {
        $user = User::factory()->create([
            'email' => 'fikri@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'fikri@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/items');
        $this->assertAuthenticatedAs($user);
    }
}
