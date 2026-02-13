<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    /** @use HasFactory<\Database\Factories\EmployerFactory> */
    use HasFactory;

    protected $fillable = ['company_name'];

    public  function offerJobs()
    {
        return $this->hasMany(offerJobs::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
