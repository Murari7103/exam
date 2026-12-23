
@extends('layouts.student')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="student-dashboard">

    {{-- Welcome Banner --}}
    <div class="dashboard-welcome">
        <div class="welcome-content">
            <span class="welcome-label">YOUR PREPARATION JOURNEY</span>

            <h2>Welcome back, {{ auth()->user()->name }}! 👋</h2>

            <p>
                Stay consistent, practice daily and move closer to your dream career.
            </p>

            <a href="#available-tests" class="btn btn-light">
                Explore Mock Tests →
            </a>
        </div>

        <div class="welcome-decoration">S</div>
    </div>

    {{-- Statistics --}}
    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-icon blue">📚</div>
            <span>Target Exam</span>
            <h3>{{ auth()->user()->target_exam ?? 'Not selected' }}</h3>
            <small>Your preparation goal</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">📝</div>
            <span>Available Mock Tests</span>
            <h3>{{ $totalAvailableTests ?? 0 }}</h3>
            <small>Published tests ready to attempt</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">🏆</div>
            <span>Average Score</span>
            <h3>0%</h3>
            <small>Your performance</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">🎯</div>
            <span>Preparation Level</span>
            <h3>Beginner</h3>
            <small>Keep learning every day</small>
        </div>

    </div>


    {{-- Available Mock Tests --}}
    <div class="dashboard-section" id="available-tests">

        <div class="section-heading">
            <div>
                <h3>Explore Mock Tests</h3>
                <p>Practice with exam-oriented tests.</p>
            </div>

            <a href="{{ route('student.mock-tests.index') }}"
               class="view-all-link">
                View All Tests →
            </a>
        </div>

        @if(isset($availableMockTests) && $availableMockTests->isNotEmpty())

            <div class="mock-test-grid">

                @foreach($availableMockTests as $test)

                    <div class="mock-test-card">

                        <div class="mock-test-card-top">
                            <span class="exam-category">
                                {{ $test->exam_category }}
                            </span>

                            <span class="published-label">
                                <span class="status-dot"></span>
                                Available
                            </span>
                        </div>

                        <h4>{{ $test->title }}</h4>

                        <p class="mock-test-description">
                            {{ $test->description
                                ? \Illuminate\Support\Str::limit($test->description, 95)
                                : 'Practice this exam-oriented mock test and evaluate your preparation.' }}
                        </p>

                        <div class="mock-test-meta">

                            <div>
                                <span class="meta-icon">📝</span>
                                <span>{{ $test->questions_count }} Questions</span>
                            </div>

                            <div>
                                <span class="meta-icon">⏱️</span>
                                <span>{{ $test->duration_minutes }} Minutes</span>
                            </div>

                            <div>
                                <span class="meta-icon">🏆</span>
                                <span>{{ $test->total_marks }} Marks</span>
                            </div>

                        </div>

                        <div class="mock-test-card-footer">

                            <a href="{{ route('student.mock-tests.show', $test->id) }}"
                               class="start-test-btn">
                                View Test
                                <span>→</span>
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-state">
                <div class="empty-icon">📖</div>

                <h4>No Mock Tests Available</h4>

                <p>
                    New practice tests will appear here once published by the administrator.
                </p>

                <a href="{{ route('student.mock-tests.index') }}"
                   class="btn btn-outline-primary btn-sm mt-3">
                    Browse Mock Tests
                </a>
            </div>

        @endif

    </div>


    {{-- Recent Activity --}}
    <div class="dashboard-section" id="recent-activity">

        <div class="section-heading">
            <div>
                <h3>Recent Activity</h3>
                <p>Your latest learning activities.</p>
            </div>
        </div>

        <div class="empty-state">
            <div class="empty-icon">📊</div>

            <h4>No activity yet</h4>

            <p>Your test attempts and results will be displayed here.</p>
        </div>

    </div>

</div>


<style>

.student-dashboard {
    width: 100%;
}

/* Welcome Banner */

.dashboard-welcome {
    min-height: 220px;
    padding: 35px 40px;
    border-radius: 16px;
    background: linear-gradient(120deg, #172554, #2563eb);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    margin-bottom: 25px;
}

.welcome-label {
    color: #bfdbfe;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.welcome-content h2 {
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 800;
    margin: 12px 0;
}

.welcome-content p {
    color: #dbeafe;
    font-size: 13px;
    margin-bottom: 20px;
}

.welcome-content .btn {
    font-size: 12px;
    font-weight: 700;
    padding: 11px 17px;
    border-radius: 7px;
}

.welcome-decoration {
    font-size: 175px;
    font-weight: 900;
    color: rgba(255,255,255,.08);
    line-height: 1;
    padding-right: 30px;
}

/* Statistics */

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 28px;
}

.stat-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 12px;
    padding: 20px;
    min-width: 0;
}

.stat-icon {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    margin-bottom: 15px;
    font-size: 17px;
}

.stat-icon.blue { background: #dbeafe; }
.stat-icon.orange { background: #ffedd5; }
.stat-icon.green { background: #dcfce7; }
.stat-icon.purple { background: #ede9fe; }

.stat-card span {
    color: #64748b;
    font-size: 12px;
}

.stat-card h3 {
    color: #172554;
    font-size: 19px;
    font-weight: 800;
    margin: 7px 0;
    overflow-wrap: anywhere;
}

.stat-card small {
    font-size: 11px;
    color: #94a3b8;
}

/* Sections */

.dashboard-section {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 13px;
    padding: 23px;
    margin-bottom: 22px;
}

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.section-heading h3 {
    color: #172554;
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 5px;
}

.section-heading p {
    color: #64748b;
    font-size: 12px;
    margin: 0;
}

.view-all-link {
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

.view-all-link:hover {
    color: #1d4ed8;
}

/* Mock Test Cards */

.mock-test-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
}

.mock-test-card {
    border: 1px solid #e8edf5;
    border-radius: 12px;
    padding: 19px;
    min-width: 0;
    transition: all .25s ease;
    display: flex;
    flex-direction: column;
    background: #fff;
}

.mock-test-card:hover {
    border-color: #93c5fd;
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(37, 99, 235, .08);
}

.mock-test-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.exam-category {
    background: #eff6ff;
    color: #2563eb;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 800;
}

.published-label {
    color: #15803d;
    font-size: 10px;
    font-weight: 700;
}

.status-dot {
    display: inline-block;
    height: 7px;
    width: 7px;
    border-radius: 50%;
    background: #22c55e;
    margin-right: 4px;
}

.mock-test-card h4 {
    color: #172554;
    font-size: 15px;
    font-weight: 800;
    line-height: 1.5;
    margin-bottom: 9px;
}

.mock-test-description {
    font-size: 12px;
    color: #64748b;
    line-height: 1.6;
    min-height: 39px;
    margin-bottom: 17px;
}

.mock-test-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 13px;
    padding: 13px 0;
    border-top: 1px solid #eef2f7;
    border-bottom: 1px solid #eef2f7;
    margin-top: auto;
}

.mock-test-meta div {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #64748b;
    font-size: 10px;
}

.meta-icon {
    font-size: 12px;
}

.mock-test-card-footer {
    margin-top: 15px;
}

.start-test-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #2563eb;
    color: #fff;
    padding: 10px 13px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: background .2s ease;
}

.start-test-btn:hover {
    background: #1d4ed8;
    color: #fff;
}

.start-test-btn span {
    font-size: 17px;
}

/* Empty State */

.empty-state {
    padding: 32px 15px;
    text-align: center;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 10px;
}

.empty-icon {
    font-size: 30px;
    margin-bottom: 10px;
}

.empty-state h4 {
    color: #172554;
    font-size: 14px;
    font-weight: 700;
}

.empty-state p {
    font-size: 12px;
    color: #64748b;
    margin: 5px 0 0;
}

/* Responsive */

@media (max-width: 1100px) {
    .dashboard-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .mock-test-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 576px) {
    .dashboard-welcome {
        padding: 25px 20px;
    }

    .welcome-decoration {
        display: none;
    }

    .dashboard-stats {
        gap: 10px;
    }

    .stat-card {
        padding: 14px;
    }

    .dashboard-section {
        padding: 16px;
    }

    .mock-test-grid {
        grid-template-columns: 1fr;
    }

    .section-heading {
        align-items: flex-start;
    }
}

</style>

@endsection
