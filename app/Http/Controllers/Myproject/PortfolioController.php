<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MyProject\Portfolio;
use App, DB, DataTables;

class PortfolioController extends Controller
{

    public function headerColumns()
    {
        return array(
            ['SL', 'SL'],
            ['name', 'name'],
            ['details', 'details'],
            ['start_date', 'start_date', 'text-center'],
            ['end_date', 'end_date', 'text-center'],
            ['progress', 'status_at', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            if (request()->ajax()) {
                return Datatables::of(Portfolio::query())
                    ->addIndexColumn()
                    ->addColumn('progress', function($portfolio){
                        return $portfolio->status_at;
                    })
                    ->filterColumn('progress', function ($query, $keyword) {
                        return $query->where('status_at', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('progress', function ($query, $order) {
                        return $query->orderBy('status_at', $order);
                    })
                    ->addColumn('actions', function($portfolio){
                        $actions = '';
                        
                        if(auth()->user()->hasPermissionTo('portfolio-edit')){
                            $actions .= '<a class="btn btn-xs btn-primary mr-1" href="'.url('pms/portfolio/'.$portfolio->id.'/edit').'"><i class="la la-edit"></i></a>';
                        }

                        if(auth()->user()->hasPermissionTo('portfolio-delete')){
                            $actions .= '<a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('my_project.portfolio.destroy', $portfolio->id).'"><i class="la la-trash"></i></a>';
                        }
                        
                        return $actions;
                    })
                    ->rawColumns(['progress', 'actions'])
                    ->make(true);
            }
            
            return view('my_project.backend.pages.portfolio.index', [
                'title' => 'Portfolios',
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         $data = [
            'title' => 'New Portfolio',
        ];

        return view('my_project.backend.pages.portfolio.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        try{
            Portfolio::create($request->all());
            return $this->redirectBackWithSuccess("Portfolio has been created successfully", 'my_project.portfolio.index');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
        $data = [
            'title' => 'Edit Portfolio',
            'portfolio' => Portfolio::findOrFail($id)
        ];

        return view('my_project.backend.pages.portfolio.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
         $request->validate([
            //'name' => 'required|unique:portfolios,name,'.$id,
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        try{
            Portfolio::find($id)->fill($request->all())->save();
            return $this->redirectBackWithSuccess("Portfolio has been updated successfully", 'my_project.portfolio.index');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         try{
            Portfolio::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => "Portfolio has been Deleted!"
            ]);
        }catch (\Throwable $th){
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
