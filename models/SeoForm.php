<?php

namespace app\models;

use Yii;
use yii\base\Model;


class SeoForm extends Model
{
    public $title;
    public $description;
    public $keywords;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['title', 'description','keywords'], 'required'],
        ];
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function update($id)
    {
        if ($this->validate()) {
            
            $about = MuvtiSeo::findOne(["id" => "1"]);
            $about->title = $this->title;
            $about->description = $this->description;
            $about->keywords = $this->keywords;
            
            return $about->save();

        }

        return false;
    }

    
}
