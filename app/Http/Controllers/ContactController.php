<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth')->except('index');
    }


    public function index()
    {
        $contacts = Contact::all();
        return view('contact.index', compact('contacts'));

    }

    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:5'],
            'email' => ['required', 'email', 'unique:contacts'],
            'contact' => ['required', 'integer', 'digits:9', 'unique:contacts'],

        ]);

        Contact::create($validated);

        return redirect('/')->with('success', 'Contact created successfully.');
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
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:5'],
            'email' => ['required', 'email', 'unique:contacts,email,' . $contact->id],
            'contact' => ['required', 'integer', 'digits:9', 'unique:contacts,contact,' . $contact->id],

        ]);

        $contact->update($validated);

        return redirect()->route('contacts.show', $contact->id)->with('success', 'Contact updated successfully.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect('/')->with('success', 'Contact deleted successfully.');
    }
}
