<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot edit any post', function () {
    $post = Post::factory()->create();

    $response = $this->get(route('posts.edit', $post));
    $response->assertRedirect(route('login'));
});

test('user cannot edit other user\'s post', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($otherUser)->get(route('posts.edit', $post));
    $response->assertStatus(403);
});

test('owner can edit their own post', function () {
    $owner = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($owner)->get(route('posts.edit', $post));
    $response->assertStatus(200);
});

test('user cannot update other user\'s post', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($otherUser)->put(route('posts.update', $post), [
        'title' => 'Updated Title',
        'content' => 'Updated content text here',
    ]);
    $response->assertStatus(403);
});

test('owner can update their own post', function () {
    $owner = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($owner)->put(route('posts.update', $post), [
        'title' => 'New Title Here',
        'content' => 'New content content here',
        'category_id' => $post->category_id,
        'status' => 'published',
    ]);
    $response->assertRedirect(route('posts.show', $post));
    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'New Title Here',
    ]);
});

test('user cannot delete other user\'s post', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($otherUser)->delete(route('posts.destroy', $post));
    $response->assertStatus(403);
});

test('owner can delete their own post', function () {
    $owner = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($owner)->delete(route('posts.destroy', $post));
    $response->assertRedirect(route('posts.index'));
    $this->assertSoftDeleted('posts', ['id' => $post->id]);
});
