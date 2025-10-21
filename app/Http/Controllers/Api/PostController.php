<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Post;
use App\Services\Interfaces\PostServiceInterface as PostService;
use App\Repositories\Interfaces\PostRepositoryInterface as PostRepository;

use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;

use App\Classes\Nestedsetbie;

class PostController extends Controller
{
    protected $postService;
    protected $postRepository;

    public function __construct(
        PostService $postService,
        PostRepository $postRepository
    )
    {
        $this->postService = $postService;
        $this->postRepository = $postRepository;

        $this->initialize();
    }

    private function initialize(){
        $this->nestedset = new Nestedsetbie([
            'table' => 'post_categorys',
        ]);
    } 

    public function index(Request $request)
    {   
        $data = $this->postService->paginate($request);
        return response()->json($data, 200, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        // Cấu trúc của response()->json()
        //     1.$data (Dữ liệu):
        //     2.$status (Mã trạng thái HTTP - Mặc định là 200)
        //         201 (Created) khi tạo mới thành công.
        //         400 (Bad Request) khi yêu cầu không hợp lệ.
        //         404 (Not Found) khi không tìm thấy tài nguyên.
        //         500 (Internal Server Error) khi có lỗi phía server.
        //     3.$headers (Tiêu đề HTTP - Mặc định là một mảng rỗng)

        //     4.$options
        //         JSON_PRETTY_PRINT: In JSON với định dạng đẹp mắt, dễ đọc, có thụt lề.
        //         JSON_UNESCAPED_SLASHES: Giữ nguyên dấu gạch chéo / thay vì chuyển đổi thành \/.
        //         JSON_UNESCAPED_UNICODE: Giữ nguyên các ký tự Unicode (ví dụ, không chuyển chữ cái có dấu thành \uXXXX).
        //         JSON_NUMERIC_CHECK: Chuyển tất cả các chuỗi số thành số thực (integer/float).
        //         JSON_FORCE_OBJECT: Đảm bảo rằng JSON luôn là một đối tượng thay vì mảng nếu dữ liệu có dạng mảng.
    }

    public function show($id)
    {
        $data = $this->postRepository->getPostById($id);
        return response()->json($data, 200, [], JSON_PRETTY_PRINT);
    }

    public function store(Request $request)
    {    
        // {
        //     "category": ["2", "1"],
        //     "post_category_id": 1,
        //     "name": "Bài viết thử 1",
        //     "description": "Mô tả bài viết thử.",
        //     "content": "Nội dung bài viết thử.",
        //     "canonical": "bai-viet-thu-1",
        //     "view": 0,
        //     "meta_title": "Meta Title Bài viết thử 1",
        //     "image": "/uploads/image/post/baivietthu1.jpg",
        //     "icon": null,
        //     "album": ["image1.jpg", "image2.jpg"],
        //     "meta_description": "Mô tả meta cho bài viết thử 1",
        //     "meta_keyword": "bài viết, thử, ví dụ",
        //     "order": 1,
        //     "publish": 1,
        //     "follow": 0,
        //     "user_id": 1,
        //     "updated_at": "2025-03-05 16:03:21",
        //     "created_at": "2025-03-05 16:03:21"
        // }
        // http://tourlhp.local/api/pnp/posts

        if ($this->postService->create($request)) {
            return response()->json(
                [
                    'message' => 'Dữ liệu đã được lưu thành công!',
                    'data' => 'dữ liệu ....'
                ], 
                201
            );
        } else {
            return response()->json(['message' => 'Thêm mới không thành công.'], 404);
        }

    }

    public function update($id, Request $request)
    {
        if ($this->postService->update($id, $request)) {
            return response()->json(
                [
                    'message' => 'Dữ liệu đã được cập nhật thành công!',
                    'data' => 'dữ liệu ....'
                ], 
                200
            );
        } else {
            return response()->json(['message' => 'Dữ liệu cập nhật không thành công.'], 404);
        }
    }

    public function destroy($id)
    {
        if ($this->postService->delete($id)) {
            return response()->json(['message' => 'Xóa thành công.']);
        }else{
            return response()->json(['message' => 'Xóa không thành công.'], 404);
        }
    }
}