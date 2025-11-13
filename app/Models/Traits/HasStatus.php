<?php

namespace App\Models\Traits;

use App\Models\Scopes\StatusScope;
use Illuminate\Database\Eloquent\Model;

trait HasStatus
{
    public static function bootHasStatus(): void
    {
        static::addGlobalScope(new StatusScope());

        static::deleting(function (Model $model) {
            if ($model->getAttribute('status') !== null && $model->getAttribute('status') !== 0) {
                $model->setAttribute('status', 0);
                $model->save();
            }
            return false; // prevent physical delete
        });
    }

    public function scopeWithInactivos($query)
    {
        return $query->withoutGlobalScope(StatusScope::class);
    }

    public function restoreStatus(): bool
    {
        $this->status = 1;
        return $this->save();
    }
}


