<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class ReleaseController extends Controller
{
    public function index()
    {
        $error = null;
        $releases = [];

        try {
            $releases = Cache::remember('github.releases.fpk-mentoring', now()->addMinutes(5), function () {
                $response = Http::acceptJson()
                    ->withHeaders([
                        'X-GitHub-Api-Version' => '2022-11-28',
                        'User-Agent' => 'fpk-mentoring',
                    ])
                    ->timeout(8)
                    ->get(config('services.github.releases_url'), ['per_page' => 10])
                    ->throw();

                $data = $response->json();
                if (! is_array($data)) {
                    throw new UnexpectedValueException('GitHub returned an invalid releases response.');
                }

                return collect($data)
                    ->filter(fn ($release) => is_array($release) && isset($release['tag_name'], $release['html_url']))
                    ->map(fn (array $release) => [
                        'name' => ($release['name'] ?? null) ?: $release['tag_name'],
                        'tag_name' => $release['tag_name'],
                        'html_url' => $release['html_url'],
                        'published_at' => $release['published_at'] ?? null,
                        'body' => $release['body'] ?? '',
                        'prerelease' => (bool) ($release['prerelease'] ?? false),
                        'assets' => collect($release['assets'] ?? [])
                            ->filter(fn ($asset) => is_array($asset) && isset($asset['name'], $asset['browser_download_url']))
                            ->map(fn (array $asset) => [
                                'name' => $asset['name'],
                                'url' => $asset['browser_download_url'],
                            ])
                            ->values()
                            ->all(),
                    ])
                    ->values()
                    ->all();
            });
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            report($exception);
            $error = 'Rilis belum dapat dimuat. Silakan coba beberapa saat lagi atau buka halaman Releases di GitHub.';
        }

        return view('releases.index', compact('releases', 'error'));
    }
}
