@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .form-check-input{
        margin-top: -4px !important;
    }

    @if($quotations->count() > 2)
        thead, tbody tr {
            display:table;
            width: 2000px;
            table-layout:fixed;
        }
        thead {
            width: calc( 2000px)
        }
        ul {
            list-style: none;
        }
    @endif
    .custom-tooltip .tooltip-inner {
            max-width: 400px; /* Set your desired width */
            width: 400px;    /* Set your desired width */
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
                <div class="panel panel-body">
                   {!! Form::open(['route' => 'pms.quotation.quotations.cs.compare.approved',  'files'=> false, 'id'=>'cs_form', 'class' => 'cs-from']) !!}
                   <div class="row">

                    <div class="col-md-12">
                        <input type="hidden" name="project_id" value="{{$project_id}}">
                        <input type="hidden" name="request_proposal_id" value="{{$requestProposalId}}">
                        <input type="hidden" name="type" value="{{ request()->get('type') }}">
                        <div class="panel panel-info">
                            <div class="col-lg-12 invoiceBody">
                                <div class="invoice-details mt25 row">
                                    @if($quotations)
                                    @foreach($quotations as $key=>$quotation)
                                    @if($key==0)

                                    <div class="col-md-6 well">
                                        <ul class="list-unstyled mb0">
                                            <li><strong>{{__('Request Proposal No')}} :</strong> {{$quotation->relRequestProposal->reference_no}}</li>
                                            @if($project)
                                            <li><strong>Project Name: </strong> {{$project->name}}</li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="col-md-6 well">
                                        <ul class="list-unstyled mb0 text-right">
                                            <li><strong>{{__('RFP Provide By')}} :</strong> {{$quotation->relRequestProposal->createdBy->name}}</li>
                                            <li><strong>{{__('RFP Date')}} :</strong> {{date('d-m-Y h:i:s A',strtotime($quotation->relRequestProposal->request_date))}}</li>
                                        </ul>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover ">
                                    <thead>
                                        <tr>
                                            <th colspan="5" class="invoiceBody">Party Name</th>
                                            @foreach($quotations as $q_key => $quotation)
                                            @php
                                                $TS = number_format($quotation->relSuppliers->SupplierRatings->sum('total_score'), 2);
                                                $TC = $quotation->relSuppliers->SupplierRatings->count();

                                                $totalScore = isset($TS)?$TS:0;
                                                $totalCount = isset($TC)?$TC:0;
                                            @endphp
                                            <th class="invoiceBody" colspan="{{ $systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : '') ? 4 : 3 }}">
                                                <p class="ratings text-dark">
                                                    <a href="{{route('pms.supplier.profile',$quotation->relSuppliers->sup_id)}}" target="_blank"><span>{{$quotation->relSuppliers->sup_name}} ({{$quotation->relSuppliers->sup_code}})</span></a>
                                                    @if(in_array($quotation->type,['manual','online']))
                                                    ({!! ratingGenerate($totalScore,$totalCount) !!})
                                                    @endif
                                                </p>
                                                <p class="text-dark"><strong>{{__('Q:Ref:No')}}:</strong> {{$quotation->reference_no}}</p>
                                                <input type="hidden" name="request_proposal_id" value="{{$quotation->request_proposal_id}}">
                                                {{-- <p>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="quotation_id" id="is_approved_{{$quotation->id}}" value="{{$quotation->id}}" required>

                                                        <label class="form-check-label" for="is_approved_{{$quotation->id}}">
                                                            <strong>Approval</strong>
                                                        </label>
                                                    </div>
                                                </p> --}}
                                            </th>
                                            @endforeach
                                        </tr>
                                        <tr class="text-center">
                                            <th>SL</th>
                                            <th>Category</th>
                                            <th>Product</th>
                                            <th>UOM</th>
                                            <th class="text-center">Qty</th>
                                            @foreach($quotations as $quotation)
                                            @if (auth()->user()->hasRole('PM') && $limit_count >= 1)
                                            <th class="text-center" style="width: 25px">
                                                <input type="checkbox" name="quotaion_radios" value="{{ $quotation->id }}" class="quotation-radios quotation-radio-{{ $quotation->id }}" data-quotation-id="{{ $quotation->id }}" style="cursor: pointer;transform: scale(1.5, 1.5)">
                                            </th>
                                            @elseif(auth()->user()->hasRole('Top Management') || auth()->user()->hasRole('Super Admin')  || auth()->user()->hasRole('Department-Head'))
                                            @if(!auth()->user()->hasRole('PM'))
                                            <th class="text-center" style="width: 25px">
                                                <input type="checkbox" name="quotaion_radios" value="{{ $quotation->id }}" class="quotation-radios quotation-radio-{{ $quotation->id }}" data-quotation-id="{{ $quotation->id }}" style="cursor: pointer;transform: scale(1.5, 1.5)">
                                            </th>
                                            @endif
                                            @endif
                                            <th class="text-center" colspan="{{auth()->user()->hasRole('PM') && $quotation->gross_price > 50000 ? 2 : 1}}">Unit Price ({{ $quotation->exchangeRate ? $quotation->exchangeRate->currency->code : '' }})</th>
                                            <th class="text-center">Item Total ({{ $quotation->exchangeRate ? $quotation->exchangeRate->currency->code : '' }})</th>
                                            @if($systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : ''))
                                            <th class="text-center">Item Total ({{ $systemCurrency->code }})</th>
                                            @endif
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $total_qty = 0; @endphp
                                        @if(isset($quotation->id))
                                        @foreach($quotation->relQuotationItems as $key=>$item)
                                            @php
                                            $item_uom = '';
                                            if($item->product_type == 1){
                                                $item_name = isset($item->relProduct->name)?$item->relProduct->name.(read_more(getProductAttributesFaster($item->relProduct),100)):'';
                                                $item_category = isset($item->relProduct->category->name)?$item->relProduct->category->name:'';
                                                $item_uom = $item->relProduct->productUnit->unit_name;
                                            } else if($item->product_type == 3){
                                                $item_name = $item->mconTradingItems->name;
                                                $item_uom = @$item->mconTradingItems->productUnit->unit_name;
                                                $item_category = $item->mconTradingItems->category?$item->mconTradingItems->category->name:'';
                                            } else {
                                                $item_name = optional($item->relMaterial)->item_name;
                                                $item_category = 'Material';
                                            }
                                            @endphp
                                        <tr>
                                            <td class="text-right">{{$key+1}}</td>
                                            <td>{{ $item_category }}</td>
                                            <td class="custom-tooltip" data-toggle="tooltip" data-placement="right" title="" data-original-title="{{ $item_name }}"> {{ $item_name }} </td>
                                            <td>{{ $item_uom }}</td>
                                            <td class="text-center">{{$item->qty}}</td>

                                            @foreach($quotations as $key=>$quotation)
                                            @php
                                                $this_prices = ($quotation->relQuotationItems->where('product_id', $item->product_id)->count() > 0 ? collect($quotation->relQuotationItems->where('product_id', $item->product_id)->first()) : false);
                                                $item_id = $quotation->relQuotationItems->where('product_id', $item->product_id)->first()->id;
                                            @endphp
                                            @if (auth()->user()->hasRole('PM') && $limit_count >= 1)
                                            <td class="text-center">
                                                <input type="checkbox" name="item_radios[{{ $item->id }}]" value="{{ $item_id }}" class="item-radios item-radio-{{ $quotation->id }} itemized-radio-{{ $item->id }}" data-quotation-id="{{ $quotation->id }}" data-item-id="{{ $item->id }}" style="cursor: pointer;transform: scale(1.5, 1.5);">
                                            </td>
                                            @elseif(auth()->user()->hasRole('Top Management') || auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Department-Head'))
                                            @if(!auth()->user()->hasRole('PM'))
                                            <td class="text-center">
                                                <input type="checkbox" name="item_radios[{{ $item->id }}]" value="{{ $item_id }}" class="item-radios item-radio-{{ $quotation->id }} itemized-radio-{{ $item->id }}" data-quotation-id="{{ $quotation->id }}" data-item-id="{{ $item->id }}" style="cursor: pointer;transform: scale(1.5, 1.5);">
                                            </td>
                                            @endif
                                            @endif
                                            <td class="text-right" colspan="{{(auth()->user()->hasRole('PM') && $limit_count == 0) ? 2 : 1}}">{{number_format(isset($this_prices['unit_price']) ? $this_prices['unit_price'] : 0, 2)}}</td>
                                            <td class="text-right">{{number_format(isset($this_prices['sub_total_price']) ? $this_prices['sub_total_price'] : 0,2)}}</td>
                                            @if($systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : ''))
                                            <td class="text-right">{{number_format(isset($this_prices['sub_total_price']) ? $this_prices['sub_total_price']*exchangeRate($quotation->exchangeRate, $systemCurrency->id) : 0,2)}}</td>
                                            @endif
                                            @endforeach

                                        </tr>
                                        @php $total_qty += $item->qty; @endphp
                                        @endforeach
                                        @endif

                                        <tr>
                                            <td colspan="4" class="text-right"><strong>Total</strong></td>
                                            <td class="text-right"><strong>{{$total_qty}}</strong></td>
                                            @foreach($quotations as $key => $quotation)
                                            <td colspan="2"><strong>Sub Total</strong></td>
                                            <td class="text-right"><strong>{{number_format($quotation->relQuotationItems->sum('sub_total_price'),2)}}</strong></td>
                                            @if($systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : ''))
                                            <td class="text-right"><strong>{{number_format($quotation->relQuotationItems->sum('sub_total_price')*exchangeRate($quotation->exchangeRate, $systemCurrency->id),2)}}</strong></td>
                                            @endif
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="5" class="text-right"></td>
                                            @foreach($quotations as $key=>$quotation)
                                            <td colspan="2"><strong>(-) Discount</strong></td>
                                            <td class="text-right"><strong>{{number_format($quotation->discount,2)}}</strong>
                                            </td>
                                            @if($systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : ''))
                                            <td class="text-right"><strong>{{number_format($quotation->discount*exchangeRate($quotation->exchangeRate, $systemCurrency->id),2)}}</strong>
                                            </td>
                                            @endif
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="5" class="text-right"></td>

                                            @foreach($quotations as $key=>$quotation)
                                            <td colspan="2"><strong>(+) Vat </strong></td>
                                            <td class="text-right"><strong>{{$quotation->vat}}</strong>
                                            </td>
                                            @if($systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : ''))
                                            <td class="text-right"><strong>{{$quotation->vat*exchangeRate($quotation->exchangeRate, $systemCurrency->id)}}</strong>
                                            </td>
                                            @endif
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td colspan="5" class="text-right"></td>

                                            @foreach($quotations as $key=>$quotation)
                                            <td colspan="2"><strong>Gross Total</strong></td>
                                            <td class="text-right"><strong><?= number_format($quotation->gross_price,2); ?> </strong>
                                            </td>
                                            @if($systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : ''))
                                            <td class="text-right"><strong><?= number_format($quotation->gross_price*exchangeRate($quotation->exchangeRate, $systemCurrency->id),2); ?> </strong>
                                            </td>
                                            @endif
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="5"></td>
                                            @foreach($quotations as $key=>$quotation)
                                            <td colspan="{{ $systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : '') ? 4 : 3 }}" class="text-left">
                                                Payment Term:
                                                @if($quotation->payment_terms)
                                                @php 
                                                $payment_terms = json_decode($quotation->payment_terms);
                                                @endphp
                                                @foreach($payment_terms as $payment_term)
                                                    {{ @$payment_term->notes }}
                                                @endforeach
                                                @else
                                                <strong>{{ $quotation->supplier_payment_terms_id ? makePaymentTermsString($quotation->supplier_payment_terms_id) : 'Not Mentioned' }}</strong>
                                                @endif
                                            </td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td colspan="5" class="text-right"></td>
                                            @foreach($quotations as $key => $quotation)
                                            <td colspan="{{ $systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : '') ? 4 : 3 }}">
                                                Delivery Date: <span><strong>{!! $quotation->delivery_date ? date('l d M Y', strtotime($quotation->delivery_date)) : 'Not Mentioned' !!}</strong></span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td colspan="5" class="text-right">Notes</td>
                                            @foreach($quotations as $key => $quotation)
                                            <td colspan="{{ $systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : '') ? 4 : 3 }}">
                                                <span><strong>@if(!empty($quotation->note)) {{ $quotation->creator->name }}: @endif</strong>{!! $quotation->note !!}</span>
                                                @if(!empty($quotation->remarks))<br><span><strong> {{ $quotation->project_manager->name }}: </strong>{!! $quotation->remarks !!}</span>@endif
                                            </td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td colspan="5" class="text-right">Remarks</td>
                                            @foreach($quotations as $key=>$quotation)
                                            <td colspan="{{ $systemCurrency->code != ($quotation->exchangeRate ? $quotation->exchangeRate->currency->code : '') ? 4 : 3 }}">
                                                @if(auth()->user()->hasRole('PM') && $limit_count == 0)
                                                <input type="hidden" name="quotation[{{$key}}][id]" value="{{$quotation->id}}">
                                                <textarea class="form-control" name="quotation[{{$key}}][remarks]" rows="1"></textarea>
                                                @else
                                                <textarea class="form-control" name="remarks[{{$quotation->id}}]" rows="1"></textarea>
                                                @endif
                                            </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <div class="modal-footer">
                        <input type="hidden" name="limit_count" value="{{$limit_count}}" />
                        <button type="submit" class="btn btn-success cs-button"><i class="la la-check"></i>
                            {{ (auth()->user()->hasRole('PM') && $limit_count == 0 )? "Approve & Send For Management Approval" : 'Approve'}}
                        </button>
                        <a type="button" class="btn btn-danger" id="rejectAllQuotation"><i class="fa fa-times"></i>&nbsp;Return Back</a>
                    </div>
                </div>
            </div>
        @endif

        {!! Form::close() !!}
    </div>
</div>
</div>
</div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
    function rejectAllQuotation(link){
        swal({
            title: "Are you sure ?",
            text: "Once you Reject, All these quotation will be rejected.",
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: true,
                confirm: {
                    text: "Reject All",
                    value: true,
                    visible: true,
                    closeModal: true
                },
            },
        }).then((value) => {
            if(value){
                window.open(link, "_parent");
            }
        });
    }

    $(document).ready(function() {
        $('#rejectAllQuotation').on('click', function () {
            let form = document.getElementById('cs_form');
            let formData = new FormData(form);
            swal({
                title: "{{__('Are you sure?')}}",
                text: 'Once you Return, All these quotation will be returned.',
                icon: "warning",
                dangerMode: true,
                buttons: {
                    cancel: true,
                    confirm: {
                        text: 'Return',
                        value: true,
                        visible: true,
                        closeModal: true
                    },
                },
            }).then((value) => {
                if(value){
                    $.ajax({
                        /* url: "{{route('pms.quotation.quotations.reject.all',$requestProposalId)}}?type={{ request()->get('type') }}", */
                        url: "{{route('pms.quotation.quotations.reject.all') }}",
                        type: 'POST',
                        data: formData,
                        dataType: "JSON",
                        contentType: false,
                        processData: false,
                        cache: false,
                        beforeSend: function(){
                            $('#rejectAllQuotation i').removeClass('fa-times');
                            $('#rejectAllQuotation i').addClass('fa-spinner fa-spin');
                        },
                        complete: function(){
                            $('#rejectAllQuotation i').removeClass('fa-spinner fa-spin');
                            $('#rejectAllQuotation i').addClass('fa-times');
                        },
                    })
                    .done(function(response) {
                        $.notify(response.message,response.status);
                        if(response.status == 'success'){
                            window.location.href = "{{ route('pms.quotation.approval.list') }}";
                        }
                    })
                    .fail(function(response){
                        $.notify('Something went wrong!','error');
                    });

                    return false;
                }
            });


        });

        $.each($('.quotation-radios'), function(index, val) {
            var radio = $(this);
            radio.click(function(event) {
                $.each($('.quotation-radios'), function(index, val) {
                    if($(this).val() == radio.attr('data-quotation-id')){
                        $(this).prop('checked', radio.is(':checked'));
                    }else{
                        $(this).prop('checked', false);
                    }
                });

                $('.item-radios').prop('checked', false);
                $('.item-radio-'+radio.attr('data-quotation-id')).prop('checked', radio.is(':checked'));
            });
        });

        $.each($('.item-radios'), function(index, val) {
            var radio = $(this);

            radio.click(function(event) {
                $.each($('.itemized-radio-'+radio.attr('data-item-id')), function(index, val) {
                    if($(this).attr('data-quotation-id') == radio.attr('data-quotation-id')){
                        $(this).prop('checked', radio.is(':checked'));
                    }else{
                        $(this).prop('checked', false);
                    }
                });

                $.each($('.quotation-radios'), function(index, val) {
                    var quotation_id = $(this).attr('data-quotation-id');
                    var total_radios = 0;
                    var checked_radios = 0;
                    $.each($('.item-radio-'+quotation_id), function(index, val) {
                        total_radios++;
                        if($(this).is(':checked')){
                            checked_radios++;
                        }
                    });
                    $('.quotation-radio-'+quotation_id).prop('checked', (checked_radios > 0 && (total_radios - checked_radios == 0)));
                });
            });
        });

        var form = $('.cs-from');
        var button = $('.cs-button');
        var button_content = button.html();
        form.submit(function(event) {
            event.preventDefault();
            button.html('<i class="las la-spinner"></i>&nbsp;Please wait...').prop('disabled', true);

            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                dataType: 'json',
                data: form.serializeArray(),
            })
            .done(function(response) {
                if(response.success){
                    window.open(response.url, "_parent");
                }else{
                   toastr.error(response.message);
                }
                button.html(button_content).prop('disabled', false);
            })
            .fail(function(response) {
                $.each(response.responseJSON.errors, function(index, val) {
                    toastr.error(val[0]);
                });
            });
        });
    });
</script>
@endsection
