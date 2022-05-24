@extends('merch.layout')
@section('title', 'Order Details')
@section('main-content')
    @push('css')
        <style type="text/css">
            .single-employee-search {
                margin-top: 82px !important;
            }

            .view:hover,
            .view:hover {
                color: #ccc !important;

            }

            .grid_view {}

            .view i {
                font-size: 25px;
                border: 1px solid #000;
                border-radius: 3px;
                padding: 0px 3px;
            }

            .view.active i {
                background: linear-gradient(to right, #0db5c8 0, #089bab 100%);
                color: #fff;
                border-color: #089bab;
            }

            .iq-card .iq-card-header {
                margin-bottom: 10px;
                padding: 15px 15px;
                padding-bottom: 8px;
            }

            #right_modal_lg .table-responsive {
                display: initial !important;
            }

            #right_modal_lg .table-title {
                display: none;
            }

            .generate-drawer {
                color: #089bab !important;
                font-weight: bold;
            }

            .cursor-pointer {
                cursor: pointer;
            }

            .lib-roster-holiday {
                background-color: #09b0ff !important;
            }

            .report-header-items {
                width: 32%;
                padding: 0 0.5%;

            }

            .report-header {
                display: flex;
                flex-wrap: wrap;
            }

            .report-header-items span {
                display: inline-block;
                width: 60%;
            }

            .report-header-items b {
                width: 38%;
                display: inline-block;
                position: relative;
            }

            .report-header {
                display: flex;
                flex-wrap: wrap;
                border: 1px solid #a5a5a5;
                padding: 5px;
                margin-top: 20px;
                margin-bottom: 20px;
            }

            .report-header-items b::after {
                content: ':';
                position: absolute;
                top: 0;
                right: 0;
            }

            /* .ferdows-merch{
                    width: 130px;
                    float: left;
                    margin-right: 25px;
            } */

            .border-0 {
                border: 0px;
            }

        </style>
    @endpush

    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Merchandising </a>
                    </li>
                    <li>
                        <a href="#"> Reports </a>
                    </li>
                    <li class="active"> Order Details </li>
                </ul><!-- /.breadcrumb -->

            </div>

            <div class="page-content">
                <div class="row">
                    <div class="col-12">
                        <form role="form" method="get" action="{{ url('merch/report/order_details') }}" id="searchform">
                            <div class="panel">

                                <div class="panel-body pb-0">
                                    <div class="row">
                                        <div class="col-3">
                                            <div
                                                class="form-group has-float-label select-search-group has-required select-search-group ferdows-merch">
                                                <select name="unit" id="unit" class="form-control">
                                                    <option selected="" value=""> Select Unit </option>
                                                    <option value="MBM" @if (Request::get('unit') == 'MBM') selected @endif>
                                                        MBM</option>
                                                    <option value="CEIL" @if (Request::get('unit') == 'CEIL') selected @endif>
                                                        CEIL</option>
                                                    <option value="AQL" @if (Request::get('unit') == 'AQL') selected @endif>
                                                        AQL</option>
                                                </select>
                                                <label for="unit"> Unit </label>
                                            </div>


                                            <div class="form-group has-float-label select-search-group has-required">

                                                {{ Form::select('style_id', $style, $input['style_id'] ?? null, ['id' => 'style', 'placeholder' => 'Select Style', 'class' => 'form-control']) }}
                                                <label for="style"> Style </label>
                                            </div>


                                        </div>
                                        <div class="col-3">

                                            <div class="form-group has-float-label select-search-group has-required">

                                                {{ Form::select('buyer_id', $buyer, $input['buyer_id'] ?? null, ['id' => 'buyer', 'placeholder' => 'Select Buyer', 'class' => 'form-control', 'selected']) }}
                                                <label for="buyer"> Buyer </label>
                                            </div>
                                            <div class="form-group has-float-label select-search-group has-required">

                                                {{ Form::select('br_id', $brand, $input['br_id'] ?? null, ['id' => 'brand', 'placeholder' => 'Select Brand', 'class' => 'form-control', 'selected']) }}
                                                <label for="brand"> Brand </label>
                                            </div>









                                        </div>
                                        <div class="col-3">

                                            <div
                                                class="form-group has-float-label select-search-group has-required ferdows-merch">

                                                <select name="year" id="year" class="form-control">
                                                    <option selected="" value=""> Select Year </option>
                                                    <option value="2021" @if (Request::get('year') == '2021') selected @endif>
                                                        2021</option>
                                                    <option value="2022" @if (Request::get('year') == '2022') selected @endif>
                                                        2022</option>
                                                    <option value="2023" @if (Request::get('year') == '2023') selected @endif>
                                                        2023</option>
                                                </select>
                                                <label for="year"> Order Year </label>
                                            </div>
                                            <div
                                                class="form-group has-float-label select-search-group has-required ferdows-merch">
                                                <select name="month" id="month" class="form-control">
                                                    <option selected="" value=""> All </option>
                                                    <option value="1" @if (Request::get('month') == '1') selected @endif>Jan
                                                    </option>
                                                    <option value="2" @if (Request::get('month') == '2') selected @endif>Feb
                                                    </option>
                                                    <option value="3" @if (Request::get('month') == '3') selected @endif>Mar
                                                    </option>
                                                    <option value="4" @if (Request::get('month') == '4') selected @endif>Apr
                                                    </option>
                                                    <option value="5" @if (Request::get('month') == '5') selected @endif>
                                                        May</option>
                                                    <option value="6" @if (Request::get('month') == '6') selected @endif>
                                                        Jun</option>
                                                    <option value="7" @if (Request::get('month') == '7') selected @endif>
                                                        Jul</option>
                                                    <option value="8" @if (Request::get('month') == '8') selected @endif>
                                                        Aug</option>
                                                    <option value="9" @if (Request::get('month') == '9') selected @endif>
                                                        Sep</option>
                                                    <option value="10" @if (Request::get('month') == '10') selected @endif>
                                                        Oct</option>
                                                    <option value="11" @if (Request::get('month') == '11') selected @endif>
                                                        Nov</option>
                                                    <option value="12" @if (Request::get('month') == '12') selected @endif>
                                                        Dec</option>
                                                </select>
                                                <label for="month"> Month </label>
                                            </div>


                                        </div>
                                        <div class="col-3">



                                            <div class="form-group has-float-label">
                                                <input type="date" class="report_date form-control" id="ex-factory"
                                                    name="exFactory" placeholder="Y-m-d" autocomplete="off"
                                                    value="{{ Request::get('exFactory') }}" />
                                                <label for="ex-factory"> Ex Factory </label>
                                            </div>

                                            <div class="form-group">
                                                <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i
                                                        class="fa fa-save"></i> Generate</button>



                                                <button type="button" onClick="printDiv('PrintArea')"
                                                    class="inline btn btn-warning btn-sm" title="Print">
                                                    <i class="fa fa-print"></i>
                                                </button>

                                                {{-- <button type="button" onclick="window.location.href='{{request()->fullUrl()}}&pdf=true'" target="_blank" class="inline btn btn-danger btn-sm" title="PDF">
                                              <i class="fa fa-file-pdf-o"></i>
                                          </button> --}}
                                                <button type="button" id="excel"
                                                    class="showprint inline btn btn-success btn-sm" title="Excel"><i
                                                        class="fa fa-file-excel-o" style="font-size:14px"></i>
                                                </button>


                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-12">
                    <div class="panel">
                        <div class="panel-body" id="PrintArea">
                            <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
                                <h3 style="margin:4px 10px;text-align:center;font-weight:600">
                                    {{ $unit->hr_unit_name ?? '' }}</h3>
                                <h5 style="margin:4px 10px;text-align:center;font-weight:600">Order Details</h5>
                            </div>

                            <table class="table table-bordered table-responsive" border="1">

                                <tr>
                                    <th colspan="7" class="border-0"></th>
                                    <th colspan="3" class="border-0">
                                        <h5><span style="font-weight:600"> Total Order :</span>{{ $totalOrder ?? '' }}</h5>
                                    </th>
                                    <th colspan="6" class="border-0"></th>
                                </tr>
                                <tr>
                                    <th>Order No </th>
                                    <th>File No </th>
                                    <th>Month</th>
                                    <th>Year</th>
                                    <th>Buyer</th>
                                    <th>Brand</th>
                                    <th>Style</th>
                                    <th>Season</th>
                                    <th>Order Quantity</th>
                                    <th>Pcd Date</th>
                                    <th>Ex-Factory Date</th>
                                    <th>Smv</th>
                                    <th>CM</th>
                                    <th>Wash CM</th>
                                    <th>Total FOB</th>
                                    <th>Sah</th>
                                </tr>
                                <tbody>

                                    @foreach ($monthlyOrder as $data)
                                        <tr>
                                            <td> {{ $data->order_code }}</td>
                                            <td> {{ $data->file_no }}</td>
                                            <td> {{ $data->order_mon }}</td>
                                            <td> {{ $data->order_year }}</td>
                                            <td> {{ $data->b_name }}</td>
                                            <td> {{ $data->br_name ? $data->br_name : ' ' }}</td>
                                            <td> {{ $data->stl_no }}</td>
                                            <td> {{ $data->se_name }}</td>
                                            <td> {{ $data->order_qty }}</td>
                                            <td> {{ $data->pcd }}</td>
                                            <td> {{ $data->order_delivery_date }}</td>
                                            <td> {{ $data->stl_smv }}</td>
                                            <td> {{ $data->styleCM }}</td>
                                            <td> {{ $data->stylewashcm }}</td>
                                            <td> {{ $data->styleFob }}</td>
                                            <td> {{ $data->sah }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>



        </div>
    </div>

    @push('js')
        <script>
            $('#excel').click(function() {
                var url = 'data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
                location.href = url;
                return false;

            });
        </script>
    @endpush
@endsection
