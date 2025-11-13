<?php

namespace App\Models\Traits;

use App\Models\Scopes\CampusScope;
use Illuminate\Database\Eloquent\Model;

trait HasCampus
{
    public static function bootHasCampus(): void
    {
        static::addGlobalScope(new CampusScope());

        static::creating(function (Model $model) {
            if ($model->getAttribute('campus_id') === null && auth()->check()) {
                $model->setAttribute('campus_id', auth()->user()->campus_id);
            }
        });
    }

    public function scopeAllCampuses($query)
    {
        return $query->withoutGlobalScope(CampusScope::class);
    }
}


