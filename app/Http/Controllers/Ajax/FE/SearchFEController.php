<?php

namespace App\Http\Controllers\Ajax\FE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchFEController extends Controller
{
    public function __construct()
    {

    }
    public function searchAutoComplete(Request $request)
    {
        $data = $request->input();

        $modelName = ucfirst($data['model']); // Ví dụ: post => Post

        // Tự động ánh xạ repository interface
        $repositoryInterfaceNamespace = "App\\Repositories\\Interfaces\\{$modelName}RepositoryInterface";

        if (!interface_exists($repositoryInterfaceNamespace)) {
            return response()->json(['error' => 'Repository not found.'], 400);
        }

        $repository = app($repositoryInterfaceNamespace);

        // Kiểm tra xem có phương thức tìm kiếm không (tùy bạn định nghĩa)
        if (!method_exists($repository, 'searchAutoCompleteByKeyword')) {
            return response()->json(['error' => 'Search method not found in repository.'], 400);
        }

        // Gọi phương thức tìm kiếm trong repository
        $results = $repository->searchAutoCompleteByKeyword($data['keyword']);

        $routeName = match ($data['model']) {
            'post' => 'fepost.index',
            'tour' => 'fetour.index',
            default => 'fehome.index', // fallback nếu không match
        };

        // Đặt route danh mục theo từng loại
        $routeAll = match ($data['model']) {
            'post' => route('home.blogs', ['keyword' => $data['keyword']]),
            'tour' => route('home.tours', ['keyword' => $data['keyword']]),
            default => '#'
        };

        return response()->json([
            'request' => $data,
            'routeName' => $routeName,
            'routeAll' => $routeAll,
            'data' => $results,
            'html' => view('frontend.components.search-results', [
                'results' => $results,
                'request' => $data,
                'routeName' => $routeName,
                'routeAll' => $routeAll
            ])->render()
        ]);

    }

}