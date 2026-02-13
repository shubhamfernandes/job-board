<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class offerJobs extends Model
{
    /** @use HasFactory<\Database\Factories\OfferJobsFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['title','location','salary','description','experience','category'];

    public static array $experience = ['entry','intermediate','senior'];

    public static array $category = ['Sales','Marketing','IT','Finance','Clerk','Hospitality','Security'];

    public function employer()
    {
        return $this->belongsTo(Employer::class);
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class,'job_id');
    }


    public function hasUserApplied(Authenticatable|User|int $user): bool
    {
        $userId = $user instanceof User || $user instanceof Authenticatable ? $user->id : $user;

        return $this->jobApplications()
            ->where('user_id', $userId)
            ->exists();
    }


    public function scopeFilter(QueryBuilder | EloquentBuilder $query, array $filters) {
        return $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%')
                      ->orWhereHas('employer', function ($q) use ($search) {
                          $q->where('company_name', 'like', '%' . $search . '%');
                      });

            });
        })->when($filters['min_salary'] ?? null, function ($query, $minSalary) {
            $query->where('salary', '>=', $minSalary);
        })->when($filters['max_salary'] ?? null, function ($query, $maxSalary) {
            $query->where('salary', '<=', $maxSalary);
        })->when($filters['experience'] ?? null, function ($query, $experience) {
            $query->where('experience', $experience);
        })->when($filters['category'] ?? null, function ($query, $category) {
            $query->where('category', $category);
        });
    }
}
