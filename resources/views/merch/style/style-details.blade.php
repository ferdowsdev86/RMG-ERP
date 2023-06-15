
<div class="col-md-12">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h4 class="panel-title infoHeader">Style Information</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3" style="padding-left:30px;">
            <div class="row">
                <div class="col-md-12">
                    @if (count($styleImages) > 0)
                        <div id="carouselExampleControls" class="carousel slide"
                            data-ride="carousel" data-interval="2500">

                            <div class="carousel-inner" role="listbox">
                                @foreach ($styleImages as $styleImage)
                                    <div
                                        class=" carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <div
                                            class="d-flex justify-content-center w-100 h-100 img-thumbnail">
                                            <img class="img-fluid align-middle slide-image"
                                                src="{{ asset(!empty($styleImage->image) ? $styleImage->image : 'assets/images/avatars/profile-pic.jpg') }}"
                                                alt="No Image">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleControls"
                                role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon"
                                    aria-hidden="true"></span>

                            </a>
                            <a class="carousel-control-next" href="#carouselExampleControls"
                                role="button" data-slide="next">
                                <span class="carousel-control-next-icon"
                                    aria-hidden="true"></span>

                            </a>
                        </div>
                    @else
                        <div id="carouselExampleControls" class="carousel slide"
                            data-ride="carousel">
                            <div class="carousel-inner" role="listbox">
                                <div class="carousel-item active">
                                    <div class="d-flex justify-content-center w-100 h-100">
                                        <img class="d-block img-fluid align-middle slide-image"
                                            src="{{ asset(!empty($style->stl_img_link) ? $style->stl_img_link : 'assets/images/avatars/profile-pic.jpg') }}"
                                            alt="No Image" style="height:120px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <table style="margin-top:10px;">
                        <tr>
                            @if ($style->techpack)
                                <th width="35%">Techpack</th>
                                <td width="55%" title="{{ $uploaded_techpack }}">
                                    {{ !empty($uploaded_techpack) ? Str::limit($uploaded_techpack, 17) : 'No Name' }}
                                </td>

                                <td width="10%"><a href="{{ asset($style->techpack) }}"
                                        target="blank" class="btn btn-lg btn-primary"><i
                                            class="las la-eye"></i></a></td>
                            @else
                                <th width="10%">Techpack</th>
                                <td width="50%" style="color:red;">No Techpack Uploaded</td>
                            @endif
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-9" style="padding-right:30px;">
            <div class="row">
                <div class="col-md-12">
                    <div class="widget-body" style="border-radius:0;">

                        <table class="table table-responsive custom-font-table table-head" width="100%"
                            cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <th width="10%">Production Type</th>
                                <td width="10%">{{-- (!empty($style->stl_type)?($style->stl_type=='Development'?'Development':'Bulk'):null) --}}</td>
                                <th width="10%">Style Reference 1</th>
                                <td width="10%">
                                    {{ !empty($style->stl_no) ? $style->stl_no : null }}</td>
                                <th width="10%">Operation</th>
                                <td width="10%">
                                    {{ !empty($operations->name) ? $operations->name : null }}
                                </td>
                            </tr>
                            <tr>
                                <th>Buyer</th>
                                <td>{{ !empty($style->b_name) ? $style->b_name : null }}</td>
                                <th>SMV/PC</th>
                                <td>{{ !empty($style->stl_smv) ? $style->stl_smv : null }}
                                </td>
                                <th>Special Machine</th>
                                <td>{{ !empty($machines->name) ? $machines->name : null }}
                                </td>
                            </tr>
                            <tr>
                                <th>Style Reference 2</th>
                                <td>{{ !empty($style->stl_product_name) ? $style->stl_product_name : null }}
                                </td>
                                <th>Sample Type</th>
                                <td>{{ !empty($samples->name) ? $samples->name : null }}</td>
                                <th>Remarks</th>
                                <td>{{ !empty($style->stl_description) ? $style->stl_description : null }}
                                </td>
                            </tr>
                        </table>

                    </div>
                </div>
            </div>
        </div> <!-- end col-md-9 -->
    </div>

    <div class="col-md-12">
        <div class="widget-body mt-3" id="" width="100%">
            <table id="bomCostingTable" class="custom-font-table table table-bordered table-responsive table-hover" width="100%" style="max-height: calc(100vh - 200px);">
                <thead class="active">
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

                        <th width="10%">Consumption</th>
                        <th width="10%">Extra (%)</th>
                        <th width="10%">UOM</th>
                        <th width="10%">Terms</th>
                        <!-- <th width="10%">FOB</th> -->
                        <!-- <th width="10%">L/C</th> -->
                        <!-- <th width="10%">Freight</th> -->
                        <th width="10%">Unit Price</th>
                        <th width="10%">Total Price</th>
                    </tr>
                </thead>
                <tbody>

                    @if (!empty($other_cost))
                        @if ($other_cost->agent_fob != 0)

                            @if (count($styleCatMcatFabs) > 0)
                                <tr>

                                    @php
                                    $netFab = 0; @endphp
                                    @foreach ($styleCatMcatFabs as $styleCatMcat)
                                        @php
                                            $thisUnit = $styleCatMcat->precost_unit_price;
                                            $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                            $netFab = $netFab + $thisTotal;
                                        @endphp
                                        <td> {{ $styleCatMcat->mcat_name }}
                                        </td>
                                        <td>{{ $styleCatMcat->item_name }}
                                        </td>

                                        <td>{{ $styleCatMcat->item_description }}
                                        </td>
                                        <td width="80">
                                            {{ $styleCatMcat->sup_name }}
                                        </td>
                                        <!-- <td width="80">
                                            {{ $styleCatMcat->art_name }}
                                        </td> -->
                                        <td width="80">
                                            {{ $styleCatMcat->clr_name }}
                                        </td>
                                        <td>{{ $styleCatMcat->size }}</td>
                                        <!-- <td>{{ $styleCatMcat->thread_brand }}
                                        </td> -->

                                        <td>{{ $styleCatMcat->composition }}
                                        </td>
                                        <td>{{ $styleCatMcat->construction }}
                                        </td>

                                        <td>{{ $styleCatMcat->consumption }}
                                        </td>
                                        <td>{{ $styleCatMcat->extra_percent }}
                                        </td>
                                        <td width="80">
                                            {{ $styleCatMcat->uom }}</td>
                                        <td>{{ $styleCatMcat->bom_term }}
                                        </td>
                                        <!-- <td>{{ $styleCatMcat->precost_fob }}
                                        </td>
                                        <td>{{ $styleCatMcat->precost_lc }}
                                        </td>
                                        <td>{{ $styleCatMcat->precost_freight }}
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
                        @if (count($styleCatMcatSwings) > 0)
                            <tr>
                                @php
                                $netSwings = 0; @endphp
                                @foreach ($styleCatMcatSwings as $styleCatMcat)
                                    @php
                                        $thisUnit = $styleCatMcat->precost_unit_price;
                                        $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                        $netSwings = $netSwings + $thisTotal;
                                    @endphp
                                    <td>{{ $styleCatMcat->mcat_name }}</td>
                                    <td>
                                        {{ $styleCatMcat->item_name }}</td>

                                    <td>
                                        {{ $styleCatMcat->item_description }}
                                    </td>
                                    <td width="80">
                                        {{ $styleCatMcat->sup_name }}</td>
                                    <!-- <td width="80">
                                        {{ $styleCatMcat->art_name }}</td> -->
                                    <td width="80">
                                        {{ $styleCatMcat->clr_name }}</td>
                                    <td>
                                        {{ $styleCatMcat->size }}</td>
                                    <!-- <td>
                                        {{ $styleCatMcat->thread_brand }}
                                    </td> -->

                                    <td>
                                        {{ $styleCatMcat->composition }}</td>
                                    <td>
                                        {{ $styleCatMcat->construction }}
                                    </td>

                                    <td>
                                        {{ $styleCatMcat->consumption }}</td>
                                    <td>
                                        {{ $styleCatMcat->extra_percent }}
                                    </td>
                                    <td width="80">
                                        {{ $styleCatMcat->uom }}</td>
                                    <td>
                                        {{ $styleCatMcat->bom_term }}</td>
                                    <!-- <td>
                                        {{ $styleCatMcat->precost_fob }}</td>
                                    <td>
                                        {{ $styleCatMcat->precost_lc }}</td>
                                    <td>
                                        {{ $styleCatMcat->precost_freight }}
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
                    @if (count($styleCatMcatFinishing) > 0)
                        <tr>
                            @php
                            $netFinishing = 0; @endphp
                            @foreach ($styleCatMcatFinishing as $styleCatMcat)
                                @php
                                    $thisUnit = $styleCatMcat->precost_unit_price;
                                    $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                    $netFinishing = $netFinishing + $thisTotal;
                                @endphp
                                <td>{{ $styleCatMcat->mcat_name }}</td>
                                <td>{{ $styleCatMcat->item_name }}</td>

                                <td>{{ $styleCatMcat->item_description }}
                                </td>
                                <td width="80">{{ $styleCatMcat->sup_name }}
                                </td>
                                <!-- <td width="80">{{ $styleCatMcat->art_name }}
                                </td> -->
                                <td width="80">{{ $styleCatMcat->clr_name }}
                                </td>
                                <td>{{ $styleCatMcat->size }}</td>
                                <!-- <td>{{ $styleCatMcat->thread_brand }}</td> -->

                                <td>{{ $styleCatMcat->composition }}</td>
                                <td>{{ $styleCatMcat->construction }}</td>

                                <td>{{ $styleCatMcat->consumption }}</td>
                                <td>{{ $styleCatMcat->extra_percent }}</td>
                                <td width="80">{{ $styleCatMcat->uom }}</td>
                                <td>{{ $styleCatMcat->bom_term }}</td>
                                <!-- <td>{{ $styleCatMcat->precost_fob }}</td>
                                <td>{{ $styleCatMcat->precost_lc }}</td>
                                <td>{{ $styleCatMcat->precost_freight }}</td> -->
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
                        <th colspan="13" class="text-center">Buyer FOB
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
                        <th colspan="13" class="text-center">Agent FOB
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
                                Costing found for this
                                style</h4>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-12 pt-2 text-right">
        <textarea id="cancle_stl" class="form-control cancle-textarea" placeholder="Write comment..."></textarea>
        <br>
        <button type="button" class="btn btn-danger btn-sm audit-fail-btn mr-3" onClick="rejectStyleApprove(2,{{$approve_data->id}}, $('#cancle_stl').val())" data-toggle="tooltip" data-placement="top" title="" data-original-title='' ><i class="las la-times"></i> Reject</button>
        <button type="button" class="btn btn-primary btn-sm audit-pass" onClick="changeApproveStatus(1,'{{$approve_data->id}}',2)" data-status="1"  data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title=''><i class="las la-check"></i> Approve</button>
    </div>
</div>
