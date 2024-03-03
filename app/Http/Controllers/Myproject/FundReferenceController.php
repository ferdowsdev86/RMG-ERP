<?php
namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\BaseController;
use App\Models\MyProject\FundReference;
use Illuminate\Http\Request;

class FundReferenceController extends BaseController
{
    protected $model;
    public function __construct(FundReference $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        

        if(auth()->user()->canany(['Fund Reference']))
        {
            $title = 'Fund Reference';
            return view('my_project.backend.pages.fund-reference.index',compact('title'));
        }else{
            return redirect()->back()->with('Unautorized');
        }
        
    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $action = '';
                $action .= ' <a class="btn btn-sm btn-outline-success edit_item" href="javascript:void(0);" data-id="'.$value->id.'" data-fr_name="'.$value->fr_name.'"
                    data-fr_sname="'.$value->fr_sname.'">
                <i class="fa fa-edit mr-2"></i> Edit
                </a>';
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $value->fr_name;
                $row[] = $value->fr_sname;
                $row[] = $action;
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        if(empty($request->update_id))
        {
            $result = $this->model->create(collect($request->all())->except('update_id')->merge(['created_by'=>auth()->user()->id])->all());
        }else{
            $result = $this->model->find($request->update_id)->update(collect($request->all())->except('update_id')->merge(['updated_by'=>auth()->user()->id])->all());
        }
        if($result)
        {
            $data['status'] = 'success';
            $data['message'] = 'Data has been saved';
        }else{
            $data['message'] = 'Failed to save data';
        }
        return response()->json($data);
    }
}