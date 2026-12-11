<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $email
 * @property string $password_hash
 * @property string $phone
 * @property int $role_id
 *
 * @property Rental[] $rentals
 * @property Role $role
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'password_hash'], 'required'],
            ['email', 'email'],
            ['email', 'unique'],
            ['phone', 'string', 'max' => 20],
            ['password_hash', 'string', 'min' => 6],
            [['role_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Почта',
            'password_hash' => 'Пароль-Хэш',
            'phone' => 'Телефон',
            'role_id' => 'Айди роли',
        ];
    }

    /**
     * Gets query for [[Rentals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // токены не используем
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null; // поле auth_key в таблице отсутствует
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public static function findByEmail($email)
    {
        return static::findOne([
            'email' => $email,
            // 'status' => self::STATUS_ACTIVE,
        ]);
    }

    public function isAdmin()
    {
        return $this->role->name === 'Администратор'; // id роли администратора
    }

}
