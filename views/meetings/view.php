<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var $this \yii\web\View */
/** @var $model \app\models\Meetings */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    :root {
        --primary-blue: #007bff;
        --secondary-blue: #e9f1ff;
        --dark-blue: #0056b3;
        --light-blue: #f8f9fa;
        --border-blue: #d1e0ff;
        --accent-blue: #4d94ff;
    }

    body {
        background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }

    .meetings-view {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .page-title {
        color: var(--primary-blue);
        font-weight: 600;
        font-size: 1.8rem;
        border-bottom: 2px solid var(--border-blue);
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-top: 0.5rem;
    }

    .action-buttons .btn {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-weight: 500;
        padding: 0.45rem 1rem;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-update {
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
        color: #fff;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545, #ff6b7a);
        color: #fff;
    }

    .btn-info {
        background: linear-gradient(135deg, #17a2b8, #5bc0de);
        color: #fff;
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745, #5cd97d);
        color: #fff;
    }

    .btn-warning {
        background: linear-gradient(135deg, #ffc107, #ffd861);
        color: #212529;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .nav-tabs {
        margin-top: 1.5rem;
        background: var(--light-blue);
        border-radius: 8px 8px 0 0;
        padding: 0.5rem;
        border-bottom: 1px solid var(--border-blue);
    }

    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
        border: none;
        padding: 0.75rem 1.25rem;
        border-radius: 6px 6px 0 0;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:hover,
    .nav-tabs .nav-link.active {
        color: var(--primary-blue);
        background: #fff;
    }

    .tab-content {
        background: #fff;
        border: 1px solid var(--border-blue);
        border-radius: 0 0 8px 8px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
        }
        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="meetings-view">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="page-title mb-0"><?= Html::encode($this->title) ?></h3>
            <div class="action-buttons">
                <?= Html::a('<i class="fas fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-update']) ?>
                <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-delete',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this meeting?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a('<i class="fas fa-calendar-alt"></i> Sync Calendar', ['sync-to-calendar', 'id' => $model->id], ['class' => 'btn btn-info']) ?>
                <!-- <button type="button" id="send-invitations-btn" class="btn btn-success">
                    <i class="fas fa-envelope"></i> Send Invitations
                    <span id="invitation-spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                </button> -->
                <!--?= Html::a('<i class="fas fa-bell"></i> Custom Notification', ['send-custom-notification', 'id' => $model->id], ['class' => 'btn btn-warning']) ?-->
            </div>
        </div>

        <div class="card-body">
            <div id="invitation-status" class="mt-3"></div>

            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs" id="meetingTabs" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="details-tab" data-toggle="tab" href="#details">Details</a></li>
                <li class="nav-item"><a class="nav-link" id="participants-tab" data-toggle="tab" href="#participants">Participants</a></li>
                <li class="nav-item"><a class="nav-link" id="agenda-tab" data-toggle="tab" href="#agenda">Agenda</a></li>
                <li class="nav-item"><a class="nav-link" id="minutes-tab" data-toggle="tab" href="#minutes">Minutes</a></li>
                <li class="nav-item"><a class="nav-link" id="resolutions-tab" data-toggle="tab" href="#resolutions">Resolutions</a></li>
                <li class="nav-item"><a class="nav-link" id="actions-tab" data-toggle="tab" href="#actions">Action Items</a></li>
            </ul>

            <div class="tab-content" id="meetingTabsContent">
                <div class="tab-pane fade show active" id="details">
                    <?= $this->render('_details', ['meeting' => $model]) ?>
                </div>
                <div class="tab-pane fade" id="participants">
                    <?= $this->render('_participants', ['meeting' => $model]) ?>
                </div>
                <div class="tab-pane fade" id="agenda">
                    <?= $this->render('_agenda', ['meeting' => $model]) ?>
                </div>
                <div class="tab-pane fade" id="minutes">
                    <?= $this->render('_minutes', ['meeting' => $model]) ?>
                </div>
                <div class="tab-pane fade" id="resolutions">
                    <?= $this->render('_resolutions', ['meeting' => $model]) ?>
                </div>
                <div class="tab-pane fade" id="actions">
                    <?= $this->render('_actions', ['meeting' => $model]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Tabs activation
$this->registerJs(<<<JS
$('#meetingTabs a').on('click', function (e) {
    e.preventDefault();
    $(this).tab('show');
});
JS
);

// Send Invitations AJAX
$this->registerJs(<<<JS
$(document).ready(function() {
    $('#send-invitations-btn').on('click', function() {
        if (!confirm('Send invitations to all participants?')) return;

        var \$btn = $(this);
        var \$spinner = $('#invitation-spinner');
        var \$status = $('#invitation-status');

        \$btn.prop('disabled', true);
        \$spinner.removeClass('d-none');
        \$status.html('');

        $.ajax({
            url: '{$model->id}',
            type: 'POST',
            data: {'send-invitations': true},
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    \$status.html('<div class="alert alert-success">' + response.message + '</div>');
                    \$btn.html('<i class="fas fa-check"></i> Invitations Sent (' + response.sentCount + ')');
                } else {
                    \$status.html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function(xhr, status, error) {
                \$status.html('<div class="alert alert-danger">Error sending invitations: ' + error + '</div>');
            },
            complete: function() {
                \$spinner.addClass('d-none');
                \$btn.prop('disabled', false);
                setTimeout(function() { \$status.fadeOut(); }, 5000);
            }
        });
    });
});
JS
);
?>
