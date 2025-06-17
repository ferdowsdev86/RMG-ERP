<?php

namespace App\Services;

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

    public function jsonRespond($data = [], $message = '', $type = 'success', $statusCode = 200)
    {
        return response()->json([
            'type' => $type,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
}
