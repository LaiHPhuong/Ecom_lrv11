<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Models\User;
use App\Services\Interfaces\UserServiceInterface as UserService;
use App\Repositories\Interfaces\UserRepositoryInterface as UserRepository;

use App\Repositories\Interfaces\ProvinceRepositoryInterface as ProvinceRepository;
use App\Repositories\Interfaces\RoleRepositoryInterface as RoleRepository;
use App\Repositories\Interfaces\PermissionRepositoryInterface as PermissionRepository;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;

class UserController extends Controller
{
    protected $userService;
    protected $userRepository;
    protected $provinceRepository;
    protected $roleRepository;
    protected $permissionRepository;

    public function __construct(
        UserService $userService,
        UserRepository $userRepository,

        ProvinceRepository $provinceRepository,
        RoleRepository $roleRepository,
        PermissionRepository $permissionRepository,
    ) {
        $this->userService = $userService;
        $this->userRepository = $userRepository;

        $this->provinceRepository = $provinceRepository;
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;
    }

    public function index(Request $request)
    {
        $this->authorize('modules','user.index');

        $users = $this->userService->paginate($request);

        $config =  $this->config_CSS_JS();
        $config['seo'] =  config('define.backend_messages')['user']['index'];
        $template = 'backend.user.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'users',
        ));
    }

    public function create()
    {
        $this->authorize('modules','user.create');

        $roles = $this->roleRepository->allPublish(); // gọi danh sách vai trò => có ẩn / hiện
        $permissions = $this->permissionRepository->all(); // gọi danh sách quyền
        $province = $this->provinceRepository->all(); // gọi danh sách thành phố
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/lhp-location.js',

            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] =  config('define.backend_messages')['user']['create'];
        $template = 'backend.user.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'province',
            'roles',
            'permissions',
        ));
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('modules','user.create');

        if ($this->userService->create($request)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('user.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('user.create');
        }
    }

    public function edit($id)
    {   
        $this->authorize('modules','user.edit');

        $data = $this->userRepository->findById($id); // lấy user theo id truyền vào như lấy địa điểm
        //dd($data);

        $roles = $this->roleRepository->allPublish(); // gọi danh sách vai trò => có ẩn / hiện
        $permissions = $this->permissionRepository->all(); // gọi danh sách quyền
        $province = $this->provinceRepository->all(); // gọi danh sách thành phố
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/lhp-location.js',

            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] =  config('define.backend_messages')['user']['edit'];
        $template = 'backend.user.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'province',
            'roles',
            'permissions',
            'data',
        ));
    }

    public function update($id, UpdateUserRequest $request)
    {
        $this->authorize('modules','user.edit');

        if ($this->userService->update($id, $request)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('user.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('user.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','user.del');

        if ($this->userService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('user.index');
        } else {
            toastr()->error('Xóa không thành công.');
            return redirect()->route('user.index');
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