@extends('production.layout')
@section('title', 'Shade Shrinkage Report')
@push('css')
<style>
    .condition-table td {
        vertical-align: top !important;
    }
    #terms_conditions_three table {
        max-height: 0px !important;
    }
    tr.active {
        background: darkgray;
    }
</style>
@endpush

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Store</a>
                </li>
                <li class="active">Shade Shrinkage</li>
                <li class="top-nav-btn">
                    <a class="btn btn-sm btn-primary" href="#"><i class="las la-print"></i>Print</a>
                    <a class="btn btn-sm btn-primary" href="#"><i class="las la-save"></i>Save</a>
                </li>
            </ul>
        </div>
        <div class="panel">
            <div class="panel-body" id="sales_contract_report">
                <div class="w-100">
                    <table class="table table-borderless mb-3">
                        <tbody>
                            <tr>
                                <td class="text-center">
                                    <h4 class="font-weight-bolder">STATEMENT</h4>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td><b>BUYER:</b></td>
                                <td class="text-center"><b>STYLE:</b>
                                    <select name="" id="" class="form-control" style="width: 200px;" placehoolder="Select Style">
                                        <option>Select One</option>
                                        <option value="">Option 1</option>
                                        <option value="">Option 2</option>
                                        <option value="">Option 3</option>
                                        <option value="">Option 4</option>
                                    </select>
                                </td>
                                <td class="text-center"><b>MBM ORDER NO:</b>
                                    <select name="" id="" class="form-control" style="width: 200px;" placehoolder="Select Style">
                                        <option>Select One</option>
                                        <option value="">Option 1</option>
                                        <option value="">Option 2</option>
                                        <option value="">Option 3</option>
                                        <option value="">Option 4</option>
                                    </select>
                                </td>
                                <td class="text-right"><b>EXTRA %:</b></td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="2">Inseam</th>
                                <th colspan="3">30</th>
                                <th colspan="3">32</th>
                                <th>All</th>
                            </tr>
                            <tr>
                                <th colspan="2">Size</th>

                                <th>29</th>
                                <th>30</th>
                                <th>31</th>

                                <th>29</th>
                                <th>30</th>
                                <th>31</th>

                                <th>Total</th>
                                <th>Shade</th>
                                <th>Shrink</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="active">
                                <th>1</th>
                                <th class="text-center">2100051567</th>
                                <td>6</td>
                                <td class="text-right">
                                    7
                                </td>
                                <td class="text-right">
                                    8
                                </td>

                                <td class="text-right">9
                                </td>
                                <td class="text-center">10</td>

                                <td class="text-right">11</td>

                                <td class="text-right">12</td>
                                <td class="text-right"> 13</td>
                                <td class="text-right"> 14</td>
                            </tr>
                            <tr class="active">
                                <th>2</th>
                                <th class="text-center">2100051568</th>
                                <td>6</td>
                                <td class="text-right">
                                    7
                                </td>
                                <td class="text-right">
                                    8
                                </td>

                                <td class="text-right">9
                                </td>
                                <td class="text-center">10</td>

                                <td class="text-right">11</td>

                                <td class="text-right">12</td>
                                <td class="text-right"> 13</td>
                                <td class="text-right"> 14</td>
                            </tr>
                            <tr>
                                <th>3</th>
                                <th class="text-center">2100051569</th>
                                <td>6</td>
                                <td class="text-right">
                                    7
                                </td>
                                <td class="text-right">
                                    8
                                </td>

                                <td class="text-right">9
                                </td>
                                <td class="text-center">10</td>

                                <td class="text-right">11</td>

                                <td class="text-right">12</td>
                                <td class="text-right"> 13</td>
                                <td class="text-right"> 14</td>
                            </tr>
                        </tbody>
                    </table>

                    <br />
                    <table class="table table-borderless mb-3">
                        <tbody>
                            <tr>
                                <td class="text-center">
                                    <h4 class="font-weight-bolder">DETAILS</h4>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <br />
                    
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="2">Inseam</th>
                                <th colspan="3">30</th>
                                <th colspan="3">32</th>
                                <th>All</th>
                            </tr>
                            <tr>
                                <th>Size</th>
                                <th>Cut No</th>

                                <th>29</th>
                                <th>30</th>
                                <th>31</th>

                                <th>29</th>
                                <th>30</th>
                                <th>31</th>

                                <th>Total</th>
                                <th>Date</th>
                                <th>Line No.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>2100051567</th>
                                <td>6</td>
                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>
                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>

                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>
                                <td class="text-center">
                                    <input type="text" class="form-control" />
                                </td>

                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>

                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>
                                <td class="text-right"> 13</td>
                                <td class="text-right">
                                    <input type="date" class="form-control" />
                                </td>
                                <td class="text-right">
                                    <select name="" id="" class="form-control" style="width: 100px;" placehoolder="Select Style">
                                        <option>Select One</option>
                                        <option value="">Option 1</option>
                                        <option value="">Option 2</option>
                                        <option value="">Option 3</option>
                                        <option value="">Option 4</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th>2100051568</th>
                                <td>6</td>
                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>
                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>

                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>
                                <td class="text-center">
                                    <input type="text" class="form-control" />
                                </td>

                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>

                                <td class="text-right">
                                    <input type="text" class="form-control" />
                                </td>
                                <td class="text-right"> 13</td>
                                <td class="text-right">
                                    <input type="date" class="form-control" />
                                </td>
                                <td class="text-right">
                                    <select name="" id="" class="form-control" style="width: 100px;" placehoolder="Select Style">
                                        <option>Select One</option>
                                        <option value="">Option 1</option>
                                        <option value="">Option 2</option>
                                        <option value="">Option 3</option>
                                        <option value="">Option 4</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://unpkg.com/simple-print/lib/bundle/simple-print.min.js"></script>
<script>
    function printReport() {
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [
                base_url + "/assets/css/bootstrap-5-2-0.css"
            ],
        });

        print.render(document.getElementById("sales_contract_report"));
    }

    function send_email(id, type) {
        $.ajax({
            url: "{{ url('merch/sales_contract/send_report_via_mail')/" + id + '/' + type,
            type: 'get',
            success: function(data) {
                $.notify(data.message, data.type);
            }
        });
    }

    function excelDownload() {
        var result =
            "data:application/vnd.ms-excel," +
            encodeURIComponent($("#sales_contract_report").html());
        var link = document.createElement("a");
        document.body.appendChild(link);
        link.download = "download.xls";
        link.href = result;
        link.click();
    }
</script>
@endpush