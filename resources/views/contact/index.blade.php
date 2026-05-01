<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contacts</title>
</head>
<body>
<h1>Contacts</h1>

<div>
    <ul>
        @foreach($contacts as $contact)
            <li>
                <a href="{{ route('contacts.show', $contact->id) }}">{{ $contact->name }} <br> {{ $contact->contact }}
                </a>
            </li>
        @endforeach
    </ul>
</div>

<div>
    <a href="{{ route('contacts.create') }}">Create New Contact</a>
</div>
</body>
</html>
