<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_crud_and_title_search(): void
    {
        $payload = [
            'title' => 'Frieren: Beyond Journey\'s End',
            'type' => 'anime',
            'genre' => 'Fantasy',
            'year' => 2023,
            'rating' => 9.3,
            'episodes' => 28,
            'studio' => 'Madhouse',
        ];

        $this->postJson('/api/media', $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', $payload['title'])
            ->assertJsonPath('data.details.studio', 'Madhouse');

        $this->postJson('/api/media', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $media = Media::query()->firstOrFail();

        $this->getJson('/api/media?title=Frieren')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/media/{$media->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $media->id);

        $this->patchJson("/api/media/{$media->id}", [
            'title' => $payload['title'],
            'rating' => 9.5,
        ])
            ->assertOk()
            ->assertJsonPath('data.rating', 9.5);

        $this->deleteJson("/api/media/{$media->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_validation_and_user_collection_attach_duplicate_and_detach(): void
    {
        $this->postJson('/api/media', [
            'type' => 'anime',
            'genre' => 'Fantasy',
            'year' => 2023,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->postJson('/api/users', [
            'name' => 'Dru',
            'email' => 'dru@example.test',
            'password' => 'password123',
        ])->assertCreated()
            ->assertJsonMissingPath('data.password');

        $user = User::query()->firstOrFail();
        $media = Media::create([
            'title' => 'Vagabond',
            'type' => 'manga',
            'genre' => 'Action',
            'year' => 1998,
            'rating' => 9.2,
            'chapters' => 327,
            'author' => 'Takehiko Inoue',
        ]);

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $media->id])
            ->assertCreated()
            ->assertJsonPath('data.media.0.id', $media->id);

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $media->id])
            ->assertStatus(409);

        $this->getJson("/api/users/{$user->id}/collection")
            ->assertOk()
            ->assertJsonPath('data.media.0.title', 'Vagabond');

        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")
            ->assertOk()
            ->assertJsonPath('data.media', []);

        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")
            ->assertNotFound();
    }
}
