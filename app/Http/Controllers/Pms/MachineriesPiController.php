<?php
namespace App\Http\Controllers\Pms;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\CmPiDetail;

class MachineriesPiController extends Controller
{
    public function index()
    {
        if(auth()->user()->can('Machineries PI') || auth()->user()->hasRole('Super Admin'))
        {
            $data['user_id'] = auth()->user()->id;
            $data['super_admin'] = auth()->user()->hasRole('Super Admin');
            $data['edit_pi'] = auth()->user()->can('Edit PI');
            $data['delete_pi'] = auth()->user()->can('Delete PI');
            $data['send_to_commercial_or_store'] = auth()->user()->canany(["Send to Commercial", "Send to Commercial Or Store"]);
            return view("pms.backend.pages.machineries-pi.index",compact('data'));
        }
    }

    public function create()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();

        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['uom'] = collect(uom_by_id())->values();
        $data['ship_modes'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');
        $otherItems = DB::table('mr_cat_item')
            ->select(
                'id as mr_cat_item_id', 
                'item_name', 
                'mcat_id as item_cat_id',
                'inventory_account_id as inv_acc',
                'expense_account_id as exp_acc',
                'cwip_asset_account_id as cwip_acc',
                'asset_account_id as asset_acc',
                'asset_acc_dep_account_id as asset_acc_acc',
                'asset_dep_exp_account_id as asset_dep_exp_acc'
            )
            ->whereIn('mcat_id', [4])
            ->get()
            ->toArray();
        $data['machine_items'] = collect($otherItems)->all();
        return view('pms.backend.pages.machineries-pi.create', compact('data'));
    }

    public function edit(int $id)
    {
        $pi = CmPiMaster::with('pi_details')->findOrFail($id);
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();

        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['uom'] = collect(uom_by_id())->values();
        $data['ship_modes'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');
        $otherItems = DB::table('mr_cat_item')
            ->select('id as mr_cat_item_id', 'item_name', 'mcat_id as item_cat_id')
            ->whereIn('mcat_id', [4])
            ->get()
            ->toArray();
        $data['machine_items'] = collect($otherItems)->all();
        $data['pi'] = $pi;
        return view('pms.backend.pages.machineries-pi.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $pi = CmPiMaster::with('pi_details')->findOrFail($id);
            $collection = collect($request->all())->only(['unit_id','pi_no','pi_date','pi_category','ship_mode','remarks'])->merge([
                'mr_supplier_sup_id' =>  $request->supplier_id,
                'total_pi_value' => $request->total_value,
                'total_pi_qty' => $request->total_qty,
                'updated_by' => auth()->user()->id
            ])->all();
            if($pi->update($collection))
            {
                $old_detail_ids = $pi->pi_details->pluck('id')->toArray();
                $new_detail_ids = collect($request->items)->pluck('id')->toArray();
                $remove_ids = array_diff($old_detail_ids, $new_detail_ids);
                if(count($request->items) > 0){
                    foreach ($request->items as $key => $value) {
                        $item = [
                            'mr_cat_item_id' => $value['item_id'],
                            'mr_cat_item_mcat_id' => $value['cat_id'],
                            'uom' => $value['uom_id'],
                            'additional_item' => $value['additional_item'],
                            'pi_unit_price' => $value['price'],
                            'pi_qty' => $value['qty'],
                            'pi_value' => $value['value'],
                            'hs_code' => $value['hs_code']
                        ];
                        if(isset($value['id']) && !empty($value['id'])){
                            CmPiDetail::findOrFail($value['id'])->update($item);
                        }else{
                            CmPiDetail::create(collect($item)->merge([
                                'pi_id' => $pi->id
                            ])->all());
                        }
                    }
                    if(count($remove_ids) > 0){
                        CmPiDetail::whereIn('id', $remove_ids)->delete();
                    }
                }
                $data['type'] = 'success';
                $data['message'] = 'PI Updated Successfully';
                DB::commit();
            }else{
                DB::rollBack();
                $data['message'] = 'PI Update Failed';
            }

        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function destroy($id)
    {

    }
}
