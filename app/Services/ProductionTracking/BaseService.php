<?php

namespace App\Services\ProductionTracking;

class BaseService
{
    protected $model;

    protected $filter;

    public function __call($name, $arguments)
    {
        $this->model->{$name}($arguments);
    }

    public function setModel($model): BaseService
    {
        $this->model = $model;

        return $this;
    }

    public function getModel()
    {
        return $this->model;
    }
}
