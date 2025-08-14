<?php

namespace App\Services\Common;

use App\Http\Resources\BillTracking\BillReceiveDataTableCollection;
use App\Models\BillTracking\AccountHead;
use App\Packages\QueryExtra\QueryExtra;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class CommonService
{
    public function __construct()
    {
        //
    }

    public function sortPaginate($query, $request, $priId = null)
    {
        if ($priId == null) {
            $priId = 'id'; // primary key
        }

        $itemsPerPage = 10;
        if ($request->has('search') && trim($request->get('search')) != '') {
            $searchKey = trim($request->get('search'));
            // foreach ($request->columns as $key => $value) {
            //     $col = json_decode($value);
            //     if(isset($col->filterable) && $col->filterable == true){
            //         $sortEx = explode('.', $col->value);
            //         if(count($sortEx) > 1){
            //             $column = $sortEx[1];
            //             $query->orWhereHas($sortEx[0], function($q) use ($column, $searchKey) {
            //                 $q->where($column, 'like', '%'.$searchKey.'%');
            //             });
            //         }else{
            //             $column = $sortEx[0];
            //             $query->where(function($q) use ($column, $searchKey) {
            //                 $q->orWhere($column, 'LIKE', '%'.$searchKey.'%');
            //             });
            //             // $query->orWhere($column, 'LIKE', '%'.$searchKey.'%');
            //         }

            //     }
            // }
            $query->where(function($q)use($searchKey, $request){
                foreach ($request->columns as $key => $value) {
                    $col = json_decode($value);
                    if(isset($col->filterable) && $col->filterable == true){
                        $sortEx = explode('.', $col->value);
                        if(count($sortEx) > 1){
                            $column = $sortEx[1];
                            $q->orWhereHas($sortEx[0], function($q) use ($column, $searchKey) {
                                $q->where($column, 'LIKE', '%'.$searchKey.'%');
                });
        } else {
                            $column = $sortEx[0];
                            $q->orWhere($column, 'LIKE', '%'.$searchKey.'%');
                        }

                    }
                }
            });
        }
        if($request->has('sortBy')){
            $sortEx = explode('.', $request->get('sortBy'));
            if(count($sortEx) > 1){
                $sortBy = $sortEx[1];
            }else{
                $sortBy = $sortEx[0];
        }
            if($request->get('sortDesc') === 'true'){
                $query->orderBy($sortBy, 'desc');
            }else{
                $query->orderBy($sortBy, 'asc');
            }
        }else{
            $query->orderBy($priId, 'desc');
        }
        if($request->has('itemsPerPage')){
            $itemsPerPage = $request->get('itemsPerPage');
            if ($itemsPerPage == -1) {
                // dd('ok',$itemsPerPage,$query->get());
                $itemsPerPage = $query->count();
            }
        }
        return $query->paginate($itemsPerPage);
    }

    public function bulkUpdate($table, $key, $data)
    {
        if (!empty($data)) {
            $chunks = array_chunk($data, 50);
            foreach ($chunks as $chunk) {
                (new QueryExtra)->table($table)->whereKey($key)->bulkup($chunk);
            }
        }
    }
}
