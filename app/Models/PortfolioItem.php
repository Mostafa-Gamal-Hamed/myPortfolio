<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class PortfolioItem extends Model
{
    protected function casts(): array
    {
        return ['published' => 'boolean', 'position' => 'integer'];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderByDesc('id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)->ordered();
    }

    abstract public function card(): object;
}
