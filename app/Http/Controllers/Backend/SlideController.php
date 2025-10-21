<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Slide;
use App\Services\Interfaces\SlideServiceInterface as SlideService;
use App\Repositories\Interfaces\SlideRepositoryInterface as SlideRepository;

use App\Http\Requests\Slide\StoreSlideRequest;
use App\Http\Requests\Slide\UpdateSlideRequest;

class SlideController extends Controller
{
    protected $slideService;
    protected $slideRepository;

    protected $language;

    public function __construct(
        SlideService $slideService,
        SlideRepository $slideRepository
    )
    {
        $this->slideService = $slideService;
        $this->slideRepository = $slideRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function index(Request $request)
    {   
        $this->authorize('modules','slide.index');

        $data = $this->slideService->paginate($request, $this->currentLanguageId);

        //dd($data);
        
        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['slide']['index'];
        $template = 'backend.slide.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        $this->authorize('modules','slide.create');
        
        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['slide']['create'];
        $template = 'backend.slide.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    public function store(StoreSlideRequest $request)
    {
        $this->authorize('modules','slide.create');
        if ($this->slideService->create($request)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('slide.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('slide.create');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','slide.edit');

        $data = $this->slideRepository->findById($id,['*'],['M_translations']);
        $translations = $data->M_translations->keyBy('language_id');
        //dd($translations->toArray());

        $flattenedTranslations = [];

        foreach ($translations as $langId => $translation) {
            $album = $translation->album ?? [];

            // Chỉ lấy album, và gán vào theo language_id
            $flattenedTranslations[$langId] = [
                'image' => $album['image'] ?? [],
                'name' => $album['name'] ?? [],
                'description' => $album['description'] ?? [],
                'button' => $album['button'] ?? [],
                'url' => $album['url'] ?? [],
                'window' => $album['window'] ?? [],
            ];
        }

        //dd($flattenedTranslations);
        
        $config =  $this->config_CSS_JS();
        $config['seo'] =  config('define.backend_messages')['slide']['edit'];
        $template = 'backend.slide.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'flattenedTranslations'
        ));
    }

    public function update($id, UpdateSlideRequest $request)
    {
        //$this->authorize('modules','slide.edit');
        
        if ($this->slideService->update($id, $request )) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('slide.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('slide.edit', $id);
        }
    }

    public function destroy($id)
    {
        //$this->authorize('modules','slide.del');
        
        if ($this->slideService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('slide.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('slide.index');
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

                'backend/ck/ckeditor/ckeditor.js',
                'backend/ck/ckfinder/ckfinder.js',
                'backend/lhp-slide.js',
            ],
            
        ];
    }
}