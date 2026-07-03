<?php

namespace app\models;

use Yii;
use yii\base\Model;


class ContactForm extends Model
{
    public $company;
    public $email;
    public $instagram;
    public $tiktok;
    public $facebook;
    public $address;
    public $img;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['company', 'email','instagram','tiktok','facebook','address'], 'required'],
            ['email', 'email'],
            [['img'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
            ['img', 'image', 'minWidth' => 1600, 'minHeight' => 1053], 
        ];
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function update()
    {

        if ($this->validate()) {
            
            $contact = MuvtiContact::findOne(["id" => "1"]);
            $contact->company = $this->company;
            $contact->email = $this->email;
            $contact->instagram = $this->instagram;
            $contact->tiktok = $this->tiktok;
            $contact->facebook = $this->facebook;
            $contact->address = $this->address;

            if(isset($this->img) && $this->img !="" ){

                if($contact->image != '-'){
                    
                    $unlink = unlink($contact->image);

                }
                    
                $this->img->saveAs('assets/img/'.'company'.'.'.$this->img->extension);
                $contact->image = 'assets/img/'.'company'.'.'.$this->img->extension;
                
            }

            return $contact->save();

        }

        return false;
    }

    
}
