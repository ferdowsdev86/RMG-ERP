<?php

namespace App\Services\Common;

use App\Http\Resources\BillTracking\BillReceiveDataTableCollection;
use App\Models\BillTracking\AccountHead;
use DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;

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

        if ($request->has('search') && trim($request->get('search')) != '') {
            $searchKey = trim($request->get('search'));

            $accountHead = AccountHead::query()->where('head_name', 'LIKE', "%{$searchKey}%")->pluck('head_code');
            $query = $query->orWhere('amount', $searchKey)
                ->orWhereHas('unit', function (Builder $unit_builder) use ($searchKey) {
                    $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$searchKey}%");
                })->orWhereHas('bill', function (Builder $builder) use ($searchKey) {
                    $builder->where('bill_type', 'LIKE', "%{$searchKey}%");
                })
                ->orWhereIn('expense_head',$accountHead)
                ->orWhereHas('costcenter', function (Builder $builder) use ($searchKey) {
                    $builder->where('hr_department_name', 'LIKE', "%{$searchKey}%");
                });
        }

//        $query->orderBy($request->orderBy ?? $priId, $request->orderDir ?? 'desc');
        $query->orderBy('unit.hr_unit_short_name', 'desc');
        $itemsPerPage = 10;
        if ($request->has('per_page')) {
            $itemsPerPage = $request->get('per_page');
            if ($itemsPerPage == -1) {
                $itemsPerPage = $query->count();
            }
        }

//        return $query->paginate($itemsPerPage);
        return new BillReceiveDataTableCollection($query->paginate($itemsPerPage), []);
    }
}
