<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class UserForm extends Model
{
    public $email;
    public $gmail;
    public $password;
    public $role;
    public $status;
    public $action;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['email', 'role','status','gmail'], 'required'],
            ['password', 'required', 'when' => function($model) {
                return $model->action == 'create';
            }],
            [['email','gmail'], 'email'],
        ];
    }

        /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {
            
            $user = new MuvtiUsers();
            $user->role = $this->role;
            $user->username = $this->email;
            $user->email = $this->email;
            $user->gmail = $this->gmail;
            $user->password = Yii::$app->getSecurity()->generatePasswordHash($this->password);
            $user->authKey = '-';
            $user->accessToken = '-';
            $user->status = $this->status;
            
            return $user->save();

        }

        return false;
    }

            /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function update($id)
    {
        if ($this->validate()) {
            
            $user = MuvtiUsers::findOne(["id" => $id]);
            $user->role = $this->role;
            $user->username = $this->email;
            $user->email = $this->email;
            $user->gmail = $this->gmail;
            $user->password = strlen($this->password) > 0 ? Yii::$app->getSecurity()->generatePasswordHash($this->password):$user->password;
            $user->authKey = '-';
            $user->accessToken = '-';
            $user->status = $this->status;
            
            return $user->save();

        }

        return false;
    }

    public function check($model){

        $data=[];

        if ($this->validate()){

            $data = MuvtiUsers::find()->asArray()->where(["email"=>$model->email])->orWhere(["gmail"=>$model->gmail])->one();

        }

        return $data;

    }

    
}
