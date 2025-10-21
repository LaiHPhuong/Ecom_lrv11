<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Role;
use App\Services\Interfaces\RoleServiceInterface as RoleService;
use App\Repositories\Interfaces\RoleRepositoryInterface as RoleRepository;

use App\Repositories\Interfaces\PermissionRepositoryInterface as PermissionRepository;

use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;

class RoleController extends Controller
{
    protected $roleService;
    protected $roleRepository;
    protected $permissionRepository;

    public function __construct(
        RoleService $roleService,
        RoleRepository $roleRepository,
        PermissionRepository $permissionRepository
    )
    {
        $this->roleService = $roleService;
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;
    }
    
    public function index(Request $request)
    {
        $this->authorize('modules','role.index');

        $data = $this->roleService->paginate($request);

        $config = $this->config_CSS_JS();
        $config['seo'] =  config('define.backend_messages')['role']['index'];
        $template = 'backend.role.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        $this->authorize('modules','role.create');

        $permissions = $this->permissionRepository->all();

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] = config('define.backend_messages')['role']['create'];
        $template = 'backend.role.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'permissions',
        ));
    }

    public function store(StoreRoleRequest $request)
    {
        $this->authorize('modules','role.create');

        if ($this->roleService->create($request)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('role.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('role.create')->with('error', 'Thêm mới không thành công.');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','role.edit');

        $data = $this->roleRepository->findById($id,['*'], ['M_permissions']);
        $permissions = $this->permissionRepository->all();
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] = config('define.backend_messages')['role']['edit'];
        $template = 'backend.role.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'permissions',
        ));
    }

    public function update($id, UpdateRoleRequest $request)
    {
        $this->authorize('modules','role.edit');

        if ($this->roleService->update($id, $request)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('role.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('role.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','role.del');

        if ($this->roleService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('role.index');
        } else {
            toastr()->error('Xóa không thành công.');
            return redirect()->route('role.index');
        }
    }

    private function config_CSS_JS()
    {
        return [
            'css' => [
                'build/libs/sweetalert2/sweetalert2.min.css',
                'build/libs/switchery/switchery.css',
            ],
            'js' => [
                'build/libs/sweetalert2/sweetalert2.min.js',
                'build/libs/switchery/switchery.js',
            ],
        ];
    }
}