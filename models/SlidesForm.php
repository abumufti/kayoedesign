<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


class slidesForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $slogan;
    public $pesan;
    public $image1;
    public $image2;
    public $image3;

    public function rules()
    {
        return [
            [['slogan','pesan'], 'required'],
            [['image1','image2','image3'], 'required', 'on' => 'create'],
            [['image1','image2','image3'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
            [['image1','image2','image3'], 'image', 'minWidth' => 1920, 'minHeight' => 1920], 
        ];
    }


    public function update($id)
    {
        if ($this->validate()) {
            
            $slides = MuvtiSlides::findOne(["id" => $id]);
            $slides->slogan = $this->slogan;
            $slides->pesan = $this->pesan;
            $slides->status = 'approved';
            
            if(isset($this->image1) && $this->image1 !="" ){
                    
                $this->image1->saveAs('assets/img/slides/slide-1.'. $this->image1->extension);
                $slides->image1 = 'assets/img/slides/slide-1.'. $this->image1->extension;
                
            }

            if(isset($this->image2) && $this->image2 !="" ){
                    
                $this->image2->saveAs('assets/img/slides/slide-2.'. $this->image2->extension);
                $slides->image2 = 'assets/img/slides/slide-2.'. $this->image2->extension;
                
            }

            if(isset($this->image3) && $this->image3 !="" ){
                    
                $this->image3->saveAs('assets/img/slides/slide-3.'. $this->image3->extension);
                $slides->image3 = 'assets/img/slides/slide-3.'. $this->image3->extension;
                
            }
            
            return $slides->save();

        }

        return false;
    }
}
