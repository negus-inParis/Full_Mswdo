<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait AutoCapitalizeStrings
{
    /**
     * Boot the trait and register the saving event listener.
     */
    protected static function bootAutoCapitalizeStrings()
    {
        static::saving(function ($model) {
            if (isset($model->capitalizeAttributes) && is_array($model->capitalizeAttributes)) {
                foreach ($model->capitalizeAttributes as $attribute) {
                    if (isset($model->{$attribute}) && is_string($model->{$attribute})) {
                        $value = trim($model->{$attribute});
                        if ($value !== '') {
                            // Convert string to Title Case (capitalizes first letter of every word)
                            $model->{$attribute} = Str::title($value);
                        }
                    }
                }
            }
        });
    }
}
