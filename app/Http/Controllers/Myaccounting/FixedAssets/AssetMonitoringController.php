<?php
namespace App\Http\Controllers\Myaccounting\FixedAssets;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AssetMonitoringController extends Controller
{
    protected $major_category_id = null;
    protected $minor_category_id = null;
    protected $unit_id = null;
    protected $product_id = null;
    protected $floor_id = null;
    protected $mc_origin_serial = null;
    protected $line_id = null;
    protected $model_no = null;
    protected $brand = null;
    
    public function index()
    {
        if(auth()->user()->canany(['Asset Monitoring Report']))
        {
            $data['major_categories'] = DB::table('pms.asset_major_category')->selectRaw("id,CONCAT('[',code,'] ',name) as name")->get()->keyBy('id');
            $data['minor_categories'] = DB::table('pms.asset_minor_category')->selectRaw("id,CONCAT('[',code,'] ',name) as name,major_category_id")->get()->keyBy('id');
            if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management'))
            {
                $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
                array_unshift($data['units'], (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
                $data['default_unit_id'] = -1;
            }else{
                $data['units'] = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
                $data['default_unit_id'] = count($data['units']) > 0 ? collect($data['units'])->first()->hr_unit_id : null;
            }
            $data['floors'] = floor_by_id();
            $data['lines'] = line_by_id();
            $data['products'] = DB::table('pms.fixed_asset_batches as b')
            ->leftJoin('pms.products as p', 'b.product_id', 'p.id')
            ->select('p.id','p.name')
            ->distinct()
            ->get();
            return view('accounting.backend.pages.fixedAssets.asset.asset-monitoring-report',compact('data'));
        }
    }

    public function reportData(Request $request)
    {
        $fields = ['major_category_id','minor_category_id','unit_id','product_id','floor_id','line_id','model_no','brand','mc_origin_serial'];

        foreach ($fields as $field) {
            $this->$field = $request->$field ?? null;
        }

        $asset_data = DB::table('pms.fixed_asset_batches as b')
            ->selectRaw("b.id as batch_id,b.unit_id,b.product_id,b.qty,b.batch,bi.id as batch_item_id,bi.asset_code,bi.mc_origin_serial,bi.floor_id,bi.line_id,p.name as product_name,b.model_no,b.brand,b.minor_category_id,b.major_category_id,b.serial_number")
            ->leftJoin('pms.fixed_asset_batch_items as bi', 'b.id', 'bi.fixed_asset_batch_id')
            ->leftJoin('pms.products as p', 'b.product_id', 'p.id')
            ->when($this->unit_id && $this->unit_id != -1,fn($q) => $q->where('b.unit_id',$this->unit_id))
            ->when($this->product_id,fn($q) => $q->where('b.product_id',$this->product_id))
            ->when($this->floor_id,fn($q) => $q->where('bi.floor_id',$this->floor_id))
            ->when($this->line_id,fn($q) => $q->where('bi.line_id',$this->line_id))
            ->when($this->model_no,fn($q) => $q->where('b.model_no','LIKE','%'.$this->model_no.'%'))
            ->when($this->brand,fn($q) => $q->where('b.brand','LIKE','%'.$this->brand.'%'))
            ->when($this->mc_origin_serial,fn($q) => $q->where('bi.mc_origin_serial','LIKE','%'.$this->mc_origin_serial.'%'))
            ->when($this->major_category_id,fn($q) => $q->where('b.major_category_id',$this->major_category_id))
            ->when($this->minor_category_id,fn($q) => $q->where('b.minor_category_id',$this->minor_category_id))
            ->get();

        $data = $asset_data->groupBy('product_id')->map(function($q){
            $product_info = $q->first();
            $product_data = (Object)[];
            $product_data->product_id = $product_info->product_id;
            $product_data->product_name = $product_info->product_name;
            $product_data->major_category_id = $product_info->major_category_id;
            $product_data->minor_category_id = $product_info->minor_category_id;
            $product_data->qty = $q->count();
            $product_data->batches = $q->groupBy('batch_id')->map(function($b){
                $batch_info = $b->first();
                $batch_data = (Object)[];
                $batch_data->batch_id = $batch_info->batch_id;
                $batch_data->unit_id = $batch_info->unit_id;
                $batch_data->batch_no = $batch_info->batch;
                // $batch_data->serial_no = $batch_info->serial_number;
                $batch_data->model_no = $batch_info->model_no;
                $batch_data->brand = $batch_info->brand;
                $batch_data->qty = $batch_info->qty;
                $batch_data->items = $b->map(function($i){
                    $item_data = (Object)[];
                    $item_data->asset_code = $i->asset_code;
                    $item_data->floor_id = $i->floor_id;
                    $item_data->line_id = $i->line_id;
                    $item_data->mc_origin_serial = $i->mc_origin_serial;
                    return $item_data;
                })->values();
                return $batch_data;
            })->values();
            return $product_data;
        })->values();
        return response()->json($data);
    }
}