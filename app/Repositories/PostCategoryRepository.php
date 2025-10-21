<?php

namespace App\Repositories;

use App\Models\PostCategory;
use App\Repositories\Interfaces\PostCategoryRepositoryInterface;
use App\Repositories\BaseRepository;

class PostCategoryRepository extends BaseRepository implements PostCategoryRepositoryInterface
{
    protected $model;

    public function __construct(
        PostCategory $model
    ) {
        $this->model = $model;
    }

    public function getPostCategoryByCanonical(string $canonical = '', int $language_id = 0, int $defaultLanguageId = 0)
    {
        return $this->model->select([
                'post_categorys.id',
            ])

            ->withFallbackTranslation()
            ->where('post_categorys.canonical', '=', $canonical)
            ->where('post_categorys.publish', '=', 1)
            ->first();

    }
}
