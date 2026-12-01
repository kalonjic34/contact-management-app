<?php

namespace App\Models;

use App\Models\Scopes\AllowedFilterSearch;
use App\Models\Scopes\AllowedSort;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes, AllowedFilterSearch, AllowedSort;

    protected $fillable = ['name', 'address', 'website', 'email', 'user_id'];
    
    function contacts(){
        return $this->hasMany(Contact::class);
    }
    
    function user(){
        return $this->belongsTo(User::class);
    }
}