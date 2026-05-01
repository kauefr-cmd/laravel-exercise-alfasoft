<x-layout>
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow w-96">
            <h1 class="text-2xl font-bold mb-5">Contact Details</h1>

            <div class="mb-4">
                <p><strong>Name:</strong> {{ $contact->name }}</p>
                <p><strong>Email:</strong> {{ $contact->email }}</p>
                <p><strong>Contact:</strong> {{ $contact->contact }}</p>
            </div>

            <div class="flex justify-between">
                <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-400">
                        Delete
                    </button>
                </form>
                <div class="flex gap-2">
                    <a href="{{ route('contacts.edit', $contact->id) }}" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                        Edit
                    </a>
                    <a href="/" class="rounded-md bg-gray-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-400">
                        Return
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endauth
</x-layout>
