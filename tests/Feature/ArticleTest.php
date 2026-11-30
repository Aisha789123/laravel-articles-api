<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_articles(): void
    {
        Article::create(['title' => 'First', 'body' => 'Body one']);
        Article::create(['title' => 'Second', 'body' => 'Body two']);

        $this->getJson('/api/articles')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_show_one_article(): void
    {
        $article = Article::create(['title' => 'Hello', 'body' => 'World']);

        $this->getJson("/api/articles/{$article->id}")
            ->assertStatus(200)
            ->assertJson(['id' => $article->id, 'title' => 'Hello', 'body' => 'World']);
    }

    public function test_can_create_article(): void
    {
        $this->postJson('/api/articles', ['title' => 'New title', 'body' => 'New body'])
            ->assertStatus(201)
            ->assertJson(['title' => 'New title', 'body' => 'New body']);

        $this->assertDatabaseHas('articles', ['title' => 'New title']);
    }

    public function test_can_update_article(): void
    {
        $article = Article::create(['title' => 'Old', 'body' => 'Old body']);

        $this->putJson("/api/articles/{$article->id}", ['title' => 'Updated', 'body' => 'Updated body'])
            ->assertStatus(200)
            ->assertJson(['title' => 'Updated', 'body' => 'Updated body']);

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Updated']);
    }

    public function test_can_delete_article(): void
    {
        $article = Article::create(['title' => 'Delete me', 'body' => 'Bye']);

        $this->deleteJson("/api/articles/{$article->id}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_create_requires_title_and_body(): void
    {
        $this->postJson('/api/articles', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'body']);
    }

    public function test_update_requires_title_and_body(): void
    {
        $article = Article::create(['title' => 'Old', 'body' => 'Old body']);

        $this->putJson("/api/articles/{$article->id}", ['title' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'body']);
    }

    public function test_missing_article_returns_404(): void
    {
        $this->getJson('/api/articles/9999')->assertStatus(404);
        $this->putJson('/api/articles/9999', ['title' => 'X', 'body' => 'Y'])->assertStatus(404);
        $this->deleteJson('/api/articles/9999')->assertStatus(404);
    }
}
