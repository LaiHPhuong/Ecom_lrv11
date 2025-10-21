<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FEController;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Http\Requests\Customer\AuthRegisterRequest;

use App\Services\Interfaces\CustomerServiceInterface as CustomerService;
use App\Repositories\Interfaces\CustomerRepositoryInterface  as CustomerRepository;

// gửi mail
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;

use App\Http\Requests\Customer\ForgotCustomerPasswordRequest;

class AuthController extends FEController
{
    protected $customerService;
    protected $customerRepository;

    public function __construct(
        CustomerService $customerService,
        CustomerRepository $customerRepository,
    )
    {
        $this->customerService = $customerService;
        $this->customerRepository = $customerRepository;
        // kế thừa FrontendController
        parent::__construct(
            
        );
    }

    public function index()
    {   
        //$languageId = $this->language;
        $seo = [
            'meta_title' => 'Trang đăng nhập - đăng ký khách hàng',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url("customer/login"),
        ];
        
        //thông tin chung
        $system = $this->system;

        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            
        ]);
        
        if (!Auth::guard('customer')->id() == null){
            return redirect()->route('fe.customer.profile');
        }
        return view('frontend.customer.index',compact(
            'config',
            'system',
            'seo',
        ));
    }

    public function login(Request $request)
    {
        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password')
        ];
        if(Auth::guard('customer')->attempt($credentials)){
            $user = Auth::guard('customer')->user();
            
            // Kiểm tra trường publish
            if ($user->publish === 1) {

                // $history = $this->login_history($request);
                // $payload_loginHistory = [
                //     'user_id' => 1,
                //     'ip_address' => $request->ip(),
                //     'user_agent' => $request->header('User-Agent'),
                //     'device' => $history['device'],
                //     'os' => $history['os'],
                //     'browser' => $history['browser'],
                //     'location' => $history['location'],
                // ];
                // $user->M_CustomerHistory()->create($payload_loginHistory);

                $request->session()->regenerate();
                return redirect()->route('fe.customer.profile')->with('success', 'Đăng nhập thành công');
            } else {
                // Đăng xuất người dùng nếu trường publish không bằng 1
                Auth::guard('customer')->logout();
                return redirect()->route('fe.auth.customer.login')->with('error', 'Tài khoản của bạn chưa được kích hoạt.');
            }
        }
        return redirect()->route('fe.auth.customer.login')->with('error','Email hoặc Mật khẩu không chính xác');
    }

    private function login_history($request){
        // Phân tích user agent
        $userAgent = $request->userAgent();
        
        // Xác định thiết bị
        $device = (strpos($userAgent, 'Mobile') !== false) ? 'mobile' : 'desktop';

        // Xác định hệ điều hành
        $os = '';
        if (preg_match('/Windows NT (\d+\.\d+)/i', $userAgent, $matches)) {
            $os = 'Windows ' . $matches[1];
        } elseif (preg_match('/Mac OS X (\d+\.\d+)/i', $userAgent, $matches)) {
            $os = 'Mac OS ' . $matches[1];
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad/i', $userAgent)) {
            $os = 'iOS';
        } else {
            $os = 'Unknown OS';
        }

        // Xác định trình duyệt
        $browser = '';
        if (preg_match('/Chrome\/(\d+\.\d+\.\d+\.\d+)/i', $userAgent, $matches)) {
            $browser = 'Chrome ' . $matches[1];
        } elseif (preg_match('/Firefox\/(\d+\.\d+\.\d+)/i', $userAgent, $matches)) {
            $browser = 'Firefox ' . $matches[1];
        } elseif (preg_match('/Safari\/(\d+\.\d+\.\d+)/i', $userAgent, $matches)) {
            $browser = 'Safari ' . $matches[1];
        } elseif (preg_match('/MSIE (\d+\.\d+)/i', $userAgent, $matches)) {
            $browser = 'Internet Explorer ' . $matches[1];
        } else {
            $browser = 'Unknown Browser';
        }

        // Lấy vị trí từ IP
        $ip = $request->ip();
        $response = file_get_contents("http://ipinfo.io/{$ip}/json");
        $dataLocation = json_decode($response, true);
        $location =  $dataLocation['city'] ?? 'Unknown location';

        return [
            'device' => $device,
            'os' => $os,
            'browser' => $browser,
            'location' => $location,
        ];
    }

    public function register()
    {   
        //$languageId = $this->language;
        $seo = [
            'meta_title' => 'Trang đăng ký khách hàng',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url("customer/register"),
        ];
        
        //thông tin chung
        $system = $this->system;

        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            
        ]);
        
        if (!Auth::guard('customer')->id() == null){
            return redirect()->route('fe.customer.profile');
        }
        return view('frontend.customer.register',compact(
            'config',
            'system',
            'seo',
        ));
    }

    public function registerAccount(AuthRegisterRequest $request){

        $request['customer_category_id'] = 1;
        $request['source_id'] = 1;
        $request['code'] = rand(0, 9999999999);

        if($this->customerService->create($request)){
            return redirect()->route('fe.auth.customer.login')->with('success','Đăng kí tài khoản thành công');
        }
        return redirect()->route('fe.auth.customer.login')->with('error','Thêm mới bản ghi không thành công. Hãy thử lại');
    }

    public function forgotCustomerPassword(Request $request){
        $seo = [
            'meta_title' => 'Quên mật khẩu',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url("customer/password/forgot"),
        ];
        
        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();

        return view('frontend.customer.forgot-password',compact(
            'config',
            'system',
            'seo',
        ));
    }

    public function verifyCustomerEmail(Request $request){
        $emailReset = $request->input('email');
        $customer = $this->customerRepository->findByCondition(
            [
                [
                    'email', '=', $emailReset
                ]
                ],
                FALSE,
        );
        //dd($customer);
        if(!is_null($customer)){

            try {
                Mail::to($emailReset)->send(new ResetPasswordMail($emailReset));
                return redirect()->route('fe.auth.customer.login')->with('success','Gửi yêu cầu cập nhật mật khẩu thành công, vui lòng truy cập email của bạn để cập nhật mật khẩu mới');
            } catch (\Exception $e) {
                // Xử lý lỗi nếu cần hoặc chỉ cần bỏ qua
                // Log::error($e->getMessage());
                echo $e->getMessage();
                die();
                return false;
            }        
        }
        return redirect()->route('fe.auth.customer.password.forgot')->with('error','Gửi yêu cầu cập nhật mật khẩu không thành công, email không tồn tại trong hệ thống');
    }
    
    public function updatePassword(Request $request){
        $email = rtrim(urldecode($request->getQueryString('email')), '=');

        $seo = [
            'meta_title' => 'Thông tin kích hoạt bảo hành',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url("customer/profile"),
        ];
        
        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();

        return view('frontend.customer.update-password',compact(
            'config',
            'system',
            'seo',
            'email'
        ));
    }

    public function changePassword(ForgotCustomerPasswordRequest $request){
        $email = base64_decode(rtrim(urldecode($request->getQueryString('email')), '='));
        $customer = $this->customerRepository->findByCondition(
            [
                [
                    'email', '=', $email
                ]
                ],
                FALSE,
        );
        if($this->customerService->update($customer->id, $request)) {
            return redirect()->route('fe.auth.customer.login')->with('success', 'Cập nhật mật khẩu mới thành công');
        }
        return redirect()->route('customer.update.password')->with('error', 'Cập nhật mật khẩu không thành công. Hãy thử lại');
    }

    public function config(){
        return [
            'css' => [
                'frontend/css/account.css',
            ],
            'js' => [
                'frontend/lhp-account.js'
            ]
        ];
    }


    
}