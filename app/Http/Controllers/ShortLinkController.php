<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class ShortLinkController extends Controller
{
	public function index(Request $request): Response
	{
		$links = ShortLink::where('user_id', Auth::id())
			->withCount('clicks')
			->latest()
			->paginate(15);

		return response()->view('short-links.index', compact('links'));
	}

	public function create(): Response
	{
		return response()->view('short-links.create');
	}

	public function store(Request $request): RedirectResponse
	{
		$request->validate([
			'original_url' => ['required', 'url', 'max:2048'],
			'title' => ['nullable', 'string', 'max:255'],
		]);

		$slug = $this->generateUniqueSlug();

		$link = ShortLink::create([
			'user_id' => Auth::id(),
			'original_url' => $request->input('original_url'),
			'title' => $request->input('title'),
			'slug' => $slug,
		]);

		return redirect()->route('short-links.index')
			->with('success', 'Short link created: ' . route('short-links.redirect', ['slug' => $slug]));
	}

	public function show(ShortLink $shortLink): Response
	{
		$this->authorize('view', $shortLink);

		$clicks = $shortLink->clicks()->latest()->paginate(15);

		return response()->view('short-links.show', compact('shortLink', 'clicks'));
	}

	public function destroy(ShortLink $shortLink): RedirectResponse
	{
		$this->authorize('delete', $shortLink);

		$shortLink->delete();

		return redirect()->route('short-links.index')
			->with('success', 'Short link deleted.');
	}

	public function redirect(string $slug): RedirectResponse
	{
		$shortLink = ShortLink::where('slug', $slug)->firstOrFail();

		$shortLink->clicks()->create([
			'ip_address' => request()->ip(),
			'user_agent' => request()->userAgent(),
			'referer' => request()->headers->get('referer'),
			'clicked_at' => now(),
		]);

		$shortLink->increment('clicks_count');

		return Redirect::away($shortLink->original_url);
	}

	protected function generateUniqueSlug(): string
	{
		do {
			$slug = Str::random(6);
		} while (ShortLink::where('slug', $slug)->exists());

		return $slug;
	}
}
