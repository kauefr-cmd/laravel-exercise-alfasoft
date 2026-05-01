<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            ['name' => 'Alice mendes', 'email' => 'alice@email.com', 'contact' => '912345678'],
            ['name' => 'Bruno Silva', 'email' => 'bruno@email.com', 'contact' => '923456789'],
            ['name' => 'Carlos Mendes', 'email' => 'carlos@email.com', 'contact' => '934567890'],
            ['name' => 'Diana Costa', 'email' => 'diana@email.com', 'contact' => '945678901'],
            ['name' => 'Eduardo Lima', 'email' => 'eduardo@email.com', 'contact' => '956789012'],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
