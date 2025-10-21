<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Contact;
use App\Services\Interfaces\ContactServiceInterface as ContactService;
use App\Repositories\Interfaces\ContactRepositoryInterface as ContactRepository;

use App\Http\Requests\Contact\StoreContactRequest;
use App\Http\Requests\Contact\UpdateContactRequest;

use App\Models\Language;
class ContactController extends Controller
{
    protected $contactService;
    protected $contactRepository;

    protected $language;

    public function __construct(
        ContactService $contactService,
        ContactRepository $contactRepository
    )
    {
        $this->contactService = $contactService;
        $this->contactRepository = $contactRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function index(Request $request)
    {   
        //$this->authorize('modules','contact.index');

        $data = $this->contactService->paginate($request);
        //$users = User::paginate(10);
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            
        ]);

        $config['seo'] = config('define.backend_messages')['contact']['index'];
        $template = 'backend.contact.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        //$this->authorize('modules','contact.create');
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] =  config('define.backend_messages')['contact']['edit'];
        $template = 'backend.contact.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    public function store(StoreContactRequest $request)
    {
        //$this->authorize('modules','contact.create');
        
        if ($this->contactService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('contact.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('contact.create');
        }

        
    }

    public function edit($id)
    {
        //$this->authorize('modules','contact.edit');

        $data = $this->contactRepository->findById($id);

        //dd($data);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] =  config('define.backend_messages')['contact']['edit'];
        $template = 'backend.contact.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function update($id, UpdateContactRequest $request)
    {
        //$this->authorize('modules','contact.edit');
        
        if ($this->contactService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('contact.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('contact.edit', $id);
        }
    }

    public function destroy($id)
    {
        //$this->authorize('modules','contact.del');
        
        if ($this->contactService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('contact.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('contact.index');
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