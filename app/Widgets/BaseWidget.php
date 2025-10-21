<?php

namespace App\Widgets;

abstract class BaseWidget
{
    public int|string|null $id = null;
    public bool|int $publish = 1;
    public string $title = 'Widget không tên';

    protected array $config = [];

    /**
     * Mô tả ngắn hiển thị trong trang quản trị
     */
    public function description(): string
    {
        return '';
    }

    public function setConfig(array $config): void
    {
        $this->config = $config;
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * Trả về giao diện form cấu hình widget trong admin
     */
    abstract public function form(array $old = []): string;

    /**
     * Render HTML ngoài frontend
     */
    abstract public function render(): string;

    /**
     * Giao diện widget trong admin (gồm tiêu đề, form, v.v)
     */
    abstract public function adminRender(): string;
}
