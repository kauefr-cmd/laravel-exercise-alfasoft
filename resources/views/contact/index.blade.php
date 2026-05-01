<x-layout>
    @if(session('warning'))
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded mb-4">
            {{ session('warning') }}
        </div>
    @endif
    <div class="font-bold mb-5">
        <a href="{{ route('contacts.create') }}">Create New Contact</a>
    </div>

    <div class="mb-5">
        <div class="flex flex-wrap gap-3">
            @foreach($contacts as $contact)
                <div class="rounded-lg p-3">
                    <div class="mt-2 text-lg bg-gray-400 p-3 rounded-lg w-fit">
                        Name: {{ $contact->name }}<br>
                        Contact: {{ $contact->contact }}
                    <div class="flex gap-2">
                        <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 mt-2">
                            <a href="{{ route('contacts.show', $contact->id) }}">Details</a>
                        </button>
                        <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 mt-2">
                            <a href="{{ route('contacts.edit', $contact->id) }}">Edit</a>
                        </button>
                        <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 mt-2">Delete</button>
                        </form>
                    </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
