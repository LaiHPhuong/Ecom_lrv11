<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Models\Customer;
use App\Services\Interfaces\CustomerServiceInterface as CustomerService;
use App\Repositories\Interfaces\CustomerRepositoryInterface as CustomerRepository;

use App\Repositories\Interfaces\ProvinceRepositoryInterface as ProvinceRepository;

use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;


class CustomerController extends Controller
{
    protected $customerService;
    protected $customerRepository;

    protected $provinceRepository;

    public function __construct(
        CustomerService $customerService,
        CustomerRepository $customerRepository,

        ProvinceRepository $provinceRepository,
    ) {
        $this->customerService = $customerService;
        $this->customerRepository = $customerRepository;

        $this->provinceRepository = $provinceRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function index(Request $request)
    {
        $data = $this->customerService->paginate($request);
        //dd($data);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] = config('define.backend_messages')['customer']['index'];

        $template = 'backend.customer.index';
        return view('backend.home.layout', compact(
            'template',
            'config',

            'data',
        ));
    }

    public function create()
    {
        $province = $this->provinceRepository->all(); // gọi danh sách thành phố

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',

            'backend/lhp-location.js',
        ]);

        $config['seo'] = config('define.backend_messages')['customer']['create'];
        $template = 'backend.customer.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'province',
        ));
    }

    public function store(StoreCustomerRequest $request)
    {
        if ($this->customerService->create($request)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('customer.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('customer.create');
        }
    }

    public function edit($id)
    {
        $data = $this->customerRepository->findById($id,['*'],['M_orders']); // lấy customer theo id truyền vào như lấy địa điểm
        //dd($data->toArray());

        $province = $this->provinceRepository->all(); // gọi danh sách thành phố

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',

            'backend/lhp-location.js',
        ]);
        

        $config['seo'] = config('define.backend_messages')['customer']['edit'];

        $template = 'backend.customer.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'province',
            'data',
        ));
    }

    public function update($id, UpdateCustomerRequest $request)
    {
        if ($this->customerService->update($id, $request)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('customer.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('customer.edit', $id);
        }
    }

    public function delete($id)
    {
        $customer = $this->customerRepository->findById($id);
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        $config['seo'] =  __('backend_messages')['customer'];
        $template = 'backend.customer.delete';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'customer',
        ));
    }

    public function destroy($id)
    {
        if ($this->customerService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('customer.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('customer.index');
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