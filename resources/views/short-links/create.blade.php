<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Short Link</h2>
            <a href="{{ route('short-links.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Back to links</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="p-6">
                    <form action="{{ route('short-links.store') }}" method="POST">
                        @csrf

                        <div class="mb-5">
                            <x-input-label for="original_url" value="Original URL" />
                            <x-text-input id="original_url" name="original_url" type="url" value="{{ old('original_url') }}" class="mt-1 block w-full" required autofocus />
                            <x-input-error :messages="$errors->get('original_url')" class="mt-2" />
                        </div>

                        <div class="mb-5">
                            <x-input-label for="title" value="Title (optional)" />
                            <x-text-input id="title" name="title" type="text" value="{{ old('title') }}" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>Create short link</x-primary-button>
                            <a href="{{ route('short-links.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
