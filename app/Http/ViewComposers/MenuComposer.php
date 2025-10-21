<?php  
namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Repositories\Interfaces\MenuGroupRepositoryInterface  as MenuGroupRepository;

use App\Models\Language;

class MenuComposer
{
    public function __construct(
        MenuGroupRepository $menuGroupRepository,
    ){
        $this->menuGroupRepository = $menuGroupRepository;
    }

    public function compose(View $view)
    {
        $locale = config('app.locale'); // vi en ja
        $currentLanguage = Language::where('code', $locale)->first();
        $currentLanguageId = $currentLanguage->id;

        $defaultLanguage = Language::where('code', env('APP_LOCALE'))->first();
        $defaultLanguageId = $defaultLanguage->id;
        
        $menuGroup = $this->menuGroupRepository->findByCondition(
            [
                ['publish', '=', '1']
            ],
            TRUE,
            [
                'M_menus'
            ]
        );

        $menus = [];
        if(count($menuGroup)){
            foreach($menuGroup as $key => $group){
                $menusByLang = $group->M_menus->where('language_id', $currentLanguageId);

                if ($menusByLang->isEmpty()) {
                    $menusByLang = $group->M_menus->where('language_id', $defaultLanguageId);
                }

                $data = recursive_menu($menusByLang);

                //$menus[$val->keyword] = recursive_menu($val->M_menus);
                $menus[$group->keyword] = frontend_recursive_menu($data, 0, 1);
            }
        }
        
        $view->with('v_menu', $menus);
    }

}