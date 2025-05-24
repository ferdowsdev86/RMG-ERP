<?php

namespace App\Http\Controllers\Commercial\Import\PI;

use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class RevisionController extends Controller
{
    public function index($id)
    {
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $getSize = size_by_id();
        $pi_master = DB::table('cm_pi_master as bm')
        ->select(
            'bm.*',
            DB::raw("CASE WHEN bm.pi_type = '5' THEN pmss.name ELSE s.sup_name END as sup_name"),
            // 's.sup_name',
            'b.b_shortname as buyer','u.hr_unit_short_name as unit_name'
        )
        ->leftJoin('mr_supplier as s','bm.mr_supplier_sup_id','=','s.sup_id')
        ->leftJoin('pms.suppliers as pmss','bm.mr_supplier_sup_id','=','pmss.id')
        ->leftJoin('mr_buyer as b','bm.mr_buyer_b_id','=','b.b_id')
        ->leftJoin('hr_unit as u','bm.unit_id','=','u.hr_unit_id')
        ->where('bm.id',$id)
        ->first();
        if($pi_master->revision_status == 0){
            $pi_master->pi_no = $pi_master->pi_no.'R';
            $pi_master->pi_revision_value = $pi_master->total_pi_value;
        }
        $piDetails = DB::table('cm_pi_details as p')
            ->select('p.*','b.mr_booking_id','b.art_id','o.mr_season_se_id','s.sup_name','o.order_code','uom.measurement_short_name as uom_name')
            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
            ->leftJoin('mr_supplier as s','p.mr_supplier_sup_id','=','s.sup_id')
            ->leftJoin('mr_booking as b', 'p.booking_id', 'b.id')
            ->leftJoin('uom', 'p.uom', 'uom.id')
            ->where('p.pi_id',$id)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $supplier_texes = DB::table('mr_tex_count')
            ->select('id', 'supplier_id', 'tex_name', 'length', 'price',  DB::raw("'' as brand"),
            DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
            DB::raw("'0' as booking_price"),DB::raw("'' as price_difference"),DB::raw("'0' as total_value"))
            ->where('supplier_id',$pi_master->mr_supplier_sup_id)
            ->get();

        $pi_size_details = DB::table('cm_pi_size_details as sd')
        ->leftJoin('mr_material_color as c', 'sd.clr_id', 'c.clr_id')
        ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
        ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=','mpo.po_id')
        ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
        ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
        ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
        ->select('sd.*','c.clr_name','mpo.remarks as pc_nine',
        's.mr_product_pallete_name as size','t.shade_name','b.name as brand','tx.tex_name','tx.length')
        ->where('sd.cm_pi_master_id',$id)
        ->get();

        if(!$pi_size_details->isEmpty())
        {
            $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id',true);
        }

        $pi_zipper_details = DB::table('cm_pi_zipper_details as zd')
        ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
        ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
        ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=','mpo.po_id')
        ->select('zd.*','c.clr_name','t.tape_color','mpo.remarks as pc_nine')
        ->where('zd.cm_pi_master_id',$id)
        ->get();
        if(!$pi_zipper_details->isEmpty())
        {
            $pi_zipper_details = collect($pi_zipper_details)->groupBy('cm_pi_details_id',true);
        }
        $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $pi_master->mr_buyer_b_id)->get()->keyBy('item_id');
        $piDetails = collect($piDetails)->map(function($q)use($supplier_texes, $item, $color, $article, $season,$pi_master,$pi_size_details,$pi_zipper_details,$byrItems){
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->article_name = isset($article[$q->art_id]) ? $article[$q->art_id]->art_name : '';
            $q->composition = isset($article[$q->art_id]) ? $article[$q->art_id]->composition : '';
            $q->construction = isset($article[$q->art_id]) ? $article[$q->art_id]->construction : '';
            $q->color_name = isset( $color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = $pi_master->sup_name ?? '';
            $q->category_name = $q->mr_cat_item_mcat_id == 1?'fabric':'trims';
            $article_id = $q->art_id == null?'N/A':$q->art_id;
            $color_id = $q->clr_id == null?'N/A':$q->clr_id;
            $size = $q->size == null?'N/A':$q->size;
            $q->item_group = $q->order_id.'-'.$q->mr_cat_item_id.'-'.$article_id.'-'.$color_id.'-'.$size;
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->increase_status = isset($byrItems[$q->mr_cat_item_id])?1:0;
            $q->buyer_items = [];
            if($q->increase_status == 1){
                $q->buyer_items = json_decode($byrItems[$q->mr_cat_item_id]->qty_seg);
            }
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);

            if(in_array($q->depends_on,[1,2,3]))
            {
                if(in_array($q->item_name,['Zipper','Hidden Zipper']))
                {
                    $size_details = isset($pi_zipper_details[$q->id]) ? $pi_zipper_details[$q->id] : [];
                    $q->po_size_details = collect($size_details)->groupBy('clr_id')->map(function($z){
                        $color = (object)[];
                        $color->clr_id = collect($z)->first()->clr_id;
                        $color->clr_name = collect($z)->first()->clr_name;
                        $color->pc_nine = collect($z)->first()->pc_nine;
                        $color->tape = collect($z)->groupBy('tape_id')->map(function($t){
                            $tape = (object)[];
                            $tape->tape_id = collect($t)->first()->tape_id;
                            $tape->tape_color = collect($t)->first()->tape_color;
                            $tape->sizes = collect($t)->map(function($s){
                                $product_size = explode(',',$s->mr_product_size_name);
                                $sizes =  [];
                                if(count($product_size) > 0){

                                    foreach ($product_size as $key => $value) {
                                        $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                        $check_size_integer = end($check_size);
                                        $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                    }
                                }

                                $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ',$sizes),',') : '';

                                return $s;
                            });
                            $tape->rowSpan = count($t);
                            return $tape;
                        })->values();
                        $color->rowSpan = count($z);
                        return $color;

                    })->values();
                }elseif ($q->item_name == 'Thread') {
                    $details = collect([]);

                    $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];

                    $with_color  = collect($size_details)->where('clr_id','<>',0);
                    if(count($with_color) > 0)
                    {
                        $with_color = collect($with_color)->groupBy('clr_id')->map(function($q) use ($supplier_texes){
                            $sd = (object)[];
                            $sd->clr_id = collect($q)->first()->clr_id;
                            $sd->clr_name = collect($q)->first()->clr_name;
                            $sd->pc_nine = collect($q)->first()->pc_nine;
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function($sd){
                                $sd->shade_text = $sd->shade_id.'_'.$sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function($sd) use ($supplier_texes){
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->remarks = collect($sd)->first()->remarks;
                                if(count($supplier_texes) > 0)
                                {
                                    foreach ($supplier_texes as $index => $tex) {
                                        $pi_tex = collect($sd)->where('tex_id',$tex->id)->first();

                                        $t = (object)[];
                                        $t = clone $tex;
                                        $t->details_id = $pi_tex ? $pi_tex->id : '';
                                        $t->brand = $pi_tex ? $pi_tex->brand : '';
                                        $t->pi_price = $pi_tex ? $pi_tex->pi_price : '';
                                        $t->pi_unit_consumption = $pi_tex ? $pi_tex->pi_unit_consumption : '';
                                        $t->pi_qty = $pi_tex ? $pi_tex->pi_qty : 0;
                                        $t->pi_value = $pi_tex ? number_format($pi_tex->pi_value,2,'.','') : 0;

                                        $shade->texes[$index] = $t;
                                    }
                                }
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->count();
                            return $sd;
                        });
                        $details = collect($details)->merge($with_color);
                    }

                    $without_color = collect($size_details)->where('clr_id',0);
                    if(count($without_color) > 0)
                    {
                        $without_color = collect($without_color)->groupBy('garment_qty')->map(function($q) use ($supplier_texes){
                            $sd = (object)[];
                            $sd->clr_id ='';
                            $sd->clr_name = '';
                            $sd->pc_nine = '';
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function($sd){
                                $sd->shade_text = $sd->shade_id.'_'.$sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function($sd) use ($supplier_texes){
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->remarks = collect($sd)->first()->remarks;
                                if(count($supplier_texes) > 0)
                                {
                                    foreach ($supplier_texes as $index => $tex) {
                                        $pi_tex = collect($sd)->where('tex_id',$tex->id)->first();

                                        $t = (object)[];
                                        $t = clone $tex;
                                        $t->details_id = $pi_tex ? $pi_tex->id : '';
                                        $t->brand = $pi_tex ? $pi_tex->brand : '';
                                        $t->pi_price = $pi_tex ? $pi_tex->pi_price : '';
                                        $t->pi_unit_consumption = $pi_tex ? $pi_tex->pi_unit_consumption : '';
                                        $t->pi_qty = $pi_tex ? $pi_tex->pi_qty : 0;
                                        $t->pi_value = $pi_tex ? number_format($pi_tex->pi_value,2,'.','') : 0;
                                        $shade->texes[$index] = $t;
                                    }
                                }
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->count();
                            return $sd;
                        });
                        $details = collect($details)->merge($without_color);
                    }
                    $q->po_size_details = $details;
                    $q->total_tex = count($supplier_texes);
                }else{
                    if($q->depends_on == 3){
                        $size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                        $q->po_size_details = collect($size_details)->groupBy('clr_name', true)
                            ->map(function($z){
                                return collect($z)->map(function($s){
                                    $s->pi_revision_price = $s->pi_price;
                                    $s->pi_revision_value = $s->pi_value;
                                    return $s;
                                });
                                // return $z;
                            });
                    }else{
                        $q->po_size_details = isset($pi_size_details[$q->id]) ? $pi_size_details[$q->id] : [];
                        if(count($q->po_size_details) > 0){
                            $q->po_size_details = collect($q->po_size_details)->map(function($s)use($pi_master){
                                //if($pi_master->revision_status == 0){
                                    $s->pi_revision_price = $s->pi_price;
                                    $s->pi_revision_value = $s->pi_value;
                                    return $s;
                                //}
                            }); 
                        }
                    }
                }
            }
            if($pi_master->revision_status == 0){
                $q->pi_revision_price = $q->pi_unit_price;
                $q->pi_revision_value = $q->pi_value;
            }
            return $q;
        })->filter();

        $pi_master->piDetails = $piDetails;
        $pi_master->item_name = collect($piDetails)->first()->item_name;

        $pi_files = DB::table('mr_file')->where('subject_id', $id)->where('subject_type', 'PI-REVISED')->get();
        collect($pi_files)->map(function ($q, $k) {
            $filename = explode('-', $q->file);
            $q->filename = $filename[array_key_last($filename)];
            return $q;
        });
        $data['pi_revised_files'] = $pi_files->chunk(4);
        
        $data['pi_data'] = $pi_master;
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        // dd($data);
        return view('commercial.import.pi.revision',compact('data'));

    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = collect(json_decode($request->getdata))->toArray();
            // process pi master
            $pi = CmPiMaster::findOrFail($input['id']);
            $pi_master_id = $pi->id;
            foreach ($input['piDetails'] as $bookingdetail) {
                $bookingdetail = collect($bookingdetail)->toArray();
                $pi_price = 0;
                if((float)$bookingdetail['pi_revision_value'] > 0 && (float)$bookingdetail['pi_qty'] > 0){
                    $pi_price = number_format($bookingdetail['pi_revision_value']/$bookingdetail['pi_qty'],3,'.','');
                }
                DB::table('cm_pi_details')
                ->where('id', $bookingdetail['id'])
                ->update([
                    'pi_revision_price' => $pi_price,
                    'pi_revision_value'=> $bookingdetail['pi_revision_value']
                ]);

                if($bookingdetail['depends_on'] == '1' || $bookingdetail['depends_on'] == '2'){
                    foreach ($bookingdetail['po_size_details'] as $key => $po) {
                        $po = (array)$po;
                        if($po['pi_qty'] > 0){
                            DB::table('cm_pi_size_details')
                            ->where('id', $po['id'])
                            ->update([
                                'pi_revision_price' => $po['pi_revision_price'],
                                'pi_revision_value' => $po['pi_revision_value'],
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                        }

                    }
                }
                else if($bookingdetail['depends_on'] == '3'){
                    foreach ($bookingdetail['po_size_details'] as $key => $po) {
                        foreach ($po as $key => $value) {
                            $value = (array)$value;
                            DB::table('cm_pi_size_details')
                            ->where('id', $value['id'])
                            ->update([
                                'pi_revision_price' => $value['pi_revision_price'],
                                'pi_revision_value' => $value['pi_revision_value'],
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);

                        }

                    }
                }
            }

            $pi->update([
                "revision_status" => 1,
                "pi_revision_value" => $input['pi_revision_value'],
                "pi_no" => $input['pi_no'],
                'updated_by' => auth()->user()->id
            ]);

            foreach ($request->files as $files) {
                $mr_file_data = [];
                foreach ($files as $file) {
                    $filename = time() . "-" . $file->getClientOriginalName();

                    $directory = 'assets/files/pi/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $directory = '/' . $directory;
                    $file->move(public_path($directory), $filename);

                    $dir = $directory . $filename;

                    $mr_file_data[] = [
                        'subject_id' => $input['id'],
                        'subject_type' => 'PI-REVISED',
                        'file' => $dir,
                    ];

                }
                DB::table('mr_file')->insert($mr_file_data);
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Update';
            $data['url'] = url("commercial/import/pi/pi_forwarding_list");
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }
    public function downloadFile($id)
    {
        $fileName = DB::table('mr_file')->where('id', $id)->first()->file ?? '';

        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }
        toastr()->error('File not Found');
        return back();
    }
    public function deleteFile($id)
    {
        DB::beginTransaction();
        try {
            $pi_file = DB::table('mr_file')->where('id', $id)->first();
            if (File::exists(public_path($pi_file->file))) {
                File::delete(public_path($pi_file->file));
            }

            DB::table('mr_file')->where('id', $id)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully File delete';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
