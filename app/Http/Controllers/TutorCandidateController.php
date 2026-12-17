<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class TutorCandidateController extends Controller
{
    public function create(): View
    {
        return view('auth.tutor-anketa');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:today'],

            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],

            'city' => ['nullable', 'string', 'max:150'],
            'timezone' => [
                'nullable',
                Rule::in([
                    'Europe/Kaliningrad',
                    'Europe/Moscow',
                    'Europe/Samara',
                    'Asia/Yekaterinburg',
                    'Asia/Omsk',
                    'Asia/Krasnoyarsk',
                    'Asia/Irkutsk',
                    'Asia/Yakutsk',
                    'Asia/Vladivostok',
                    'Asia/Magadan',
                    'Asia/Kamchatka',
                ]),
            ],

            'education' => ['nullable', 'string', 'max:1500'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:80'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'desired_price' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'lesson_duration' => ['nullable', Rule::in([30, 45, 60, 90])],
            'resume_url' => ['nullable', 'url', 'max:2048'],

            'documents' => ['nullable', 'array', 'max:5'],
            'documents.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],

            'legal_consent' => ['accepted'],
        ]);

        $storedPaths = [];

        try {
            $candidateId = DB::transaction(function () use ($validated, $request, &$storedPaths) {
                $now = now();

                $candidateId = DB::table('tutor_candidates')->insertGetId([
                    'first_name' => $validated['first_name'],
                    'middle_name' => $validated['middle_name'] ?? null,
                    'last_name' => $validated['last_name'],
                    'birth_date' => $validated['birth_date'],

                    'email' => mb_strtolower($validated['email']),
                    'phone' => $validated['phone'] ?? null,

                    'city' => $validated['city'] ?? null,
                    'timezone' => $validated['timezone'] ?? null,

                    'education' => $validated['education'] ?? null,
                    'experience_years' => $validated['experience_years'] ?? null,
                    'bio' => $validated['bio'] ?? null,
                    'desired_price' => $validated['desired_price'] ?? null,
                    'lesson_duration' => $validated['lesson_duration'] ?? null,
                    'resume_url' => $validated['resume_url'] ?? null,

                    'status' => 'pending_review',
                    'submitted_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($request->file('documents', []) as $file) {
                    $path = $file->store(
                        "tutor-candidates/{$candidateId}",
                        'local'
                    );

                    $storedPaths[] = $path;

                    DB::table('tutor_candidate_documents')->insert([
                        'tutor_candidate_id' => $candidateId,
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                        'document_type' => 'other',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                return $candidateId;
            });
        } catch (Throwable $exception) {
            // Если запись в БД не удалась, удаляем уже сохранённые файлы.
            if ($storedPaths !== []) {
                Storage::disk('local')->delete($storedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->route('tutor.register')
            ->with(
                'success',
                'Спасибо! Мы получили вашу анкету и рассмотрим её. Если результат будет положительным, мы свяжемся с вами и пригласим на собеседование.'
            );
    }
}