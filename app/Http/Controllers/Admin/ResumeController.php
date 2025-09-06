<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    public function index()
    {
        $resumes = Resume::searchable(['full_name', 'email', 'phone', 'user:name', 'job:title'])
        ->filter(['status', 'user:name', 'job:title'])->latest()->paginate(10);
        return view('admin.resume.index', compact('resumes'));
    }

    public function show($id)
    {
        $data = Resume::findOrFail($id);
        return view('admin.resume.show', compact('data'));
    }

    public function destroy($id)
    {
        $resume = Resume::findOrFail($id);

        if($resume->resume) {
            $filePath = public_path('resumes/' . $resume->resume);
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        $resume->delete();
        $notify[] = ['success', 'Resume deleted successfully'];
        return redirect()->route('admin.resumes.index')->withNotify($notify);
    }
}
