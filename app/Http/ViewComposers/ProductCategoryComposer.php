<?php  
namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface  as ProductCategoryRepository;
use App\Repositories\Interfaces\LanguageRepositoryInterface  as LanguageRepository;

class ProductCategoryComposer
{
    public function __construct(
        ProductCategoryRepository $productCategoryRepository,
        LanguageRepository $languageRepository,
    ){
        $this->productCategoryRepository = $productCategoryRepository;
        $this->languageRepository = $languageRepository;
    }

    public function compose(View $view)
    {
        $locale = config('app.locale');
        $languageId = $this->languageRepository->findByCondition(
            [
                ['canonical', '=', $locale]
            ],
        )->id;
        
        $productCategory = $this->productCategoryRepository->findByCondition(
            [
                ['publish', '=', '1'],
                ['parent_id', '=', '0']
            ],
            TRUE,
            [
                'M_languages' => function($query) use ($languageId) {
                    $query->where('language_id', $languageId);
                },
            ],
        );
        //dd($productCategory);

        $view->with('v_productCategory', $productCategory);
    }

}