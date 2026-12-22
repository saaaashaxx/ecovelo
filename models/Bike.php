<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bike".
 *
 * @property int $id
 * @property string $name
 * @property int $type_id
 * @property int $status_id
 *
 * @property Rental[] $rentals
 * @property BikeStatus $status
 * @property BikeType $type
 */
class Bike extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bike';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type_id', 'status_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['name', 'type_id', 'status_id'], 'required'],
            [['status_id'], 'exist',
                'skipOnError' => true,
                'targetClass' => BikeStatus::class,
                'targetAttribute' => ['status_id' => 'id']
            ],
            [['type_id'], 'exist',
                'skipOnError' => true,
                'targetClass' => BikeType::class,
                'targetAttribute' => ['type_id' => 'id']
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Номер',
            'name' => 'Название велосипеда',
            'type_id' => 'Тип велосипеда',
            'status_id' => 'Статус велосипеда',
        ];
    }

    /**
     * Gets query for [[Rentals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::className(), ['bike_id' => 'id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(BikeStatus::className(), ['id' => 'status_id']);
    }

    /**
     * Gets query for [[Type]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(BikeType::className(), ['id' => 'type_id']);
    }
}
