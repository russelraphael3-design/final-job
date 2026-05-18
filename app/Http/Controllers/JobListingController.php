<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;

class JobListingController extends Controller
{
    public function index()
    {
        $jobs= \App\Models\JobListing::all();
        return view('jobs.index', compact('jobs'));
    }
    public function show(JobListing $jobListing)
    {
        return view('jobs.show', compact('jobListing'));
    }
}
