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
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public static $validationRules = [
        'saying' => ['required'],
        'meaning' => ['required'],
        'date' => ['required'],
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
