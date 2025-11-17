<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Company;

$this->title = 'Corporate Governance Portal - Reports Dashboard';
$this->params['breadcrumbs'][] = $this->title;

// Get company hierarchy for the dropdown
$companies = Company::find()->where(['parent_id' => null])->orderBy('name')->all();
$currentCompanyId = Yii::$app->request->get('company_id');
?>

<div class="reports-index">
    <!-- Header with Entity Selector
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-5 mb-1"><i class="fas fa-landmark mr-2"></i><?= Html::encode($this->title) ?></h1>
                            <p class="lead mb-0">Comprehensive oversight across your corporate structure</p>
                            <div id="entity-path" class="mt-2">
                                <small>
                                    <i class="fas fa-sitemap mr-1"></i>
                                    <span id="path-text">All Entities (Consolidated View)</span>
                                </small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-white-50">SELECT ENTITY:</label>
                                <?= Html::dropDownList('company_selector', $currentCompanyId, 
                                    yii\helpers\ArrayHelper::map($companies, 'id', 'name'),
                                    [
                                        'class' => 'form-control select2',
                                        'prompt' => '-- All Entities (Consolidated) --',
                                        'id' => 'company-selector'
                                    ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-Executive Summary Dashboard -->
    <!-- <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0"><i class="fas fa-tachometer-alt text-primary mr-2"></i>Executive Summary</h4>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-primary mb-1" id="total-companies">-</h3>
                                <small class="text-muted">Total Entities</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-success mb-1" id="active-boards">-</h3>
                                <small class="text-muted">Active Boards</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-info mb-1" id="upcoming-meetings">-</h3>
                                <small class="text-muted">Upcoming Meetings</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-warning mb-1" id="pending-resolutions">-</h3>
                                <small class="text-muted">Pending Resolutions</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border-right">
                                <h3 class="text-danger mb-1" id="overdue-tasks">-</h3>
                                <small class="text-muted">Overdue Tasks</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div>
                                <h3 class="text-secondary mb-1" id="total-users">-</h3>
                                <small class="text-muted">System Users</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --> 

    <!-- Governance & Board Management Reports -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="section-title border-bottom pb-2 mb-3">
                <i class="fas fa-chess-queen text-primary mr-2"></i>
                Governance & Board Management
            </h3>
        </div>
        
        <!-- Board Reports -->
        <div class="col-md-4">
            <div class="card card-hover governance-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-chess-board fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Board Composition</h5>
                            <p class="card-text small text-muted">Directors, committees, and expertise matrix</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Directors</span>
                                <span class="badge badge-light">Committees</span>
                                <span class="badge badge-light">Skills</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['boards'], [
                            'class' => 'btn btn-outline-primary btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Committee Reports -->
        <div class="col-md-4">
            <div class="card card-hover governance-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-users fa-2x text-info"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Committee Performance</h5>
                            <p class="card-text small text-muted">Audit, Risk, Remuneration committees</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Meetings</span>
                                <span class="badge badge-light">Attendance</span>
                                <span class="badge badge-light">Actions</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['committees'], [
                            'class' => 'btn btn-outline-info btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Director Attendance -->
        <div class="col-md-4">
            <div class="card card-hover governance-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Director Attendance</h5>
                            <p class="card-text small text-muted">Board and committee participation rates</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Attendance</span>
                                <span class="badge badge-light">Engagement</span>
                                <span class="badge badge-light">Performance</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['director-attendance'], [
                            'class' => 'btn btn-outline-success btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Meetings & Resolutions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="section-title border-bottom pb-2 mb-3">
                <i class="fas fa-calendar-alt text-warning mr-2"></i>
                Meetings & Resolutions
            </h3>
        </div>

        <div class="col-md-4">
            <div class="card card-hover meetings-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-handshake fa-2x text-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Meetings Calendar</h5>
                            <p class="card-text small text-muted">Board, committee, and AGM schedules</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Schedule</span>
                                <span class="badge badge-light">Attendance</span>
                                <span class="badge badge-light">Minutes</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['meetings'], [
                            'class' => 'btn btn-outline-warning btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover meetings-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-file-signature fa-2x text-danger"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Resolutions Tracking</h5>
                            <p class="card-text small text-muted">Board decisions and implementation status</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Approved</span>
                                <span class="badge badge-light">Pending</span>
                                <span class="badge badge-light">Implemented</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['resolutions'], [
                            'class' => 'btn btn-outline-danger btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover meetings-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-tasks fa-2x text-success"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Action Items</h5>
                            <p class="card-text small text-muted">Follow-up tasks from meetings</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Completed</span>
                                <span class="badge badge-light">Overdue</span>
                                <span class="badge badge-light">Pending</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['action-items'], [
                            'class' => 'btn btn-outline-success btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Strategic Planning & Performance -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="section-title border-bottom pb-2 mb-3">
                <i class="fas fa-chess-knight text-success mr-2"></i>
                Strategic Planning & Performance
            </h3>
        </div>

        <div class="col-md-4">
            <div class="card card-hover strategy-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-bullseye fa-2x text-success"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Strategic Plans</h5>
                            <p class="card-text small text-muted">Corporate strategy and objectives tracking</p>
                            <div class="mt-2">
                                <span class="badge badge-light">KPIs</span>
                                <span class="badge badge-light">Milestones</span>
                                <span class="badge badge-light">Progress</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['strategic-plans'], [
                            'class' => 'btn btn-outline-success btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover strategy-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-project-diagram fa-2x text-info"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Projects Portfolio</h5>
                            <p class="card-text small text-muted">Major initiatives and capital projects</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Status</span>
                                <span class="badge badge-light">Budget</span>
                                <span class="badge badge-light">Timeline</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['projects'], [
                            'class' => 'btn btn-outline-info btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover strategy-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-chart-line fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Department Performance</h5>
                            <p class="card-text small text-muted">Functional area metrics and achievements</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Metrics</span>
                                <span class="badge badge-light">Goals</span>
                                <span class="badge badge-light">Performance</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['department-performance'], [
                            'class' => 'btn btn-outline-primary btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents & Compliance -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="section-title border-bottom pb-2 mb-3">
                <i class="fas fa-folder-open text-info mr-2"></i>
                Documents & Compliance
            </h3>
        </div>

        <div class="col-md-4">
            <div class="card card-hover documents-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-file-contract fa-2x text-info"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Document Management</h5>
                            <p class="card-text small text-muted">Policies, minutes, and corporate records</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Policies</span>
                                <span class="badge badge-light">Minutes</span>
                                <span class="badge badge-light">Reports</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['documents'], [
                            'class' => 'btn btn-outline-info btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover documents-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-shield-alt fa-2x text-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Compliance Status</h5>
                            <p class="card-text small text-muted">Regulatory and policy compliance tracking</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Regulatory</span>
                                <span class="badge badge-light">Internal</span>
                                <span class="badge badge-light">Audit</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['compliance'], [
                            'class' => 'btn btn-outline-warning btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover documents-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-user-lock fa-2x text-danger"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Access & Permissions</h5>
                            <p class="card-text small text-muted">User roles and document access controls</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Roles</span>
                                <span class="badge badge-light">Permissions</span>
                                <span class="badge badge-light">Access Logs</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['access'], [
                            'class' => 'btn btn-outline-danger btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System & Administration -->
    <div class="row">
        <div class="col-md-12">
            <h3 class="section-title border-bottom pb-2 mb-3">
                <i class="fas fa-cogs text-secondary mr-2"></i>
                System & Administration
            </h3>
        </div>

        <div class="col-md-4">
            <div class="card card-hover system-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-users-cog fa-2x text-secondary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">User Management</h5>
                            <p class="card-text small text-muted">System users and role assignments</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Users</span>
                                <span class="badge badge-light">Roles</span>
                                <span class="badge badge-light">Activity</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['users'], [
                            'class' => 'btn btn-outline-secondary btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover system-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-history fa-2x text-dark"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Audit Trail</h5>
                            <p class="card-text small text-muted">System activities and user actions</p>
                            <div class="mt-2">
                                <span class="badge badge-light">Logins</span>
                                <span class="badge badge-light">Changes</span>
                                <span class="badge badge-light">Access</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-chart-bar mr-1"></i> Generate Report', ['audit-trail'], [
                            'class' => 'btn btn-outline-dark btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-hover system-card">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <i class="fas fa-download fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">Data Export</h5>
                            <p class="card-text small text-muted">Export all reports and system data</p>
                            <div class="mt-2">
                                <span class="badge badge-light">PDF</span>
                                <span class="badge badge-light">Excel</span>
                                <span class="badge badge-light">Archive</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <?= Html::a('<i class="fas fa-download mr-1"></i> Export All', ['export-all'], [
                            'class' => 'btn btn-outline-primary btn-sm btn-block'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for dynamic functionality
$this->registerJs(<<<JS
    // Company selector change handler
    $('#company-selector').change(function() {
        const companyId = $(this).val();
        const url = new URL(window.location.href);
        
        if (companyId) {
            url.searchParams.set('company_id', companyId);
        } else {
            url.searchParams.delete('company_id');
        }
        
        window.location.href = url.toString();
    });

    // Load executive summary
    function loadExecutiveSummary(companyId = null) {
        $.get('/reports/get-executive-summary', {company_id: companyId}, function(data) {
            $('#total-companies').text(data.totalCompanies || '0');
            $('#active-boards').text(data.activeBoards || '0');
            $('#upcoming-meetings').text(data.upcomingMeetings || '0');
            $('#pending-resolutions').text(data.pendingResolutions || '0');
            $('#overdue-tasks').text(data.overdueTasks || '0');
            $('#total-users').text(data.totalUsers || '0');
        }).fail(function() {
            console.error('Failed to load executive summary');
        });
    }

    // Update entity path
    function updateEntityPath(companyId) {
        if (companyId) {
            $.get('/reports/get-entity-path', {company_id: companyId}, function(data) {
                $('#path-text').html('<strong>' + data.path + '</strong>');
            });
        } else {
            $('#path-text').html('All Entities (Consolidated View)');
        }
    }

    // Initialize
    const urlParams = new URLSearchParams(window.location.search);
    const companyId = urlParams.get('company_id');
    
    if (companyId) {
        $('#company-selector').val(companyId);
        updateEntityPath(companyId);
    }
    
    loadExecutiveSummary(companyId);

    // Add hover effects
    $('.card-hover').hover(
        function() {
            $(this).addClass('shadow');
        },
        function() {
            $(this).removeClass('shadow');
        }
    );
JS
);

// Enhanced CSS for corporate styling
$this->registerCss(<<<CSS
    .section-title {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .card-hover {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
        height: 100%;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        border-color: #007bff;
    }
    
    .governance-card:hover {
        border-color: #007bff;
    }
    
    .meetings-card:hover {
        border-color: #ffc107;
    }
    
    .strategy-card:hover {
        border-color: #28a745;
    }
    
    .documents-card:hover {
        border-color: #17a2b8;
    }
    
    .system-card:hover {
        border-color: #6c757d;
    }
    
    .display-5 {
        font-size: 2rem;
        font-weight: 300;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
    }
    
    .border-right {
        border-right: 1px solid #dee2e6 !important;
    }
    
    .border-right:last-child {
        border-right: none !important;
    }
    
    .badge-light {
        background-color: #f8f9fa;
        color: #6c757d;
        font-size: 0.7em;
    }
    
    .select2 {
        width: 100% !important;
    }
    
    @media (max-width: 768px) {
        .border-right {
            border-right: none !important;
            border-bottom: 1px solid #dee2e6 !important;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }
    }
CSS
);