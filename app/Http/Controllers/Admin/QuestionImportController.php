<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class QuestionImportController extends Controller
{
    /**
     * Display CSV import page.
     */
    public function index(): View
    {
        return view('admin.questions.import');
    }

    /**
     * Download CSV template.
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'question_text',
            'option_a',
            'option_b',
            'option_c',
            'option_d',
            'correct_answer',
            'explanation',
            'exam_category',
            'subject',
            'topic',
            'difficulty',
            'marks',
            'negative_marks',
        ];

        $sample = [
            'Who is known as the chief architect of the Constitution of India?',
            'Mahatma Gandhi',
            'Dr. B. R. Ambedkar',
            'Jawaharlal Nehru',
            'Sardar Vallabhbhai Patel',
            'B',
            'Dr. B. R. Ambedkar chaired the Drafting Committee.',
            'SSC CGL',
            'General Awareness',
            'Indian Constitution',
            'easy',
            '1',
            '0.25',
        ];

        return response()->streamDownload(function () use ($headers, $sample) {
            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $headers);
            fputcsv($output, $sample);

            fclose($output);
        }, 'stenoveer-question-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Import questions from CSV.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:10240',
            ],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return back()->with('error', 'Unable to read the uploaded CSV file.');
        }

        $headers = fgetcsv($handle);

        if (!$headers) {
            fclose($handle);
            return back()->with('error', 'The CSV file is empty.');
        }

        // Remove UTF-8 BOM and normalize header names.
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $headers = array_map(
            fn($header) => strtolower(trim((string) $header)),
            $headers
        );

        $requiredHeaders = [
            'question_text',
            'option_a',
            'option_b',
            'option_c',
            'option_d',
            'correct_answer',
            'exam_category',
            'subject',
            'difficulty',
            'marks',
            'negative_marks',
        ];

        $missingHeaders = array_diff($requiredHeaders, $headers);

        if (!empty($missingHeaders)) {
            fclose($handle);

            return back()->with(
                'error',
                'Missing CSV columns: ' . implode(', ', $missingHeaders)
            );
        }

        if (count($headers) !== count(array_unique($headers))) {
            fclose($handle);

            return back()->with('error', 'Duplicate column names found in the CSV header.');
        }

        $allowedHeaders = [
            ...$requiredHeaders,
            'explanation',
            'topic',
        ];

        $unknownHeaders = array_diff($headers, $allowedHeaders);

        if (!empty($unknownHeaders)) {
            fclose($handle);

            return back()->with(
                'error',
                'Unknown CSV columns: ' . implode(', ', $unknownHeaders)
            );
        }

        $imported = 0;
        $duplicates = 0;
        $invalid = 0;
        $failed = 0;
        $errors = [];
        $rowNumber = 1;

        while (($values = fgetcsv($handle)) !== false) {
            $rowNumber++;

            // Skip completely empty rows.
            if (count($values) === 1 && trim((string) $values[0]) === '') {
                continue;
            }

            if (count($values) !== count($headers)) {
                $invalid++;
                $errors[] = "Row {$rowNumber}: Column count does not match the header.";
                continue;
            }

            $row = array_combine($headers, $values);

            if ($row === false) {
                $invalid++;
                $errors[] = "Row {$rowNumber}: Unable to read row data.";
                continue;
            }

            $row = array_map(
                fn($value) => is_string($value) ? trim($value) : $value,
                $row
            );

            $validator = Validator::make($row, [
                'question_text' => ['required', 'string'],
                'option_a' => ['required', 'string'],
                'option_b' => ['required', 'string'],
                'option_c' => ['required', 'string'],
                'option_d' => ['required', 'string'],
                'correct_answer' => ['required', 'in:A,B,C,D'],
                'explanation' => ['nullable', 'string'],
                'exam_category' => ['required', 'string', 'max:255'],
                'subject' => ['required', 'string', 'max:255'],
                'topic' => ['nullable', 'string', 'max:255'],
                'difficulty' => ['required', 'in:easy,medium,hard'],
                'marks' => ['required', 'numeric', 'min:0'],
                'negative_marks' => ['required', 'numeric', 'min:0'],
            ]);

            if ($validator->fails()) {
                $invalid++;
                $errors[] = "Row {$rowNumber}: " .
                    implode(' ', $validator->errors()->all());
                continue;
            }

            // Duplicate check: same exam category and question text.
            $duplicate = Question::where('exam_category', $row['exam_category'])
                ->whereRaw('LOWER(TRIM(question_text)) = ?', [
                    mb_strtolower(trim($row['question_text']))
                ])
                ->exists();

            if ($duplicate) {
                $duplicates++;
                $errors[] = "Row {$rowNumber}: Duplicate question skipped.";
                continue;
            }

            try {
                DB::transaction(function () use ($row) {
                    Question::create([
                        'question_text' => $row['question_text'],
                        'option_a' => $row['option_a'],
                        'option_b' => $row['option_b'],
                        'option_c' => $row['option_c'],
                        'option_d' => $row['option_d'],
                        'correct_answer' => strtoupper($row['correct_answer']),
                        'explanation' => $row['explanation'] ?? null,
                        'exam_category' => $row['exam_category'],
                        'subject' => $row['subject'],
                        'topic' => $row['topic'] ?? null,
                        'difficulty' => strtolower($row['difficulty']),
                        'marks' => $row['marks'],
                        'negative_marks' => $row['negative_marks'],
                        'is_active' => true,
                        'created_by' => auth()->id(),
                    ]);
                });

                $imported++;
            } catch (Throwable $exception) {
                $failed++;
                $errors[] = "Row {$rowNumber}: Database import failed.";
            }
        }

        fclose($handle);

        return redirect()
            ->route('admin.questions.import')
            ->with('import_report', [
                'imported' => $imported,
                'duplicates' => $duplicates,
                'invalid' => $invalid,
                'failed' => $failed,
                'errors' => array_slice($errors, 0, 100),
            ]);
    }
}
