<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MockTest;
use Illuminate\Http\Request;

class MockTestController extends Controller
{
    /**
     * Display published mock tests.
     */
    public function index(Request $request)
    {
        $query = MockTest::where('is_published', true)
            ->withCount('questions');

        if ($request->filled('exam_category')) {
            $query->where('exam_category', $request->exam_category);
        }

        $mockTests = $query->latest()
            ->paginate(12)
            ->withQueryString();

        return view('student.mock-tests.index', compact('mockTests'));
    }

    /**
     * Display mock test instructions.
     */
    public function show(MockTest $mockTest)
    {
        abort_unless($mockTest->is_published, 404);

        $mockTest->loadCount('questions');

        return view('student.mock-tests.show', compact('mockTest'));
    }
}
