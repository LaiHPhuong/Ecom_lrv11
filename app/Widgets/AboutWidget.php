<?php

namespace App\Widgets;

class AboutWidget extends BaseWidget
{
    public string $title = '[HOME] Giới thiệu';

    public function description(): string
    {
        return 'Widget sử dụng ở trang chủ';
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
        $description = $old['description'] ?? '';
        $content = $old['content'] ?? '';
        $image = $old['image'] ?? '';

        ob_start(); ?>
        <div class="form-group mb-2">
            <label>Tiêu đề</label>
            <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Mô tả</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($description) ?></textarea>
        </div>

        <div class="form-group mb-2">
            <label>Nội dung</label>
            <textarea name="content" class="form-control" rows="6"><?= htmlspecialchars($content) ?></textarea>
        </div>

        <div class="form-group mb-2">
            <label>Hình ảnh</label>
            <span class="image imageWidget-target">
                <img src="<?= !empty($image) ? htmlspecialchars($image) : asset('build/img/image_upload.png') ?>" alt="Image" draggable="false">
            </span>
            <input type="hidden" name="image" value="<?= htmlspecialchars($image) ?>" class="form-control">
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
        return view('frontend.home.widget-about', compact('config'))->render();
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
