<?php

namespace App\Models;

use App\Models\Scopes\AllowedFilterSearch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes, AllowedFilterSearch;

    protected $fillable = ['first_name', 'last_name','email','phone','address','company_id'];
    
    function contacts(){
        return $this->hasMany(Contact::class);
    }
    
    function user(){
        return $this->belongsTo(User::class);
    }
}