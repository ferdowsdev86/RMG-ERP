<?php

namespace App\Http\Controllers\ProductionTracking;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Query\Builder;
// use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Controllers\Controller;
use App\Packages\Pagination\Paginator;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Exceptions\UnauthorizedException;

class POClosingController extends Controller
{
    public function __construct()
    {
        
    }

    public function index()
    {
        if(!auth()->user()->canany(['PO Closing'])){
            throw new UnauthorizedException(401, 'You do not have permission for Closing PO');
        }

        $data = [
            'units' => collect(unit_by_id())->map(function ($x) {
                return [
                    'value' => $x['hr_unit_id'],
                    'label' => $x['hr_unit_short_name']
                ];
            })->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values(),
            'buyers' => collect(buyer_by_id())->map(function ($x) {
                return [
                    'value' => $x->b_id,
                    'label' => $x->b_name
                ];
            })->sortByDesc('b_shortname')->values(),
        ];

        return view('production.poClosing.index', compact('data'));
    }
    
    public function store(Request $request)
    {
        if(!auth()->user()->canany(['PO Closing'])){
            throw new UnauthorizedException(401, 'You do not have permission for Closing PO');
        }

        DB::beginTransaction();
        
        if (!$request->has('po_ids') || !is_array($request->po_ids) || count($request->po_ids) == 0) {
            throw new UserDisplayableException('Please select some po first.');
        }
        
        try {

            foreach($request->po_ids as $key => $value) {
                $data = [];
                $po = DB::table('mr_purchase_order')->where('po_id', $value['po_id'])->first();

                if ($po->is_closed != $value['is_closed']) {
                    if ($value['is_closed']) {
                        DB::table('mr_purchase_order')->where('po_id', $value['po_id'])->update(['is_closed' => true, 'closing_date' => Carbon::now(), 'closed_by' => auth()->user()->id]);
                    } else {
                        DB::table('mr_purchase_order')->where('po_id', $value['po_id'])->update(['is_closed' => false, 'closing_date' => null, 'closed_by' => auth()->user()->id]);
                    }
                }
            }

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'update successful!'], 200);
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
        
    }

    public function list(Request $request)
    {
        if(!auth()->user()->canany(['PO Closing'])){
            throw new UnauthorizedException(401, 'You do not have permission for Closing PO');
        }

        $query = DB::table('mr_purchase_order as o')
                    ->select('e.order_code', 'e.unit_id', 'e.mr_buyer_b_id', 's.stl_no', 'o.po_id', 'o.po_no', 'o.clr_id', 'o.po_delivery_country', 'o.po_ex_fty', 'o.is_closed', 'o.closing_date')
                    ->leftJoin('mr_order_entry as e', 'e.order_id', 'o.mr_order_entry_order_id')
                    ->leftJoin('mr_style as s', 's.stl_id', 'mr_style_stl_id');

        if ($request->has('buyer_id')) {
            $query = $query->where('e.mr_buyer_b_id', $request->buyer_id);
        }

        if ($request->has('ex_fty_from') && $request->has('ex_fty_to') && 
            !is_null($request->ex_fty_from) && !is_null($request->ex_fty_to) && 
            $request->ex_fty_from != '' && $request->ex_fty_to != '') {
            $query = $query->whereBetween('o.po_ex_fty', [$request->ex_fty_from, $request->ex_fty_to]);
        }

        if ($request->has('po_no')) {
            $query = $query->where('o.po_no', 'like', '%'.$request->po_no.'%');
        }
        
        if ($request->has('is_closed')) {
            $isClosed = $request->is_closed == 'false' ? false : true;

            $query = $query->where('o.is_closed', $isClosed);
        }
        
        if ($request->has('unit_id')) {
            $query = $query->where('e.unit_id', $request->unit_id);
        }
        // $query->get();

        $units = unit_by_id()->toArray();
        $buyers = buyer_by_id()->toArray();
        $clrs = material_color_by_id();
        $countries = country_by_id();

        $paginator = new Paginator();
        $data = $paginator->paginateWithCallback($request, $query, url()->current(), function($data) use ($units, $buyers, $clrs, $countries) {
            return $data->map(function ($d) use ($units, $buyers, $clrs, $countries) {
                $d->is_closed = $d->is_closed == '0' ? false : true;
                $d->unit = isset($units[$d->unit_id]) && isset($units[$d->unit_id]['hr_unit_short_name']) ? $units[$d->unit_id]['hr_unit_short_name'] : '';
                $d->buyer = isset($buyers[$d->mr_buyer_b_id]) && property_exists($buyers[$d->mr_buyer_b_id], 'b_name') ? $buyers[$d->mr_buyer_b_id]->b_name : '';
                $d->color = isset($clrs[$d->clr_id]) && property_exists($clrs[$d->clr_id], 'clr_name') ? $clrs[$d->clr_id]->clr_name : '';
                $d->country = isset($countries[$d->po_delivery_country]) && isset($countries[$d->po_delivery_country]->cnt_name) ? $countries[$d->po_delivery_country]->cnt_name : '';

                return $d;
            });
        });
        
        $data = $paginator->extract_paginated_response($data->toArray());

        return JsonResource::collection($data);
    }
}
