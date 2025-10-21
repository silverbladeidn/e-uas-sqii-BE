<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Questions;
use App\Models\Exams;
use App\Models\QuestionOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    // GET /questions
    public function index()
    {
        $questions = Questions::with('options')->get();
        return response()->json($questions);
    }

    // POST /questions
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'type' => 'required|in:multiple_choice,essay,true_false,matching',
            'question_text' => 'required|string',
            'image' => 'nullable|string',
            'options' => 'nullable|array',
            'options.*.option_text' => 'nullable|string',
            'options.*.option_image' => 'nullable|string',
            'options.*.is_correct' => 'boolean',
            'options.*.match_key' => 'nullable|string',
        ]);

        // Dapatkan data exam untuk mengambil subject_id
        $exam = Exams::findOrFail($validated['exam_id']);

        // Authorization: Pastikan teacher hanya bisa buat soal untuk exam miliknya
        if (Auth::user()->role === 'teacher' && $exam->teacher_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menambah soal di ujian ini'
            ], 403);
        }

        $question = Questions::create([
            'teacher_id' => Auth::id(),
            'exams_id' => $validated['exam_id'],    // dari input exam_id
            'subject_id' => $exam->subject_id,      // ambil dari exam->subject_id
            'type' => $validated['type'],
            'question_text' => $validated['question_text'],
            'image' => $validated['image'] ?? null,
        ]);

        if (!empty($validated['options'])) {
            foreach ($validated['options'] as $opt) {
                QuestionOptions::create([
                    'question_id' => $question->id,
                    'option_text' => $opt['option_text'] ?? null,
                    'option_image' => $opt['option_image'] ?? null,
                    'is_correct' => $opt['is_correct'] ?? false,
                    'match_key' => $opt['match_key'] ?? null,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $question->load('options'),
            'message' => 'Soal berhasil dibuat'
        ], 201);
    }

    // GET /questions/{id}
    public function show($id)
    {
        $question = Questions::with('options')->findOrFail($id);
        return response()->json($question);
    }

    // PUT /questions/{id}
    public function update(Request $request, $id)
    {
        $question = Questions::findOrFail($id);

        $validated = $request->validate([
            'exam_id' => 'sometimes|exists:exams,id',
            'type' => 'sometimes|in:multiple_choice,essay,true_false,matching',
            'question_text' => 'sometimes|string',
            'image' => 'nullable|string',
            'options' => 'nullable|array',
            'options.*.id' => 'sometimes|exists:question_options,id',
            'options.*.option_text' => 'nullable|string',
            'options.*.option_image' => 'nullable|string',
            'options.*.is_correct' => 'boolean',
            'options.*.match_key' => 'nullable|string',
        ]);

        $question->update($validated);

        if (isset($validated['options'])) {
            foreach ($validated['options'] as $opt) {
                if (isset($opt['id'])) {
                    // update existing option
                    $option = QuestionOptions::find($opt['id']);
                    $option?->update($opt);
                } else {
                    // add new option
                    QuestionOptions::create([
                        'question_id' => $question->id,
                        'option_text' => $opt['option_text'] ?? null,
                        'option_image' => $opt['option_image'] ?? null,
                        'is_correct' => $opt['is_correct'] ?? false,
                        'match_key' => $opt['match_key'] ?? null,
                    ]);
                }
            }
        }

        return response()->json($question->load('options'));
    }

    // DELETE /questions/{id}
    public function destroy($id)
    {
        $question = Questions::findOrFail($id);
        $question->delete();

        return response()->json(['message' => 'Question deleted successfully']);
    }

    public function getByExam($examId)
    {
        try {
            $exam = Exams::find($examId);
            if (!$exam) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ujian tidak ditemukan'
                ], 404);
            }

            // Authorization
            if (Auth::user()->role === 'teacher' && $exam->teacher_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk melihat soal ujian ini'
                ], 403);
            }

            // Get questions melalui relationship many-to-many
            $questions = $exam->questions()
                ->with(['options'])
                ->get();

            return response()->json([
                'success' => true,
                'data' => $questions,
                'message' => 'Data soal berhasil diambil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data soal: ' . $e->getMessage()
            ], 500);
        }
    }
}
