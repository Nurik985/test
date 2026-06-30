<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Short Links</h2>
            <a href="{{ route('short-links.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Create New Link</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow-sm sm:rounded-lg">
                <div class="bg-white p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-6 rounded-lg bg-green-50 p-4 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($links->isEmpty())
                        <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-gray-600">
                            You have not created any short links yet.
                        </div>
                    @else
                        <div class="overflow-hidden rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold text-gray-900">Title</th>
                                        <th class="px-4 py-3 font-semibold text-gray-900">Original URL</th>
                                        <th class="px-4 py-3 font-semibold text-gray-900">Short URL</th>
                                        <th class="px-4 py-3 font-semibold text-gray-900">Clicks</th>
                                        <th class="px-4 py-3 font-semibold text-gray-900">Created</th>
                                        <th class="px-4 py-3 font-semibold text-gray-900">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($links as $link)
                                        <tr>
                                            <td class="px-4 py-3 text-gray-700">{{ $link->title ?? 'Untitled' }}</td>
                                            <td class="px-4 py-3 text-gray-700 truncate max-w-[240px]">{{ $link->original_url }}</td>
                                            <td class="px-4 py-3 text-indigo-600">
                                                <a href="{{ route('short-links.redirect', $link->slug) }}" target="_blank" rel="noreferrer" class="underline">{{ route('short-links.redirect', $link->slug) }}</a>
                                            </td>
                                            <td class="px-4 py-3 text-gray-700">{{ $link->clicks_count }}</td>
                                            <td class="px-4 py-3 text-gray-700">{{ $link->created_at->format('Y-m-d') }}</td>
                                            <td class="px-4 py-3 text-gray-700 space-x-2">
                                                <a href="{{ route('short-links.show', $link) }}" class="text-indigo-600 hover:text-indigo-900">Details</a>
                                                <form action="{{ route('short-links.destroy', $link) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this short link?')">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $links->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
