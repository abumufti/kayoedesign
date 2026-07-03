<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


class ProjectsForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $product;
    public $project;
    public $client;
    public $description;
    public $image1;
    public $image2;
    public $image3;

    public function rules()
    {
        return [
            [['product','project','client','description'], 'required'],
            [['image1','image2','image3'], 'required', 'on' => 'create'],
            [['image1','image2','image3'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
            [['image1','image2','image3'], 'image', 'minWidth' => 1024, 'minHeight' => 768], 
        ];
    }

    
    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {

            $details = new MuvtiProjects();
            $details->product_id = $this->product;
            $details->name = $this->project;
            $details->client = $this->client;
            $details->description = $this->description;
            $details->status = 'waiting';

                if(isset($this->image1) && $this->image1 !="" ){
                    
                    $this->image1->saveAs('assets/img/projects/'.$this->product.'1-'.$details->id.'.' . $this->image1->extension);
                    $details->image1 = 'assets/img/projects/'.$this->product.'1-'.$details->id.'.' . $this->image1->extension;
                    
                }
    
                if(isset($this->image2) && $this->image2 !="" ){
                        
                    $this->image2->saveAs('assets/img/projects/'.$this->product.'2-'.$details->id.'.' . $this->image2->extension);
                    $details->image2 = 'assets/img/projects/'.$this->product.'2-'.$details->id.'.' . $this->image2->extension;
                    
                }
    
                if(isset($this->image3) && $this->image3 !="" ){
                        
                    $this->image3->saveAs('assets/img/projects/'.$this->product.'3-'.$details->id.'.' . $this->image3->extension);
                    $details->image3 = 'assets/img/projects/'.$this->product.'3-'.$details->id.'.' . $this->image3->extension;
                    
                }

                return $details->save();

        }

    }

    public function update($id)
    {
        if ($this->validate()) {
            
            $details = MuvtiProjects::findOne(["id" => $id]);
            $details->product_id = $this->product;
            $details->name = $this->project;
            $details->client = $this->client;
            $details->description = $this->description;
            $details->status = 'waiting';
            
            if(isset($this->image1) && $this->image1 !="" ){

                if($details->image1 != '-' && $details->image1 != ''){
                    
                    $unlink = unlink($details->image1);

                }
                    
                $this->image1->saveAs('assets/img/projects/'.str_replace(' ', '', $this->project).'1'.'.' . $this->image1->extension);
                $details->image1 = 'assets/img/projects/'.str_replace(' ', '', $this->project).'1'.'.' . $this->image1->extension;
                
            }

            if(isset($this->image2) && $this->image2 !="" ){

                if($details->image2 != '-' && $details->image2 != ''){
                    
                    $unlink = unlink($details->image2);

                }
                    
                $this->image2->saveAs('assets/img/projects/'.str_replace(' ', '', $this->project).'2'.'.' . $this->image2->extension);
                $details->image2 = 'assets/img/projects/'.str_replace(' ', '', $this->project).'2'.'.' . $this->image2->extension;
                
            }

            if(isset($this->image3) && $this->image3 !="" ){

                if($details->image3 != '-' && $details->image3 != ''){
                    
                    $unlink = unlink($details->image3);

                }
                    
                $this->image3->saveAs('assets/img/projects/'.str_replace(' ', '', $this->project).'3'.'.' . $this->image3->extension);
                $details->image3 = 'assets/img/projects/'.str_replace(' ', '', $this->project).'3'.'.' . $this->image3->extension;
                
            }
            
            return $details->save();

        }

        return false;
    }

    public function remove($id)
    {
        if ($this->validate()) {
            
            $details = MuvtiProjects::findOne(["id" => $id]);

            if($details->image1 != '-'){
                    
                $unlink = unlink($details->image1);

            }

            if($details->image2 != '-'){
                    
                $unlink = unlink($details->image2);

            }

            if($details->image3 != '-'){
                    
                $unlink = unlink($details->image3);

            }
            
            return $details->delete();

        }

        return false;
    }
}
