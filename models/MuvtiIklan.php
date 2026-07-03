<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_iklan".
 *
 * @property int $id
 * @property string $name
 * @property string $image
 * @property string $status
 * @property string $comments
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiIklan extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_iklan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['name', 'image'], 'string', 'max' => 100],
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
            'name' => 'Name',
            'image' => 'Image',
            'status' => 'Status',
            'comments' => 'Comments',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
