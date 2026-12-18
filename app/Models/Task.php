<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'priority'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('priority')->orderBy('id');
    }
}
