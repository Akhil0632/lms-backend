<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    public function show($id)
    {
        try {
            $course = Course::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $course
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'content_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120'
        ]);

        $courseData = $request->only(['name', 'description']);

        if ($request->hasFile('thumbnail')) {
            $courseData['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        if ($request->hasFile('content_file')) {
            $courseData['content_file'] = $request->file('content_file')->store('courses/content', 'public');
        }

        $course = Course::create($courseData);

        return response()->json([
            'success' => true,
            'message' => 'Course created successfully',
            'data' => $course
        ], 201);
    }

    public function update(Request $request, $id)
    {
        try {
            $course = Course::findOrFail($id);

            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|required|string',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'content_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120'
            ]);

            $courseData = $request->only(['name', 'description']);

            if ($request->hasFile('thumbnail')) {
                if ($course->thumbnail) {
                    Storage::disk('public')->delete($course->thumbnail);
                }
                
                $courseData['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
            }

            if ($request->hasFile('content_file')) {
                if ($course->content_file) {
                    Storage::disk('public')->delete($course->content_file);
                }
                
                $courseData['content_file'] = $request->file('content_file')->store('courses/content', 'public');
            }

            $course->update($courseData);

            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully',
                'data' => $course
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $course = Course::findOrFail($id);

            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            
            if ($course->content_file) {
                Storage::disk('public')->delete($course->content_file);
            }

            $course->delete();

            return response()->json([
                'success' => true,
                'message' => 'Course deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }
    }
}
