<?php

namespace App\Services;

use App\Services\Interfaces\MenuServiceInterface;

use App\Models\Menu;

use App\Repositories\Interfaces\MenuRepositoryInterface as MenuRepository;
use App\Repositories\Interfaces\MenuGroupRepositoryInterface as MenuGroupRepository;

// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Password
use Illuminate\Support\Facades\Hash;

//sử dụng thư viện Carbon để format ngày tháng năm, fix timezone trong AppServiceProvider.php
use Illuminate\Support\Carbon;

//gọi thông tin tài khoản
use Illuminate\Support\Facades\Auth;

use App\Services\BaseService;

use App\Classes\Nestedsetbie;

/**
 * Class MenuService
 * @package App\Services
 */
class MenuService extends BaseService implements MenuServiceInterface
{
    protected $menuRepository;
    protected $menuGroupRepository;

    public function __construct(
        MenuRepository $menuRepository,
        MenuGroupRepository $menuGroupRepository,
     ){
        $this->menuRepository = $menuRepository;
        $this->menuGroupRepository = $menuGroupRepository;
    }

    // Thêm mới menu
    public function create($request)
    {
        DB::beginTransaction();
        try {
            // Xóa toàn bộ menu cũ theo group_id
            $menuGroupId = $request->input('menu_group_id');
            $this->menuRepository->deleteWhere(['menu_group_id' => $menuGroupId]);

            foreach ($request->input('menu_structure') as $languageId => $menuJson) {
                $structure = json_decode($menuJson, true);

                if (!empty($structure)) {
                    $this->saveMenuStructure($structure, 0, $languageId, $request);
                }
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Debug lỗi
            dd($e->getMessage(), $e->getTraceAsString());
            return false;
        }
    }

    private function saveMenuStructure(array $items, int $parentId, int $languageId, $request)
    {
        // Lấy translations theo ngôn ngữ
        $translations = $request->input("translations.$languageId", []);

        foreach ($items as $index => $item) {
            $itemId = $item['id'];

            // Payload cho bảng menus
            $payload = [
                'menu_group_id' => $request->input('menu_group_id'),
                'parent_id'     => $parentId,
                'order'         => $index + 1,
                'icon'          => null,
                'image'         => null,
                'user_id'       => auth()->id(),
                'publish'       => 1,

                // Thêm trực tiếp bản dịch vào bảng menus
                'name'        => $translations[$itemId]['name'] ?? '',
                'canonical'   => $translations[$itemId]['canonical'] ?? '',
                'model'       => $translations[$itemId]['model'] ?? '',
                'language_id' => $languageId,
            ];

            // Tạo record trực tiếp vào menus
            $menu = $this->menuRepository->create($payload);

            // Nếu có children → đệ quy tiếp
            if (!empty($item['children'])) {
                $this->saveMenuStructure($item['children'], $menu->id, $languageId, $request);
            }
        }
    }

}