<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Career;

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
    public function blogs()
    {
        return view('frontend.blogs');
    }
    public function leadershipBoard()
    {
        return view('frontend.leadership_board');
    }
    public function contactUs()
    {
        return view('frontend.contact-us');
    }
    public function emicalculator()
    {
        return view('frontend.emi-calculator');
    }
    public function rera()
    {
        return view('frontend.rera');
    }
    public function termsandconditions()
    {
        return view('frontend.terms-and-conditions');
    }
    public function Privacypolicy()
    {
        return view('frontend.Privacy-Policy');
    }
    public function disclaimer()
    {
        return view('frontend.disclaimer');
    }
    // public function careers()
    // {
    //     $career = Career::with('category')
    //         ->where('id', 1)
    //         ->where('is_published', true)
    //         // ->firstOrFail();
    //         ->first();
    //     return view('frontend.careers', compact('career'));
    // }
    
public function careers()
{
    $careers = \App\Models\Career::with('category')
        ->where('is_published', 1)
        ->latest()
        ->get();

      return view('frontend.careers', compact('careers'));
}
public function careerDetails($slug)
{
    $career = \App\Models\Career::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    return view('frontend.career-details', compact('career'));
}
}
