<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Permission;
use App\Services\Interfaces\PermissionServiceInterface as PermissionService;
use App\Repositories\Interfaces\PermissionRepositoryInterface as PermissionRepository;

use App\Http\Requests\Permission\StorePermissionRequest;
use App\Http\Requests\Permission\UpdatePermissionRequest;

class PermissionController extends Controller
{
    protected $permissionService;
    protected $permissionRepository;

    public function __construct(
        PermissionService $permissionService,
        PermissionRepository $permissionRepository
    )
    {
        $this->permissionService = $permissionService;
        $this->permissionRepository = $permissionRepository;
    }

    public function index(Request $request)
    {
        $this->authorize('modules','permission.index');

        $data = $this->permissionService->paginate($request);
        //$users = User::paginate(10);
        $config =  $this->config_CSS_JS();
        $config['seo'] =  config('define.backend_messages')['permission']['edit'];
        $template = 'backend.permission.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        $this->authorize('modules','permission.create');

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] = config('define.backend_messages')['permission']['edit'];
        $template = 'backend.permission.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    public function store(StorePermissionRequest $request)
    {
        $this->authorize('modules','permission.create');

        if ($this->permissionService->create($request)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('permission.create')->with('success', 'Thêm mới thành công.');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('permission.create')->with('error', 'Thêm mới không thành công.');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','permission.edit');

        $data = $this->permissionRepository->findById($id);
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        
        $config['seo'] =  config('define.backend_messages')['permission']['edit'];
        $template = 'backend.permission.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function update($id, UpdatePermissionRequest $request)
    {
        $this->authorize('modules','permission.edit');

        if ($this->permissionService->update($id, $request)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('permission.edit', $id);
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('permission.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','permission.del');

        if ($this->permissionService->delete($id)) {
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