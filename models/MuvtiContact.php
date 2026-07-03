<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_contact".
 *
 * @property int $id
 * @property string $company
 * @property string $email
 * @property string $instagram
 * @property string $tiktok
 * @property string $facebook
 * @property string $address
 * @property string $image
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiContact extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_contact';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company', 'email', 'instagram', 'tiktok', 'facebook', 'address', 'image'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['company', 'email', 'instagram', 'tiktok', 'facebook'], 'string', 'max' => 200],
            [['address'], 'string', 'max' => 500],
            [['image'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company' => 'Company',
            'email' => 'Email',
            'instagram' => 'Instagram',
            'tiktok' => 'Tiktok',
            'facebook' => 'Facebook',
            'address' => 'Address',
            'image' => 'Image',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }

}
