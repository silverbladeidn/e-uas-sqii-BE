<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exams;
use App\Models\Subjects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Ambil parameter with_questions dari query string
            $withQuestions = $request->get('with_questions', false);

            $query = Exams::with(['subject']);

            // Jika diminta with questions, load questions juga
            if ($withQuestions) {
                $query->with(['questions' => function ($q) {
                    $q->orderBy('order', 'asc');
                }]);
            }

            // Jika user adalah teacher, hanya tampilkan exam yang mereka buat
            if (Auth::user()->role === 'teacher') {
                $query->where('teacher_id', Auth::id());
            }

            $exams = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $exams,
                'message' => 'Data ujian berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data ujian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'subject_id' => 'required|exists:subjects,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
                'duration' => 'required|integer|min:1'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Untuk teacher, validasi apakah subject tersebut diampu olehnya
            if (Auth::user()->role === 'teacher') {
                $teacherSubject = Auth::user()->subject;

                if (!$teacherSubject || $teacherSubject->id != $request->subject_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak mengampu mata pelajaran ini'
                    ], 403);
                }
            }

            $exam = Exams::create([
                'teacher_id' => Auth::id(),
                'subject_id' => $request->subject_id,
                'title' => $request->title,
                'description' => $request->description,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'duration' => $request->duration,
                'is_published' => false
            ]);

            $exam->load(['subject', 'questions']);

            return response()->json([
                'success' => true,
                'data' => $exam,
                'message' => 'Ujian berhasil dibuat'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat ujian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $exam = Exams::find($id);

            if (!$exam) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ujian tidak ditemukan'
                ], 404);
            }

            // Authorization check
            if (Auth::user()->role === 'teacher' && $exam->teacher_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk mengedit ujian ini'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'subject_id' => 'required|exists:subjects,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
                'duration' => 'required|integer|min:1'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Untuk teacher, validasi subject
            if (Auth::user()->role === 'teacher') {
                $teacherSubject = Auth::user()->subject;

                if (!$teacherSubject || $teacherSubject->id != $request->subject_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak mengampu mata pelajaran ini'
                    ], 403);
                }
            }

            $exam->update([
                'subject_id' => $request->subject_id,
                'title' => $request->title,
                'description' => $request->description,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'duration' => $request->duration
            ]);

            $exam->load(['subject']);

            return response()->json([
                'success' => true,
                'data' => $exam,
                'message' => 'Ujian berhasil diupdate'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate ujian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $exam = Exams::find($id);

            if (!$exam) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ujian tidak ditemukan'
                ], 404);
            }

            // Authorization check
            if (Auth::user()->role === 'teacher' && $exam->teacher_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk menghapus ujian ini'
                ], 403);
            }

            $exam->delete();

            return response()->json([
                'success' => true,
                'message' => 'Ujian berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus ujian: ' . $e->getMessage()
            ], 500);
        }
    }
}
