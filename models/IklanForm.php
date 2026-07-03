<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


class IklanForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $name;
    public $imageFile;

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['imageFile'], 'required', 'on' => 'create'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png'],
            ['imageFile', 'image', 'minWidth' => 400, 'minHeight' => 112], 
        ];
    }

    
    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {

            $item = new MuvtiIklan();
            $item->name = $this->name;
            $item->status = 'waiting';

            if($item->save()){

                $item = MuvtiIklan::findOne(["id" => $item->id]);

                if(isset($this->imageFile)){
                    
                    $this->imageFile->saveAs('assets/img/iklans/'.'iklan-'.$item->id.'.' . $this->imageFile->extension);
                    $item->image = 'assets/img/iklans/'.'iklan-'.$item->id.'.' . $this->imageFile->extension;
                    
                }

                return $item->save();

            }else{

                return false;
            }
        }

    }

    public function update($id)
    {
        if ($this->validate()) {
            
            $item = MuvtiIklan::findOne(["id" => $id]);
            $item->name = $this->name;
            $item->status = 'waiting';

            if(isset($this->imageFile) && $this->imageFile !="" ){
                
                if($item->image != '-' && $item->image != ""){
                    
                    $unlink = unlink($item->image);
                    
                }

                $this->imageFile->saveAs('assets/img/iklans/'.'iklan-'.$item->id.'.' . $this->imageFile->extension);
                $item->image = 'assets/img/iklans/'.'iklan-'.$item->id.'.' . $this->imageFile->extension;

    
            }
            
            return $item->save();

        }

        return false;
    }

    public function remove($id)
    {
        if ($this->validate()) {
            
            $item = MuvtiIklan::findOne(["id" => $id]);

            if($item->image != '-'){
                    
                $unlink = unlink($item->image);

            }
                
            return $item->delete();

        }

        return false;
    }
}
