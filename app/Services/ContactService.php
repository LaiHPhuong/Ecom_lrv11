<?php

namespace App\Services;

use App\Services\Interfaces\ContactServiceInterface;

use App\Models\Contact;

use App\Repositories\Interfaces\ContactRepositoryInterface as ContactRepository;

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

use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

/**
 * Class ContactService
 * @package App\Services
 */
class ContactService extends BaseService implements ContactServiceInterface
{
    protected $contactRepository;

    public function __construct(
        ContactRepository $contactRepository,
     ){
        $this->contactRepository = $contactRepository;
    }

    public function paginate($request)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');
        $condition['where'] = [
            //['tb2.language_id' ,'=', $languageId],
            //[vân vân và mây mây],
        ];
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 5;
        } 
        $extend = [
            'path' => 'contact/index',
            'groupBy' => $this->paginateSelect()
        ];
        $data = $this->contactRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'contacts.id' , 'DESC'
            ],
            [
                //join
            ],
            [],
            
        );
        //dd($data);
        return $data;
    }

    // Thêm mới
    public function create($request, $system)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only(['fullname', 'email', 'phone', 'address', 'description']);

            $insert = $this->contactRepository->create($payload);

            if($insert->email !=''){
                //gửi mail
                //$this->sendMail($insert, $system);
            }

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

    // Cập nhật
    public function update($id, $request, $languageId)
    {
        DB::beginTransaction();
        try {
            //tìm dữ liệu dựa vào id trước
            $contact = $this->contactRepository->findById($id);
            $payload = $request->only(['fullname', 'email', 'phone', 'address', 'description', 'publish']);

            $update = $this->contactRepository->update($id, $payload);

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

    // Xóa
    public function delete($id)
    {
        DB::beginTransaction();
        try {
            // xóa mềm khai báo SoftDeletes trong UserModel
            //$delete = $this->contactCatelogueRepository->forceDelete($id);
            $delete = $this->contactRepository->delete($id);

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

    public function updateStatus($contact = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $contact['field'] => (($contact['value']==1)?0:1)
            ];

            //$payload[$contact['field']] = (($contact['value']==1)?0:1);
            
            $update_Status = $this->contactRepository->update($contact['modelId'], $payload);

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

    public function updateStatusAll($contact = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $contact['field'] => $contact['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->contactRepository->updateByWhereIn('id',$contact['id'], $payload);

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

    private function paginateSelect() {
        return [
            'contacts.id',
            'contacts.fullname',
            'contacts.phone',
            'contacts.email',
            'contacts.address',
            'contacts.description',
            'contacts.publish',
            'contacts.deleted_at',
        ];
    }

    private function sendMail($insert, $sytem){
        $to = $insert->email;
        $cc = $sytem['contact_email'];
        $data = [
            'insert' => $insert, 
        ];
        //dd($data);
        Mail::to($to)->cc($cc)->send(new ContactMail($data));
    }
}