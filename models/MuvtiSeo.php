<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_seo".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string $keywords
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiSeo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_seo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description', 'keywords'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['title'], 'string', 'max' => 500],
            [['description', 'keywords'], 'string', 'max' => 5000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'keywords' => 'Keywords',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
