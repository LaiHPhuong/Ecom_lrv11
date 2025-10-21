<?php

namespace App\Repositories;

use App\Models\Slide;
use App\Repositories\Interfaces\SlideRepositoryInterface;
use App\Repositories\BaseRepository;

class SlideRepository extends BaseRepository implements SlideRepositoryInterface
{
    protected $model;

    public function __construct(
        Slide $model
    ) {
        $this->model = $model;
    }

    public function getSlideByKeyword($keyword = '', int $language_id = 0, int $defaultLanguageId = 0){
        return $this->model->select([
            'slides.id',
        ])

        ->withFallbackTranslation()
        //->where('slides.keyword', '=' , $keyword)
        ->where('slides.publish', '=' , 1)
        ->get();
    }
    
}