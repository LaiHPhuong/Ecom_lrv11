<?php

namespace App\Services;

use App\Models\Review;

use App\Services\Interfaces\ReviewServiceInterface;
use App\Repositories\Interfaces\ReviewRepositoryInterface as ReviewRepository;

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


//use App\Repositories\Interfaces\ActivityLogRepositoryInterface as ActivityLogRepository;

/**
 * Class ReviewService
 * @package App\Services
 */
class ReviewService extends BaseService implements ReviewServiceInterface
{
    protected $reviewRepository;

    public function __construct(
        ReviewRepository $reviewRepository,
     ){
        $this->reviewRepository = $reviewRepository;
    }

    public function paginate($request, $languageId)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');
        $condition['where'] = [
            ['parent_id' ,'=', '0'],
            //['tb2.language_id' ,'=', $languageId],
            //[vân vân và mây mây],
        ];
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 20;
        } 
        $extend = [
            'path' => 'review/index',
            //'groupBy' => $this->paginateSelect()
        ];
        $data = $this->reviewRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'reviews.id' , 'DESC'
            ],
            [
                //
            ],
            [
                'parent',
                'M_products' => fn($q) => $q->withFallbackTranslation(),
            ],
        );
        //dd($data->toArray());
        return $data;
    }

    // Thêm mới
    public function create($request, $languageId)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only([
                'product_id',
                'parent_id',
                'fullname',
                'phone',
                'email',
                'description',
                'gender',
                'score',
                'album',
                'publish',
            ]);
            
            $insert = $this->reviewRepository->create($payload);

            if($insert->id > 0){
                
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
            $review = $this->reviewRepository->findById($id);
            
            $payload = $request->only([
                'product_id',
                'parent_id',
                'fullname',
                'phone',
                'email',
                'description',
                'gender',
                'score',
                'album',
                'publish',
            ]);

            $update = $this->reviewRepository->update($id, $payload);

            if($update==TRUE){
                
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

    // Xóa
    public function delete($id)
    {
        DB::beginTransaction();
        try {
            // xóa mềm khai báo SoftDeletes trong UserModel
            //$delete = $this->postCatelogueRepository->forceDelete($id);
            $delete = $this->reviewRepository->delete($id);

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

    public function updateStatus($post = [])
    {
        DB::beginTransaction();
        try {
           
            $payload = [
                $post['field'] => (($post['value']==1)?0:1)
            ];
            

            //$payload[$post['field']] = (($post['']==1)?0:1);
            
            $update_Status = $this->reviewRepository->update($post['modelId'], $payload);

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

    public function updateStatusAll($post = [])
    {
        DB::beginTransaction();
        try {

            $payload = [
                $post['field'] => $post['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->reviewRepository->updateByWhereIn('id',$post['id'], $payload);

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

    public function deleteAll($post = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $post['field'] => $post['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->productRepository->updateByWhereIn('id',$post['id'], $payload);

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

    public function createAjax($request)
    {
        DB::beginTransaction();
        try{
            $payload = $request->except('_token');
            $payload['publish'] = 0;

            $fileMedia = [];

            // Đường dẫn thư mục nơi lưu trữ các hình ảnh
            $uploadDir = 'uploads/image/reivew/';

            // Tạo thư mục nếu chưa tồn tại
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $album = $request->input('album');
            // Kiểm tra nếu có dữ liệu file được gửi đến
            if (isset($album) && is_array($album)) {
                $files = $request->input('album');

                foreach ($files as $index => $base64String) {
                    // Tách thông tin base64 từ dữ liệu
                    $data = explode(',', $base64String);
                    if (count($data) == 2) {
                        $base64Image = $data[1];
                        $imageType = explode(';', explode(':', $data[0])[1])[0]; // Loại hình ảnh, ví dụ: image/png
                        $extension = explode('/', $imageType)[1]; // Phần mở rộng, ví dụ: png

                        // Tạo tên file ngẫu nhiên hoặc theo yêu cầu
                        $filename = $uploadDir . uniqid() . '.' . $extension;

                        // Giải mã base64 và ghi vào file
                        $decodedImage = base64_decode($base64Image);
                        if (file_put_contents($filename, $decodedImage)) {
                            //echo 'File uploaded successfully: ' . $filename . '<br>';
                        } else {
                            //echo 'Failed to upload file: ' . $filename . '<br>';
                        }

                        array_push($fileMedia, $filename);
                    }
                }
            }

            if($fileMedia!=''){
                $payload['album'] = json_encode($fileMedia);
            }else{
                $payload['album'] = '';
            }
            
            //dd($payload);
            
            $insert = $this->reviewRepository->create($payload);

            DB::commit();
            return [
                'code' => 10,
                'message' => 'Đánh giá sản phẩm thành công'
            ];
        }catch(\Exception $e ){
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();die();
            return [
                'code' => 11,
                'message' => 'Có vấn đề xảy ra! Hãy thử lại'
            ];
        }
    }

    private function paginateSelect() {
        return [
            'reviews.*',
        ];
    }

}