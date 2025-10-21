<?php

namespace App\Services;

use App\Services\Interfaces\SystemServiceInterface;

use App\Models\System;

use App\Repositories\Interfaces\SystemRepositoryInterface as SystemRepository;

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

/**
 * Class SystemService
 * @package App\Services
 */
class SystemService extends BaseService implements SystemServiceInterface
{
    protected $systemRepository;

    public function __construct(
        SystemRepository $systemRepository,
     ){
        $this->systemRepository = $systemRepository;
    }

    // Cập nhật
    public function save($request)
    {
        DB::beginTransaction();
        try {
            $config = $request['config'];
            //dd($config);
            $payload = [];
            if(count($config)){
                foreach($config as $key => $val){
                    $payload = [
                        'keyword' => $key,
                        'content' => $val,
                        'user_id' => Auth::id(),
                        'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                        'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                    ];
                    $this->systemRepository->updateOrInsert(
                        ['keyword' => $key],
                        $payload
                    );
                }
            }

            //dd($payload);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }
    
}