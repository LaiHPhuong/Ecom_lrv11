<?php  
namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Repositories\Interfaces\LanguageRepositoryInterface  as LanguageRepository;

class LanguageComposer
{


    public function __construct(
        LanguageRepository $languageRepository,
    ){
        $this->languageRepository = $languageRepository;
    }

    public function compose(View $view)
    {
        $languages = $this->languageRepository->findByCondition(
            [
                ['publish', '=', '1']
            ],
            TRUE,
            [],
            ['id', 'ASC'],
        );
        $view->with('list_languages', $languages);
    }

}