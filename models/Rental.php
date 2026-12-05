<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rental".
 *
 * @property int $id
 * @property int $user_id
 * @property int $bike_id
 * @property string $start_time
 * @property string $end_time
 * @property int $status_id
 *
 * @property Bike $bike
 * @property RentalStatus $status
 * @property User $user
 */
class Rental extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rental';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'bike_id', 'start_time', 'end_time', 'status_id'], 'required'],
            [['user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
            [['bike_id'], 'exist', 'skipOnError' => true, 'targetClass' => Bike::class, 'targetAttribute' => ['bike_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => RentalStatus::class, 'targetAttribute' => ['status_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'bike_id' => 'Bike ID',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'status_id' => 'Status ID',
        ];
    }

    /**
     * Gets query for [[Bike]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBike()
    {
        return $this->hasOne(Bike::class, ['id' => 'bike_id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(RentalStatus::class, ['id' => 'status_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
