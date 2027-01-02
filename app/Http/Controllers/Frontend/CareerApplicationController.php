<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerApplication;
use Illuminate\Http\Request;

class CareerApplicationController extends Controller
{
    public function apply(Request $request)
    {
        $validated = $request->validate([
            'career_id' => [
                'required',
                'integer',
                'exists:careers,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'cv' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],
        ]);

        $career = Career::findOrFail($validated['career_id']);

        if (!$career->is_published) {
            abort(404);
        }

        // Store CV privately in storage/app/private/career-cvs
        $cvPath = $request->file('cv')->store('career-cvs');

        CareerApplication::create([
            'career_id' => $career->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'cv_path' => $cvPath,
        ]);

        return back()->with(
            'success',
            'Your application has been submitted successfully!'
        );
    }
}
