<div class="panel">
	{{-- @include('merch.common.order_info_modal') --}}
	@php
$getSeason = season_by_id();
$getUnit = unit_by_id();
$getBuyer = buyer_by_id();
@endphp
<div class="wrapper center-block">
    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading active" role="tab" id="headingOne">
                <h4 class="panel-title">
                    @if (!isset($pagesize))
                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                            aria-expanded="true" aria-controls="collapseOne" style="display: block; font-size: 13px;">
                        @else
                            <a style="font-weight: bold;">
                    @endif
                    {{ $order->order_code }} - Order Information
                    </a>
                </h4>
            </div>
            <div id="collapseOne" class="@if (!isset($pagesize)) panel-collapse collapse in @endif"
                role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table custom-font-table detailTable" width="50%" cellpadding="0"
                                cellspacing="0" border="0">
                                <tr>
                                    <td width="80" class="border-0">Internal Order No :</td>
                                    <th id="order_code" class="border-0">
                                        {{ !empty($order->order_code) ? $order->order_code : null }}</th>
                                    <td width="120" class="border-0">Order Quantity :</td>
                                    <th class="border-0">
                                        {{ !empty($order->order_qty) ? $order->order_qty : null }}</th>
                                    <td width="80" class="border-0">Buyer :</td>
                                    <th class="border-0">{!! $getBuyer[$order->mr_buyer_b_id]->b_name ?? '' !!}</th>
                                    <td width="120" class="border-0">Reference No :</td>
                                    <th class="border-0">
                                        {{ !empty($order->order_ref_no) ? $order->order_ref_no : null }}</th>
                                    <td width="120" class="border-0">SMV :</td>
                                    <th class="border-0">{!! $order->style->stl_smv ?? '' !!}</th>
                                </tr>
                                <tr>
                                    <td width="80">Unit :</td>
                                    <th>{{ $getUnit[$order->unit_id]['hr_unit_name'] ?? '' }}</th>
                                    <td width="120">Delivery Date:</td>
                                    <th>{{ custom_date_format($order->order_delivery_date) }}</th>
                                    <td width="80">Season :</td>
                                    <th>{!! $getSeason[$order->style->mr_season_se_id]->se_name !!} - {{ $order->style->stl_year ?? '' }}</th>
                                    <td width="120">Style No :</td>
                                    <th>{!! $order->style->stl_no ?? '' !!}</th>
                                </tr>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="wrapper center-block">
    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading active" role="tab" id="headingOne">
                <h4 class="panel-title">
                    BOM & Costing Information
                </h4>
            </div>
            <div id="collapseOne" class="@if (!isset($pagesize)) panel-collapse collapse in @endif"
                role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <table id="bomCostingTable" class="custom-font-table table table-bordered table-responsive"
                                width="100%" style="max-height: calc(100vh - 200px);">
                                <thead>
                                    <tr>
                                        <th width="10%">Main Category</th>
                                        <th width="10%">Item</th>

                                        <th width="10%">Item Description</th>
                                        <th width="10%">Supplier</th>
                                        <!-- <th width="10%">Article No</th> -->
                                        <th width="10%">Color/ Shade</th>
                                        <th width="10%">Size / Width</th>
                                        <!-- <th width="10%">Thread Brand</th> -->

                                        <th width="10%">Composition</th>
                                        <th width="10%">Construction</th>

                                        <th width="10%">Con.</th>
                                        <th width="10%">Extra (%)</th>
                                        <th width="10%">UOM</th>
                                        <th width="10%">Terms</th>
                                        <!-- <th width="10%">FOB</th>
                                        <th width="10%">L/C</th>
                                        <th width="10%">Freight</th> -->
                                        <th width="10%">Unit Price</th>
                                        <th width="10%">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @if (!empty($other_cost))

                                        @if ($other_cost->agent_fob != 0)
                                            @if (count($poCatMcatFabs) > 0)
                                                <tr>
                                                    @php
                                                    $netFab = 0; @endphp
                                                    @foreach ($poCatMcatFabs as $poCatMcat)
                                                        @php
                                                            $thisUnit = $poCatMcat['precost_unit_price'];
                                                            $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                                                            $netFab = $netFab + $thisTotal;
                                                        @endphp
                                                        <td> {{ $poCatMcat['mcat_name'] }}
                                                        </td>
                                                        <td>{{ $poCatMcat['item_name'] }}
                                                        </td>

                                                        <td>{{ $poCatMcat['item_description'] }}
                                                        </td>
                                                        <td width="80">
                                                            {{ $poCatMcat['sup_name'] }}
                                                        </td>
                                                        <!-- <td width="80">
                                                            {{ $poCatMcat['art_name'] }}
                                                        </td> -->
                                                        <td width="80">
                                                            {{ $poCatMcat['clr_name'] }}
                                                        </td>
                                                        <td>{{ $poCatMcat['size'] }}</td>
                                                        <!-- <td>{{ $poCatMcat['thread_brand'] }}
                                                        </td> -->

                                                        <td>{{ $poCatMcat['composition'] }}
                                                        </td>
                                                        <td>{{ $poCatMcat['construction'] }}
                                                        </td>

                                                        <td>{{ $poCatMcat['consumption'] }}
                                                        </td>
                                                        <td>{{ $poCatMcat['extra_percent'] }}
                                                        </td>
                                                        <td width="80">
                                                            {{ $poCatMcat['uom'] }}</td>
                                                        <td>{{ $poCatMcat['bom_term'] }}
                                                        </td>
                                                        <!-- <td>{{ $poCatMcat['precost_fob'] }}
                                                        </td>
                                                        <td>{{ $poCatMcat['precost_lc'] }}
                                                        </td>
                                                        <td>{{ $poCatMcat['precost_freight'] }}
                                                        </td> -->
                                                        <td>{{ $thisUnit }}</td>
                                                        <th>{{ $thisTotal }}</th>
                                                </tr>
                                            @endforeach
                                            <tr>
                                            </tr>
                                            <tr>
                                                <th colspan="13" class="text-center"> Total
                                                    Fabric Price
                                                </th>
                                                <th>{{ $netFab }}</th>
                                            </tr>
                                        @endif
                                        @if (count($poCatMcatSwings) > 0)
                                            <tr>
                                                @php
                                                $netSwings = 0; @endphp
                                                @foreach ($poCatMcatSwings as $poCatMcat)
                                                    @php
                                                        $thisUnit = $poCatMcat['precost_unit_price'];
                                                        $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                                                        $netSwings = $netSwings + $thisTotal;
                                                    @endphp
                                                    <td>{{ $poCatMcat['mcat_name'] }}</td>
                                                    <td>
                                                        {{ $poCatMcat['item_name'] }}</td>

                                                    <td>
                                                        {{ $poCatMcat['item_description'] }}
                                                    </td>
                                                    <td width="80">
                                                        {{ $poCatMcat['sup_name'] }}</td>
                                                    <!-- <td width="80">
                                                        {{ $poCatMcat['art_name'] }}</td> -->
                                                    <td width="80">
                                                        {{ $poCatMcat['clr_name'] }}</td>
                                                    <td>
                                                        {{ $poCatMcat['size'] }}</td>
                                                    <!-- <td>
                                                        {{ $poCatMcat['thread_brand'] }}
                                                    </td> -->

                                                    <td>
                                                        {{ $poCatMcat['composition'] }}
                                                    </td>
                                                    <td>
                                                        {{ $poCatMcat['construction'] }}
                                                    </td>

                                                    <td>
                                                        {{ $poCatMcat['consumption'] }}
                                                    </td>
                                                    <td>
                                                        {{ $poCatMcat['extra_percent'] }}
                                                    </td>
                                                    <td width="80">
                                                        {{ $poCatMcat['uom'] }}</td>
                                                    <td>
                                                        {{ $poCatMcat['bom_term'] }}</td>
                                                    <!-- <td>
                                                        {{ $poCatMcat['precost_fob'] }}
                                                    </td>
                                                    <td>
                                                        {{ $poCatMcat['precost_lc'] }}</td>
                                                    <td>
                                                        {{ $poCatMcat['precost_freight'] }}
                                                    </td> -->
                                                    <td>
                                                        {{ $thisUnit }} </td>
                                                    <th>{{ $thisTotal }}</th>
                                            </tr>
                                        @endforeach
                                        <tr>
                                        </tr>
                                        <tr>
                                            <th colspan="13" class="text-center"> Total
                                                Sewing Accessories Price
                                            </th>
                                            <th>{{ $netSwings }}</th>
                                        </tr>
                                    @endif
                                    @if (count($poCatMcatFinishing) > 0)
                                        <tr>
                                            @php
                                            $netFinishing = 0; @endphp
                                            @foreach ($poCatMcatFinishing as $poCatMcat)
                                                @php
                                                    $thisUnit = $poCatMcat['precost_unit_price'];
                                                    $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                                                    $netFinishing = $netFinishing + $thisTotal;
                                                @endphp
                                                <td>{{ $poCatMcat['mcat_name'] }}</td>
                                                <td>{{ $poCatMcat['item_name'] }}</td>

                                                <td>{{ $poCatMcat['item_description'] }}
                                                </td>
                                                <td width="80">{{ $poCatMcat['sup_name'] }}
                                                </td>
                                                <!-- <td width="80">{{ $poCatMcat['art_name'] }}
                                                </td> -->
                                                <td width="80">{{ $poCatMcat['clr_name'] }}
                                                </td>
                                                <td>{{ $poCatMcat['size'] }}</td>
                                                <!-- <td>{{ $poCatMcat['thread_brand'] }}</td> -->

                                                <td>{{ $poCatMcat['composition'] }}</td>
                                                <td>{{ $poCatMcat['construction'] }}</td>

                                                <td>{{ $poCatMcat['consumption'] }}</td>
                                                <td>{{ $poCatMcat['extra_percent'] }}</td>
                                                <td width="80">{{ $poCatMcat['uom'] }}</td>
                                                <td>{{ $poCatMcat['bom_term'] }}</td>
                                                <!-- <td>{{ $poCatMcat['precost_fob'] }}</td>
                                                <td>{{ $poCatMcat['precost_lc'] }}</td>
                                                <td>{{ $poCatMcat['precost_freight'] }}
                                                </td> -->
                                                <td>{{ $thisUnit }} </td>
                                                <th>{{ $thisTotal }}</th>
                                        </tr>
                                    @endforeach
                                    <tr>
                                    </tr>
                                    <tr>
                                        <th colspan="13" class="text-center"> Total
                                            Finishing Price
                                        </th>
                                        <th>{{ $netFinishing }}</th>
                                    </tr>
                                    @endif
                                    @if (count($special_operations) > 0)
                                        @foreach ($special_operations as $special_operation)
                                            <tr>
                                                <td colspan='8' class='text-center'>
                                                    {{ $special_operation->opr_name }}</td>
                                                <td>1</td>
                                                <td>0</td>
                                                <td>
                                                    {{ $special_operation->uom }}
                                                </td>
                                                <td></td>
                                                <td>
                                                    {{ $special_operation->unit_price }}
                                                </td>
                                                <td>
                                                    {{ $special_operation->unit_price }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    <tr>
                                        <td colspan="8" class="text-center">Testing Cost
                                        </td>
                                        <td class="consumption">1</td>
                                        <td>0</td>
                                        <td>Piece</td>
                                        <td></td>
                                        <td>
                                            {{ isset($other_cost->testing_cost) ? $other_cost->testing_cost : '' }}
                                        </td>
                                        <td>
                                            {{ isset($other_cost->testing_cost) ? $other_cost->testing_cost : '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="text-center">CM
                                        </td>
                                        <td class="consumption">1</td>
                                        <td>0</td>
                                        <td>Piece</td>
                                        <td></td>
                                        <td>
                                            {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                        </td>
                                        <td>
                                            {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="text-right">
                                            Commercial Cost
                                        </td>
                                        <td>
                                        </td>
                                        <td colspan="3" class="text-left"></td>
                                        <td>
                                            {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                        </td>
                                        <td>
                                            {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="13" class="text-center">Net FOB
                                        </th>
                                        <th>
                                            {{ isset($other_cost->net_fob) ? $other_cost->net_fob : '' }}
                                        </th>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="text-right">
                                            Buyer Commission
                                        </td>
                                        <td>
                                            {{ isset($other_cost->buyer_comission_percent) ? $other_cost->buyer_comission_percent : '' }}
                                        </td>
                                        <td colspan="3" class="text-left">
                                            %
                                        </td>
                                        <td>
                                            @php
                                                $buyer_comm = number_format($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100), 2, '.', '');
                                            @endphp
                                            {{ $buyer_comm }}
                                        </td>
                                        <td>
                                            {{ $buyer_comm }}
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                        <th colspan="18" class="text-center">Buyer FOB
                                        </th>
                                        <th>
                                            {{ isset($other_cost->buyer_fob) ? $other_cost->buyer_fob : '' }}
                                        </th>
                                    </tr> -->
                                    <tr>
                                        <td colspan="8" class="text-right">
                                            Agent Commission
                                        </td>
                                        <td>
                                            {{ isset($other_cost->agent_comission_percent) ? $other_cost->agent_comission_percent : '' }}
                                        </td>
                                        <td colspan="3" class="text-left">
                                            %
                                        </td>
                                        <td>
                                            @php
                                                $agent_comm = number_format($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100), 2, '.', '');
                                            @endphp
                                            {{ $agent_comm }}
                                        </td>
                                        <td>
                                            {{ $agent_comm }}
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                        <th colspan="18" class="text-center">Agent FOB
                                        </th>
                                        <th>
                                            {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                        </th>
                                    </tr> -->
                                    <tr>
                                        <th colspan="13" class="text-center">Total FOB
                                        </th>
                                        <th>
                                            {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                        </th>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="13">
                                            <h4 class="text-center">No
                                                Costing found for this
                                                style</h4>
                                        </td>
                                    </tr>
                                    @endif
                                @else
                                    <tr>
                                        <td colspan="13">
                                            <h4 class="text-center">No
                                                BOM & Costing found for this
                                                PO</h4>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Warning :: Never delete this below section. This section only show in approval process details view -->
<div class="col-md-12 pt-2 text-right" id="approval-btn">

</div>
</div>
