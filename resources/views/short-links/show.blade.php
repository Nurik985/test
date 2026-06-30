<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Short Link Details</h2>
            <a href="{{ route('short-links.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Back to links</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="p-6 space-y-6">
                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-gray-500">Title</p>
                        <p class="text-lg font-medium text-gray-900">{{ $shortLink->title ?? 'Untitled' }}</p>
                    </div>

                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-gray-500">Original URL</p>
                        <p class="text-blue-600 break-all">{{ $shortLink->original_url }}</p>
                    </div>

                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-gray-500">Short URL</p>
                        <a href="{{ route('short-links.redirect', $shortLink->slug) }}" target="_blank" rel="noreferrer" class="text-indigo-600 underline">{{ route('short-links.redirect', $shortLink->slug) }}</a>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="text-sm text-gray-500">Clicks</p>
                            <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $shortLink->clicks_count }}</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="text-sm text-gray-500">Created</p>
                            <p class="mt-2 text-lg font-medium text-gray-900">{{ $shortLink->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Recent Clicks</h3>
                        @if ($clicks->isEmpty())
                            <p class="mt-3 text-sm text-gray-600">No clicks recorded yet.</p>
                        @else
                            <div class="mt-4 overflow-hidden rounded-lg border border-gray-200">
                                <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 font-semibold text-gray-900">Clicked At</th>
                                            <th class="px-4 py-3 font-semibold text-gray-900">IP Address</th>
                                            <th class="px-4 py-3 font-semibold text-gray-900">User Agent</th>
                                            <th class="px-4 py-3 font-semibold text-gray-900">Referrer</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 bg-white">
                                        @foreach ($clicks as $click)
                                            <tr>
                                                <td class="px-4 py-3 text-gray-700">{{ $click->clicked_at->format('Y-m-d H:i') }}</td>
                                                <td class="px-4 py-3 text-gray-700">{{ $click->ip_address ?? 'Unknown' }}</td>
                                                <td class="px-4 py-3 text-gray-700 break-words max-w-xs">{{ Str::limit($click->user_agent, 60) }}</td>
                                                <td class="px-4 py-3 text-gray-700 break-words max-w-xs">{{ $click->referer ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $clicks->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
