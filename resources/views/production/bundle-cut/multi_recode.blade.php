<div style="width:100%;">
    @php
        $width = 100/(int)$view_mode;
    @endphp
    @foreach($data_records as $drecords)
    <div class="reports" id="multi-recode" style="width: {{ $width }}%; float:left;">
        @foreach($drecords as $data)
        <table id="customers" class="table table-bordered" style="font-size: 7px; border:1px solid #ccc; margin-bottom:20px;">
            <thead>
                <tr colspan="6" style="text-align: left; font-size: 13px;">{{ $data['stl_remark'] }} | {{ $data['po_remarks'] }} , </tr>
                <tr colspan="6" style="text-align: left; font-size: 13px;"> {{ $data['cut_no'] }}</tr>
                <tr>
                    <th colspan="5" style="text-align: left;">
                        <p style="margin: 5px;">Number of Layers: {{ $data['total_qty'] }}</p>
                    </th>
                    <th style="text-align: left;"><p style="margin: 5px;">{{ $data['sg'] }}</p></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="border: 1px solid #ccc;padding: 5px;">Bundle No.</th>
                    <th style="border: 1px solid #ccc;padding: 5px;">Size</th>
                    <th style="border: 1px solid #ccc;padding: 5px;">Start Ply</th>
                    <th style="border: 1px solid #ccc;padding: 5px;">End Ply</th>
                    <th style="border: 1px solid #ccc;padding: 5px;">No of Pieces</th>
                    <th style="border: 1px solid #ccc;padding: 5px;">Shade</th>
                </tr>
                @foreach($data['records'] as $record)
                    @foreach($record as $grp)
                        @foreach($grp as $row)
                            <tr>
                                <td style="border: 1px solid #ccc;">
                                    <p style="margin: 5px;">
                                        @php
                                            $poNo = ($row->ref_po_no != null && $row->ref_po_no != '')?$row->ref_po_no:$row->po_no;
                                        @endphp
                                        {{ $row->bundle_no }} &nbsp; &nbsp;  &nbsp; &nbsp; ({{ $poNo }})
                                    </p>
                                </td>
                                <td style="border: 1px solid #ccc;"><p style="margin: 5px;">{{ $row->size }} ({{ $row->size_group }})</p></td>
                                <td style="border: 1px solid #ccc;"><p style="margin: 5px;">{{ $row->start_ply }}</p></td>
                                <td style="border: 1px solid #ccc;"><p style="margin: 5px;">{{ $row->end_ply }}</p></td>
                                <td style="border: 1px solid #ccc;"><p style="margin: 5px;">{{ $row->qty }}</p></td>
                                <td style="border: 1px solid #ccc;"><p style="margin: 5px;">{{ $row->shade }} {{ $row->shade_remarks }}</p></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td style="border: 1px solid #ccc;" colspan="4"><b style="text-align:right">&nbsp;</b></td>
                            <td style="border: 1px solid #ccc;"><b class=""><p style="margin: 5px;">{{ collect($grp)->sum('qty')??0 }}</p></b></td>
                            <td style="border: 1px solid #ccc;"></td>
                        </tr>
                    @endforeach
                @endforeach
                <tr>
                    <td style="border: 1px solid #ccc;" colspan="4"></td>
                    <td colspan="2" style="font-weight: 700; font-size: 16px;border: 1px solid #ccc;"><p style="margin: 5px;">{{ $data['total_qty'] }}</p></td>
                </tr>
            </tbody>
        </table>
        @endforeach
    </div>
    @endforeach
</div>
    

