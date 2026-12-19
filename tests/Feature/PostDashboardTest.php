<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

test('authenticated user can store a post with author_id', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['color' => 'bg-blue-100']);

    $response = $this->actingAs($user)->post(route('dashboard.posts.store'), [
        'title' => 'Coba Tes Toast',
        'category_id' => $category->id,
        'body' => 'Mencoba test toast kita yang cukup panjang.',
    ]);

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('success', 'Your post has been saved!.');

    $this->assertDatabaseHas('posts', [
        'title' => 'Coba Tes Toast',
        'slug' => 'coba-tes-toast',
        'category_id' => $category->id,
        'author_id' => $user->id,
    ]);
});

test('authenticated user can delete their own post', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['color' => 'bg-blue-100']);
    $post = Post::factory()->create([
        'author_id' => $user->id,
        'category_id' => $category->id,
    ]);

    $response = $this->actingAs($user)->delete(route('dashboard.posts.destroy', $post->slug));

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('success', 'Your post has been deleted!.');

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});

test('user cannot delete another users post', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->create(['color' => 'bg-blue-100']);
    $post = Post::factory()->create([
        'author_id' => $owner->id,
        'category_id' => $category->id,
    ]);

    $response = $this->actingAs($otherUser)->delete(route('dashboard.posts.destroy', $post->slug));

    $response->assertForbidden();

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
    ]);
});

test('authenticated user can view edit page for their own post', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['color' => 'bg-blue-100']);
    $post = Post::factory()->create([
        'author_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Judul Awal Post',
    ]);

    $response = $this->actingAs($user)->get(route('dashboard.posts.edit', $post->slug));

    $response->assertOk();
    $response->assertSee('Judul Awal Post');
});

test('user cannot view edit page for another users post', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->create(['color' => 'bg-blue-100']);
    $post = Post::factory()->create([
        'author_id' => $owner->id,
        'category_id' => $category->id,
    ]);

    $response = $this->actingAs($otherUser)->get(route('dashboard.posts.edit', $post->slug));

    $response->assertForbidden();
});

test('authenticated user can update their own post', function () {
    $user = User::factory()->create();
    $oldCategory = Category::factory()->create(['color' => 'bg-blue-100']);
    $newCategory = Category::factory()->create(['color' => 'bg-green-100']);
    $post = Post::factory()->create([
        'author_id' => $user->id,
        'category_id' => $oldCategory->id,
        'title' => 'Judul Lama Post',
    ]);

    $response = $this->actingAs($user)->patch(route('dashboard.posts.update', $post->slug), [
        'title' => 'Judul Baru Post',
        'category_id' => $newCategory->id,
        'body' => 'Isi konten baru yang sudah diperbarui.',
    ]);

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('success', 'Your post has been updated!.');

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Judul Baru Post',
        'slug' => 'judul-baru-post',
        'category_id' => $newCategory->id,
        'body' => 'Isi konten baru yang sudah diperbarui.',
        'author_id' => $user->id,
    ]);
});

test('user cannot update another users post', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->create(['color' => 'bg-blue-100']);
    $post = Post::factory()->create([
        'author_id' => $owner->id,
        'category_id' => $category->id,
        'title' => 'Judul Asli',
    ]);

    $response = $this->actingAs($otherUser)->patch(route('dashboard.posts.update', $post->slug), [
        'title' => 'Judul Bajakan',
        'category_id' => $category->id,
        'body' => 'Konten bajakan yang tidak boleh tersimpan.',
    ]);

    $response->assertForbidden();

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Judul Asli',
    ]);
});

test('authenticated user can view post detail page', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['color' => 'bg-blue-100']);
    $post = Post::factory()->create([
        'author_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Detail Post Saya',
    ]);

    $response = $this->actingAs($user)->get(route('dashboard.posts.show', $post->slug));

    $response->assertOk();
    $response->assertSee('Detail Post Saya');
    $response->assertSee(route('dashboard.posts.edit', $post->slug));
    $response->assertSee(route('dashboard.posts.destroy', $post->slug));
});
