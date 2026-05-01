<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();
        return view('contact.index');

    }

    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {

    }

    public function show(Contact $contact)

    {
        return view('contact.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contact.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {

    }

    public function destroy(Contact $contact)
    {

    }
}
