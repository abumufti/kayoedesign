<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_users".
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $gmail
 * @property string $password
 * @property string $authKey
 * @property string $accessToken
 * @property string $role
 * @property bool $status
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiUsers extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['gmail'], 'default', 'value' => ''],
            [['status'], 'default', 'value' => 0],
            [['username', 'email', 'password', 'authKey', 'accessToken', 'role'], 'required'],
            [['status'], 'boolean'],
            [['created_date', 'updated_date'], 'safe'],
            [['username', 'email', 'gmail', 'password', 'role'], 'string', 'max' => 200],
            [['authKey', 'accessToken'], 'string', 'max' => 2000],
            [['email'], 'unique'],
            [['gmail'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'email' => 'Email',
            'gmail' => 'Gmail',
            'password' => 'Password',
            'authKey' => 'Auth Key',
            'accessToken' => 'Access Token',
            'role' => 'Role',
            'status' => 'Status',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }

}
