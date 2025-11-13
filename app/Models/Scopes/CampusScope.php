<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CampusScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->runningInConsole()) {
            Log::debug('CampusScope: ejecutando en consola, se omite scope', [
                'model' => get_class($model),
                'table' => $model->getTable(),
            ]);
            return;
        }

        $user = auth()->user();
        if ($user) {
            if (Schema::hasColumn($model->getTable(), 'campus_id')) {
                Log::debug('CampusScope: aplicando filtro por campus', [
                    'model' => get_class($model),
                    'table' => $model->getTable(),
                    'user_id' => $user->id,
                    'campus_id' => $user->campus_id,
                ]);
                $builder->where($model->getTable().'.campus_id', $user->campus_id);
            } else {
                Log::debug('CampusScope: tabla sin columna campus_id, se omite scope', [
                    'model' => get_class($model),
                    'table' => $model->getTable(),
                ]);
            }
        } else {
            Log::debug('CampusScope: sin usuario autenticado, no se aplica scope', [
                'model' => get_class($model),
                'table' => $model->getTable(),
            ]);
        }
    }
}


