<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class RequisitionPendingController extends Controller
{
    public function index()
    {
        $data["requisition"] = StoreInventoryRequisition::orderBy(
            "id",
            "desc"
        )->whereIn('unit_id', auth()->user()->unit_permissions())->get();

        $initialInventory = $this->_initialAndInventory();

        $orders = $initialInventory->pluck('order_id')->unique()->values()->toArray();

        $orders = null_clean_array($orders);

        $requisitions = $this->_requisitions($orders);
        $issues = $this->_issues($orders);

        $articles = article_by_id();
        $units = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();

        $data = [];
        $users = [];
        $initialInventory->map(function ($pOca) use (&$data, $requisitions, $issues, $articles, &$users, $units) {
            $_data = $pOca;
            $_data->unit = $units[$_data->unit_id]['hr_unit_short_name'];
            $_data->inv_created_by = $_data->created_by;
            $_data->inv_created_at = $_data->created_at;
            if (!array_search($_data->created_by, $users)) {
                $users[] = $_data->created_by;
            }
            $_data->is_requisition = isset($requisitions[$_data->oca]);
            $_data->req_qty = isset($requisitions[$_data->oca]) ? (float)$requisitions[$_data->oca]->sum('qty') : 0;
            
            if ((int)$_data->req_qty == 0) {
                $_data->cat_approved = '-';
                $_data->cat_approved_by = '-';
            } else {
                $approvedBy = isset($requisitions[$_data->oca]) ? $requisitions[$_data->oca]->first()->approve_by : 'no';
                $_data->cad_approved = $approvedBy ? 'yes' : 'no';
                $_data->cat_approved_by = isset($requisitions[$_data->oca]) ? $requisitions[$_data->oca]->first()->approve_by : '';

                if (!array_search($approvedBy, $users)) {
                    $users[] = $approvedBy;
                }
            }
            $_data->is_issue = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]);
            $_data->issue_qty = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]) ? (float)$issues[$_data->order_id . '-' . $_data->aw_clr_id]->first()->qty : 0;
            $_data->article = isset($articles[$_data->art_id]) ? $articles[$_data->art_id]->art_name : '';
            $_data->inv_percent = 100;

            $_data->req_percent = $_data->inventory > 0 ? 
            100 - (((float)$_data->inventory - (float)$_data->req_qty) / (float)$_data->inventory) * 100 
            : 0;

            if ((int)$_data->req_percent == 0) {
                $_data->req_status = 'pending';
                $_data->req_badge = 'badge-warning';
            } elseif((int)$_data->req_percent > 0 && (int)$_data->req_percent < 100) {
                $_data->req_status = 'partial';
                $_data->req_badge = 'badge-info';
            } else {
                $_data->req_status = 'complete';
                $_data->req_badge = 'badge-success';
            }

            $_data->iss_percent = $_data->req_qty > 0 ? 100 - (($_data->req_qty - $_data->issue_qty) / $_data->req_qty) * 100 : 0;

            if ((int)$_data->iss_percent == 0) {
                $_data->iss_status = 'pending';
                $_data->iss_badge = 'badge-warning';
            } elseif((int)$_data->iss_percent > 0 && (int)$_data->iss_percent < 100) {
                $_data->iss_status = 'partial';
                $_data->iss_badge = 'badge-info';
            } else {
                $_data->iss_status = 'complete';
                $_data->iss_badge = 'badge-success';
            }

            unset($_data->roll_no);
            unset($_data->inv_yds);
            unset($_data->oca);
            unset($_data->goca);
            unset($_data->shade);
            unset($_data->shrinkage_group);

            $_data->checked = false;

            $data[] = $_data;
        });

        unset($pendingRolls);

        $users = DB::table('users')->select('name', 'id')->whereIn('id', $users)->get()->keyBy('id');

        $data = collect($data)->map(function ($_data) use ($users) {
            $_data->inv_created_by = isset($users[$_data->inv_created_by]) ? $users[$_data->inv_created_by]->name : '';
            $_data->cat_approved_by = isset($users[$_data->cat_approved_by]) ? $users[$_data->cat_approved_by]->name : '';

            return $_data;
        });

        $data = $data->filter(function ($_data) {
            return $_data->is_inventory == true && ($_data->is_requisition == false || $_data->is_requisition == true);
        })->values();

        return view("store_inventory.requisition_pending", compact("data"));
    }

    private function _requisitions(array $orders)
    {
        return DB::table("mbm_store_inventory.st_requisition as r")
                ->select('r.order_id', 'd.qty', 'd.clr_id', 'd.art_id', 'r.approve_by', DB::raw("CONCAT_WS('-', r.order_id, d.clr_id, d.art_id) as oca"))
                ->leftJoin("mbm_store_inventory.st_requisition_details as d", "d.requisition_id", "r.id")
                // st inv order
                ->whereIn('r.unit_id', auth()->user()->unit_permissions())
                ->whereIn('r.order_id', $orders)
                ->get()->groupBy('oca'); 
    }

    private function _issues(array $orders)
    {
        return DB::table("mbm_store_inventory.st_issue as i")
                ->select("issue_qty as qty", "d.order_id", "d.clr_id", "d.qty", 'o.order_code as ref_order', DB::raw("CONCAT_WS('-', d.order_id, d.clr_id) as oc"))
                ->leftJoin('mbm_store_inventory.st_issue_details as d', 'd.issue_id', 'i.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.ref_order_id')
                ->whereIn('d.order_id', $orders)
                ->whereIn('i.unit_id', auth()->user()->unit_permissions())->get()->groupBy('oc');
    }

    private function _initialAndInventory()
    {
        return DB::table("mbm_store_inventory.fabric_color_rolls as f")
            ->select(
                DB::raw("CONCAT_WS('-', f.order_id, f.aw_clr_id, f.art_id) as oca"),
                "g.id as gate_in_id",
                "f.unit_id",
                "g.challan_no",
                "g.package",
                "f.roll_no",
                "f.order_id",
                "o.order_code as order",
                "f.aw_clr_id", "f.aw_clr_name", "f.aw_clr_addt_name",
                "f.art_id",
                "f.shade",
                "f.shrinkage_group",
                "f.inv_yds",
                "i.buyer_id",
                "i.qty as inv_qty",
                "i.remaining_qty",
                "i.created_by", 
                "i.created_at",
                DB::raw("DATE_FORMAT(MAX(fws.created_at), '%e %M, %Y') as shade_shrinkage_date"),
                DB::raw("SUM(f.inv_yds) as total_yds"),
                DB::raw("COUNT(f.id) as total_roll_count"),
                DB::raw("FORMAT(SUM(i.remaining_qty), 2) as inventory"),
                DB::raw("CASE WHEN COUNT(i.remaining_qty) > 0 THEN true ELSE false END as is_inventory")
            )
            ->leftJoin('mbm_store_inventory.st_inventory as i', 'i.roll', 'f.roll_no')
            ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'f.gi_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id')
            ->leftJoin('mbm_store_inventory.fabric_wash_shrinkages as fws', 'fws.fcr_id', '=', 'f.id') 
            ->whereIn('f.unit_id', auth()->user()->unit_permissions())
            ->groupBy(
                DB::raw("CONCAT_WS('-', f.order_id, f.aw_clr_id, f.art_id)")
            )
            ->havingRaw("MAX(fws.created_at) IS NOT NULL")
            ->orderBy(DB::raw('MAX(fws.created_at)'), 'DESC')
            ->orderBy('f.created_at', 'DESC')
            ->get();
    }

    private function _initialQuery($input, $options = [])
    {
        $query = DB::table('mbm_store_inventory.gate_in as g')
                ->select('f.unit_id', 'g.challan_no', 'g.inv_no', 'g.package', 'f.roll_no', 'f.order_id', 'o.order_code as order', 'f.aw_clr_id', 'f.aw_clr_name', 'f.aw_clr_addt_name', 'f.art_id', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', DB::raw("CONCAT_WS('-', g.id, f.order_id, f.aw_clr_id, f.art_id) as goca"), DB::raw("CONCAT_WS('-', f.order_id, f.aw_clr_id, f.art_id) as oca"))
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.gi_id', 'g.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id');
                
        if (isset($input['challans'])) {
            $query = $query->where('g.id', $input['challans']);
        }

        if (isset($input['order_id'])) {
            $query = $query->where('f.order_id', $input['order_id']);
        }

        if ($input['from_date'] && $input['to_date']) {
            $query = $query->whereBetween('g.created_at', [$input['from_date'], $input['to_date']]);
        }

        if (count($options) > 0) {
            if (isset($options['ocas'])) {
                $query = $query->whereIn(DB::raw("CONCAT_WS('-', f.order_id, f.aw_clr_id, f.art_id)"), $options['ocas']);
            }
        }
    
        $pendingRolls = $query->whereIn('f.unit_id', auth()->user()->unit_permissions())->orderBy('f.unit_id')->get();

        return $pendingRolls;
    }

    private function challan_monitoring_report($input)
    {
        try {

            DB::enableQueryLog();
            $rolls = [];
            $orders = [];
            $pendingRolls = collect([]);
            if (isset($input['challans']) || isset($input['order_id']) || (isset($input['from_date']) && isset($input['to_date']))) {
                $pendingRolls = $this->_initialQuery($input);
     
                $rolls = $pendingRolls->pluck('roll_no')->unique()->toArray();
                $orders = $pendingRolls->pluck('order_id')->unique()->toArray();
            }
            
            $inv = DB::table("mbm_store_inventory.st_inventory as i")
                ->select("g.id", "i.roll", "i.clr_id", "i.style_id", "i.buyer_id", "i.order_id", "i.qty", "i.art_id", DB::raw("CONCAT_WS('-', g.id, i.order_id, i.clr_id, i.art_id) as goca"), DB::raw("CONCAT_WS('-', i.order_id, i.clr_id, i.art_id) as oca"), 'i.created_by', 'i.created_at')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'g.challan_no', 'i.challan_no');

            if ($input['inv_from_date'] && $input['inv_to_date']) {
                $inv = $inv->whereBetween('i.created_at', [$input['inv_from_date'], $input['inv_to_date']]);
            }

            if (count($rolls) > 0) {
                $inv = $inv->whereIn('roll', $rolls);
            }
            
            $inv = $inv->get();

            if (count($orders) == 0) {
                $orders = $inv->pluck('order_id')->unique()->toArray();
            }

            if ($pendingRolls->count() == 0) {
                $ocas = $inv->pluck('oca')->unique()->toArray();

                $pendingRolls = $this->_initialQuery($input, [
                    'ocas' => $ocas
                ]);
            }

            $inv = $inv->groupBy('oca');
    
            $requisitions = DB::table("mbm_store_inventory.st_requisition as r")
                ->select('r.order_id', 'd.qty', 'd.clr_id', 'd.art_id', 'r.approve_by', DB::raw("CONCAT_WS('-', r.order_id, d.clr_id, d.art_id) as oca"))
                ->leftJoin("mbm_store_inventory.st_requisition_details as d", "d.requisition_id", "r.id")
                // st inv order
                ->where('r.unit_id', $input['unit'])
                ->whereIn('r.order_id', $orders)
                ->get()->groupBy('oca');

            $issues = DB::table("mbm_store_inventory.st_issue as i")
                ->select("issue_qty as qty", "d.order_id", "d.clr_id", "d.qty", 'o.order_code as ref_order', DB::raw("CONCAT_WS('-', d.order_id, d.clr_id) as oc"))
                ->leftJoin('mbm_store_inventory.st_issue_details as d', 'd.issue_id', 'i.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.ref_order_id')
                ->whereIn('d.order_id', $orders)
                ->whereIn('i.unit_id', $input['unit'])->get()->groupBy('oc');
    
            $articles = article_by_id();
            $units = unit_by_id();
            // dd($units);
    
            $data = [];
    
            $users = [];
            $pendingRolls->groupBy('oca')->map(function ($pOca) use (&$data, $inv, $requisitions, $issues, $articles, &$users, $units) {
                
                $_data = $pOca->first();
                // $pOca->first();
                $_data->unit = $units[$_data->unit_id]['hr_unit_short_name'];
                $_data->total_yds = (float)$pOca->sum('inv_yds');
                $_data->total_roll_count = $pOca->count();
                $_data->is_inventory = isset($inv[$_data->oca]);
                $_data->inventory = isset($inv[$_data->oca]) ? (float)$inv[$_data->oca]->sum('qty') : 0;
                $_data->inv_created_by = isset($inv[$_data->oca]) ? $inv[$_data->oca]->first()->created_by : 0;
                $_data->inv_created_at = isset($inv[$_data->oca]) ? $inv[$_data->oca]->first()->created_at : 0;
                if (!array_search($_data->inv_created_by, $users)) {
                    $users[] = $_data->inv_created_by;
                }
                $_data->is_requisition = isset($requisitions[$_data->oca]);
                $_data->req_qty = isset($requisitions[$_data->oca]) ? (float)$requisitions[$_data->oca]->sum('qty') : 0;
                
                if ((int)$_data->req_qty == 0) {
                    $_data->cat_approved = '-';
                    $_data->cat_approved_by = '-';
                } else {
                    $approvedBy = isset($requisitions[$_data->oca]) ? $requisitions[$_data->oca]->first()->approve_by : 'no';
                    $_data->cad_approved = $approvedBy ? 'yes' : 'no';
                    $_data->cat_approved_by = isset($requisitions[$_data->oca]) ? $requisitions[$_data->oca]->first()->approve_by : '';

                    if (!array_search($approvedBy, $users)) {
                        $users[] = $approvedBy;
                    }
                }
                $_data->is_issue = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]);
                $_data->issue_qty = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]) ? (float)$issues[$_data->order_id . '-' . $_data->aw_clr_id]->first()->qty : 0;
                // $_data->ref_order = isset($issues[$_data->order_id . '-' . $_data->aw_clr_id]) && isset($orderFromDb[$issues[$_data->order_id . '-' . $_data->aw_clr_id]->first()->ref_order_id]) ? $orderFromDb[$issues[$_data->order_id . '-' . $_data->aw_clr_id]->first()->ref_order_id]['order_code'] : '';
                $_data->article = isset($articles[$_data->art_id]) ? $articles[$_data->art_id]->art_name : '';
                $_data->inv_percent = $_data->total_yds > 0 ? 100 - (($_data->total_yds - $_data->inventory) / $_data->total_yds) * 100 : 0;

                $_data->req_percent = $_data->inventory > 0 ? 100 - (($_data->inventory - $_data->req_qty) / $_data->inventory) * 100 : 0;

                $_data->iss_percent = $_data->req_qty > 0 ? 100 - (($_data->req_qty - $_data->issue_qty) / $_data->req_qty) * 100 : 0;

                
                unset($_data->unit_id);
                unset($_data->roll_no);
                // unset($_data->order_id);
                unset($_data->aw_clr_id);
                unset($_data->art_id);
                unset($_data->inv_yds);
                unset($_data->oca);
                unset($_data->goca);
                unset($_data->shade);
                unset($_data->shrinkage_group);

                $data[] = $_data;
                // dd($issues[$_data->order_id . '-' . $_data->aw_clr_id], $_data);
            });
            unset($pendingRolls);
            $users = DB::table('users')->select('name', 'id')->whereIn('id', $users)->get()->keyBy('id');

            $data = collect($data)->map(function ($_data) use ($users) {
                $_data->inv_created_by = isset($users[$_data->inv_created_by]) ? $users[$_data->inv_created_by]->name : '';
                $_data->cat_approved_by = isset($users[$_data->cat_approved_by]) ? $users[$_data->cat_approved_by]->name : '';

                return $_data;
            });

            if (isset($input['type'])) {
                if ($input['type'] == 'not-inventory') {
                    $data = $data->filter(function ($_data) {
                        return $_data->is_inventory == false;
                    })->values();
                }
                if ($input['type'] == 'not-requisition') {
                    $data = $data->filter(function ($_data) {
                        return $_data->is_inventory == true && $_data->is_requisition == false;
                    })->values();
                }
                if ($input['type'] == 'not-issue') {
                    $data = $data->filter(function ($_data) {
                        return $_data->is_inventory == true && $_data->is_requisition == true && $_data->is_issue == false;
                    })->values();
                }
            }

            // sorting
            // $fieldsToSortBy = ['unit', 'is_inventory', 'is_requisition', 'is_issue'];

            return $data;
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }
}
