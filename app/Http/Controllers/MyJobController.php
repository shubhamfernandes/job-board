<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobRequest;
use App\Models\offerJobs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MyJobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAnyEmployer', offerJobs::class);
        return view("my_job.index", [
            "jobs" => auth()->user()->employer
                ->offerJobs()
                ->with(['employer', 'jobApplications', 'jobApplications.user'])
                ->withTrashed()
                ->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', offerJobs::class);
        return view("my_job.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobRequest $request)
    {
        Gate::authorize('create', offerJobs::class);
        //since we creeated a new request via make:request
        // $validated= $request->validate([
        //     "title"=> "required|string|max:255",
        //     "location"=> "required|string|max:255",
        //     "salary"=> "required|numeric|min:5000",
        //     "description"=> "required|string",
        //     "experience"=> "required|in:". implode(',',offerJobs::$experience),
        //     "category"=> "required|in:". implode(',',offerJobs::$category)
        // ]);

        //since employer is already defined in auth middleware we know its a validated user and of employer instance

        auth()->user()->employer->offerJobs()->create($request->validated());

        return redirect()->route('my-jobs.index')->with('success','Success! The job was created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(offerJobs $myJob)
    {
        Gate::authorize('update', $myJob);
        return view("my_job.edit",[
            "job"=>$myJob
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JobRequest $request, offerJobs $my_job)
    {
        Gate::authorize('update', $my_job);
        $my_job->update($request->validated());

        return redirect()->route('my-jobs.index')
        ->with('success', 'Job updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(offerJobs $myJob)
    {
        Gate::authorize('delete', $myJob);
        $myJob->delete();
        return redirect()->route('my-jobs.index')
        ->with('success', 'Job Deleted Successfully!');
    }


}
