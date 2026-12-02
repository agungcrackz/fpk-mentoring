<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReleasesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:'.base64_encode(str_repeat('a', 32))]);
    }

    public function test_authenticated_users_can_view_github_releases(): void
    {
        Http::fake([
            'api.github.com/repos/agungcrackz/fpk-mentoring/releases*' => Http::response([
                [
                    'name' => 'Versi 1.0',
                    'tag_name' => 'v1.0.0',
                    'html_url' => 'https://github.com/agungcrackz/fpk-mentoring/releases/tag/v1.0.0',
                    'published_at' => '2026-12-01T10:00:00Z',
                    'body' => 'Pembaruan fitur mentoring',
                    'prerelease' => false,
                    'assets' => [],
                ],
            ]),
        ]);

        $user = User::create([
            'npm' => '20260001',
            'name' => 'Test User',
            'email' => 'releases-test@example.test',
            'password' => 'password',
        ]);

        $this->withoutVite()
            ->actingAs($user)
            ->get(route('releases.index'))
            ->assertOk()
            ->assertSee('Releases')
            ->assertSee('Versi 1.0')
            ->assertSee('v1.0.0')
            ->assertSee('Pembaruan fitur mentoring');
    }

    public function test_github_errors_are_shown_instead_of_an_empty_release_list(): void
    {
        Http::fake([
            'api.github.com/repos/agungcrackz/fpk-mentoring/releases*' => Http::response([], 503),
        ]);

        $user = User::create([
            'npm' => '20260002',
            'name' => 'Test User',
            'email' => 'releases-error-test@example.test',
            'password' => 'password',
        ]);

        $this->withoutVite()
            ->actingAs($user)
            ->get(route('releases.index'))
            ->assertOk()
            ->assertSee('Rilis belum dapat dimuat.');
    }
}
