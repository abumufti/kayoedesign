<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_projects".
 *
 * @property int $id
 * @property int $product_id
 * @property string $name
 * @property string $client
 * @property string $description
 * @property string $image1
 * @property string $image2
 * @property string $image3
 * @property string $status
 * @property string $comments
 * @property string $created_date
 * @property string $updated_date
 *
 * @property MuvtiProducts $product
 */
class MuvtiProjects extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_projects';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['comments'], 'default', 'value' => ''],
            [['status'], 'default', 'value' => 'waiting'],
            [['product_id', 'name', 'description'], 'required'],
            [['product_id'], 'integer'],
            [['created_date', 'updated_date'], 'safe'],
            [['name', 'client', 'image1', 'image2', 'image3'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 5000],
            [['status'], 'string', 'max' => 10],
            [['comments'], 'string', 'max' => 2000],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => MuvtiProducts::class, 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product ID',
            'name' => 'Name',
            'client' => 'Client',
            'description' => 'Description',
            'image1' => 'Image1',
            'image2' => 'Image2',
            'image3' => 'Image3',
            'status' => 'Status',
            'comments' => 'Comments',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(MuvtiProducts::class, ['id' => 'product_id']);
    }

}
