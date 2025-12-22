<?php
/**
 * Flash messages widget
 * Displays session flash messages with professional styling
 */

use yii\bootstrap5\Alert;

$session = Yii::$app->session;
$flashes = $session->getAllFlashes();

// ------------------------------
// Helper functions MUST be defined BEFORE they are used
// ------------------------------
function getAlertIcon($type) {
    $icons = [
        'success' => '<i class="fas fa-check-circle fa-2x text-success"></i>',
        'error'   => '<i class="fas fa-exclamation-circle fa-2x text-danger"></i>',
        'danger'  => '<i class="fas fa-times-circle fa-2x text-danger"></i>',
        'warning' => '<i class="fas fa-exclamation-triangle fa-2x text-warning"></i>',
        'info'    => '<i class="fas fa-info-circle fa-2x text-info"></i>',
    ];
    return $icons[$type] ?? $icons['info'];
}

function getAlertTitle($type) {
    $titles = [
        'success' => 'Success!',
        'error'   => 'Error!',
        'danger'  => 'Danger!',
        'warning' => 'Warning!',
        'info'    => 'Information',
    ];
    return $titles[$type] ?? 'Notice';
}

// ------------------------------
// Display flash messages
// ------------------------------
foreach ($flashes as $type => $data) {
    $data = (array) $data;

    foreach ($data as $message) {
        echo Alert::widget([
            'options' => [
                'class' => 'alert-' . $type . ' alert-dismissible fade show flash-message',
                'role' => 'alert',
                'style' => '
                    border-radius: 10px; 
                    border: none; 
                    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                    margin-bottom: 15px;
                '
            ],
            'body' =>
                '<div class="d-flex align-items-center">
                    <div class="mr-3">
                        ' . getAlertIcon($type) . '
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading mb-1">' . getAlertTitle($type) . '</h5>
                        ' . $message . '
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>',
        ]);
    }

    // Remove flash so it doesn't repeat
    $session->removeFlash($type);
}
?>
