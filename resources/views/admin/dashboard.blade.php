
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="container-fluid py-4 stenoveer-dashboard">

    {{-- Welcome Header --}}
    <div class="dashboard-welcome mb-4">
        <div>
            <span class="welcome-label">ADMINISTRATION OVERVIEW</span>
            <h2>Welcome back, Administrator! 👋</h2>
            <p>Here's what's happening with your examination platform today.</p>
        </div>

        <div class="welcome-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('d M Y') }}
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-blue">
                <div class="stat-top">
                    <div>
                        <span>Total Students</span>
                        <h3>12,845</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                </div>
                <div class="stat-bottom">
                    <span class="trend-positive"><i class="bi bi-arrow-up"></i> 12.8%</span>
                    <span>vs last month</span>
                </div>
                <div class="stat-decoration"></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-purple">
                <div class="stat-top">
                    <div>
                        <span>Total Mock Tests</span>
                        <h3>248</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-journal-check"></i></div>
                </div>
                <div class="stat-bottom">
                    <span class="trend-positive"><i class="bi bi-arrow-up"></i> 8.4%</span>
                    <span>vs last month</span>
                </div>
                <div class="stat-decoration"></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-orange">
                <div class="stat-top">
                    <div>
                        <span>Question Bank</span>
                        <h3>18,520</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-patch-question"></i></div>
                </div>
                <div class="stat-bottom">
                    <span class="trend-positive"><i class="bi bi-arrow-up"></i> 15.2%</span>
                    <span>vs last month</span>
                </div>
                <div class="stat-decoration"></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-green">
                <div class="stat-top">
                    <div>
                        <span>Test Attempts</span>
                        <h3>36,490</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
                <div class="stat-bottom">
                    <span class="trend-positive"><i class="bi bi-arrow-up"></i> 18.6%</span>
                    <span>vs last month</span>
                </div>
                <div class="stat-decoration"></div>
            </div>
        </div>

    </div>

    {{-- Secondary Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon text-success bg-success-subtle">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span>Published Tests</span>
                    <h4>186</h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon text-warning bg-warning-subtle">
                    <i class="bi bi-file-earmark"></i>
                </div>
                <div>
                    <span>Draft Tests</span>
                    <h4>62</h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon text-info bg-info-subtle">
                    <i class="bi bi-person-plus"></i>
                </div>
                <div>
                    <span>New Students Today</span>
                    <h4>124</h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon text-danger bg-danger-subtle">
                    <i class="bi bi-lightning-charge"></i>
                </div>
                <div>
                    <span>Attempts Today</span>
                    <h4>856</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Charts --}}
    <div class="row g-4 mb-4">

        <div class="col-12 col-xl-8">
            <div class="dashboard-panel h-100">
                <div class="panel-header">
                    <div>
                        <h5>Platform Activity</h5>
                        <p>Student registrations and test attempts</p>
                    </div>
                    <span class="demo-label">DEMO DATA</span>
                </div>

                <div class="chart-container">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="dashboard-panel h-100">
                <div class="panel-header">
                    <div>
                        <h5>Exam Categories</h5>
                        <p>Distribution of mock tests</p>
                    </div>
                    <span class="demo-label">DEMO DATA</span>
                </div>

                <div class="category-chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>

                <div class="category-legend">
                    <div><span class="legend-dot legend-blue"></span> SSC <strong>45%</strong></div>
                    <div><span class="legend-dot legend-purple"></span> Railway <strong>25%</strong></div>
                    <div><span class="legend-dot legend-orange"></span> State Exams <strong>20%</strong></div>
                    <div><span class="legend-dot legend-green"></span> Others <strong>10%</strong></div>
                </div>
            </div>
        </div>

    </div>

    {{-- Quick Actions --}}
    <div class="dashboard-panel mb-4">
        <div class="panel-header">
            <div>
                <h5>Quick Actions</h5>
                <p>Frequently used administration tools</p>
            </div>
        </div>

        <div class="row g-3">

            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.mock-tests.create') }}" class="quick-action-card">
                    <div class="quick-icon quick-blue"><i class="bi bi-plus-circle"></i></div>
                    <div>
                        <h6>Create Mock Test</h6>
                        <p>Build a new examination</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.questions.create') }}" class="quick-action-card">
                    <div class="quick-icon quick-purple"><i class="bi bi-patch-question"></i></div>
                    <div>
                        <h6>Add Question</h6>
                        <p>Add to question bank</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.questions.import') }}" class="quick-action-card">
                    <div class="quick-icon quick-orange"><i class="bi bi-file-earmark-arrow-up"></i></div>
                    <div>
                        <h6>Import Questions</h6>
                        <p>Upload questions using CSV</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.mock-tests.index') }}" class="quick-action-card">
                    <div class="quick-icon quick-green"><i class="bi bi-collection"></i></div>
                    <div>
                        <h6>Manage Mock Tests</h6>
                        <p>View and manage tests</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>
            </div>

        </div>
    </div>

    {{-- Recent Tests and Activity --}}
    <div class="row g-4 mb-4">

        <div class="col-12 col-xl-7">
            <div class="dashboard-panel h-100">
                <div class="panel-header">
                    <div>
                        <h5>Popular Mock Tests</h5>
                        <p>Most attempted examinations</p>
                    </div>
                    <a href="{{ route('admin.mock-tests.index') }}" class="panel-link">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table dashboard-table align-middle">
                        <thead>
                            <tr>
                                <th>Mock Test</th>
                                <th>Category</th>
                                <th>Attempts</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="test-name">
                                        <div class="test-avatar avatar-blue">S</div>
                                        <div><strong>SSC CGL Tier 1</strong><small>100 Questions</small></div>
                                    </div>
                                </td>
                                <td>SSC</td>
                                <td>8,450</td>
                                <td><span class="status-pill status-published">Published</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="test-name">
                                        <div class="test-avatar avatar-purple">R</div>
                                        <div><strong>RRB NTPC Practice</strong><small>100 Questions</small></div>
                                    </div>
                                </td>
                                <td>Railway</td>
                                <td>6,280</td>
                                <td><span class="status-pill status-published">Published</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="test-name">
                                        <div class="test-avatar avatar-orange">B</div>
                                        <div><strong>BPSC Prelims</strong><small>150 Questions</small></div>
                                    </div>
                                </td>
                                <td>State Exams</td>
                                <td>4,120</td>
                                <td><span class="status-pill status-published">Published</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="test-name">
                                        <div class="test-avatar avatar-green">C</div>
                                        <div><strong>SSC CHSL Practice</strong><small>100 Questions</small></div>
                                    </div>
                                </td>
                                <td>SSC</td>
                                <td>3,860</td>
                                <td><span class="status-pill status-draft">Draft</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="dashboard-panel h-100">
                <div class="panel-header">
                    <div>
                        <h5>Recent Activity</h5>
                        <p>Latest platform updates</p>
                    </div>
                    <span class="activity-live"><span></span> Demo feed</span>
                </div>

                <div class="activity-list">

                    <div class="activity-item">
                        <div class="activity-icon activity-student"><i class="bi bi-person-plus"></i></div>
                        <div class="activity-content">
                            <strong>New student registered</strong>
                            <p>Rahul Kumar created an account.</p>
                            <small>10 minutes ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon activity-test"><i class="bi bi-journal-plus"></i></div>
                        <div class="activity-content">
                            <strong>Mock test created</strong>
                            <p>SSC CGL Full Mock Test was added.</p>
                            <small>35 minutes ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon activity-question"><i class="bi bi-patch-question"></i></div>
                        <div class="activity-content">
                            <strong>Questions imported</strong>
                            <p>250 questions imported successfully.</p>
                            <small>1 hour ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon activity-result"><i class="bi bi-check2-circle"></i></div>
                        <div class="activity-content">
                            <strong>Test submitted</strong>
                            <p>A student completed RRB NTPC Practice.</p>
                            <small>2 hours ago</small>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Bottom Overview --}}
    <div class="row g-4">

        <div class="col-12 col-lg-6">
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h5>Student Performance</h5>
                        <p>Average score across exam categories</p>
                    </div>
                    <span class="demo-label">DEMO DATA</span>
                </div>

                <div class="performance-list">

                    <div class="performance-item">
                        <div class="performance-heading"><span>SSC</span><strong>76%</strong></div>
                        <div class="progress performance-progress"><div class="progress-bar bg-primary" style="width:76%"></div></div>
                    </div>

                    <div class="performance-item">
                        <div class="performance-heading"><span>Railway</span><strong>68%</strong></div>
                        <div class="progress performance-progress"><div class="progress-bar bg-success" style="width:68%"></div></div>
                    </div>

                    <div class="performance-item">
                        <div class="performance-heading"><span>State Exams</span><strong>62%</strong></div>
                        <div class="progress performance-progress"><div class="progress-bar bg-warning" style="width:62%"></div></div>
                    </div>

                    <div class="performance-item">
                        <div class="performance-heading"><span>Other Exams</span><strong>71%</strong></div>
                        <div class="progress performance-progress"><div class="progress-bar bg-info" style="width:71%"></div></div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h5>Platform Summary</h5>
                        <p>Quick content overview</p>
                    </div>
                </div>

                <div class="summary-grid">
                    <div class="summary-box">
                        <i class="bi bi-book text-primary"></i>
                        <div><strong>18,520</strong><span>Total Questions</span></div>
                    </div>
                    <div class="summary-box">
                        <i class="bi bi-journal-check text-success"></i>
                        <div><strong>186</strong><span>Published Tests</span></div>
                    </div>
                    <div class="summary-box">
                        <i class="bi bi-people text-info"></i>
                        <div><strong>12,845</strong><span>Registered Students</span></div>
                    </div>
                    <div class="summary-box">
                        <i class="bi bi-clock-history text-warning"></i>
                        <div><strong>62</strong><span>Draft Tests</span></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="dashboard-footer text-center mt-4">
        <p>© {{ date('Y') }} Stenoveer. Administration Dashboard.</p>
    </div>

</div>

@endsection

@push('styles')
<style>
.stenoveer-dashboard {
    color: #263247;
    font-size: 14px;
}

.stenoveer-dashboard .dashboard-welcome {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.welcome-label {
    color: #6574cd;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.dashboard-welcome h2 {
    margin: 7px 0;
    color: #17243b;
    font-size: 26px;
    font-weight: 800;
}

.dashboard-welcome p,
.panel-header p {
    margin: 0;
    color: #8993a5;
}

.welcome-date {
    padding: 11px 16px;
    background: #fff;
    border: 1px solid #e9edf4;
    border-radius: 10px;
    color: #596579;
    font-weight: 600;
}

.stat-card {
    position: relative;
    overflow: hidden;
    padding: 21px;
    min-height: 145px;
    border-radius: 15px;
    color: #fff;
    box-shadow: 0 6px 20px rgba(31, 45, 75, .08);
}

.stat-blue { background: linear-gradient(120deg, #3568df, #5789f5); }
.stat-purple { background: linear-gradient(120deg, #7353d6, #9a79ee); }
.stat-orange { background: linear-gradient(120deg, #e78a35, #f4ac56); }
.stat-green { background: linear-gradient(120deg, #169b78, #3bc49b); }

.stat-top {
    display: flex;
    justify-content: space-between;
    position: relative;
    z-index: 1;
}

.stat-top span {
    display: block;
    font-size: 13px;
    opacity: .9;
}

.stat-top h3 {
    margin: 10px 0 0;
    font-size: 29px;
    font-weight: 800;
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border-radius: 13px;
    background: rgba(255,255,255,.18);
    font-size: 22px;
}

.stat-bottom {
    display: flex;
    gap: 7px;
    margin-top: 15px;
    font-size: 11px;
    position: relative;
    z-index: 1;
    opacity: .95;
}

.trend-positive { font-weight: 800; }

.stat-decoration {
    position: absolute;
    width: 120px;
    height: 120px;
    right: -35px;
    bottom: -65px;
    border: 18px solid rgba(255,255,255,.08);
    border-radius: 50%;
}

.mini-stat-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px;
    height: 100%;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 13px;
}

.mini-stat-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    font-size: 18px;
    flex-shrink: 0;
}

.mini-stat-card span {
    display: block;
    color: #8993a5;
    font-size: 11px;
}

.mini-stat-card h4 {
    margin: 4px 0 0;
    color: #25334a;
    font-size: 21px;
    font-weight: 800;
}

.dashboard-panel {
    padding: 22px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 15px;
    box-shadow: 0 4px 18px rgba(31,45,75,.035);
}

.panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.panel-header h5 {
    margin: 0 0 5px;
    color: #243149;
    font-size: 15px;
    font-weight: 800;
}

.panel-header p {
    font-size: 11px;
}

.demo-label {
    padding: 5px 8px;
    color: #8a6a17;
    background: #fff7df;
    border-radius: 5px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .5px;
}

.chart-container {
    position: relative;
    height: 280px;
}

.category-chart-container {
    position: relative;
    height: 190px;
    max-width: 260px;
    margin: 0 auto 15px;
}

.category-legend {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 13px;
}

.category-legend div {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #7d8799;
    font-size: 11px;
}

.category-legend strong {
    margin-left: auto;
    color: #29364c;
}

.legend-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
}

.legend-blue { background: #4778e7; }
.legend-purple { background: #9270df; }
.legend-orange { background: #f0a34f; }
.legend-green { background: #35b993; }

.quick-action-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    height: 100%;
    padding: 16px;
    text-decoration: none;
    color: inherit;
    border: 1px solid #edf0f5;
    border-radius: 12px;
    transition: .2s ease;
}

.quick-action-card:hover {
    transform: translateY(-3px);
    border-color: #cdd8f6;
    box-shadow: 0 8px 20px rgba(31,45,75,.07);
    color: inherit;
}

.quick-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    font-size: 19px;
}

.quick-blue { background: #eaf0ff; color: #4778e7; }
.quick-purple { background: #f0ebff; color: #8866d8; }
.quick-orange { background: #fff2e5; color: #e99442; }
.quick-green { background: #e5f8f1; color: #25a77f; }

.quick-action-card h6 {
    margin: 0 0 5px;
    font-size: 12px;
    font-weight: 800;
}

.quick-action-card p {
    margin: 0;
    color: #929bad;
    font-size: 10px;
}

.quick-arrow {
    margin-left: auto;
    color: #a4adbd;
}

.panel-link {
    color: #5579d9;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
}

.dashboard-table {
    margin-bottom: 0;
    min-width: 540px;
}

.dashboard-table thead th {
    padding: 11px 10px;
    color: #929bad;
    background: #f8f9fc;
    border: 0;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
}

.dashboard-table tbody td {
    padding: 13px 10px;
    color: #697589;
    border-color: #f0f2f6;
    font-size: 11px;
}

.test-name {
    display: flex;
    align-items: center;
    gap: 10px;
}

.test-name strong,
.test-name small {
    display: block;
}

.test-name strong {
    color: #303d53;
    font-size: 11px;
}

.test-name small {
    margin-top: 3px;
    color: #9ba4b2;
    font-size: 10px;
}

.test-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    font-weight: 800;
}

.avatar-blue { background: #eaf0ff; color: #4778e7; }
.avatar-purple { background: #f0ebff; color: #8866d8; }
.avatar-orange { background: #fff2e5; color: #e99442; }
.avatar-green { background: #e5f8f1; color: #25a77f; }

.status-pill {
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
}

.status-published { color: #15956d; background: #e5f8f0; }
.status-draft { color: #c58b26; background: #fff4df; }

.activity-live {
    color: #8b95a6;
    font-size: 10px;
}

.activity-live span {
    display: inline-block;
    width: 7px;
    height: 7px;
    margin-right: 4px;
    border-radius: 50%;
    background: #31bd8c;
}

.activity-list {
    display: flex;
    flex-direction: column;
}

.activity-item {
    display: flex;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid #f0f2f6;
}

.activity-item:first-child { padding-top: 0; }
.activity-item:last-child { border-bottom: 0; padding-bottom: 0; }

.activity-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border-radius: 10px;
}

.activity-student { color: #4778e7; background: #eaf0ff; }
.activity-test { color: #8866d8; background: #f0ebff; }
.activity-question { color: #e99442; background: #fff2e5; }
.activity-result { color: #25a77f; background: #e5f8f1; }

.activity-content strong {
    color: #344158;
    font-size: 11px;
}

.activity-content p {
    margin: 3px 0;
    color: #8993a5;
    font-size: 10px;
}

.activity-content small {
    color: #a8b0bd;
    font-size: 9px;
}

.performance-item { margin-bottom: 19px; }
.performance-item:last-child { margin-bottom: 0; }

.performance-heading {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    color: #687589;
    font-size: 11px;
}

.performance-heading strong { color: #344158; }

.performance-progress {
    height: 7px;
    background: #f0f2f6;
    border-radius: 10px;
}

.performance-progress .progress-bar { border-radius: 10px; }

.summary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.summary-box {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #f8f9fc;
    border-radius: 11px;
}

.summary-box > i { font-size: 21px; }

.summary-box strong,
.summary-box span { display: block; }

.summary-box strong {
    color: #2c3a51;
    font-size: 17px;
    font-weight: 800;
}

.summary-box span {
    margin-top: 3px;
    color: #8b95a6;
    font-size: 10px;
}

.dashboard-footer p {
    margin: 0;
    color: #a1aab8;
    font-size: 10px;
}

@media (max-width: 767px) {
    .stenoveer-dashboard .dashboard-welcome {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard-welcome h2 { font-size: 21px; }

    .dashboard-panel { padding: 16px; }

    .chart-container { height: 240px; }

    .category-legend { gap: 10px; }

    .summary-grid { gap: 8px; }

    .summary-box { padding: 11px; gap: 8px; }

    .summary-box strong { font-size: 14px; }
}

@media (max-width: 380px) {
    .category-legend { grid-template-columns: 1fr; }
    .summary-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Monthly activity chart - demonstration data
    const activityCanvas = document.getElementById('activityChart');

    if (activityCanvas && typeof Chart !== 'undefined') {
        new Chart(activityCanvas, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Student Registrations',
                        data: [320, 450, 390, 620, 580, 750, 820, 780, 960, 1050, 1180, 1320],
                        borderColor: '#4778e7',
                        backgroundColor: 'rgba(71,120,231,0.10)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3
                    },
                    {
                        label: 'Test Attempts',
                        data: [850, 980, 1100, 1250, 1180, 1450, 1600, 1750, 1680, 1900, 2150, 2380],
                        borderColor: '#25b58c',
                        backgroundColor: 'rgba(37,181,140,0.06)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 7,
                            padding: 20,
                            font: { size: 10 }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#929bad', font: { size: 10 } }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#f0f2f6' },
                        ticks: { color: '#929bad', font: { size: 10 } }
                    }
                }
            }
        });
    }

    // Exam category chart - demonstration data
    const categoryCanvas = document.getElementById('categoryChart');

    if (categoryCanvas && typeof Chart !== 'undefined') {
        new Chart(categoryCanvas, {
            type: 'doughnut',
            data: {
                labels: ['SSC', 'Railway', 'State Exams', 'Others'],
                datasets: [{
                    data: [45, 25, 20, 10],
                    backgroundColor: ['#4778e7', '#9270df', '#f0a34f', '#35b993'],
                    borderWidth: 0,
                    hoverOffset: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

});
</script>
@endpush
