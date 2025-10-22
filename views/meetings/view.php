<?php
use yii\helpers\Url;
use yii\helpers\Html;
?>
    <style>
        :root {
            --primary-blue: #007bff; /* Aligned with partials */
            --secondary-blue: #e9f1ff; /* Light hover background */
            --dark-blue: #0056b3; /* Hover states */
            --light-blue: #f8f9fa; /* Subtle backgrounds */
            --border-blue: #d1e0ff; /* Softer border */
            --accent-blue: #4d94ff; /* Gradient accent */
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            padding: 1.5rem;
        }

        .page-title {
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--border-blue);
            position: relative;
        }

        .page-title:after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 80px;
            height: 2px;
            background: var(--primary-blue);
            border-radius: 2px;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .btn-update {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            border: none;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 8px rgba(0, 123, 255, 0.2);
        }

        .btn-update:hover {
            background: var(--dark-blue);
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(0, 123, 255, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #dc3545, #ff6b7a);
            border: none;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 8px rgba(220, 53, 69, 0.2);
        }

        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(220, 53, 69, 0.3);
        }

        .nav-tabs {
            border-bottom: 1px solid var(--border-blue);
            margin-bottom: 1.5rem;
            background: var(--light-blue);
            border-radius: 8px 8px 0 0;
            padding: 0.5rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 500;
            border: none;
            padding: 0.75rem 1.25rem;
            border-radius: 6px 6px 0 0;
            margin-right: 0.25rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-tabs .nav-link i {
            margin-right: 0.5rem;
        }

        .nav-tabs .nav-link:before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-blue);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-tabs .nav-link:hover {
            color: var(--primary-blue);
            background-color: var(--secondary-blue);
        }

        .nav-tabs .nav-link:hover:before {
            width: 80%;
        }

        .nav-tabs .nav-link.active {
            color: var(--primary-blue);
            background-color: white;
            font-weight: 600;
            box-shadow: inset 0 -2px 0 var(--primary-blue);
        }

        .nav-tabs .nav-link.active:before {
            width: 100%;
        }

        .tab-content {
            background: white;
            border-radius: 0 8px 8px 8px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
            padding: 1.5rem;
            border: 1px solid var(--border-blue);
            position: relative;
        }

        .tab-content:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
            border-radius: 8px 8px 0 0;
        }

        .tab-pane {
            min-height: 300px;
        }

        .card {
            border: 1px solid var(--border-blue);
            border-radius: 8px;
            margin-bottom: 1rem;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            border-bottom: none;
            color: white;
            font-weight: 600;
            padding: 1rem 1.25rem;
            font-size: 1.1rem;
        }

        .card-body {
            padding: 1.25rem;
        }

        .alert-info {
            background: var(--secondary-blue);
            border: 1px solid var(--border-blue);
            border-radius: 6px;
            color: #333;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }

            .btn-update, .btn-delete {
                width: 100%;
                text-align: center;
                padding: 0.5rem;
            }

            .nav-tabs {
                flex-wrap: nowrap;
                overflow-x: auto;
                white-space: nowrap;
            }

            .nav-tabs .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.85rem;
            }

            .tab-content {
                padding: 1rem;
            }
        }
    </style>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="page-title"><?= Html::encode($this->title) ?></h1>
            <a href="<?= Html::encode(Url::to(['index'])) ?>" class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Back to meetings list" aria-label="Back to meetings list">
                <i class="mdi mdi-arrow-left"></i> Back
            </a>
        </div>

        <div class="action-buttons">
            <?= Html::a('Update', ['update', 'id' => $model->id], [
                'class' => 'btn btn-update',
                'data-bs-toggle' => 'tooltip',
                'title' => 'Edit this meeting',
                'aria-label' => 'Edit meeting'
            ]) ?>
            <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-delete',
                'data' => ['confirm' => 'Are you sure you want to delete this meeting?', 'method' => 'post'],
                'data-bs-toggle' => 'tooltip',
                'title' => 'Delete this meeting',
                'aria-label' => 'Delete meeting'
            ]) ?>
        </div>

        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">
                    <i class="fas fa-info-circle"></i> Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="participants-tab" data-bs-toggle="tab" data-bs-target="#participants" type="button" role="tab" aria-controls="participants" aria-selected="false">
                    <i class="fas fa-users"></i> Participants
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="agenda-tab" data-bs-toggle="tab" data-bs-target="#agenda" type="button" role="tab" aria-controls="agenda" aria-selected="false">
                    <i class="fas fa-list-ol"></i> Agenda
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="minutes-tab" data-bs-toggle="tab" data-bs-target="#minutes" type="button" role="tab" aria-controls="minutes" aria-selected="false">
                    <i class="fas fa-file-alt"></i> Minutes
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="resolutions-tab" data-bs-toggle="tab" data-bs-target="#resolutions" type="button" role="tab" aria-controls="resolutions" aria-selected="false">
                    <i class="fas fa-gavel"></i> Resolutions
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="actions-tab" data-bs-toggle="tab" data-bs-target="#actions" type="button" role="tab" aria-controls="actions" aria-selected="false">
                    <i class="fas fa-tasks"></i> Action Items
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="votes-tab" data-bs-toggle="tab" data-bs-target="#votes" type="button" role="tab" aria-controls="votes" aria-selected="false">
                    <i class="fas fa-vote-yea"></i> Votes
                </button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <!-- Details Tab -->
            <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
                <?= $this->render('_details', ['meeting' => $model]) ?>
            </div>

            <!-- Participants Tab -->
            <div class="tab-pane fade" id="participants" role="tabpanel" aria-labelledby="participants-tab">
                <?= $this->render('_participants', ['meeting' => $model, 'participants' => $model->meetingParticipants]) ?>
            </div>

            <!-- Agenda Tab -->
            <div class="tab-pane fade" id="agenda" role="tabpanel" aria-labelledby="agenda-tab">
                <?= $this->render('_agenda', ['meeting' => $model, 'agendaItems' => $model->agendaItems]) ?>
            </div>

            <!-- Minutes Tab -->
            <div class="tab-pane fade" id="minutes" role="tabpanel" aria-labelledby="minutes-tab">
                <?= $this->render('_minutes', ['meeting' => $model, 'minutes' => $model->minutes]) ?>
            </div>

            <!-- Resolutions Tab -->
            <div class="tab-pane fade" id="resolutions" role="tabpanel" aria-labelledby="resolutions-tab">
                <?= $this->render('_resolutions', ['meeting' => $model, 'resolutions' => $model->resolutions]) ?>
            </div>

            <!-- Action Items Tab -->
            <div class="tab-pane fade" id="actions" role="tabpanel" aria-labelledby="actions-tab">
                <?= $this->render('_actions', ['meeting' => $model, 'actions' => $model->actionItems]) ?>
            </div>

            <!-- Votes Tab -->
            <div class="tab-pane fade" id="votes" role="tabpanel" aria-labelledby="votes-tab">
                <?= $this->render('_votes', ['meeting' => $model, 'votes' => $model->votes]) ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>