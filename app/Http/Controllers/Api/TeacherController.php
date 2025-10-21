<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subjects;
use App\Models\Exams;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    /**
     * Get subject taught by the authenticated teacher
     */
    public function getTeacherSubject(Request $request)
    {
        try {
            $teacher = Auth::user();

            if ($teacher->role !== 'teacher') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya guru yang dapat mengakses ini'
                ], 403);
            }

            // Ambil subject yang diampu oleh guru ini
            $subject = $teacher->subject;

            return response()->json([
                'success' => true,
                'data' => $subject, // Bisa null jika tidak ada subject
                'message' => 'Mata pelajaran yang diampu berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data mata pelajaran: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get exams created by the authenticated teacher
     */
    public function getTeacherExams(Request $request)
    {
        try {
            $teacher = Auth::user();

            if ($teacher->role !== 'teacher') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya guru yang dapat mengakses ini'
                ], 403);
            }

            $withQuestions = $request->get('with_questions', false);

            $query = Exams::where('teacher_id', $teacher->id)
                ->with(['subject']);

            if ($withQuestions) {
                $query->with(['questions' => function ($q) {
                    $q->orderBy('order', 'asc');
                }]);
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
     * Get teacher profile
     */
    public function getProfile(Request $request)
    {
        try {
            $teacher = Auth::user();

            if ($teacher->role !== 'teacher') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya guru yang dapat mengakses ini'
                ], 403);
            }

            // Load subject dengan query baru
            $teacherWithSubject = User::with('subject')->find($teacher->id);

            return response()->json([
                'success' => true,
                'data' => $teacherWithSubject,
                'message' => 'Profile guru berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get teacher statistics
     */
    public function getStatistics(Request $request)
    {
        try {
            $teacher = Auth::user();

            if ($teacher->role !== 'teacher') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya guru yang dapat mengakses ini'
                ], 403);
            }

            $totalExams = Exams::where('teacher_id', $teacher->id)->count();
            $publishedExams = Exams::where('teacher_id', $teacher->id)
                ->where('is_published', true)
                ->count();
            $upcomingExams = Exams::where('teacher_id', $teacher->id)
                ->where('start_time', '>', now())
                ->count();
            $ongoingExams = Exams::where('teacher_id', $teacher->id)
                ->where('start_time', '<=', now())
                ->where('end_time', '>=', now())
                ->count();

            // Ambil subject teacher
            $teacherSubject = Subjects::where('teacher_id', $teacher->id)->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_exams' => $totalExams,
                    'published_exams' => $publishedExams,
                    'upcoming_exams' => $upcomingExams,
                    'ongoing_exams' => $ongoingExams,
                    'subject' => $teacherSubject
                ],
                'message' => 'Statistik guru berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik: ' . $e->getMessage()
            ], 500);
        }
    }
}
