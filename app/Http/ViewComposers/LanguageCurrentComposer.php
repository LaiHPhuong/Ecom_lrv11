<?php  
namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Repositories\Interfaces\LanguageRepositoryInterface  as LanguageRepository;

class LanguageCurrentComposer
{
    public function __construct(
        LanguageRepository $languageRepository,
    ){
        $this->languageRepository = $languageRepository;
    }

    public function compose(View $view)
    {
        $locale = config('app.locale');
        
        $currentLanguage = $this->languageRepository->findByCondition(
            [
                ['code', '=', $locale]
            ],
        );
        $view->with('current_language', $currentLanguage);
    }

}