@extends('merch.layout')
@section('title', 'Quick Costing view')
@push('css')
    <style type="text/css">
        @media print {}

    </style>
@endpush
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <a href="/"><i class="ace-icon fa fa-home home-icon"></i> Merchandising</a>
                    </li>
                    <li>
                        <a href="#">Quick Costing</a>
                    </li>
                    <li class="active">Quick Costing View</li>
                </ul><!-- /.breadcrumb -->

            </div><!-- /* breadcrumbs */ -->
            @php
                // dd($data);
            @endphp

            <div class="page-content" id="printMe">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div class="panel-heading">
                                                <h4 class="panel-title infoHeader">
                                                    Price Information
                                                </h4>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="padding-right:30px;padding-left:30px;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="widget-body" style="border-radius:0;">










                                                    <div class="iq-card-body">
                                                        <div class="row">
                                                            <div class="col">
                                                                <div class="cost_making">
                                                                    <table
                                                                        class="table table-bordered table-hover table-head">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="30%">Types</th>
                                                                                <th width="10%">Mkt. Cost</th>
                                                                                <th width="10%">Confirm Cost</th>
                                                                                <th width="5%">Deviation</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                @php
                                                                                    $fabric_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['fabric_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['fabric_cost'] : 0;

                                                                                    $fabric_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['fabric_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['fabric_cost'] : 0;
                                                                                    $fabric_deviation = $fabric_mkt_cost - $fabric_conf_cost;
                                                                                @endphp
                                                                                <td> Fabric Cost </td>
                                                                                <td>

                                                                                    {{ $fabric_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $fabric_conf_cost }}
                                                                                </td>
                                                                                <td class="fabric_cost">
                                                                                    {{ $fabric_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $trims_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['trims_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['trims_cost'] : 0;

                                                                                    $trims_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['trims_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['trims_cost'] : 0;
                                                                                    $trims_deviation = $trims_mkt_cost - $trims_conf_cost;
                                                                                @endphp
                                                                                <td> Trims Cost </td>
                                                                                <td>{{ $trims_mkt_cost }}
                                                                                </td>
                                                                                <td>{{ $trims_conf_cost }}</td>
                                                                                <td class="trims_cost">
                                                                                    {{ $trims_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $embel_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['embel_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['embel_cost'] : 0;

                                                                                    $embel_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['embel_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['embel_cost'] : 0;
                                                                                    $embel_deviation = $embel_mkt_cost - $embel_conf_cost;
                                                                                @endphp
                                                                                <td> Embel. Cost </td>
                                                                                <td>{{ $embel_mkt_cost }}
                                                                                </td>
                                                                                <td>{{ $embel_conf_cost }}</td>
                                                                                <td class="embel_cost">
                                                                                    {{ $embel_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $wash_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['wash_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['wash_cost'] : 0;

                                                                                    $wash_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['wash_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['wash_cost'] : 0;
                                                                                    $wash_deviation = $wash_mkt_cost - $wash_conf_cost;
                                                                                @endphp
                                                                                <td> Gmts. Wash Cost </td>
                                                                                <td>{{ $wash_mkt_cost }}</td>
                                                                                <td>{{ $wash_conf_cost }}</td>
                                                                                <td class="wash_cost">
                                                                                    {{ $wash_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $commercial_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['commercial_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['commercial_cost'] : 0;

                                                                                    $commercial_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['commercial_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['commercial_cost'] : 0;
                                                                                    $commercial_deviation = $commercial_mkt_cost - $commercial_conf_cost;
                                                                                @endphp
                                                                                <td> Commercial Cost </td>
                                                                                <td>{{ $commercial_mkt_cost }}</td>
                                                                                <td>{{ $commercial_conf_cost }}</td>
                                                                                <td class="commercial_cost">
                                                                                    {{ $commercial_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $testing_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['testing_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['testing_cost'] : 0;

                                                                                    $testing_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['testing_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['testing_cost'] : 0;
                                                                                    $testing_deviation = $testing_mkt_cost - $testing_conf_cost;
                                                                                @endphp
                                                                                <td> Lab Test Cost </td>
                                                                                <td>{{ $testing_mkt_cost }}</td>
                                                                                <td>{{ $testing_conf_cost }}</td>
                                                                                <td class="testing_cost">
                                                                                    {{ $testing_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $inspection_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['inspection_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['inspection_cost'] : 0;

                                                                                    $inspection_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['inspection_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['inspection_cost'] : 0;
                                                                                    $inspection_deviation = $inspection_mkt_cost - $inspection_conf_cost;
                                                                                @endphp
                                                                                <td> Inspection Cost </td>
                                                                                <td>{{ $inspection_mkt_cost }}</td>
                                                                                <td>{{ $inspection_conf_cost }}</td>
                                                                                <td class="inspection_cost">
                                                                                    {{ $inspection_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $cm_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['cm']) ? $data->costTemplateSummary->where('status', 0)->first()['cm'] : 0;

                                                                                    $cm_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['cm']) ? $data->costTemplateSummary->where('status', 1)->first()['cm'] : 0;
                                                                                    $cm_deviation = $cm_mkt_cost - $cm_conf_cost;
                                                                                @endphp
                                                                                <td> CM Cost </td>
                                                                                <td>{{ $cm_mkt_cost }}
                                                                                </td>
                                                                                <td>{{ $cm_conf_cost }}
                                                                                </td>
                                                                                <td class="cm">
                                                                                    {{ $cm_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $cm_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['cm']) ? $data->costTemplateSummary->where('status', 0)->first()['cm'] : 0;

                                                                                    $cm_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['cm']) ? $data->costTemplateSummary->where('status', 1)->first()['cm'] : 0;
                                                                                    $cm_deviation = $cm_mkt_cost - $cm_conf_cost;
                                                                                @endphp
                                                                                <td> Freight Cost </td>
                                                                                <td><input type="text"
                                                                                        placeholder=" Freight Cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td><input type="text"
                                                                                        placeholder="Freight cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td class="freight_cost">0</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td> Courier Cost </td>
                                                                                <td><input type="text"
                                                                                        placeholder=" Courier Cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td><input type="text"
                                                                                        placeholder="Courier cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td class="courier_cost">0</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td> Certificate Cost </td>
                                                                                <td><input type="text"
                                                                                        placeholder=" Certificate Cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td><input type="text"
                                                                                        placeholder="Certificate cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td class="certificate_cost">0</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td> Common HO Cost </td>
                                                                                <td><input type="text"
                                                                                        placeholder=" Common HO Cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td><input type="text"
                                                                                        placeholder="Common HO cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td class="common_ho_cost">0</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td> TC Cost </td>
                                                                                <td><input type="text"
                                                                                        placeholder=" TC Cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td><input type="text" placeholder="TC cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td class="tc_cost">0</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td> Buyer FOB Cost </td>
                                                                                <td><input type="text"
                                                                                        placeholder="Buyer FOB Cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td><input type="text"
                                                                                        placeholder="Buyer FOB cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td class="buyer_comission_percent">0</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td> Agent FOB Cost </td>
                                                                                <td><input type="text"
                                                                                        placeholder="Agent FOB Cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td><input type="text"
                                                                                        placeholder="Agent FOB cost"
                                                                                        autocomplete="off"
                                                                                        class="form-control"></td>
                                                                                <td class="agent_comission_percent">0</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="col">
                                                                <div class="particular_section">
                                                                    <table
                                                                        class="table table-bordered table-hover table-head">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="20%">Particulars</th>
                                                                                <th width="10%">Asking</th>
                                                                                <th width="10%">Confirmed</th>
                                                                                <th width="10%">Deviation</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>
                                                                                    <h4>Price Pcs</h4>
                                                                                </td>
                                                                                <td>
                                                                                    <h4>{{$data->total_fob}}</h4>
                                                                                </td>
                                                                                <td>
                                                                                    <h4>{{$data->total_confirm_fob}}</h4>
                                                                                </td>
                                                                                <td>
                                                                                    <h4>{{$data->total_fob-$data->total_confirm_fob}}</h4>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class="action_section">
                                                                    <div style="display: flex; justify-content: center;">
                                                                        <div class="info-box">
                                                                            <h4>Total FOB</h4> <span class="number">
                                                                                {{$data->total_fob}}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                                <div class="action_but_section">
                                                                    <div class="row">
                                                                        <div class="col-sm-6">
                                                                            <div
                                                                                class="form-group has-float-label ">
                                                                                {{$data->name}} <label
                                                                                    for="template-name">Template
                                                                                    Name</label>
                                                                            </div>
                                                                            <div
                                                                                class="form-group has-float-label ">
                                                                                {{$data->confirm_date}}<label
                                                                                    for="confirm-date">Confirm Date</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <div class="form-group has-float-label">
                                                                                {{$data->remarks}} <label
                                                                                    for="remarks">Remarks </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>








                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end row -->
                    </div>
                    <!--panel-body-->
                </div>
                <!--main-content-inner-->
            </div>
            <!--end main-content -->










        </div>
    </div>


    @push('js')
        <script type="text/javascript"></script>
    @endpush
@endsection
