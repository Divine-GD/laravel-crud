<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreatesOps extends Model
{
    protected $fillable = ['Type', 'Description'];
    /** @use HasFactory<\Database\Factories\CreatesOpsFactory> */
    use HasFactory;
}
