<?php

namespace app\models;

use Yii;
use yii\base\Model;

class CustomNotificationForm extends Model
{
    public $subject;
    public $custom_message;
    public $participants = [];

    public function rules()
    {
        return [
            [['subject', 'custom_message'], 'required'],
            [['custom_message'], 'string'],
            [['subject'], 'string', 'max' => 255],
            [['participants'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'subject' => 'Email Subject',
            'custom_message' => 'Message',
            'participants' => 'Participants',
        ];
    }
}