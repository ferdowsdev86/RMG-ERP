<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class BaseController extends Controller
{
    protected $model;

    protected function set_datatable_default_properties(Request $request)
    {
        $this->model->setOrderValue($request->input('order.0.column'));
        $this->model->setDirValue($request->input('order.0.dir'));
        $this->model->setLengthValue($request->input('length'));
        $this->model->setStartValue($request->input('start'));
    }

    protected function datatable_draw($draw, $recordsTotal, $recordsFiltered, $data)
    {
        return array(
            "draw" => $draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data,
        );
    }

    protected function store_message($result, $update_id = null)
    {
        return $result ? ['status' => 'success','message' => !empty($update_id) ? 'Data Has Been Updated Successfully' : 'Data Has Been Saved Successfully']
        : ['status' => 'error','message' => !empty($update_id) ? 'Failed To Update Data' : 'Failed To Save Data'];
    }

    protected function delete_message($result)
    {
        return $result ? ['status' => 'success','message' => 'Data Has Been Delete Successfully']
        : ['status' => 'error','message' => 'Failed To Delete Data'];
    }

    protected function bulk_delete_message($result)
    {
        return $result ? ['status' => 'success','message' => 'Selected Data Has Been Delete Successfully']
        : ['status' => 'error','message' => 'Failed To Delete Selected Data'];
    }

    protected function unauthorized()
    {
        return ['status'=>'error','message'=>'Unauthorized Access Blocked!'];
    }

    protected function data_message($data)
    {
        return $data ? $data : ['status' => 'error','message' => 'No data found'];
    }

    protected function track_data($collection, $update_id=null)
    {
        $created_by   = $modified_by = auth()->user()->name;
        $created_at   = $updated_at  = Carbon::now();   
        return $update_id ? $collection->merge(compact('modified_by','updated_at')) : $collection->merge(compact('created_by','created_at'));
    }



    
}