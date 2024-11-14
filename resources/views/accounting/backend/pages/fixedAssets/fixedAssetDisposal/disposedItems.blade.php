@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
.col-form-label{
    font-size: 14px;
    font-weight: 600;
}
.bg-lighblue{
    background: lightblue;
}
.pagination{
    justify-content: center;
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
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="card card-info my-3">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{__($title)}}</h4>
                </div>
                <div class="card-boby p-4">                    
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="text-center bg-lighblue">
                                        <td>Sl</td>
                                        <td>Category</td>
                                        <td>Item</td>
                                        <td>Sku</td>
                                        <td>Current Value</td>
                                        <td>Depreciation</td>
                                        <td>Sales Value</td>
                                        <td>P/L</td>
                                        <td></td>
                                    </tr>
                                </thead>
                                <tbody>
                                @php $sl = 1; @endphp
                                @foreach($items as $item)
                                    @php 
                                    $journal_check = \DB::table('pms.entries')->where('subject_id', $item->disposal_id)->where('subject_type', 'item-disposal')->first();

                                    $gain_loss = $item->cv - $item->depreciation - $item->sv;
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $sl++ }}</td>
                                        <td>{{ $item->category }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td class="text-center">{{ $item->sku }}</td>                                        
                                        <td width="150" class="text-right">{{ number_format($item->cv) }}</td>
                                        <td width="150" class="text-right">{{ number_format($item->depreciation) }}</td>
                                        <td width="150" class="text-right">{{ number_format($item->sv) }}</td>
                                        <td width="150" class="text-right">
                                            @if($gain_loss > 0)
                                            <label for="" class="text-danger">{{ number_format($gain_loss) }}</label>
                                            @elseif($gain_loss < 0)
                                            <label for="" class="text-success">{{ - number_format($gain_loss) }}</label>
                                            @endif                                            
                                        </td>
                                        <td class="text-center">
                                            @if($journal_check)
                                            <a href="javascript:" entry-type='Journal' code='{{ $journal_check->code }}' onclick="getShortDetails($(this))" id="{{ $journal_check->id }}">{{ $journal_check->code }}</a>
                                            @else
                                            <form action="{{ url('accounting/item-disposal/journal') }}" method="post" id="<?=uniqid();?>">@csrf
                                                <input type="hidden" name="disposal_id" value="{{ $item->disposal_id }}">
                                                <button class="btn btn-primary submit-btn">Create Journal</button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                            {{ $items->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$("form").on("submit", function(e){
    e.preventDefault();
    var ts = $(this);
    var myform = document.getElementById(ts.attr("id"));
    var formData = new FormData(myform);
    var btn_txt = ts.find(".submit-btn").text();
    $.ajax({
        url: ts.attr("action"),
        method: "post",
        data: formData,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function(){
            ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-spin fa-spinner'></i>");
        },
        success: function (rsp) {
            console.log(rsp);
            if(rsp.error == false){
                var journal_link = '<a href="javascript:" entry-type="Journal" code='+ rsp.journal_code +' onclick="getShortDetails($(this))" id='+ rsp.journal_id +'>'+ rsp.journal_code +'</a>';
                ts.parents('td').html(journal_link);
            } else {
                alert(rsp.msg);
                ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
            }
        },
        error: function(err, sts, txt){
            console.log(err);
            var exception = err.responseJSON.exception;
            var page_not_found = err.status;
            var msg = page_not_found == 404 ? 'Not found' : err.responseJSON.message +"<br>File: "+err.responseJSON.file+"<br>Line no: "+err.responseJSON.line;
            var errCont = "";
            var rspTxt = $.parseJSON(err.responseText);
            rspTxt = rspTxt.errors;
            if(rspTxt){
                $.each(rspTxt, function (key, val) {
                    var key = Object.keys(val)[0];
                    errCont += val[key]+"<br>";
                });
            }
            msg = errCont ? errCont : msg;
            alert(msg);
            ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
        }
    });
});

function getShortDetails(element) {
    var id = element.attr('id');
    var code = element.attr('code');
    var type = element.attr('entry-type');
    $.dialog({
        title: type+" Voucher #"+code,
        content: "url:{{ url('accounting/entries') }}/"+id+"?short-details",
        animation: 'scale',
        columnClass: 'col-md-12',
        closeAnimation: 'scale',
        backgroundDismiss: true
    });
}
</script>
@endpush