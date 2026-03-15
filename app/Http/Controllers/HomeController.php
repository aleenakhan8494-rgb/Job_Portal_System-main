<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredJobs = Job::active()->recent()->take(6)->get();
        return view('welcome', compact('featuredJobs'));
    }
}
