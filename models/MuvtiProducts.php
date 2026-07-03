<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_products".
 *
 * @property int $id
 * @property string $type
 * @property string $description
 * @property string $image
 * @property string $status
 * @property string $comments
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiProducts extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_products';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'description'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['type'], 'string', 'max' => 200],
            [['description'], 'string', 'max' => 5000],
            [['image'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 10],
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
            'type' => 'Type',
            'description' => 'Description',
            'image' => 'Image',
            'status' => 'Status',
            'comments' => 'Comments',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
