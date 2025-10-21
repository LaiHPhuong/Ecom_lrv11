<?php

namespace App\Widgets;

class PublicWidget
{
    /**
     * Danh sách các class widget cần sử dụng (có sẵn, được kiểm duyệt)
     */
    public static array $available = [
        \App\Widgets\AboutWidget::class,
        \App\Widgets\PostWidget::class,

        
        // thêm widget khác nếu cần
    ];

    /**
     * Trả về mảng các instance widget đã được xác thực
     */
    public static function get(): array
    {
        $widgets = [];

        foreach (self::$available as $class) {
            if (class_exists($class) && is_subclass_of($class, BaseWidget::class)) {
                $widgets[] = new $class();
            }
        }

        return $widgets;
    }
}
