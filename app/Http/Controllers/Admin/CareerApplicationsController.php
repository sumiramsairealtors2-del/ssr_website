<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use Illuminate\Support\Facades\Storage;

class CareerApplicationsController extends Controller
{
    public function index()
    {
        $applications = CareerApplication::with('career')
            ->latest()
            ->paginate(15);

        return view(
            'admin.career-applications.index',
            compact('applications')
        );
    }

    public function downloadCv(CareerApplication $application)
    {
        abort_unless(
            Storage::disk('local')->exists($application->cv_path),
            404
        );

        return Storage::disk('local')->download(
            $application->cv_path
        );
    }

    public function destroy(CareerApplication $application)
    {
        Storage::disk('local')->delete($application->cv_path);

        $application->delete();

        return redirect()
            ->route('admin.career-applications.index')
            ->with('success', 'Application deleted successfully.');
    }
}
