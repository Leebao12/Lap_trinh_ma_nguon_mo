<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_when_accessing_create_article(): void
    {
        $response = $this->get('/articles/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_create_article(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/articles/create');

        $response->assertStatus(200);
    }

    public function test_user_cannot_delete_article_belonging_to_another_author(): void
    {
        $author = User::factory()->create();

        $stranger = User::factory()->create();

        $article = Article::create([
            'title' => 'Bài viết kiểm thử tự động',
            'body' => 'Nội dung bài viết mẫu tối thiểu 10 ký tự',
            'user_id' => $author->id,
        ]);

        $response = $this->actingAs($stranger)
            ->delete("/articles/{$article->id}");

        $response->assertStatus(403);
    }
}