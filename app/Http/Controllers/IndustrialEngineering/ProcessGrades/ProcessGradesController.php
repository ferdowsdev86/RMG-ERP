<?php

namespace App\Http\Controllers\IndustrialEngineering\ProcessGrades;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB,Validator;

class ProcessGradesController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

         return view('industrial_engineering.process-grades.index');
    }

    public function indexList(Request $request){

        $query = DB::table('process_grades AS pg')
                ->select([
                    'pg.*',
                    'pg.grade_name',
                    DB::raw("CASE
                                WHEN pg.type = 1 THEN 'Top Process'
                                WHEN pg.type = 2 THEN 'Bottom Process'
                                ELSE 'Unknown'
                            END AS type_name"),
                ])
                ->when($request->filled('search'), function ($q) use ($request) {
                    $searchValue = "%{$request->search}%";
                    $q->where(function ($q) use ($searchValue) {
                        $q->where('pg.grade_name', 'like', $searchValue)
                        ->orWhere('pg.id', 'like', $searchValue);
                    });
                })
                ->when($request->filled('filter'), function ($q) use ($request) {
                    $filter = json_decode($request->filter, true);
                    if ($filter) {
                        foreach ($filter as $name => $value) {
                            $value = trim($value);
                            if (!empty($value)) {
                                switch ($name) {
                                    case 'grade_name':
                                        $q->where('pg.grade_name', 'like', "%{$value}%");
                                        break;
                                    default:
                                        $q->where("pg.$name", 'like', "%{$value}%");
                                        break;
                                }
                            }
                        }
                    }
                })
                ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                    $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
                })
                ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                    $q->orderByDesc('pg.id');
                });

            $per_page = ($request->per_page === 'All')
                ? max($query->count(), 1)
                : $request->per_page;

            $results = $query->paginate($per_page);

            return new QueryBuilderBaseDataTableCollection($results);

    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     public function store(Request $request)
     {
         $status = 'error';
         $validator = Validator::make($request->all(), [
             "grade_name" => 'required',
             "type" => 'required',
         ]);
         if ($validator->fails()) {
             foreach ($validator->errors()->all() as $message) {
                 $data["message"][] = $message;
             }
             return $data;
         }
         DB::beginTransaction();
         $status = 'error';
         try {
             if($request->id){
                 $data = [
                     'grade_name' => $request->grade_name,
                     'type' => $request->type,
                 ];
                 DB::table('process_grades')->where('id', $request->id)->update($data);
                 $statusCode = 201;
                 $status = 'success';
                 $message = 'Data saved successfully';
             }else{
                 $data = [
                     'grade_name' => $request->grade_name,
                     'type' => $request->type,
                 ];
                 DB::table('process_grades')->insert($data);
                 $statusCode = 201;
                 $status = 'success';
                 $message = 'Data saved successfully';
             }
             DB::commit();
             $status = 'success';
             $message = 'Data saved successfully';
         } catch (\Exception $e) {
             $status = 'error';
             $statusCode = 400;
             $message = $e->getMessage();
         }
         return response()->json(['status' => $status, 'message' => $message], $statusCode);
     }


}
