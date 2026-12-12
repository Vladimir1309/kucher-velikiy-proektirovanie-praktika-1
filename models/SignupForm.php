<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $email;
    public $phone;
    public $password;

    public function rules()
    {
        return [
            [['email', 'phone', 'password'], 'required', 'message' => 'Заполните это поле.'],
            ['email', 'email', 'message' => 'Введите корректный email.'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже зарегистрирован.'],
            ['phone', 'string', 'max' => 20],
            ['password', 'string', 'min' => 6, 'tooShort' => 'Пароль должен содержать минимум 6 символов.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => 'Почта',
            'phone' => 'Телефон',
            'password' => 'Пароль',
        ];
    }

    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->email = $this->email;
        $user->phone = $this->phone;
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        $user->role_id = 1; // 1 — Клиент по таблице role

        return $user->save() ? $user : null;
    }
}
