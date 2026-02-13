<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    /** @use HasFactory<\Database\Factories\JobApplicationFactory> */
    use HasFactory;

    protected $fillable = ['expected_salary','user_id','job_id','cv_path'];

    public function offerJobs(){
        return $this->belongsTo(offerJobs::class,'job_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
