
<style type="text/css">

    .report-header-items {
        width: 32%;
        padding: 0 0.5%;

    }
    .report-header{display: flex; flex-wrap: wrap;}
    .report-header-items span {
        display: inline-block;
        width: 60%;
    }
    .report-header-items b {width: 38%;display: inline-block;position: relative;}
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

    .font-bold{
        font-weight: 600;
        font-size: 12px;
    }
    .font-style-red{
        font-weight: 600;
        font-size: 12px;
        color: red;
    }

    .font-style-bold{
        font-weight: 600;
        font-size: 12px;

    }

    .font-style-regular{
        font-size: 12px;
    }

    .pl-custom{
        padding-left: 50px;

    }
    .pl-custom1{

        width: 18%;
    }
    .pl-custom2{
        padding-top: 7px !important;
        padding-bottom: 6px !important;
    }
    .terms_conditions h1,
    .terms_conditions h2,
    .terms_conditions h3,
    .terms_conditions h4,
    .terms_conditions h5,
    .terms_conditions h6
    {font-weight: bold !important;}

    .terms_conditions{
        font-size: 14px;
    }




</style>


<div class="row">
    <div class="col-12">
        <div class="panel">
            <div class="panel-body" id="PrintArea">
                <div class="row">
                    <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;position: relative;">
                        <div style="position: absolute;top:25px;left:15px;">
                            <img class="hide-mobile" src="{{ asset($pIMaster->first()->hr_unit_logo) }}" alt="{{ $pIMaster->first()->hr_unit_name }}" style="max-height:70px;" />
                        </div>
                        <table class="table table-borderless" >
                            <tr>
                                <td style="text-align:center;"><h3 style="margin:0;text-align:center;font-weight:600">{{ $pIMaster->first()->hr_unit_name??'' }}</h3></td></tr>
                            <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600">
                                {{ $pIMaster->first()->hr_unit_address??'' }} </h6></tr>
                            <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600"> Email:
                                support@mbmdhaka.com.com ; Tel : {{ $pIMaster->first()->hr_unit_telephone??'' }}
                            </h6></td></tr>
                        </table>

                    </div>
                </div>

                    <div class="row" >
                <div class="col-12">{!! $pIMasterInformation !!}</div>
                @if($pIMaster->first()->block_status==0)
                    <div class="col-12">{!! $reportDetails !!}</div>
                @else
                <div class="col-12">
                    <b>CHILD PI INFORMATION :</b>
                    <table class="table table-bordered table-sm" style="text-align: center">
                        <thead>
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col">PI NO</th>
                                <th scope="col">PI QTY</th>
                                <th scope="col">PI Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($block_child_pi->count()==0)
                            <tr>
                                <th colspan="4" scope="row">No Data Found</th>

                            </tr>
                            @else
                            @php
                                $sl_no = 0;
                            @endphp
                            @foreach ($block_child_pi as $block_pi)
                                <tr>
                                    <th scope="row">{{ ++$sl_no }}</th>
                                    <td>{{ $block_pi->pi_no }}</td>
                                    <td>{{ $block_pi->total_pi_qty }}</td>
                                    <td>{{ $block_pi->total_pi_value }}</td>
                                </tr>
                            @endforeach
                            @endif

                        </tbody>
                    </table>
                </div>
                @endif
                </div>

                @if ($pIMaster->first()->remarks != '')
                <div class="row">
                    <h6 class="p-3" style="font-size: 14px !important; font-weight:700 !important;">Remarks: {{$pIMaster->first()->remarks}}</h6>
                </div>
                @endif
                <div class="row">
                    <div class="col-12">{!! $supplierTerms !!}</div>
                </div>
            </div>
        </div>
    </div>
</div>




