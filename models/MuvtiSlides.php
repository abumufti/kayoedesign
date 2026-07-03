<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_slides".
 *
 * @property int $id
 * @property string $slogan
 * @property string $pesan
 * @property string $image1
 * @property string $image2
 * @property string $image3
 * @property string $image4
 * @property string $status
 * @property string $comments
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiSlides extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_slides';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['comments'], 'default', 'value' => ''],
            [['status'], 'default', 'value' => 'waiting'],
            [['slogan','pesan'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['slogan','pesan'], 'string', 'max' => 5000],
            [['image1', 'image2', 'image3', 'image4'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 20],
            [['comments'], 'string', 'max' => 2000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'slogan' => 'Slogan',
            'pesan' => 'Pesan',
            'image1' => 'Image1',
            'image2' => 'Image2',
            'image3' => 'Image3',
            'image4' => 'Image4',
            'status' => 'Status',
            'comments' => 'Comments',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }

}
