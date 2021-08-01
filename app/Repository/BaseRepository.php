<?php

namespace App\Repositories;

use App\Repositories\BaseInterface;

abstract class BaseRepository implements  BaseInterface
{

    protected $modelName;


    public function all()
    {
        // TODO: Implement getAll() method.
        $instance=$this->getNewInstance();
        return $instance->all();
    }

    public function find($id,$relation=[])
    {
        // TODO: Implement getById() method.
        $instance=$this->getNewInstance();
        return $instance->with($relation)->find($id);
    }
    protected function getNewInstance(){
        $model=$this->modelName;
        return new $model;
    }
}