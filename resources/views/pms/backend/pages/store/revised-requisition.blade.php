@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css" media="screen">
    .direct-purchase-table th{
        font-size:  10px !important;
    }

    .mask-money{
        text-align:right !important;
    }
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                 <a href="javascript:history.back()" class="btn btn-sm btn-warning text-white" data-toggle="tooltip" title="Back" > <i class="las la-chevron-left"></i>Back</a>
             </li>
         </ul><!-- /.breadcrumb -->
     </div>

     <div class="page-content">
        <div class="">
            <div class="panel panel-info">
                <form  method="post" id="store_or_update_form">
                    @csrf
                    <div class="panel-body">
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" value="{{$req->reference_no}}" disabled />
                                <input type="hidden" name="requisition_id" value="{{$req->id}}">
                                <label>Reference No</label>
                            </div>
                        </div>
                        <div class="table-responsive mt-10">
                            <table class="table table-bordered table-head table-sm product_table">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 10%">Requisition</th>
                                        <th style="width: 80%">Product</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">1</td>
                                        <td>
                                            <div class="form-group has-float-label">
                                                <div class="input-group input-group-md attribute-active">
                                                    <select name="formdata[1][requisition_item_id][]" class="form-control rounded select2" multiple data-placeholder="Choose Please" id="formdata_1_requisition_item_id">
                                                        <option value="">Select Please</option>
                                                        @if (!$requisitionItems->isEmpty())
                                                            @foreach($requisitionItems as $key=>$item)
                                                                <option value="{{$item->id}}">{{isset($item->product->name)?$item->product->name:''}} {{ getProductAttributesFaster($item->product) }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                             </div>
                                        </td>
                                        <td></td>
                                    </tr>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2"></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success btn-sm rounded addMoreRow"><i class="fa fa-plus-square"></i></button>
                                        </td>
                                    </tr>

                                </tfoot>
                            </table>
                        </div>
                        <div class="form-row">
                            <div class="col-12 text-right">
                                <button type="button" onclick="store_data()" class="btn btn-primary btn-sm rounded" id="save-btn"><i class="fa fa-floppy-o"></i>Generate New Requisition</button>
                            </div>
                        </div>
                    </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>

@endsection
@section('page-script')
<script>
$(document).ready(function () {
    let counter = 1;
    function addMoreRow(count)
    {
        let html = `
        <tr>
            <td class="text-center">${count}</td>
            <td>
                <div class="form-group has-float-label">
                    <div class="input-group input-group-md attribute-active">
                        <select name="formdata[${count}][requisition_item_id][]" class="form-control rounded select2" multiple data-placeholder="Choose Please" id="formdata_${count}_requisition_item_id">
                            <option value="">Select Please</option>
                            @if (!$requisitionItems->isEmpty())
                                @foreach($requisitionItems as $key=>$item)
                                    <option value="{{$item->id}}">{{isset($item->product->name)?$item->product->name:''}} {{ getProductAttributesFaster($item->product) }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
            </td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>
        </tr>`;
        $('.product_table tbody').append(html);
        $(`.product_table #formdata_${count}_requisition_item_id`).select2();
    }
    $(document).on('click','.addMoreRow',function(){
        counter++;
        addMoreRow(counter);
    });
    $(document).on('click','.removeRow',function(){
        $(this).closest('tr').remove();
        counter--;
    });

    // $('#color_id').on('select2:opening select2:closing', function( event ) {
    //     var $searchfield = $('#mr_sample_style').parent().find('.select2-search__field');
    //     $searchfield.prop('disabled', true);
    //     var $searchfield2 = $( '#'+event.target.id ).parent().find('.select2-search__field');
    //     $searchfield2.prop('disabled', false);
    // });
});
function store_data(){
    let form = document.getElementById('store_or_update_form');
    let formData = new FormData(form);
    let url = "{{url('pms/revised-requisition/store')}}";
    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        dataType: "JSON",
        contentType: false,
        processData: false,
        cache: false,
        beforeSend: function(){
            $('#save-btn i').removeClass('fa-floppy-o');
            $('#save-btn i').addClass('fa-spinner fa-spin');
            $('#save-btn').prop('disabled', true);
        },
        success: function (data) {
            $('#save-btn i').removeClass('fa-spinner fa-spin');
            $('#save-btn i').addClass('fa-floppy-o');
            $('#save-btn').prop('disabled', false);
            $.notify(data.message,data.status);
            if (data.status == 'success') {
                window.location.replace("{{url('pms/rfp/requisitions')}}");
            }
        },
        error: function (xhr, ajaxOption, thrownError) {
            console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
        }
    });
}
</script>
@endsection
