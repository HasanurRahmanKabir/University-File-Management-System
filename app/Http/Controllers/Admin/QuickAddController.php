<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Department;
use App\Models\Semester;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class QuickAddController extends Controller
{
    public function store(Request $request)
    {
        try {
            $type = $request->input('type');

        switch ($type) {
            case 'department':
                $validated = $request->validate([
                    'name' => 'required|string|max:255|unique:departments,name',
                    'code' => 'required|string|max:50|unique:departments,code',
                ]);
                $item = Department::create($validated);
                return response()->json(['id' => $item->id, 'name' => $item->name, 'message' => 'Department added!']);

            case 'semester':
                $validated = $request->validate([
                    'name' => 'required|string|max:255|unique:semesters,name',
                ]);
                $validated['is_active'] = true;
                $item = Semester::create($validated);
                return response()->json(['id' => $item->id, 'name' => $item->name, 'message' => 'Semester added!']);

            case 'category':
                $validated = $request->validate([
                    'name' => 'required|string|max:255|unique:categories,name',
                    'description' => 'required|string|max:500',
                ]);
                $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
                $validated['is_active'] = true;
                $item = Category::create($validated);
                return response()->json(['id' => $item->id, 'name' => $item->name, 'message' => 'Category added!']);

            case 'subcategory':
                $validated = $request->validate([
                    'department_id' => 'required|exists:departments,id',
                    'name' => 'required|string|max:255',
                ]);
                $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
                $item = Subcategory::create($validated);
                return response()->json(['id' => $item->id, 'name' => $item->name, 'message' => 'Subcategory added!']);

            case 'course':
                $semId = $request->input('semester_id');
                if ($semId && !is_numeric($semId)) {
                    $semId = Semester::where('name', $semId)->value('id');
                    $request->merge(['semester_id' => $semId]);
                }
                $validated = $request->validate([
                    'course_code' => 'required|string|max:50|unique:courses,course_code',
                    'title' => 'required|string|max:255',
                    'semester_id' => 'required|exists:semesters,id',
                ]);
                $validated['is_active'] = true;
                $item = Course::create($validated);
                return response()->json(['id' => $item->id, 'name' => $item->course_code . ' — ' . $item->title, 'message' => 'Course added!']);

            default:
                return response()->json(['message' => 'Invalid quick-add type.'], 422);
        }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
