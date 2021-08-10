<?php

namespace App\Http\Controllers\Merch\Sample;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Buyer;
use App\Models\Merch\Brand;
use App\Models\Merch\Country;
use App\Models\Merch\ProductType;
use App\Models\Merch\ProductSize;
use App\Models\Merch\ProductSizeGroup;
use App\Models\Merch\Operation;
use App\Models\Merch\Spmachine;
use App\Models\Merch\GarmentsType;
use App\Models\Merch\Season;
use App\Models\Merch\SampleType;
use App\Models\Merch\Style;
use App\Models\Merch\StyleOperation;
use App\Models\Merch\StyleImage;
use App\Models\Merch\SampleRequisition;
use App\Models\Merch\WashType;
use App\Models\Merch\WashCategory;
use App\Models\Merch\StlWashType;
use App\Exports\Merch\SampleExport;
use Maatwebsite\Excel\Facades\Excel;
use DataTables;


use DB;

class sampleRequisitionController extends Controller
{
   // all list of value
    public function insertForm(){
        $data['buyer']     = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $data['productType']  = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        $data['machine']      = collect(special_machine_by_id())->pluck('spmachine_name', 'spmachine_id');
        $data['garmentsType'] = collect(garment_type_by_id())->pluck('gmt_name','gmt_id');
        $data['country']      = collect(country_by_id())->pluck('cnt_name','cnt_name');
        $data['brand']        = collect(brand_by_id())->pluck('br_name', 'br_id');
        $data['sampleType']   = collect(sample_type_by_id())->pluck('sample_name','sample_id');

        $data['style']=collect(DB::Select('call mrf_style("'.'41'.'")'))->pluck('stl_no','stl_id')->toArray();
        $data['season']=collect(DB::Select('call mrf_season("'.'41'.'")'))->pluck('se_name','se_id')->toArray();
        $data['supplier']=collect(DB::Select('call mrf_supplier'))->pluck('sup_name','sup_id')->toArray();
        $data['artical']=collect(DB::Select('call mrf_artical("'.'14'.'")'))->pluck('art_name','id')->toArray();
        $data['sample_man']=DB::table('hr_as_basic_info as spl')
                                      ->select('spl.as_name' ,'spl.associate_id')
                                      ->whereIn('spl.as_designation_id', array('278',
                                                                                        '346',
                                                                                        '347',
                                                                                        '348',
                                                                                        '349',
                                                                                        '359',
                                                                                        '443',
                                                                                        '465'))
                                      ->pluck('as_name','associate_id');

          $data['artical']=collect(DB::Select('call mrf_artical("'.'14'.'")'))->pluck('art_name','id')->toArray();

       
       


           

        return view('merch/sample/sample_requisition',$data);

    }
 
   // Sample Requisition save

    public function savetData(Request $request){
         
         // dd($request->all());
        try {
            // $insert = DB::table('mr_sample_requisition')->insertGetId([
              $insert = DB::table('mr_sample_requisition')->insert([
            'buyer'=>$request->buyer,
            'style'=>$request->mr_style,
            'style_code'=>$request->stl_code,
            'description'=>$request->stl_des,
            'sample_type'=> implode(',', $request->mr_sample_style),
            'wash'=>implode(',',$request->wash),
            'product_type'=>$request->prd_type_id,
            'garment_type'=>$request->gmt_id,
            'season'=>$request->se_id,
            'product_category'=>$request->product_category,
            'color'=>$request->color,
            'size'=>$request->size,
            'supplier'=>$request->Supplier_id,
            'artical'=>$request->artical_id,
            'quantity'=>$request->qty_id,
            'send_date'=>$request->send_date,
            'sample_man_name'=>$request->sample_man,
            'stl_smv'=>$request->smv
             ]);


/*        if (is_array($request->size_val) && sizeof($request->size_val) > 0)

        foreach($request->size_val as $size) {
         
          if (!empty($size))
            
          DB::table('sample_req_size')->insert([
            // "size_id" => $stl_id,
            "size_qty" => $swash
          ]);
          $this->logFileWrite("Sample size Inserted", DB::getPdo()->lastInsertId());
        }
*/

            if(isset($request->size_val)) {
            foreach($request->size_val as $key => $value){
            if(!empty($value[0])){
            DB::table('sample_req_size')->insert([
            'size_qty' => implode('',$value),
            'size_id' => $key,
            'sql_req_id' => $insert
            ]);
            }
            }
            }

            toastr()->success('Successfully Saved');
            // return back()->with('success', 'Successfully added');
            return back(); 
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();   
        }

    }


 // Modal show wash type
    public function washGroup(Request $request)
    {
        $washCategoryList = WashCategory::get();
        $data = '<div class="col-sm-12 mb-3"><div class="checkbox"><div class="row">';
        if($washCategoryList) {
        if(count($washCategoryList) > 0) {
        foreach ($washCategoryList as $key => $value) {
        $data.= "<label class='col-sm-3' style='padding:0px;'>
        <span class='lbl'> ".$value->category_name."</span>";
        if(count($value->mr_wash_type) > 0) {
        $data .= '<ul class="pl-2">';
        foreach($value->mr_wash_type as $k=>$wash) {
        $checked = '';
        if(!empty($request->checkedWash)) {
        $checked = in_array($wash->id, $request->checkedWash)!==FALSE?'checked="checked"':'';
        }
        $washName = $wash->wash_name;
        $data .= "<li style='list-style-type: none;'>";
        $data .= "<label style='padding:0px;'>";
        $data .= "<input name='washType[]' type='checkbox' class='ace' value='".$wash->id."' ".$checked.">";
        $data .= "<span class='lbl'> ".$washName."</span>";
        $data .= "</label>";
        $data .= "</li>";
        }
        $data .= '</ul>';
        }
        $data .= "</label>";
        }
        } else {
        $data .= '<div class="row"><h4 class="center" style="padding: 15px;">No Wash Group Found</h4></div>';
        }
        $data.="</div></div></div>";
        } else {
        $data .= '<div class="row"><h4 class="center" style="padding: 15px;">No Wash Group Found</h4></div>';
        }
        return json_encode($data);
    }
    
    // sample requisition list

    public function list(){

        // $splreqlist=SampleRequisition::all();
        // return ($splreqlist);

        // $reqlist=DB::select('select buyer,style ,prd_type_name Product,gmt_name Garment_description ,color,sample_name,quantity,requisition_date,send_date sample_delevary_date from v_style_requisition');
        // dd($reqlist);

        return view('merch/sample/sample_requisition_list');
    }


  //  sample requisition data table query

    public function listSelect(Request $request){

        if($request->ajax())
            {
                $data=DB::select('select buyer,style ,prd_type_name product,gmt_name garment_description ,color,sample_name,quantity,requisition_date,send_date sample_delevary_date,req_id from v_style_requisition');

                return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($data){
                   $return = "<a href=".url('merch/sample/sample_requisition_edit/'.$data->req_id)." class=\"btn btn-xs btn-primary\" data-toggle=\"tooltip\" title=\"Edit\">
                            <i class=\"ace-icon fa fa-edit bigger-120 fa-fw\"></i>
                        </a>
                        <a href=".url('merch/sample/sample_requisition_view/'.$data->req_id)." class=\"btn btn-xs btn-primary\" data-toggle=\"tooltip\" title=\"View\">
                             <i class=\"ace-icon fa fa-eye bigger-120 fa-fw\"></i>
                         </a>
                        <a href=".url('merch/sample/sample_requisition_delete/'.$data->req_id)." class=\"btn btn-xs btn-primary\" data-toggle=\"tooltip\" title=\"Delete\">
                             <i class=\"ace-icon fa fa-trash bigger-120 fa-fw\"></i>
                         </a>";     
                    $return .= "</div>";
                    return $return; 
                    })
                ->rawcolumns(['action'])
                ->make(true);  
             }   
        } 

        // Sample Requisition edit

        public function splreqedit(Request $request){
             $id=$request->id;

        $data['buyer']     = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $data['productType']  = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        $data['machine']      = collect(special_machine_by_id())->pluck('spmachine_name', 'spmachine_id');
        $data['garmentsType'] = collect(garment_type_by_id())->pluck('gmt_name','gmt_id');
        $data['country']      = collect(country_by_id())->pluck('cnt_name','cnt_name');
        $data['brand']        = collect(brand_by_id())->pluck('br_name', 'br_id');
        $data['sampleType']   = collect(sample_type_by_id())->pluck('sample_name','sample_id');

        $data['style']=collect(DB::Select('call mrf_style("'.'41'.'")'))->pluck('stl_no','stl_id')->toArray();
        $data['season']=collect(DB::Select('call mrf_season("'.'41'.'")'))->pluck('se_name','se_id')->toArray();
        $data['supplier']=collect(DB::Select('call mrf_supplier'))->pluck('sup_name','sup_id')->toArray();
        $data['artical']=collect(DB::Select('call mrf_artical("'.'14'.'")'))->pluck('art_name','id')->toArray();
        $data['sample_man']=DB::table('hr_as_basic_info as spl')
                                      ->select('spl.as_name' ,'spl.associate_id')
                                      ->whereIn('spl.as_designation_id', array('278',
                                                                                        '346',
                                                                                        '347',
                                                                                        '348',
                                                                                        '349',
                                                                                        '359',
                                                                                        '443',
                                                                                        '465'))
                                      ->pluck('as_name','associate_id');

             $data['req_data']=DB::table('mr_sample_requisition')->where('req_id',$id)->first();
             $req=DB::table('mr_sample_requisition')->where('req_id',$id)->first();
            //  dd($req_data);


             //Selected Wash Type Show
            $data['selectedWahsData'] = '';
            $selectedWashes =explode(',',$req->wash);
             // dd($selectedWashes);
            $tr_end1           = 0;
            $data['selectedWahsData'] .= '<table class="table">';
            $data['selectedWahsData'] .= '<tbody>';

            foreach ($selectedWashes as $k=>$selW) {
                $wname=DB::table('mr_wash_type')->select('wash_name')->where('id',$selW)->first();
                // dd($wname);
            // $tr_end1 = $k+1;
            $data['selectedWahsData'] .= '<td style="border-bottom: 1px solid lightgray;">'.$wname->wash_name.'</td>';
            $data['selectedWahsData'] .= '<input class="washType" type="hidden" name="wash[]" value="'.$selW.'"></input>';

            if($tr_end1 == 1 || $tr_end1 == 2 || $tr_end1 == 4) {
            $data['selectedWahsData'] .= '</tr>';
            }


            }
            $data['selectedWahsData'] .= '</tbody>';
            $data['selectedWahsData'] .= '</table>';

            // dd($data);
            return view('merch/sample/sample_requisition_edit',$data);

        }    
        
  // Sample requisition update
           public function splupdate(Request $request,$id){
                 // return $request->all();
            // dd($request->all());
            try{
                DB::table('mr_sample_requisition')
                // ->where('id', $request->id)
                ->where('req_id',$id)
                ->update([
                    'buyer'=>$request->buyer,
                    'brand'=>$request->mr_brand_br_id,
                    'style'=>$request->mr_style,
                    'style_code'=>$request->stl_code,
                    'description'=>$request->stl_des,
                    'sample_type'=> implode(',', $request->mr_sample_style),
                    'wash'=>implode(',',$request->wash),
                    'product_type'=>$request->prd_type_id,
                    'garment_type'=>$request->gmt_id,
                    'season'=>$request->se_id,
                    'product_category'=>$request->product_category,
                    'color'=>$request->color,
                    'size'=>$request->size,
                    'supplier'=>$request->Supplier_id,
                    'artical'=>$request->artical_id,
                    'quantity'=>$request->qty_id,
                    'send_date'=>$request->send_date,
                    'sample_man_name'=>$request->sample_man
                     ]);  
                toastr()->success('Successfully Saved');
            // return back()->with('success', 'Successfully added');
                return back(); 
               } catch (\Exception $e) {
                toastr()->error($e->getMessage());
                return back();   
               }
            } 
        public function splreqdelete(Request $request,$id){

               try{

               // DB::table('store_receive')
               //  // ->where('id', $request->id)
               //  ->where('id',$id)
               //  ->delete();

                DB::table('mr_sample_requisition')->where('req_id', $request->id)->delete(); 
                toastr()->success('Successfully Saved');
                return back(); 
            }catch(\Exception $e){
                toastr()->error($e->getMessage());
                return back(); 
            }
        }

        public function splreqview(Request $request,$id){

           // dd($request);
            $data=[];
        $data['id']=$id;
        $data['unit']='CUTTING EDGE INDUSTRIES LTD';
        $data['splview']=DB::table('v_style_requisition')->where('req_id',$id)->first();
        $data['spl_man']=DB::table('hr_as_basic_info as sample_man')->select('as_name')->where('associate_id',$data['splview']->sample_man)->first();
        $data['stl']=DB::table('mr_style as style')->select('stl_img_link')->where('stl_no',$data['splview']->style)->first();
         $data['styleImages'] = DB::table('mr_style_image')->where('mr_stl_id',$id)->get();
        // $unit='CUTTING EDGE INDUSTIRED LTD';
        // $buyer     = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        // $productType  = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        // $machine      = collect(special_machine_by_id())->pluck('spmachine_name', 'spmachine_id');
        // $garmentsType = collect(garment_type_by_id())->pluck('gmt_name','gmt_id');
        // $country      = collect(country_by_id())->pluck('cnt_name','cnt_name');
        // $brand        = collect(brand_by_id())->pluck('br_name', 'br_id');
        // $sampleType   = collect(sample_type_by_id())->pluck('sample_name','sample_id');

        // $style=collect(DB::Select('call mrf_style("'.'41'.'")'))->pluck('stl_no','stl_id')->toArray();
        // $season=collect(DB::Select('call mrf_season("'.'41'.'")'))->pluck('se_name','se_id')->toArray();
        // $supplier=collect(DB::Select('call mrf_supplier'))->pluck('sup_name','sup_id')->toArray();
        // $artical=collect(DB::Select('call mrf_artical("'.'14'.'")'))->pluck('art_name','id')->toArray();
        // $sample_man=DB::table('hr_as_basic_info as spl')
        //                               ->select('spl.as_name' ,'spl.associate_id')
        //                               ->whereIn('spl.as_designation_id', array('278',
        //                                                                                 '346',
        //                                                                                 '347',
        //                                                                                 '348',
        //                                                                                 '349',
        //                                                                                 '359',
        //                                                                                 '443',
        //                                                                                 '465'))
        //                               ->pluck('as_name','associate_id');

       
          
         if(isset($request->export)){
                            $filename = 'Sample-Requisition';
                            $filename .= '.xlsx';
                            return Excel::download(new SampleExport($data), $filename);
                        }

            // Return view('merch/sample/sample_requisition_view',compact('id','unit','splview','spl_man','styleImages','stl'));
            Return view('merch/sample/sample_requisition_view',$data);
        }

        public function consumption(Request $request){
          // return($request->all());
    // $data=DB::table('v_stl_sample_requisition')->where('stl_id',$request->mr_style)->first();
        $data=DB::table('mr_style')
             ->select('unit_id' ,'mr_buyer_b_id','stl_id','stl_no','mr_brand_br_id','stl_product_name','prd_type_id','gmt_id','stl_smv','gender','mr_season_se_id','stl_year','stl_img_link','techpack')
             ->where('stl_id',$request->mr_style)->first();
            if($data != ''){
                $data->sample_id = DB::table('mr_stl_sample')->where('stl_id',$request->mr_style)->pluck('sample_id');

                 $data->wash_names =DB::table('mr_stl_wash_type as p')
                    ->leftjoin('mr_wash_type as z','z.id','p.mr_wash_type_id')
                    ->where('p.mr_style_stl_id',$request->mr_style)
                    ->pluck('wash_name','mr_wash_type_id');
                    // pluck returens {value, key}
                /* $req = DB::table('mr_stl_wash_type as p')
                ->where('p.mr_style_stl_id',$request->mr_style)->get();*/
                $data->product_size =DB::table('mr_stl_size_group as a')
                     ->leftJoin('mr_product_size as b','a.mr_product_size_group_id','b.mr_product_size_group_id')
                     ->where('a.mr_style_stl_id',$request->mr_style)
                     ->pluck('mr_product_pallete_name','b.id');

                     // dd($data->product_size);
                    }




            //dd($req);
             //Selected Wash Type Show
            /*$data->selectedWahsData = '';
            //$selectedWashes =$req[0]->mr_wash_type_id;
             //dd($selectedWashes);
            $tr_end1           = 0;
            $data->selectedWahsData .= '<table class="table">';
            $data->selectedWahsData .= '<tbody>';

            foreach ($req as $k => $selW) {
                //dd()
                // never query inside loop
                $wname=DB::table('mr_wash_type')->select('wash_name')->where('id',$selW->mr_wash_type_id)->first();
                // dd($wname);
            // $tr_end1 = $k+1;
            $data->selectedWahsData .= '<tr><td style="border-bottom: 1px solid lightgray;">'.$wname->wash_name.'</td>';
            $data->selectedWahsData .= '<input class="washType" type="hidden" name="wash[]" value="'.$selW->mr_wash_type_id.'"></input>';

            if($tr_end1 == 1 || $tr_end1 == 2 || $tr_end1 == 4) {
            $data->selectedWahsData .= '</tr>';
            }


            }
            $data->selectedWahsData .= '</tbody>';
            $data->selectedWahsData .= '</table>';
*/


            

            $data->viewRender = view('merch/sample/sample_requisition_wash',compact('data'))->render();
            $data->viewRendersize = view('merch/sample/sample_requisition_size',compact('data'))->render();

            return response()->json($data);

        }

}
