<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Models\Widget;

use App\Widgets\PublicWidget;

class WidgetController extends Controller
{

    public function __construct(

    )
    {

    }

    public function index(Request $request)
    {   
        $widgets = PublicWidget::get();
        //dd($widgets);

        $all_widget = Widget::orderBy('region')->orderBy('position')->get();

        $widgetsByZone = [];
        
        foreach ($all_widget as $item) {
            $widgetClass = $item->widget_class;
            //Kiểm tra nếu class không tồn tại (tránh lỗi khi class bị xóa khỏi hệ thống).
            if (!class_exists($widgetClass)) continue;

            //Khởi tạo object của widget đó (vì tất cả đều kế thừa BaseWidget).
            $widget = new $widgetClass;
            $widget->id = $item->id;
            $widget->publish = $item->publish;
            $widget->setConfig(json_decode($item->config, true));

            $widgetsByZone[$item->region][] = $widget;

            $widget->renderHTML = [];
            foreach ($widgetsByZone[$item->region] as $val){
                $widget->renderHTML['fe'] = $val->render();
                $widget->renderHTML['be'] = $val->adminRender();
            }
        }

        //dd($widgetsByZone);

        // Dữ liệu FE có where
        $allwidget_FE = Widget::where('publish','=',1)->orderBy('region')->orderBy('position')->get();
        $widgetsByZoneFE = [];
        foreach ($allwidget_FE as $item) {
            $widgetClass = $item->widget_class;
            //Kiểm tra nếu class không tồn tại (tránh lỗi khi class bị xóa khỏi hệ thống).
            if (!class_exists($widgetClass)) continue;

            //Khởi tạo object của widget đó (vì tất cả đều kế thừa BaseWidget).
            $widget = new $widgetClass;
            $widget->id = $item->id;
            $widget->publish = $item->publish;
            $widget->setConfig(json_decode($item->config, true));

            $widgetsByZoneFE[$item->region][] = $widget;

            $widget->renderHTML = [];
            foreach ($widgetsByZoneFE[$item->region] as $val){
                $widget->renderHTML['fe'] = $val->render();
                $widget->renderHTML['be'] = $val->adminRender();
            }
        }
        //dd($widgetsByZoneFE);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',

            'build/libs/sortablejs/Sortable.min.js',

            'backend/lhp-widget.js'
        ]);
        $config['seo'] = config('define.backend_messages')['widget']['index'];
        $template = 'backend.widget.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            
            'widgets',
            'widgetsByZone',

            'widgetsByZoneFE',
        ));
    }

    public function getForm(Request $request)
    {
        $class = $request->input('class');

        if (!class_exists($class)) {
            return response()->json(['error' => 'Widget class không tồn tại'], 404);
        }

        $widget = app($class);
        return response()->json([
            'html' => $widget->form(),
        ]);
    }

    public function create(Request $request)
    {
        
        $data = $request->validate([
            'region' => 'required|string',
            'widget_class' => 'required|string',
            'config' => 'required|string',
        ]);

        $maxPosition = Widget::where('region', $data['region'])->max('position');

        $data['position'] = is_numeric($maxPosition) ? $maxPosition + 1 : 0;
        $widget = Widget::create($data);
        $widget->fresh();

        return response()->json([
            'success' => true,
            'id' => $widget->id,
        ]);
    }

    public function update(Request $request)
    {
        //dd($request->input());

        $data = $request->validate([
            'region' => 'required|string',
            'widget_class' => 'required|string',
            'config' => 'required|string',
        ]);

        $widget =  Widget::find($request->input('id'));
        $widget->fill($data);
        $widget->save();

        return response()->json([
            'success' => true,
            'id' => $widget->id,
        ]);
    }

    public function delete(Request $request)
    {
        $id = $request->input('id');

        // Lấy widget cần xóa
        $widget = Widget::find($id);

        if (!$widget) {
            return response()->json(['success' => false, 'message' => 'Widget không tồn tại'], 404);
        }

        // Lưu lại thông tin region trước khi xóa
        $region = $widget->region;

        // Xóa widget
        $widget->delete();

        // Cập nhật lại vị trí các widget còn lại trong cùng region
        $widgets = Widget::where('region', $region)
            ->orderBy('position')
            ->get();

        foreach ($widgets as $index => $w) {
            $w->position = $index;
            $w->save();
        }

        return response()->json([
            'success' => true,
        ]);
    }

    public function sort(Request $request)
    {
        $order = $request->input('order', []);
        $zone = $request->input('zone');

        foreach ($order as $position => $id) {
            Widget::where('id', $id)
                ->where('region', $zone) // đảm bảo đúng vùng
                ->update(['position' => $position]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật vị trí thành công',
        ]);
    }

    public function publish(Request $request){
        $id = $request->input('id');
        $publish = ($request->input('value') == 1 ) ? 0 : 1;

        $widget = Widget::find($id);

        if (!$widget) {
            return response()->json(['success' => false, 'message' => 'Widget không tồn tại'], 404);
        }

        $widget->publish = $publish;
        $widget->save();

        return response()->json(['success' => true]);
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