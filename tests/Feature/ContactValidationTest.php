<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Contact;

class ContactValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('123456'),
        ]);
    }

    // ==================== STORE TESTS ====================

    public function testWithoutName(): void
    {
        $response = $this->actingAs($this->user)->post(route('contacts.store'), [
            'name' => '',
            'email' => 'user@user.com',
            'contact' => '123456789',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function testWithIncorrectFormatEmail(): void
    {
        $response = $this->actingAs($this->user)->post(route('contacts.store'), [
            'name' => 'user123',
            'email' => 'informat.com',
            'contact' => '123456789',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function TestWithoutContact(): void
    {
        $response = $this->actingAs($this->user)->post(route('contacts.store'), [
            'name' => 'John Doe',
            'email' => 'user@user.com',
            'contact' => '',
        ]);

        $response->assertSessionHasErrors(['contact']);
    }

    public function TestWithEmptyFields(): void
    {
        $response = $this->actingAs($this->user)->post(route('contacts.store'), [
            'name' => '',
            'email' => '',
            'contact' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'contact']);
    }

    public function test_can_create_contact_with_valid_data(): void
    {
        $response = $this->actingAs($this->user)->post(route('contacts.store'), [
            'name' => 'John Doe',
            'email' => 'user@user.com',
            'contact' => '123456789',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('contacts', ['name' => 'John Doe']);
    }

    // ==================== UPDATE TESTS ====================

    public function testEmptyNameUpdate(): void
    {
        $contact = Contact::create(['name' => 'Johns','email' => 'user@user.com', 'contact' => '123456789']);

        $response = $this->actingAs($this->user)->put(route('contacts.update', $contact->id), [
            'name' => '',
            'email' => 'user@user.com',
            'contact' => '123456789',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function testEmptyEmailUpdate(): void
    {
        $contact = Contact::create(['name' => 'Johns', 'email' => 'user@user.com', 'contact' => '123456789']);

        $response = $this->actingAs($this->user)->put(route('contacts.update', $contact->id), [
           'name' => 'John Doe',
           'email' => '',
           'contact' => '123456789',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function testEmptyContactUpdate(): void
    {
        $contact = Contact::create(['name' => 'Johns', 'email' => 'user@user.com', 'contact' => '123456789']);

        $response = $this->actingAs($this->user)->put(route('contacts.update', $contact->id), [
            'name' => 'Johns',
            'email' => 'user@user.com',
            'contact' => '',
        ]);

        $response->assertSessionHasErrors(['contact']);
    }

    public function testEmptyFieldsUpdate(): void
    {
        $contact = Contact::create(['name' => 'John', 'email' => 'user@user.com', 'contact' => '123456789']);

        $response = $this->actingAs($this->user)->put(route('contacts.update', $contact->id), [
            'name' => '',
            'email' => '',
            'contact' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'contact']);
    }

    public function test_can_edit_contact_with_valid_data(): void
    {
        $contact = Contact::create(['name' => 'John','email' => 'user@user.com', 'contact' => '123456789']);

        $response = $this->actingAs($this->user)->put(route('contacts.update', $contact->id), [
            'name' => 'John Updated',
            'email' => 'userupdated@user.com',
            'contact' => '987654321',
        ]);

        $response->assertRedirect(route('contacts.show', $contact->id));
        $this->assertDatabaseHas('contacts', ['name' => 'John Updated']);
    }
}
