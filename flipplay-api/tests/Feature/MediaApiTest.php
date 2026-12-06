<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_can_be_created_listed_updated_and_deleted(): void
    {
        $payload = [
            'title' => 'Attack on Titan',
            'type' => 'anime',
            'genre' => 'Action, Drama',
            'description' => 'A demo description.',
            'release_year' => '2013',
        ];

        $this->postJson('/api/media', $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', 'Attack on Titan');

        $this->getJson('/api/media?search=Attack')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Attack on Titan');

        $this->getJson('/api/media/1')
            ->assertOk()
            ->assertJsonPath('data.title', 'Attack on Titan');

        $this->patchJson('/api/media/1', ['genre' => 'Action, Fantasy'])
            ->assertOk()
            ->assertJsonPath('data.genre', 'Action, Fantasy');

        $this->deleteJson('/api/media/1')
            ->assertOk();

        $this->assertDatabaseMissing('media', ['id' => 1]);
    }

    public function test_media_creation_rejects_invalid_and_duplicate_titles(): void
    {
        $this->postJson('/api/media', [
            'title' => '',
            'type' => 'anime',
            'genre' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'genre']);

        Media::create([
            'title' => 'Existing title',
            'type' => 'manga',
            'genre' => 'Drama',
        ]);

        $this->postJson('/api/media', [
            'title' => 'Existing title',
            'type' => 'manga',
            'genre' => 'Drama',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_user_can_manage_a_media_collection_without_duplicates(): void
    {
        $user = User::factory()->create();
        $media = Media::create([
            'title' => 'Collection item',
            'type' => 'light_novel',
            'genre' => 'Fantasy',
        ]);

        $this->postJson("/api/users/{$user->id}/collection", [
            'media_id' => $media->id,
        ])->assertCreated()
            ->assertJsonPath('data.media_collection.0.id', $media->id);

        $this->getJson("/api/media/{$media->id}")
            ->assertOk()
            ->assertJsonPath('data.users.0.id', $user->id);

        $this->postJson("/api/users/{$user->id}/collection", [
            'media_id' => $media->id,
        ])->assertStatus(409);

        $this->getJson("/api/users/{$user->id}/collection")
            ->assertOk()
            ->assertJsonPath('data.media_collection.0.title', 'Collection item');

        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")
            ->assertOk();

        $this->assertDatabaseMissing('media_user', [
            'user_id' => $user->id,
            'media_id' => $media->id,
        ]);
        $this->assertDatabaseHas('media', ['id' => $media->id]);
    }

    public function test_demo_users_can_be_seeded_repeatedly(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('users', ['email' => 'admin@flipplay.com']);
        $this->assertDatabaseHas('users', ['email' => 'user@flipplay.com']);
    }
}
