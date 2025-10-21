<?php

namespace App\Http\Controllers\Ajax\BE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\Interfaces\MenuGroupServiceInterface as MenuGroupService;
use App\Repositories\Interfaces\MenuGroupRepositoryInterface as MenuGroupRepository;

use App\Services\Interfaces\MenuServiceInterface as MenuService;

use App\Repositories\Interfaces\MenuRepositoryInterface as MenuRepository;

use App\Http\Requests\MenuGroup\StoreMenuGroupRequest;
use App\Http\Requests\MenuGroup\UpdateMenuGroupRequest;

use App\Http\Requests\Menu\StoreMenuRequest;

use Illuminate\Support\Str;

class MenuController extends Controller
{
    protected $menuGroupService;
    protected $menuGroupRepository;

    protected $menuService;
    protected $menuRepository;

    public function __construct(
        MenuGroupService $menuGroupService,
        MenuGroupRepository $menuGroupRepository,

        MenuRepository $menuRepository,
        MenuService $menuService,
        
    ){
        $this->menuGroupService = $menuGroupService;
        $this->menuGroupRepository = $menuGroupRepository;

        $this->menuRepository = $menuRepository;
        $this->menuService = $menuService;
        
        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function createMenuGroup(StoreMenuGroupRequest $request)
    {
        $menuCategory = $this->menuGroupService->create($request);
        if ($menuCategory != FALSE) {
            return response()->json([
                'code' => 0,
                'message' => 'Thêm mới thành công.',
                'data' => $menuCategory,
            ]);
        } else {
            return response()->json([
                'code' => 1,
                'message' => 'Thêm mới không thành công.',
            ]);
        }
    }

    public function editMenuGroup(Request $request)
    {
        $id = $request->input('id');
        $menuGroup = $this->menuGroupRepository->findById($id);

        //dd($menuGroup);

        $htmlMenuGroup = view('backend.menu.ModalEditMenuGroup', compact('menuGroup'))->render();

        if ($menuGroup != FALSE) {
            return response()->json([
                'code' => 0,
                'message' => 'Xem thành công.',
                'data' => $htmlMenuGroup,
            ]);
        } else {
            return response()->json([
                'code' => 1,
                'message' => 'Xem không thành công.',
            ]);
        }
    }

    public function updateMenuGroup(UpdateMenuGroupRequest $request)
    {
        $menuCategory = $this->menuGroupService->update($request);
        if ($menuCategory != FALSE) {
            return response()->json([
                'code' => 0,
                'message' => 'Cập nhật thành công.',
                'data' => $menuCategory,
            ]);
        } else {
            return response()->json([
                'code' => 1,
                'message' => 'Cập nhật không thành công.',
            ]);
        }
    }

    public function delMenuGroup(Request $request)
    {
        if ($this->menuGroupService->delete($request->input('id'))) {
            return response()->json([
                'code' => 0,
                'message' => 'Xóa thành công.',
            ]);
        }else{
            return response()->json([
                'code' => 1,
                'message' => 'Xóa không thành công.',
            ]);
        }
    }

    public function activeMenuGroup(Request $request)
    {
        $menu_group_id = $request->input('id');
        $menuGroup = $this->menuGroupRepository->findById($menu_group_id);

        $menus = $this->menuRepository->findMenuByGroupId($menu_group_id);
        //dd($menus->toArray());

        $htmlMenu = view('backend.menu.menu', compact(
            'menuGroup',
            'menu_group_id',
            'menus',

        ))->render();

        if ($menuGroup != FALSE) {
            return response()->json([
                'code' => 0,
                'message' => 'Thành công.',
                'data' => $htmlMenu,
            ]);
        } else {
            return response()->json([
                'code' => 1,
                'message' => 'Không thành công.',
            ]);
        }
    }

    public function openMenuModel(Request $request)
    {
        
        $languageId = $request->input('languageId');
        $menuModel = view('backend.menu.menuModel', compact('languageId'))->render();

        return response()->json([
                'data' => $menuModel,
            ]);
    }

    public function getMenuModel(Request $request)
	{   
        $languageId = $request->input('languageId');
        
		$model = $request->input('model');
        $page = $request->input('page') ?? 1;
        $keyword = $request->input('keyword') ?? null;
		$repositoryInterfaceNamespace = '\App\Repositories\\'.ucfirst($model).'Repository';
		if(class_exists($repositoryInterfaceNamespace)){
			$repositoryInstanse = app($repositoryInterfaceNamespace);
		}

		$agruments = $this->paginationAgrument($model, $keyword, $languageId);
        //dd($agruments);


		$object = $repositoryInstanse->pagination(...array_values($agruments));
		//dd($object);

        return response()->json($object);
	}

	private function paginationAgrument(string $model = '', string $keyword = null, $languageId = 0)
    {
        
		$model = Str::snake($model);
        $condition['where'] = [
            ['tb2.language_id' , '=', $languageId],
        ];

        if(!is_null($keyword)){
            $condition['keyword'] = addslashes($keyword);
        }
        
        //echo strpos($model, '_category');
        if(strpos($model, '_category') > 0){
            // trường hợp này Model truyền vào là bảng danh mục VD: post_categorys, prduct_categorys

			$select = [$model.'s.id', $model.'s.level', 'name', 'canonical'];
            // sắp xếp theo thứ tự cha con của danh mục
            $orderBy = [$model.'s.lft' , 'ASC'];
		}else{
            $select = [$model.'s.id', 'name', 'canonical'];
            $orderBy = [$model.'s.id', 'DESC'];
        }

        $join = [
			[$model.'s_translations as tb2', 'tb2.'.$model.'_id', '=', $model.'s.id'],
        ];
        // kiểm tra nếu $model truyền vào là danh mục thì KHÔNG sử dụng join tb3
		if(strpos($model, '_category') === false){
			$join[] = [''.$model.'s_category_'.$model.' as tb3', ''.$model.'s.id' , '=', 'tb3.'.$model.'_id'];
		}
        
		return [
			'select' => $select,
			'condition' => $condition,
			'perpage' => 5,
			'extend' => [
				'path' => $model.'/index',
				'groupBy' => $select,
			],
			'orderBy' => $orderBy,
			'join' => $join,
			'relations' => [],
		];
	}

    public function editItemMenu(Request $request)
	{   
        $data = [
            'languageId' => $request->input('languageId'),
            'name' => $request->input('name'),
            'canonical' => $request->input('canonical'),
            'model' => $request->input('model') ?? '',
        ];

        $editItemMenu = view('backend.menu.editItemMenu', compact(
            'data',
        ))->render();

        //dd($editItemMenu);

        return response()->json([
                'data' => $editItemMenu,
            ]);

        return response()->json($object);
	}

    public function saveMenu(StoreMenuRequest $request)
	{   
        $menu = $this->menuService->create($request);
        if ($menu != FALSE) {
            return response()->json([
                'code' => 0,
                'message' => 'Lưu thành công.',
                'data' => $menu,
            ]);
        } else {
            return response()->json([
                'code' => 1,
                'message' => 'Lưu không thành công.',
            ]);
        }
	}

}