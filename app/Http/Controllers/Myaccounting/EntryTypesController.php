<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\EntryType;

use App,DB;
use Illuminate\Support\Facades\Auth;
use DataTables;

class EntryTypesController extends Controller
{   

     /**
     * Set global data table headers.
     *
     * @return headerColumns
     */
     public function headerColumns($value='')
     {
        $rows =  array(
            ['SL', 'SL'],
            ['label', 'label',],
            ['name', 'name'],
            ['description', 'description', 'text-left'],
            ['prefix', 'prefix', 'text-center'], 
            ['suffix', 'suffix', 'text-center'],
            ['restriction', 'restriction', 'text-left'], 
            ['actions', 'actions', 'text-center'],
        );
        return $rows;
    }

    public function index()
    {
        $title = 'Entry Types';
        try {

            $entryTypes = EntryType::when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            $options=[
                'entry-type-edit'=>auth()->user()->hasPermissionTo('entry-type-edit'),
                'entry-type-delete'=>auth()->user()->hasPermissionTo('entry-type-delete'),
            ];

            if (request()->ajax()) {
                return Datatables::of($entryTypes)
                ->addIndexColumn()
                ->editColumn('restriction', function($entryType){
                    return entryTypeRestrictions($entryType->restriction)['name'];
                })
                ->addColumn('actions', function($entryType) use($options){
                    $actions='';

                    if($options['entry-type-edit']){
                        $actions.='<a class="btn btn-xs btn-primary" href="'.url('accounting/entry-types/'.$entryType->id.'/edit') .'"><i class="la la-edit"></i></a>';
                    }
                    if($options['entry-type-delete']){
                        $actions.='<a class="btn btn-xs btn-danger deleteBtn ml-2" onclick="deleteBtn($(this))" data-src="'.route('accounting.entry-types.destroy', $entryType->id).'"><i class="la la-trash"></i></a>';
                    }
                    return $actions;
                })
                ->rawColumns(['restriction','actions'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns' => $this->headerColumns(),
            ];
            return view('accounting.backend.pages.entryTypes.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Entry Type',
        ];

        return view('accounting.backend.pages.entryTypes.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|unique:entry_types',
            'name' => 'required',
            'description' => 'required',
        ]);

        try{
            EntryType::create($request->all());
            return $this->redirectBackWithSuccess("Entry Type has been created successfully", 'accounting.entry-types.create');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Entry Type',
            'entryType' => EntryType::findOrFail($id)
        ];

        return view('accounting.backend.pages.entryTypes.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'label' => 'required|unique:entry_types,label,'.$id,
            'name' => 'required',
            'description' => 'required',
        ]);

        try{
            EntryType::find($id)->fill($request->all())->save();
            return $this->redirectBackWithSuccess("Entry Type has been updated successfully", 'accounting.entry-types.index');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        try{
            EntryType::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => "Entry Type has been Deleted!"
            ]);
        }catch (\Throwable $th){
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
