<x-layout>
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow w-96">
            <h1 class="text-2xl font-bold mb-5">Edit Contact</h1>

            <form action="{{ route('contacts.update', $contact->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-900">Name</label>
                    <textarea id="name" name="name" rows="1" class="border rounded w-full p-2">{{ $contact->name }}</textarea>
                    <x-errors name="name" />
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-900">Email</label>
                    <textarea id="email" name="email" rows="1" class="border rounded w-full p-2">{{ $contact->email }}</textarea>
                    <x-errors name="email" />
                </div>

                <div class="mb-4">
                    <label for="contact" class="block text-sm font-medium text-gray-900">Contact</label>
                    <textarea id="contact" name="contact" rows="1" class="border rounded w-full p-2">{{ $contact->contact }}</textarea>
                    <x-errors name="contact" />
                </div>

                <div class="flex justify-between mt-4">
                    <button type="submit" form="delete-form"
                            class="rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white hover:bg-red-400">
                        Delete
                    </button>

                    <div class="flex gap-2">
                        <a href="/" class="rounded-md bg-gray-500 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-400">
                            Return
                        </a>
                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                            Save
                        </button>
                    </div>
                </div>
            </form>
            <form id="delete-form" action="{{ route('contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="mt-2 flex justify-end">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</x-layout>
