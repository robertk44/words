<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Word extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'saying',
        'meaning',
        'date',
        'child_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public static $validationRules = [
        'saying' => ['required'],
        'meaning' => ['required'],
        'date' => ['required'],
        'child_id' => ['required', 'exists:children,id'],
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
