<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Models\PmsModels\Accounts\Tag;
use App,DB;
use Illuminate\Support\Facades\Auth;
use DataTables;

class TagsController extends Controller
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
            ['title', 'title',],
            ['color', 'color'],
            ['background', 'background', 'text-left'],
            ['actions', 'actions', 'text-center'],
        );
        return $rows;
    }

    public function index()
    {
        $title = 'Tags';
        try {

            $tags = Tag::when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            $options=[
                'tag-edit'=>auth()->user()->hasPermissionTo('tag-edit'),
                'tag-delete'=>auth()->user()->hasPermissionTo('tag-delete'),
            ];

            if (request()->ajax()) {
                return Datatables::of($tags)
                ->addIndexColumn()
                ->editColumn('color', function($tag){
                    return '<span style="background: '.$tag->background .';color: '. $tag->color.'">'. $tag->color.'</span>';
                })
                ->editColumn('background', function($tag){
                    return '<span style="background: '.$tag->background .';color: '. $tag->color.'">'. $tag->background.'</span>';
                })
                ->addColumn('actions', function($tag) use($options){
                    $actions='';

                    if($options['tag-edit']){
                        $actions.='<a class="btn btn-xs btn-primary" href="'.url('accounting/tags/'.$tag->id.'/edit') .'"><i class="la la-edit"></i></a>';
                    }
                    if($options['tag-delete']){
                        $actions.='<a class="btn btn-xs btn-danger deleteBtn ml-2" onclick="deleteBtn($(this))" data-src="'.route('accounting.tags.destroy', $tag->id).'"><i class="la la-trash"></i></a>';
                    }
                    return $actions;
                })
                ->rawColumns(['color','background','actions'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns' => $this->headerColumns(),
            ];

          
            return view('accounting.backend.pages.tags.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Tag',
        ];

        return view('accounting.backend.pages.tags.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:tags',
            'color' => 'required',
            'background' => 'required',
        ]);

        try{
            Tag::create($request->all());
            return $this->redirectBackWithSuccess("Tag has been created successfully", 'accounting.tags.create');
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
            'title' => 'Edit Tag',
            'tag' => Tag::findOrFail($id)
        ];

        return view('accounting.backend.pages.tags.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|unique:tags,title,'.$id,
            'color' => 'required',
            'background' => 'required',
        ]);

        try{
            Tag::find($id)->fill($request->all())->save();
            return $this->redirectBackWithSuccess("Tag has been updated successfully", 'accounting.tags.index');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        try{
            Tag::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => "Tag has been Deleted!"
            ]);
        }catch (\Throwable $th){
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
