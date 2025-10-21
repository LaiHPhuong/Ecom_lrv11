<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait HasTranslationFallback
{
    /**
     * Model phải có quan hệ M_translations()
     */
    abstract public function M_translations(): HasMany;

    /*
    * Các field dịch cần fallback (override trong model nếu cần)
    */

    public function getTranslationFields(): array
    {
        return $this->translationFields ?? [];
    }

    /**
     * Scope fallback translation
     */
    public function scopeWithFallbackTranslation($query)
    {
        // Lấy language id từ model
        $languageId = $this->languageCur ?? null;
        $defaultLanguageId = $this->languageDef ?? null;

        if (!$languageId || !$defaultLanguageId) {
            throw new \RuntimeException("Model " . static::class . " chưa set languageCur / languageDef");
        }

        $relation = $this->M_translations();
        $translationTable = $relation->getRelated()->getTable();   // ví dụ: product_categorys_translations
        $foreignKey = $relation->getForeignKeyName();              // ví dụ: product_category_id
        $mainTable = $this->getTable();

        // 1) select tất cả column bảng chính, nhưng loại bỏ created_at, updated_at, deleted_at
        $columns = Schema::getColumnListing($mainTable);
        $exclude = ['created_at', 'updated_at', 'deleted_at'];
        foreach ($columns as $col) {
            if (!in_array($col, $exclude)) {
                $query->addSelect("{$mainTable}.{$col}");
            }
        }

        // 2) join translations (current + default)
        $query->leftJoin("{$translationTable} as tb_cur", function ($join) use ($foreignKey, $languageId, $mainTable) {
            $join->on("tb_cur.{$foreignKey}", '=', "{$mainTable}.id")
                 ->where('tb_cur.language_id', '=', $languageId);
        });

        $query->leftJoin("{$translationTable} as tb_def", function ($join) use ($foreignKey, $defaultLanguageId, $mainTable) {
            $join->on("tb_def.{$foreignKey}", '=', "{$mainTable}.id")
                 ->where('tb_def.language_id', '=', $defaultLanguageId);
        });

        // 3) select COALESCE cho từng field dịch (bao gồm created_at/updated_at)
        foreach ($this->getTranslationFields() as $field) {
            // luôn COALESCE: nếu tb_cur null -> tb_def
            $query->addSelect(DB::raw("COALESCE(tb_cur.{$field}, tb_def.{$field}) as {$field}"));
        }

        return $query;
    }

    /**
     * Trả về model translation ưu tiên (current -> default).
     * Dùng trong accessor để trả giá trị nhanh nếu relation đã được load,
     * hoặc query nếu chưa load
     */
    protected function getTranslationModel()
    {
        // Nếu relation translationWithFallback (hoặc M_translations) đã được eager, ưu tiên dùng nó
        // 1) nếu relation chọn COALESCE vào attributes (scopeWithFallbackTranslation), thì name đã nằm trong $this->attributes
        // 2) nếu relation 'translationWithFallback' (custom relation) đã load, dùng nó
        if ($this->relationLoaded('translationWithFallback') && $this->translationWithFallback) {
            return $this->translationWithFallback;
        }

        // 3) nếu M_translations đã load (collection), chọn current -> default
        if ($this->relationLoaded('M_translations') && $this->M_translations->count()) {
            $t = $this->M_translations->firstWhere('language_id', $this->languageCur)
                ?? $this->M_translations->firstWhere('language_id', $this->languageDef);
            if ($t) return $t;
        }

        // 4) cuối cùng query trực tiếp (1 bản)
        return $this->M_translations()
            ->whereIn('language_id', [$this->languageCur, $this->languageDef])
            ->orderByRaw("FIELD(language_id, {$this->languageCur}, {$this->languageDef})")
            ->first();
    }

    /**
     * Lấy trực tiếp field đã fallback (dùng trong accessors)
     */
    protected function getTranslatedField(string $field)
    {
        // Nếu attribute đã được select bởi scopeWithFallbackTranslation,
        // Eloquent sẽ truyền giá trị raw vào accessor ($value). Tuy nhiên để an toàn:
        if (array_key_exists($field, $this->attributes) && $this->attributes[$field] !== null) {
            return $this->attributes[$field];
        }

        $t = $this->getTranslationModel();
        return $t ? ($t->{$field} ?? null) : null;
    }

    // --- Accessors tiện lợi để gọi thẳng $model->name, $model->description, ...
    public function getNameAttribute($value = null)
    {
        if ($value !== null) return $value;
        return $this->getTranslatedField('name');
    }

    public function getDescriptionAttribute($value = null)
    {
        if ($value !== null) return $value;
        return $this->getTranslatedField('description');
    }

    public function getContentAttribute($value = null)
    {
        if ($value !== null) return $value;
        return $this->getTranslatedField('content');
    }

    // override created_at/updated_at để ưu tiên bản dịch nhưng fallback về giá trị gốc nếu ko có
    public function getCreatedAtAttribute($value)
    {
        $tValue = $this->getTranslatedField('created_at');
        return $tValue ?? $value;
    }

    public function getUpdatedAtAttribute($value)
    {
        $tValue = $this->getTranslatedField('updated_at');
        return $tValue ?? $value;
    }

}
