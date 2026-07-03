<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_categories".
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiCategories extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_categories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'type'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['name', 'type'], 'string', 'max' => 200],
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
            'type' => 'Type',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
