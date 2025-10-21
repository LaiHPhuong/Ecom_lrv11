<?php

namespace App\Repositories;

use App\Models\Post;
use App\Repositories\Interfaces\PostRepositoryInterface;
use App\Repositories\BaseRepository;

class PostRepository extends BaseRepository implements PostRepositoryInterface
{
    protected $model;

    public function __construct(
        Post $model
    ) {
        $this->model = $model;
    }
    
    public function getProductWithFallbackById(string $id = '', int $language_id = 0, int $defaultLanguageId = 0) {
        return $this->model->select([
            'posts.id',
        ])

        ->withFallbackTranslation()

        ->with(
            [
                'M_posts_category_post' => fn($q) => $q->withFallbackTranslation(),
            ]
        )
        
        ->where('posts.id', $id)
        ->where('posts.publish', '=' , 1)
        ->first();
    }

    public function getPostByCanonical(string $canonical = '', int $language_id = 0, int $defaultLanguageId = 0) {
        return $this->model->select([
            'posts.id',
        ])

        ->withFallbackTranslation()

        ->with(
            [
                'M_posts_category_post' => fn($q) => $q->withFallbackTranslation(),
            ]
        )
        
        ->where('posts.canonical', $canonical)
        ->where('posts.publish', '=' , 1)
        ->first();
    }

    // Bài viết liên quan
    public function related($data, $languageId, int $limit = 5)
    {
        $query = $this->model->select(
            'posts.id',
            'posts.canonical',
            'posts.image',
            'posts.icon',
            'posts.order',
            'posts.publish',

            'tb2.name',
            'tb2.description',
            'tb2.content',
            'tb2.created_at',
            'tb2.updated_at',
        );
        $query
        ->where('posts.id', '<>', $data->id)
        ->where('tb2.language_id' ,'=', $languageId)
        ->join('posts_translations as tb2', 'tb2.post_id', '=', 'posts.id')
        ->join('posts_category_post as tb3', 'posts.id', '=', 'tb3.post_id')
        ->with(
            [
                'M_posts_category_post' => fn($q) => $q->withFallbackTranslation(),
            ]
        )
        ->whereRaw(
            'tb3.post_category_id IN (
                SELECT id
                FROM post_categorys
                WHERE lft >= (SELECT lft FROM post_categorys as pc WHERE pc.id = ?)
                AND rgt <= (SELECT rgt FROM post_categorys as pc WHERE pc.id = ?)
            )',
            [$data->post_category_id, $data->post_category_id]
        )
        ->orderBy('tb2.updated_at', 'DESC')
        ->groupBy([
            'posts.id',
            'posts.canonical',
            'posts.image',
            'posts.icon',
            'posts.order',
            'posts.publish',

            'tb2.name',
            'tb2.description',
            'tb2.content',
            'tb2.created_at',
            'tb2.updated_at',
        ])
        ->limit($limit);

        return $query->get();
    }

    public function searchAutoCompleteByKeyword($keyword)
    {
        return $this->model->select([
            'posts.id',
            'posts.name',
            'posts.description',
            'posts.canonical',
            'posts.image',
            'posts.updated_at',
        ])
        ->where('posts.name', 'LIKE' , '%' . $keyword . '%')
        ->where('posts.publish', '=' , 1)
        ->limit(10)
        ->get();
    }
}