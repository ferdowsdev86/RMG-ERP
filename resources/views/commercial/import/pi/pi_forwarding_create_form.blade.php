@extends('commercial.layout')
@section('title', 'PI Forwarding Create')
@section('main-content')
@push('css')
    <style>
        #example tr th:nth-child(2) input{
            width: 40px !important;
        }
        
        #example tr th:nth-child(8) input{
            width: 40px !important;
        }

       #example tr th:nth-child(10) input{
            width: 40px !important;
        }

    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Import </a>
                </li>
                <li class="active"> PI Forwarding Create</li>
            </ul><!-- /.breadcrumb -->
        </div>


        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <div class="panel">
                <div class="panel-body">
                    <div class="style_section">
                        <div class="worker-list">
                            <div class="container">
                                <form class="form-horizontal"  id="form_id" role="form" method="post" action="#" enctype="multipart/form-data">
                                    
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group has-float-label ">
                                                <input type="text" id="ref_no" name="ref_no" placeholder="ref_no"  disabled class="col-xs-12 form-control" autocomplete="off" />
                                                <label for="ref_no" > ref_no </label>
                                            </div>

                                            <div class="form-group has-float-label ">
                                                <input type="hidden" id="file_id"   name="file_id" placeholder="file_id" class="col-xs-12 form-control" autocomplete="off"  disabled value="{{$PiMasterData->file_no_id}}"  />
                                               
                                            </div>

                                            <div class="form-group has-float-label ">
                                                <input type="text" id="cm_file_no" name="cm_file_no"  disabled placeholder="cm_file_no" class="col-xs-12 form-control" autocomplete="off" value="{{$PiMasterData->file_number}}-{{$PiMasterData->hr_unit_name}}-{{$PiMasterData->ship_mode}}"/>
                                                <label for="cm_file_no" >File No. </label>
                                            </div>

                                            <div class="form-group has-float-label ">
                                                <input type="text" id="hr_unit_name" name="hr_unit_name"  hidden placeholder="hr_unit_name" disabled class="col-xs-12 form-control" autocomplete="off" value="{{$PiMasterData->hr_unit_name}}-{{$PiMasterData->ship_mode}}"/>
                                                <label for="hr_unit_name" >xx. </label>
                                            </div>
                                                   


                                            <div class="form-group has-float-label ">
                                                <input type="hidden" id="supplier_sup_id"   name="supplier_sup_id" placeholder="supplier_sup_id" class="col-xs-12 form-control" autocomplete="off"  value="{{$PiMasterData->mr_supplier_sup_id}}"/>
                                            </div>

                                            <div class="form-group has-float-label " >
                                                <input type="text" id="supplier_name" name="supplier_name" placeholder="supplier_name" class="col-xs-12 form-control" autocomplete="off"  disabled value="{{$PiMasterData->sup_name}}" />
                                                <label for="supplier_name" > Supplier Name </label>
                                            </div>

                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('payment_type_id', $paymentTypeList,null, ['placeholder'=>'Please Select Payment Type', 'id'=>'payment_type_id', 'class'=> 'form-control', 'required' => 'required']) }}
                                               <label for="payment_type_id" > Payment Type </label>
                                            </div>
                    

                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('lc_status', ['Foreign'=>'Foreign','Local'=>'Local'], $PiMasterData->pi_category, ['id'=>'lc_status', 'class'=> 'form-control', 'required' => 'required','disabled']) }}
                                                <label for="lc_status" > lc status </label>
                                            </div>



                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('inco_term_id', $incoterm_List, null, ['placeholder'=>'Please Select Incoterm', 'id'=>'inco_term_id', 'class'=> 'form-control', 'required' => 'required']) }}
                                               <label for="inco_term_id" > Incoterm </label>
                                            </div>


                                            <div class="form-group has-float-label ">
                                                <input type="number" id="lc_amount" name="lc_amount" placeholder="lc_amount" class="col-xs-12 form-control" disabled autocomplete="off"  />
                                                <label for="lc_amount" > lc_amount </label>
                                            </div>

                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('currency_id', $CurrencyId,$PiMasterData->currency_id, ['placeholder'=>'Please Select Payment Type', 'id'=>'currency_id', 'class'=> 'form-control', 'required' => 'required','disabled' ]) }}
                                               <label for="currency_id" > lc currency </label>
                                            </div>

                                            <div class="form-group has-float-label ">
                                                <input type="text" id="remarks" name="remarks" placeholder="remarks" class="col-xs-12 form-control" autocomplete="off" />
                                                <label for="remarks" > remarks </label>
                                            </div>

                                           
                                            

                                        </div>

                                        <div class="col-3">
                                             <div class="form-group has-float-label ">
                                                <input type="text" id="insurance_no" name="insurance_no" placeholder="insurance_no" class="col-xs-12 form-control" autocomplete="off" />
                                                <label for="insurance_no" > insurance_no </label>
                                            </div>


                                            <div class="form-group has-float-label ">
                                                <input type="date" id="cover_date" name="cover_date" placeholder="cover_date" class="col-xs-12 form-control" autocomplete="off" />
                                                <label for="cover_date" > cover_date </label>
                                            </div>

                                            <div class="form-group has-float-label ">
                                                <input type="text" id="lca_no" name="lca_no" placeholder="lca_no" class="col-xs-12 form-control" autocomplete="off" />
                                                <label for="lca_no" > lca_no </label>
                                            </div>

                                            <div class="form-group has-float-label ">
                                                <input type="date" id="shipment_date" name="shipment_date" placeholder="shipment_date" class="col-xs-12 form-control" autocomplete="off" />
                                                <label for="shipment_date" > shipment_date </label>
                                            </div>

                                            <div class="form-group has-float-label ">
                                                <input type="date" id="expiry_date" name="expiry_date" placeholder="expiry_date" class="col-xs-12 form-control" autocomplete="off" />
                                                <label for="expiry_date" > expiry_date </label>
                                            </div>

                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('period_id', $period_List, null, ['placeholder'=>'Please Select Period', 'id'=>'period_id', 'class'=> 'form-control', 'required' => 'required']) }}
                                                <label for="period_id" > Period </label>
                                            </div>

                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('from_date_id', $from_the_date_of, null, ['placeholder'=>'Please Select From the date of', 'id'=>'from_date_id', 'class'=> 'form-control', 'required' => 'required']) }}
                                               <label for="from_date_id" > From the date of </label>
                                            </div>


                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('lc_type_id', $lc_type_list, null, ['placeholder'=>'Please Select Lc Type', 'id'=>'lc_type_id', 'class'=> 'form-control', 'required' => 'required']) }}
                                                <label for="lc_type_id" > Lc Type </label>
                                            </div>



                                            <div class="form-group has-float-label select-search-group">
                                               {{ Form::select('interest_flag', [1=>'With Interest',2=>'Without Interest'], 2, ['placeholder'=>'Please Select Lc Type', 'id'=>'interest_flag', 'class'=> 'form-control', 'required' => 'required']) }}
                                                <label for="interest_flag" > interest </label>
                                            </div>

                                        
                                            <div class="form-group">
                                             <input type="button" class="btn btn-success nextBtn btn-lg pull-right"   id="btn_save" value="save" style="width:82px" >
                                            </div>



                                        </div>

                                        <div class="col-6">
                                            <table class="table table-bordered">
                                                <thead>                                          
                                                    <tr style="text-align:center;">
                                                        <th scope="col">Sl#</th>
                                                        <th scope="col">PI Number</th>
                                                        <th scope="col">PI Quantity</th>
                                                        <th scope="col">PI Value</th>
                                                        <th scope="col">...</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                        @php
                                                        $sl=0;
                                                        @endphp
                                                    @foreach($PiQuantity as $PiQuantitys)
                 
                                                    <tr style="text-align:center; height:5px; border:1px solid whitesmoke; ">
                                                        <th style="padding:0px;" scope="row">{{++$sl}}</th>
                                                        <td>{{$PiQuantitys->pi_no}}</td>
                                                        <td>{{$PiQuantitys->pi_qty}}</td>
                                                        <td>{{$PiQuantitys->pi_value}}</td>
                                                        <td> <input type="checkbox" name="ck_status[]" class="supplier_pi_checkbox" id="{{$PiQuantitys->id}}"> </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                              <div id="tabledata">
                                                  
                                              </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div><!-- /.col -->
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>


@push('js')
<script type="text/javascript">

    var keep = '';

    $(document).on('click','.supplier_pi_checkbox', function(){

        var val = [];
        keep=[];
        $('.supplier_pi_checkbox').each(function(i) {
            if($(this).is(':checked')){
                val[i] = $(this).attr('id');
                keep[i] = $(this).attr('id');
            }
        });
        // console.log(keep)
        PiItemGet(val);   
    });



    function PiItemGet(id = null) {
        if (id.length===0){
            $('#tabledata').html(loaderContent);  
            $('#tabledata').html('');
        }
        else{
            $('#tabledata').html(loaderContent);
            $.ajax({
                type:'get',
                url: '{{url("commercial/import/pi/show-form-pi-dtl-data")}}',           
                data:{
                    'id':id,
                },
                success:function(data){
                    $('#tabledata').html(data);
                }
            });
        }
    }



    $("#btn_save").click(function(){
        if(confirm("Are you sure you want to save it now..?")){
            btn_save();  
        }
        else{
            return false;
        }
    });


    // $(document).on('click','#btn_update', function(){
    //      if(confirm("Are you sure  want to update it now")){
    //         btn_update();  
    //         }
    //         else{
    //              return false;
    //         }
    
    // });



    function btn_save(id = null) {
         if (keep.length===0){
            $.notify('Please select a pi..','error');
         }else{
        $.ajax({
            type:'post',  
            url: '{{url("commercial/import/pi/save-form-pi-for-data")}}',   
            data:{
                '_token': '{{csrf_token()}}',
                'supplier_sup_id':$('#supplier_sup_id').val(),
                'shipment_date':$('#shipment_date').val(),
                'remarks':$('#remarks').val(),
                'ref_no':$('#ref_no').val(),
                'period_id':$('#period_id').val(),
                'payment_type_id':$('#payment_type_id').val(),
                'lca_no':$('#lca_no').val(),
                'lc_type_id':$('#lc_type_id').val(),
                'lc_status':$('#lc_status').val(),
                'lc_amount':$('#lc_amount').val(),
                'interest_flag':$('#interest_flag').val(),
                'insurance_no':$('#insurance_no').val(),
                'inco_term_id':$('#inco_term_id').val(),
                'from_date_id':$('#from_date_id').val(),
                'file_id':$('#file_id').val(),
                'expiry_date':$('#expiry_date').val(),
                'currency_id':$('#currency_id').val(),
                'keep':keep,
                'hr_unit_name':$('#hr_unit_name').val(),
                'cover_date':$('#cover_date').val(),
                'pi_total_value':$('#pi_total_value').html()
            },
                success:function(data){
                    // console.log(data);
                $.notify(data.msg, data.type)
                if (data.type=='success') {
                $.notify(data.msg, data.type)
                window.location.href='{{ url("commercial/import/pi/pi-forwarding-edit")}}'+'/'+data.last_id;
                }
            }
        });
    }
    }


</script>
@endpush
@endsection
