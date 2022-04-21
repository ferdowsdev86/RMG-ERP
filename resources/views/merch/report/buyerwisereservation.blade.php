@extends('merch.layout')
@section('title', 'Capacity Utilisation Report')
@section('main-content')
@push('css')
<style type="text/css">
     .single-employee-search {
      margin-top: 82px !important;
    }
    .view:hover, .view:hover{
      color: #ccc !important;
      
    }
    .grid_view{

    }
    .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .view.active i{
      background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
      color: #fff;
      border-color: #089bab;
    }
    .iq-card .iq-card-header {
      margin-bottom: 10px;
      padding: 15px 15px;
      padding-bottom: 8px;
    }
    #right_modal_lg .table-responsive{
        display: initial !important;
    }
    #right_modal_lg .table-title{
        display: none;
    }
    .generate-drawer{
        color:#089bab !important;
        font-weight: bold;
    }
    .cursor-pointer{
        cursor: pointer;
    }
    .lib-roster-holiday {
        background-color: #09b0ff !important;
    }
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
    .table-yellow{
        background: yellow;
    }
    .empty-cell{
        background: #fff !important;
        border: none !important;
        border-collapse: none !important;
    }
    .text-left{
        text-align: left !important;
    }
    

   

    @media print {
                
                
                /*div1 */
                
                div,p,td,span,strong,th,b{line-height: 120%;padding: 0;margin: 0;font-size: 13px !important;color: black !important;}
                h1,h2,h3,h4,h5,h6{color: black !important;}
                p{padding: 0;margin: 0;}
                @import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);
                body {font-family: Poppins,sans-serif;}
                .table{width: 100%;}a{text-decoration: none !important;}
                .table-bordered {border-collapse: collapse;}
                .table-bordered th,.table-bordered td {border: 1px solid #777 !important;padding:5px;}
                .no-border td, .no-border th{border:0 !important;vertical-align: top;}
                .print-padding-fix{
                    padding-left: 10px;
                    width: 18%;
                    
                }
                .breadcrumbs,footer{
                    display: none;
                }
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
                    <a href="#"> Report </a>
                </li>
                <li class="active"> Capacity Utilization Report </li>
                <li class="top-nav-btn">
                                    <button type="submit" class="btn btn-primary btn-xs activityReportBtn"><i class="fa fa-save"></i> Generate</button>
                                    <div id="print_pdf" class="custom-control-inline">
                                         
                                        <button type="button" onClick="printDiv('PrintArea')" class="inline btn btn-warning btn-xs" title="Print">
                                            <i class="fa fa-print"></i> 
                                        </button> 
                                        
                                        <button type="button" onclick="window.location.href='{{request()->fullUrl()}}&pdf=true'" target="_blank" class="inline btn btn-danger btn-xs" title="PDF">
                                          <i class="fa fa-file-pdf-o"></i> 
                                      </button>
                                        <button type="button"  id="excel"  class="showprint inline btn btn-success btn-xs" title="Excel"><i class="fa fa-file-excel-o" style="font-size:14px"></i>
                                       </button>
                 </li>
                
                
            </ul><!-- /.breadcrumb -->
 
        </div>

        <div class="page-content"> 
            
            {{-- <div class="row">
                <div class="col-12">
                    <form role="form" method="get" action="{{ url('merch/report/buyerwisereservation') }}" id="searchform" >
                    <div class="panel">
                        
                        <div class="panel-body" style=" padding-top: 4px; padding-bottom: 4px;">
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group has-float-label select-search-group has-required">
                                    <select  name="unit" id="product_category" class="form-control"  >  
                                    <option  disabled="" selected=""  value=""> Select Unit </option>
                                    <option value="MBM" @if(Request::get('unit') == 'MBM')selected @endif>MBM</option>
                                    <option value="CEIL" @if(Request::get('unit') == 'CEIL')selected @endif>CEIL</option>
                                    <option value="AQL" @if(Request::get('unit') == 'AQL')selected @endif>AQL</option>
                                    </select>
                                    <label for="unit" > Unit </label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="year" class="report_date form-control" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" />
                                        
                                        <label  for="year"> Reservation Year </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-save"></i> Generate</button>
                                    <div id="print_pdf" class="custom-control-inline">
                                         
                                        <button type="button" onClick="printDiv('PrintArea')" class="inline btn btn-warning btn-sm" title="Print">
                                            <i class="fa fa-print"></i> 
                                        </button> 
                                        
                                        <button type="button" onclick="window.location.href='{{request()->fullUrl()}}&pdf=true'" target="_blank" class="inline btn btn-danger btn-sm" title="PDF">
                                          <i class="fa fa-file-pdf-o"></i> 
                                      </button>
                                        <button type="button"  id="excel"  class="showprint inline btn btn-success btn-sm" title="Excel"><i class="fa fa-file-excel-o" style="font-size:14px"></i>
                                       </button>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>  --}} 
        </div> 

      
        <div class="row">
            <div class="col-12">
                <div class="panel">
                    <div class="panel-body" id="PrintArea">
            <div class="row">
        <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
            <h2 style="margin:4px 10px;text-align:center;font-weight:600">Capacity Utilization Report</h2>
            <h6 style="margin:4px 10px;text-align:center;font-weight:600"> ( Next 4 months )</h6>
            <hr>

            {{-- <h6 style="margin:4px 10px;text-align:center;font-weight:600">Plot #1358,Road #50 (old),9(New)Avenue # 11,Mirpur DOHS,Dhaka. </h6>  --}}                   
                               
        </div>
            </div>

                        <div class="row">
                            <div class="col-sm-1"></div>
                            <div class="col-sm-10">
                                <table class="table table-bordered" style="border: 1px solid #fff !important;">
                                    @foreach($mornthbyr as $u => $unitData)
                                    <tr class="text-center">
                                        
                                        <th class="table-success text-left" width="15%">{{ $u }}</th>
                                        <th class="empty-cell " width="1%"></th>
                                        @foreach($months as $m)
                                        <th class="table-success">{{$m}}</th>
                                        @endforeach
                                        
                                        <th class="empty-cell" width="1%"></th>
                                        <th class="table-success" width="15%">Total / 4 Months</th>
                                    </tr>
                                    @php
                                        $combainTotal = 0;
                                        $totalCapacity = 0;
                                        $utlpercentage = 0;
                                    @endphp
                                    @foreach($unitData as $b => $d)
                                    <tr class="text-center">
                                        
                                        <td class="text-left">{{$b}}</td>
                                        <td class="empty-cell"></td>
                                        @foreach($d as $bm)
                                        <td>{{$bm->o_qty}}</td>
                                        @endforeach
                                        
                                        <td class="empty-cell"></td>
                                        <td>
                                            @php
                                                $bTotal = $byrTotal[$u][$b]->bTotal??0;
                                                $combainTotal += $bTotal;
                                            @endphp
                                            {{ $bTotal }}
                                        </td>   
                                         
                                    </tr>
                                    @endforeach
                                    
                                    {{-- <tr>
                                        <td class="empty-cell"><br></td>
                                        
                                    </tr> --}}

                                    <tr class="table-warning text-center">
                                        <td class="text-left">TOTAL PLACED</td>
                                        <td class="empty-cell"></td>
                                        @foreach($months as $m)
                                        <td>
                                            {{ $byrmnthtot[$u][$m]->o_qty??0 }}
                                        </td>
                                        @endforeach
                                        <td class="empty-cell"></td>
                                        <td>{{ $combainTotal }}</td>
                                    </tr>
                                    <tr class="text-center table-info">
                                        <td class="text-left">TOTAL CAPACITY</td>
                                        <td class="empty-cell"></td>
                                          @php
                                          if(isset($capacityReserv1[$u]))
                                          {
                                            $capacityQty = $capacityReserv1[$u]->capacityQty;
                                            $capacityQty1 = $capacityReserv1[$u]->capacityQty1;
                                            $capacityQty2 = $capacityReserv1[$u]->capacityQty2;
                                            $capacityQty3 = $capacityReserv1[$u]->capacityQty3;
                                            
                                          }else{
                                            $capacityQty  = 0;
                                            $capacityQty1 = 0;
                                            $capacityQty2 = 0;
                                            $capacityQty3 = 0;
                                          }
                                          $totalCapacity += $capacityQty+$capacityQty1+$capacityQty2+$capacityQty3;
                                          @endphp

                                        <td>{{$capacityQty}}</td>
                                        <td>{{$capacityQty1}}</td>
                                        <td>{{$capacityQty2}}</td>
                                        <td>{{$capacityQty3}}</td>
                                        <td class="empty-cell"></td>
                                        <td>{{ $totalCapacity }}</td>
                                    </tr>   
                                    <tr class="text-center table-yellow">
                                        <td class="text-left">CAPACITY UTILISED</td>
                                        <td class="empty-cell"></td>
                                        @foreach($months as $m)
                                        <td>
                                        {{ $capUtilize[$u][$m]['capUtz'].'%'}}
                                        </td>
                                        @endforeach
                                        <td class="empty-cell"></td>
                                        <td>
                                            @php
                                            $utlpercentage=$totalCapacity > 0 ? round(($combainTotal/$totalCapacity)*100, 2) : 0;
                                            @endphp
                                            {{$utlpercentage.'%'}}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4" class="empty-cell"><br></td>
                                        
                                        
                                    </tr>
                                    @endforeach

                                    
                                   
                                    

                                </table>
                            </div>
                            <div class="col-sm-1"></div>
                        </div>          
            </div>
        </div>
    </div> 
</div>       

@push('js')
    <script>
        $('#excel').click(function(){
          var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
          location.href=url;
          return false;
 
        });
    </script>
@endpush
@endsection