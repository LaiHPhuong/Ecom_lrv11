<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Menu;

use App\Services\Interfaces\MenuGroupServiceInterface as MenuGroupService;
use App\Repositories\Interfaces\MenuGroupRepositoryInterface as MenuGroupRepository;

use App\Services\Interfaces\MenuServiceInterface as MenuService;
use App\Repositories\Interfaces\MenuRepositoryInterface as MenuRepository;

use App\Http\Requests\Menu\StoreMenuRequest;
use App\Http\Requests\Menu\StoreMenuChildrenRequest;
use App\Http\Requests\Menu\UpdateMenuRequest;

class MenuController extends Controller
{
    protected $menuGroupService;
    protected $menuGroupRepository;
    
    protected $menuService;
    protected $menuRepository;
    
    public function __construct(
        MenuGroupService $menuGroupService,
        MenuGroupRepository $menuGroupRepository,

        MenuService $menuService,
        MenuRepository $menuRepository, 
    )
    {
        $this->menuGroupService = $menuGroupService;
        $this->menuGroupRepository = $menuGroupRepository;
        
        $this->menuService = $menuService;
        $this->menuRepository = $menuRepository;
    }
    
    public function index(Request $request)
    {   
        //$this->authorize('modules','menu.index');

        $menuGroup = $this->menuGroupRepository->all();

        //dd($menuGroup);
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            // <!-- Nestable List -->
            'build/libs/nestable/jquery.nestable.js',

            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
            'backend/lhp-menu.js',
        ]);

        $config['seo'] = config('define.backend_messages')['menu']['index'];
        $template = 'backend.menu.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'menuGroup'
        ));
    }

    public function destroy($id)
    {   
        //$this->authorize('modules','menu.del');

        if ($this->menuService->destroy($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('menu.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('menu.index');
        }
    }

    private function config_CSS_JS()
    {
        return [
            'css' => [
                'build/libs/switchery/switchery.css',
            ],
            'js' => [
                'build/libs/switchery/switchery.js',
            ],
            
        ];
    }
}