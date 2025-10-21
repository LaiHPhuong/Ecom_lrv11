<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FEController;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Interfaces\ProvinceRepositoryInterface  as ProvinceRepository;

use App\Http\Requests\Customer\EditProfileRequest;
use App\Http\Requests\Customer\RecoverCustomerPasswordRequest;

use App\Repositories\Interfaces\CustomerRepositoryInterface  as CustomerRepository;
use App\Services\Interfaces\CustomerServiceInterface as CustomerService;


class CustomerController extends FEController
{
    protected $provinceRepository;

    protected $customerRepository;
    protected $customerService;

    public function __construct(
        ProvinceRepository $provinceRepository,

        CustomerRepository $customerRepository,
        CustomerService $customerService,
    )
    {
        $this->provinceRepository = $provinceRepository;

        $this->customerRepository = $customerRepository;
        $this->customerService = $customerService;

        // kế thừa FrontendController
        parent::__construct(
            
        );
    }

    public function profile(Request $request)
    {
        $provinces = $this->provinceRepository->all();
        $customer = Auth::guard('customer')->user();
        $recentHistories = $customer->recentLoginHistories();

        $orders = $customer->M_orders;

        //dd($orders);

        $seo = [
            'meta_title' => 'Trang hồ sơ khách hàng',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url("customer/profile"),
        ];
        
        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        
        return view('frontend.customer.profile',compact(
            'config',
            'system',
            'seo',

            'provinces',
            'customer',
            'recentHistories',
            'orders'
        ));
    }

    // Cập nhật thông tin
    public function updateProfile(EditProfileRequest $request){
        $customerId =  Auth::guard('customer')->user()->id;

        if($this->customerService->updateProfile($customerId, $request)){
            return redirect()->route('fe.customer.profile')->with('success','Cập nhật bản ghi thành công');
        }
        return redirect()->route('fe.customer.profile')->with('error','Cập nhật bản ghi không thành công. Hãy thử lại');
    }

    // Khôi phục mật khẩu
    public function passwordRecovery(RecoverCustomerPasswordRequest $request){
        $customer = Auth::guard('customer')->user();

        if (!Hash::check($request->password, $customer->password)) {
            return redirect()->back()->with('error', 'Mật khẩu hiện tại không chính xác.');
        }
        // Thay đổi mật khẩu
        $customer->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('fe.customer.profile')->with('success', 'Mật khẩu đã được thay đổi thành công.');
    }

    // Đăng xuất
    public function logout(){
        Auth::guard('customer')->logout();
        return redirect()->route('fe.auth.customer.login')->with('success', 'Bạn đã đăng xuất khỏi hệ thống.');
    }

    public function config(){
        return [
            'css' => [
                'build/libs/select2/select2.min.css',
                'frontend/css/account.css',
            ],
            'js' => [
                'build/libs/select2/select2.full.min.js',
                'backend/lhp-location.js',
                'frontend/lhp-account.js'
            ]
        ];
    }


    
}