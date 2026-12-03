<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('frontend.home');
    }
    public function aboutUs(): View
    {
        return view('frontend.about-us');
    }
     public function projects(): View
    {
        return view('frontend.projects');
    }
    public function ourCommunities()
    {
        return view('frontend.our-communities');
    }
    public function recentlyCompletedProjects()
    {
        return view('frontend.recently-completed-projects');
    }
     public function contactUs()
    {
        return view('frontend.contact-us');
    }
}