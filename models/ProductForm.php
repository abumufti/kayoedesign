<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


class ProductForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $type;
    public $description;
    public $imageFile;

    public function rules()
    {
        return [
            [['type','description'], 'required'],
            [['imageFile'], 'required', 'on' => 'create'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
            ['imageFile', 'image', 'minWidth' => 800, 'minHeight' => 600], 
        ];
    }

    
    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {

            $product = new MuvtiProducts();
            $product->type = $this->type;
            $product->description = $this->description;
            $product->status = 'waiting';

            if($product->save()){

                $product = MuvtiProducts::findOne(["id" => $product->id]);
                
                if(isset($this->imageFile)){
                    
                    $this->imageFile->saveAs('assets/img/products/'.'products-'.$product->id.'.' . $this->imageFile->extension);
                    $product->image = 'assets/img/products/'.'products-'.$product->id.'.' . $this->imageFile->extension;

                }

                return $product->save();

            }else{

                return false;
            }
        }

    }

    public function update($id)
    {
        if ($this->validate()) {
            
            $product = MuvtiProducts::findOne(["id" => $id]);
            $product->type = $this->type;
            $product->description = $this->description;
            $product->status = 'waiting';
            
            if(isset($this->imageFile) && $this->imageFile !="" ){

                if($product->image != '-' && $product->image != ''){
                    
                    $unlink = unlink($product->image);

                }
                    
                $this->imageFile->saveAs('assets/img/products/'.'products-'.$product->id.'.' . $this->imageFile->extension);
                $product->image = 'assets/img/products/'.'products-'.$product->id.'.' . $this->imageFile->extension;
                
            }
            
            return $product->save();

        }

        return false;
    }

    public function remove($id)
    {
        if ($this->validate()) {
            
            $product = MuvtiProducts::findOne(["id" => $id]);
            
            if($product->image != '-'){
                    
                $unlink = unlink($product->image);

            }
                    
            return $product->delete();

        }

        return false;
    }
}
