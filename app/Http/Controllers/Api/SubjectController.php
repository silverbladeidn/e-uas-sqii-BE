<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subjects;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subjects::with('teacher')
            ->withCount(['questions', 'exams'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subjects
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $subject = Subjects::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Subject created successfully',
            'data' => $subject
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $subject = Subjects::with(['questions', 'exams', 'teacher'])->find($id);

        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $subject
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $subject = Subjects::find($id);

        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'sometimes|required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $subject->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Subject updated successfully',
            'data' => $subject
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $subject = Subjects::find($id);

        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found'
            ], 404);
        }

        // Check if subject has related data
        if ($subject->questions()->count() > 0 || $subject->exams()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete subject. It has related questions or exams.'
            ], 422);
        }

        $subject->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subject deleted successfully'
        ]);
    }

    /**
     * Get subjects by teacher ID
     */
    public function getByTeacher($teacherId)
    {
        try {
            $teacher = User::where('id', $teacherId)
                ->where('role', 'teacher')
                ->first();

            if (!$teacher) {
                return response()->json([
                    'success' => false,
                    'message' => 'Guru tidak ditemukan'
                ], 404);
            }

            // Ambil subjects melalui relationship many-to-many
            $subjects = $teacher->subjects;

            return response()->json([
                'success' => true,
                'data' => $subjects,
                'message' => 'Mata pelajaran guru berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil mata pelajaran: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get subject statistics
     */
    public function getStatistics($id)
    {
        $subject = Subjects::withCount([
            'questions',
            'exams',
            'questions as active_questions_count' => function ($query) {
                $query->where('is_active', true);
            },
            'exams as active_exams_count' => function ($query) {
                $query->where('is_active', true);
            }
        ])->find($id);

        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'subject' => $subject,
                'statistics' => [
                    'total_questions' => $subject->questions_count,
                    'active_questions' => $subject->active_questions_count,
                    'total_exams' => $subject->exams_count,
                    'active_exams' => $subject->active_exams_count,
                ]
            ]
        ]);
    }
}
