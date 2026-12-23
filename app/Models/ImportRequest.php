<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRequest extends Model
{
    protected $fillable = [
        'user_id', 'make', 'model', 'year', 'origin_country',
        'budget', 'needs_financing', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return ['needs_financing' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
