<?php

namespace app\components;

use Yii;
use yii\base\Component;
use app\models\User;
use app\models\ActionItems;
use app\models\Meetings;
use app\models\Resolutions;
use app\models\Documents;

class DashboardHelper extends Component
{
    public static function getAssignedUserName($userId)
    {
        if (!$userId) return 'Unassigned';
        
        $user = User::findOne($userId);
        return $user ? $user->username : 'Unassigned';
    }
    
    public static function getPriorityBadgeClass($priority)
    {
        $priority = strtoupper($priority);
        
        switch ($priority) {
            case 'HIGH':
            case 'URGENT':
                return 'badge-danger';
            case 'MEDIUM':
                return 'badge-warning';
            case 'LOW':
                return 'badge-info';
            default:
                return 'badge-secondary';
        }
    }
    
    public static function getStatusBadgeClass($status)
    {
        $status = strtolower($status);
        
        switch ($status) {
            case 'pending':
                return 'badge-warning';
            case 'in_progress':
            case 'in progress':
                return 'badge-info';
            case 'completed':
            case 'done':
                return 'badge-success';
            case 'cancelled':
            
                return 'badge-danger';
            default:
                return 'badge-secondary';
        }
    }
    
    public static function getFileIconClass($filename)
    {
        if (!$filename) {
            return ['icon' => 'file', 'color' => 'secondary'];
        }
        
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        switch ($extension) {
            case 'pdf':
                return ['icon' => 'file-pdf', 'color' => 'danger'];
            case 'doc':
            case 'docx':
                return ['icon' => 'file-word', 'color' => 'primary'];
            case 'xls':
            case 'xlsx':
                return ['icon' => 'file-excel', 'color' => 'success'];
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
            case 'bmp':
                return ['icon' => 'file-image', 'color' => 'warning'];
            case 'ppt':
            case 'pptx':
                return ['icon' => 'file-powerpoint', 'color' => 'warning'];
            case 'zip':
            case 'rar':
            case '7z':
                return ['icon' => 'file-zip-box', 'color' => 'info'];
            default:
                return ['icon' => 'file', 'color' => 'secondary'];
        }
    }
    
    public static function getMeetingStatusClass($status)
    {
        $status = strtolower($status);
        
        switch ($status) {
            case 'scheduled':
            case 'upcoming':
                return 'badge-primary';
            case 'completed':
            case 'finished':
                return 'badge-success';
            case 'cancelled':
            case 'canceled':
                return 'badge-danger';
            case 'in_progress':
            case 'ongoing':
                return 'badge-info';
            default:
                return 'badge-secondary';
        }
    }
}