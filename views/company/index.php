<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $companies app\models\Company[] */

$this->title = 'Companies';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= Html::encode($this->title) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f4f8;
        color: #1e3a8a;
        margin: 0;
        padding: 0;
    }

    h1 {
        margin: 1rem 1rem 1rem 2rem;
        font-size: 2rem;
    }

    .card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border: none;
        width: 100%;
        margin-bottom: 2rem;
    }

    .card-body {
        padding: 1.5rem 2rem;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem 0 2rem;
    }

    h3 {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
    }

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 8px;
        overflow: hidden;
    }

    .table thead {
        background-color: #3b82f6;
        color: #ffffff;
    }

    .table th, .table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid #dbeafe;
        vertical-align: middle;
    }

    .table th i {
        margin-right: 0.5rem;
    }

    .table tbody tr:hover {
        background-color: #e0f2fe;
    }

    .btn {
        padding: 0.45rem 0.9rem;
        border-radius: 6px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        transition: background-color 0.2s, transform 0.1s;
        font-size: 0.9rem;
    }

    .btn-primary { background-color: #2563eb; color: #ffffff; border: none; }
    .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); }
    .btn-warning { background-color: #f59e0b; color: #ffffff; border: none; }
    .btn-warning:hover { background-color: #d97706; transform: translateY(-1px); }
    .btn-danger { background-color: #dc2626; color: #ffffff; border: none; }
    .btn-danger:hover { background-color: #b91c1c; transform: translateY(-1px); }

    a { color: #2563eb; text-decoration: none; }
    a:hover { text-decoration: underline; }

    /* Responsive */
    @media (max-width: 768px) {
        .table th, .table td { padding: 0.5rem 0.75rem; font-size: 0.875rem; }
        h1 { margin-left: 1rem; }
        .card-body, .card-header { padding: 1rem; }
        .btn-primary { padding: 0.4rem 0.8rem; font-size: 0.85rem; }
    }
</style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-building"></i> Companies</h3>
        <?= Html::a('<i class="fas fa-plus"></i> Add Company', ['add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card-body">
        <div style="overflow-x:auto;">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-id-badge"></i> ID</th>
                        <th><i class="fas fa-briefcase"></i> Company Name</th>
                        <th><i class="fas fa-industry"></i> Industry</th>
                        <th><i class="fas fa-envelope"></i> Contact Email</th>
                        <th><i class="fas fa-globe"></i> Website</th>
                        <th><i class="fas fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= Html::encode($company->id) ?></td>
                        <td><?= Html::encode($company->name) ?></td>
                        <td><?= Html::encode($company->industry) ?></td>
                        <td>
                            <?php if ($company->contact_email): ?>
                                <a href="mailto:<?= Html::encode($company->contact_email) ?>"><i class="fas fa-envelope"></i> <?= Html::encode($company->contact_email) ?></a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($company->website): ?>
                                <a href="<?= $company->website ?>" target="_blank"><i class="fas fa-link"></i> <?= Html::encode($company->website) ?></a>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $company->id], ['class' => 'btn btn-sm btn-primary', 'title'=>'View']) ?>
                            <?= Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $company->id], ['class' => 'btn btn-sm btn-warning', 'title'=>'Update']) ?>
                            
                            <?php if (Yii::$app->user->can('company.delete')): ?>
                            <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $company->id], [
                                'class' => 'btn btn-sm btn-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this company?',
                                    'method' => 'post',
                                ],
                                'title'=>'Delete'
                            ]) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>