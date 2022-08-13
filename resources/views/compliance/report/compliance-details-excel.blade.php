<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: center; "><h3 style="text-transform: capitalize;">Document Management Report</h3> </td>
                        </tr>
                    </table>
                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="2" style="font-weight: bold; text-align: right; "></td>
                            <td style="background:#fc9e5b; color:white;font-weight:bold;font-size:8px;text-align:center;padding:10px;">Expire Soon</td>
                            <td style="background:red; color:white;font-weight:bold;font-size:8px;text-align:center;padding:10px;">Expired</td>
                            <td></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <tbody>
                    @if (!empty($data))
                        @foreach ($data as $unit)
                            <tr>
                                <td colspan="5" style="border:1px solid #ccc;background: #00c6db;color:white;"><b>{{ $unit->unit_name }}</b></td>
                            </tr>
                            @foreach ($unit->sub_categories as $category)
                                <tr>
                                    <td colspan="5" style="border:1px solid #ccc;"><b>{{ $category->name }} - (Category)</b></td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ccc;text-align:center;"><b>SL</b></td>
                                    <td style="border:1px solid #ccc;text-align:left;"><b>Document Type</b></td>
                                    <td style="border:1px solid #ccc;text-align:center;"><b>Issue Date</b></td>
                                    <td style="border:1px solid #ccc;text-align:center;"><b>Expiry Date</b></td>
                                    <td style="border:1px solid #ccc;text-align:center;"><b>Responsible Department</b></td>
                                </tr>
                                @foreach ($category->items as $key => $item)
                                    <tr>
                                        <td style="border:1px solid #ccc;text-align:center;">{{ $key+1 }}</td>
                                        <td style="border:1px solid #ccc;">{{ $item->item_name }}</td>
                                        <td style="border:1px solid #ccc;text-align:center;">{{ $item->renewal_date ? $item->renewal_date : 'na' }}</td>
                                        <td style="border:1px solid #ccc;text-align:center;{{ $item->bg_color ? 'background:'.$item->bg_color.';color:white;' : '' }}">{{ $item->expiry_date ? $item->expiry_date : 'na' }}</td>
                                        <td style="border:1px solid #ccc;text-align:center;">{{ $item->department ?? '' }}</td>
                                    </tr>
                                    

                                        
                                                @if($item->total_dependencies > 0)
                                                    @foreach ($item->dependencies as $tkey => $dependency)
                                                        
                                                        @if($tkey == 2)
                                                            {{-- <tr>
                                                                <td rowspan="{{ count($dependency)+1 }}" style="border:1px solid #ccc;text-align:center;background: #fff;"></td> --}}
                                                                {{-- <td style="border:1px solid #ccc;text-align:center;"><b>SL</b></td> --}}
                                                                {{-- <td style="border:1px solid #ccc;text-align:left;"><b>Document Type</b></td>
                                                                <td style="border:1px solid #ccc;text-align:center;"><b>Renewal Date</b></td>
                                                                <td style="border:1px solid #ccc;text-align:center;"><b>Expiry Date</b></td> --}}
                                                            {{-- </tr> --}}
                                                            @foreach ($dependency as $dkey => $document)
                                                            <tr>
                                                                {{-- <td style="border:1px solid #ccc;text-align:center;background: #00c6db;"></td> --}}
                                                                {{-- <td style="border:1px solid #ccc;text-align:center;">{{ $dkey+1 }}</td> --}}
                                                                {{-- @if($dkey == 0)
                                                                <td rowspan="{{ count($dependency) }}" style="border:1px solid #ccc;text-align:center;background: #fff;"></td>
                                                                @endif --}}
                                                                <td style="border:1px solid #ccc;text-align:center;background: #fff;border-right:0px !important;"></td>
                                                                <td style="border:1px solid #ccc;text-align:left;border-left:0px !important;">{{ ($key+1).'.'.($dkey+1) }}{{ $document->name }}</td>
                                                                <td style="border:1px solid #ccc;text-align:center;">{{ $document->renewal_date }}</td>
                                                                <td style="border:1px solid #ccc;text-align:center;{{ $document->bg_color ? 'background:'.$document->bg_color.';color:white;' : ''}}">{{ $document->expiry_date }}</td>
                                                                <td style="border:1px solid #ccc;text-align:center;">{{  $document->department ?? '' }}</td>
                                                            </tr>
                                                            @if((int) $document->total_dependencies > 0)
                                                                @if(isset($document->dependencies))
                                                                    @foreach ($document->dependencies as $stkey => $sdependency)
                                                                        @if($stkey == 2)
                                                                    
                                                                        @foreach ($sdependency as $sdkey => $sdocument)
                                                                        <tr>
                                                                            <td style="border:1px solid #ccc;text-align:center;background: #fff;border-right:0px !important;"></td>
                                                                            <td style="border:1px solid #ccc;text-align:left;padding-left:50px;border-left:0px !important;"><span>{{ ($key+1).'.'.($dkey+1).'.'.($sdkey+1) }}</span> <span style="padding-left: 10px;">{{ $sdocument->name }}</span></td>
                                                                            <td style="border:1px solid #ccc;text-align:center;">{{ $sdocument->renewal_date ? $sdocument->renewal_date : 'na' }}</td>
                                                                            <td style="border:1px solid #ccc;text-align:center;{{ $sdocument->bg_color ? 'background:'.$sdocument->bg_color.';color:white;' : ''}}">{{ $sdocument->expiry_date ? $sdocument->expiry_date : 'na' }}</td>
                                                                            <td style="border:1px solid #ccc;text-align:center;">{{  $sdocument->department ?? '' }}</td>
                                                                        </tr>
                                                                        @endforeach
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            @endif
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                    @foreach ($item->dependencies as $tkey => $dependency)
                                                        @if($tkey == 1)
                                                            <tr>
                                                                {{-- <td rowspan="{{ count($dependency)+1 }}" style="border:1px solid #ccc;text-align:center;background: #fff;"></td> --}}
                                                                {{-- <td style="border:1px solid #ccc;text-align:center;"><b>SL</b></td> --}}
                                                                <td style="border:1px solid #ccc;text-align:center;background: #fff;"></td>
                                                                <td style="border:1px solid #ccc;text-align:left;"><b>Document Type</b></td>
                                                                <td style="border:1px solid #ccc;text-align:center;"><b>Paid Date</b></td>
                                                                <td style="border:1px solid #ccc;text-align:center;"><b>Paid Amount</b></td>
                                                                <td style="border:1px solid #ccc;text-align:center;"><b>Responsible Department</b></td>
                                                            </tr>
                                                            @foreach ($dependency as $dkey => $document)
                                                            <tr>
                                                                {{-- <td style="border:1px solid #ccc;text-align:center;background: #00c6db;"></td> --}}
                                                                {{-- <td style="border:1px solid #ccc;text-align:center;">{{ $dkey+1 }}</td> --}}
                                                                <td style="border:1px solid #ccc;text-align:left;">{{ $document->name }}</td>
                                                                <td style="border:1px solid #ccc;text-align:center;">{{ $document->paid_date }}</td>
                                                                <td style="border:1px solid #ccc;text-align:right;">{{ $document->paid_amount }}</td>
                                                                <td style="border:1px solid #ccc;text-align:center;">{{ $document->department ?? '' }}</td>
                                                            </tr>
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                    @endif
                                @endforeach
                            @endforeach
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
