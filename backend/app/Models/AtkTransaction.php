<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AtkTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'atk_id',
        'type',
        'qty',
        'recipient_or_supplier',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'atk_id' => 'integer',
            'qty' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function atk()
    {
        return $this->belongsTo(Atk::class);
    }
}
