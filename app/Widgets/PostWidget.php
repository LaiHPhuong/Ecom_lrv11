<?php
namespace App\Widgets;

use App\Models\Post;
use App\Models\PostCategory;

class PostWidget extends BaseWidget
{
    public string $title = '[HOME] Bài viết';

    // Mô tả ngắn
    public function description(): string
    {
        return 'Hiển thị các bài viết mới nhất với số lượng ít nhất là 5 bài viết !';
    }

    protected array $config = [];

    public function setConfig(array $config): void
    {
        $this->config = $config;
    }

    public function getConfig(): array
    {
        return $this->config ?? [];
    }

    public function form(array $old = [], string $inputPrefix = ''): string
    {
        $title = $old['title'] ?? '';
        $limit = $old['limit'] ?? 5;

        $categories = PostCategory::pluck('name', 'id')->toArray();
        $selectedCategory = $old['category_id'] ?? '';

        ob_start();
        ?>
        <div class="form-group mb-2">
            <label>Tiêu đề</label>
            <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Danh mục</label>
            <select name="category_id" class="form-select" style="width: 100%;">
                <?php foreach ($categories as $id => $name): ?>
                    <option value="<?= $id ?>" <?= $id == $selectedCategory ? 'selected' : '' ?>><?= e($name) ?></option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Số lượng</label>
            <input type="number" name="limit" value="<?= htmlspecialchars($limit) ?>" class="form-control">
        </div>

        <?php if($inputPrefix == ''){?>
            <div class="flex">
                <button type="button" class="btn btn-danger removeWidget">Hủy bỏ</button>
                <button type="button" class="btn btn-success createWidget">Thêm mới</button>
            </div>
        <?php }else{ ?>
            <div class="flex">
                <button type="button" class="btn btn-danger deleteWidget">Xóa</button>
                <button type="button" class="btn btn-info updateWidget">Cập nhật</button>
            </div>
        <?php }?>
        
        <?php
        return ob_get_clean();
    }

    public function render(): string
    {
        $config = $this->getConfig();
        $posts = Post::where('post_category_id', $config['category_id'] ?? null)
            ->take($config['limit'] ?? 5)
            ->get();

        return view('frontend.home.widget-post', compact(
            'config',
            'posts',
            ))->render();
    }

    public function adminRender(): string
    {
        $id = $this->id ?: 'widget_' . uniqid();
        $formHtml = $this->form($this->config, "widgets[{$id}]");

        ob_start(); ?>
        <li class="widget_item" data-widget="<?= static::class ?>" data-id="<?= $id ?>">
            <div class="widget_header">
                <div>🔸 <strong><?= htmlspecialchars($this->title) ?></strong></div>
                <div>
                    <input type="checkbox" class="js-switch publishWidget" value="<?= $this->publish ?>" <?= $this->publish == 1 ? 'checked' : '' ?> >
                    <button type="button" class="btn btn-secondary toggleWidget"><i class="ri ri-eye-off-line"></i></button>
                </div>
            </div>
            <div class="widget_form" style="display: none;"><?= $formHtml ?></div>
        </li>
        <?php
        return ob_get_clean();
    }

}