<?php

namespace Database\Seeders;

use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\offerJobs;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name'=>'Shubham Fernandes',
            'email'=>'shubham@test.com']);

        // Create 300 users
        User::factory(300)->create();

        // Shuffle and create 20 employers
        $users = User::all()->shuffle();
        for ($i = 0; $i < 20; $i++) {
            Employer::factory()->create([
                'user_id' => $users->pop()->id,
            ]);
        }

        // Get all employers
        $employers = Employer::all();

        // Create 100 offer jobs with valid employer_id
        for ($i = 0; $i < 100; $i++) {
            offerJobs::factory()->create([
                'employer_id' => $employers->random()->id,  // Make sure this is assigned
            ]);
        }

        foreach ($users as $user) {
            $jobs = offerJobs::inRandomOrder()->take(rand(0, 4))->get();

            foreach ($jobs as $job) {
                JobApplication::factory()->create([
                    'job_id' => $job->id,
                    'user_id' => $user->id
                ]);
            }
        }
    }
}
