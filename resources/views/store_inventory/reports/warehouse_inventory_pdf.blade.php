<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                    
          <table style="width:100%;border:1px solid #000; border-collapse: collapse; margin-bottom:0;font-size:14px; text-align:left" >

                        <tr>
                            <td colspan="10" style="margin:4px 10px; font-weight: bold; text-align: center; border-collapse: collapse;"><h3 style="text-transform: capitalize;">Warehouse Inventory List</h3> </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%; border:1px solid #000; border-collapse: collapse; margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                        <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">SL </th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse;text-align:center;">Challan No</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Invoice No</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Style No</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Supplier Name</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Item</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Qty</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Act. Qty</th>
                            <th style="border:1px solid #000 !important;border-collapse: collapse; text-align:center;">UOM</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Warehouse Name</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Bin Name</th>
                        </tr>
                    </thead>
                    <tbody>

                    @if(!$warehouseInventory->isEmpty())
                            @foreach($warehouseInventory as $key => $item)
                                <tr>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $key+1 }} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->challan_no??'' }} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->inv_no}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->stl_no }} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->sup_name}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->item}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->qty}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->act_qty}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->measurement_short_name}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->warehouse_name}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->bin_name}} </td>
                                </tr>
                            @endforeach
                       @endif
                    
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
