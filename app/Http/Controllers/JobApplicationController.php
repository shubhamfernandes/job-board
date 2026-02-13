<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\offerJobs;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{


    /**
     * Show the form for creating a new resource.
     */
    public function create(offerJobs $job)
    {
        //this is how you authorize foe a policy

        Gate::authorize('apply', $job);
        return view("job_application.create",["job"=>$job]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(offerJobs $job,  Request $request)
    {

        Gate::authorize('apply', $job);
        // $request->user()->id; another way of retrieving user id
        // $job->jobApplications()->create([
        //     'user_id'=>Auth::user()->id,
        //     ...$request->validate([
        //         'expected_salary'=>'required|min:1|max:1000000'
        //     ])
        // ]);

          $validatedData= $request->validate([
          "expected_salary"=> "required|integer|min:1|max:1000000",
          "cv"=>"required|file|mimes:pdf|max:2048"
          ]);

          $file= $request->file("cv");
          $path=(string)$file->store('cvs', 'private');

        $job->jobApplications()->create([
            'user_id' => auth::user()->id,
            'expected_salary' => $validatedData['expected_salary'],
            'cv_path'=> $path
        ]);

        return redirect()->route('jobs.show',$job)->with('success','Job Application submited!');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function downloadCV(JobApplication $application)
    {
        if (!$application->cv_path) {
            return redirect()->back()->with('error', 'CV path not found.');
        }

        if (Storage::disk('private')->exists($application->cv_path)) {
            return Storage::disk('private')->download($application->cv_path);
        }

        return redirect()->back()->with('error', 'CV file not found.');
    }
}
