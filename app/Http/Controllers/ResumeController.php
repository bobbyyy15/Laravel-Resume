<?php

namespace App\Http\Controllers;

use App\Models\Resume; // <-- Use the Resume model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller; // <-- Correct Base Controller import

class ResumeController extends Controller
{
    /**
     * Display the logged-in user's resume/index.blade.php. (Dashboard)
     */
    public function index()
    {
        $user = Auth::user(); // This is now an instance of the Resume model
        // ✅ RENAMED VIEW PATH
        return view('resume.index', compact('user'));
    }

    /**
     * Show the form for editing the resume (resume/edit.blade.php).
     */
    public function edit()
    {
        $user = Auth::user();
        // ✅ RENAMED VIEW PATH
        return view('resume.edit', compact('user'));
    }

    /**
     * Update the resume data (CRUD: Update).
     */
    public function update(Request $request)
    {
        /** @var \App\Models\Resume $user */
        $user = Auth::user();

        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:resumes,email,' . $user->id,
            'summary_qualifications' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:50',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'skills' => 'nullable|string',
            'education_details' => 'nullable|string',
            'organizations_details' => 'nullable|string',
            'languages_details' => 'nullable|string',
        ]);

        // 2. Prepare data for mass update (all text fields)
        $data = $request->only([
            'name', 'email', 'summary_qualifications', 'contact_address', 'contact_phone',
            'linkedin_url', 'behance_url', 'education_details', 'organizations_details',
            'languages_details',
        ]);

        // Convert skills string "a,b,c" to JSON array ["a","b","c"]
        $data['skills'] = json_encode(array_filter(explode(',', $request->skills ?? '')));

        // ✅ ✅ ✅ THIS IS THE FIX ✅ ✅ ✅
        // 3. Handle Profile Picture Upload SEPARATELY
        if ($request->hasFile('profile_picture')) {
            // Delete old picture if it exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            // Store in 'public/uploads' folder
            $path = $request->file('profile_picture')->store('uploads', 'public');
            // Add the new path to our data array
            $data['profile_picture'] = $path;
        }

        // 4. Save all data to the database
        $user->update($data);

        // ✅ RENAMED ROUTE
        return redirect()->route('resume.index')->with('status', 'Resume updated successfully!');
    }

    /**
     * Display the public, read-only resume (resume/show.blade.php).
     */
    public function show(Resume $resume)
    {
        $user = $resume;
        $user->skills_array = json_decode($user->skills, true) ?? [];

        // ✅ RENAMED VIEW PATH
        return view('resume.show', compact('user'));
    }
}
