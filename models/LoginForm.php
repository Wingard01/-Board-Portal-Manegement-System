<?php
namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $company_id;
    public $email;
    public $password;
    public $rememberMe = true;

    private $_user = null;

    public function rules()
    {
        return [
            [['email', 'password'], 'required'],
            
            ['company_id', 'required', 'when' => function($model) {
                $user = $this->getUser();
                return $user && $user->role_id != 1 && !$user->company_id; 
            }, 'message' => 'Please select a company.'],
            ['company_id', 'integer'],
            ['company_id', 'validateCompany'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
            ['email', 'email'], // optional, validates email format
        ];
    }

    public function validateCompany($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if ($user && $user->role_id != 1 && $this->company_id && $user->company_id && $user->company_id != $this->company_id) {
                $this->addError($attribute, 'User is not associated with the selected company.');
            }
            if ($user && $user->role_id != 1 && !$user->company_id && !$this->company_id) {
                $this->addError($attribute, 'Company selection is required.');
            }
            if ($this->company_id && !Company::findOne($this->company_id)) {
                $this->addError($attribute, 'Selected company does not exist.');
            }
        }
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect email or password.');
            }
        }
    }

    public function login()
    {
        if ($this->validate()) {
            $user = $this->getUser();

            if (Yii::$app->user->login(
                $user,
                $this->rememberMe ? 3600 * 24 * 30 : 0
            )) {
                // Store company data in session for sidebar
                if ($user->isSuperAdmin()) {
                    Yii::$app->session->remove('company_id');
                    Yii::$app->session->remove('company_name');
                } else {
                    $companyId = $user->company_id ?? $this->company_id;
                    Yii::$app->session->set('company_id', $companyId);
                    
                    if ($companyId) {
                        $company = Company::findOne($companyId);
                        if ($company) {
                            Yii::$app->session->set('company_name', $company->name);
                        }
                    }
                }

                return true;
            }
        }
        return false;
    }

    public function getUser()
    {
        if ($this->_user === null) {
            $this->_user = User::findOne(['email' => $this->email]); // fetch by email
        }
        return $this->_user;
    }

    public function attributeLabels()
    {
        return [
            'company_id' => 'Company',
            'email' => 'Email',
            'password' => 'Password',
            'rememberMe' => 'Remember Me',
        ];
    }
}
