
            

            <div class="page-content" id="printMe">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            
                                
                                    
                                
                               
                                
                            
                        </div> <!-- end row -->
                        <div class="row">
                            <div class="col-md-12">
                                <div id="accordion" class="accordion-style1 panel-group accordion-style2">
                                                <!-- Basic Information -->
                                                <div class="panel panel-default printArea bomClass">
                                                    <div class="panel-heading">
                                                        <h4 class="panel-title">
                                                            <a class="accordion-toggle" data-toggle="collapse"
                                                               data-parent="#accordion" href="#basicInfo"
                                                               aria-expanded="false">
                                                                <i class="bigger-110 las la-plus-circle"
                                                                   data-icon-hide="las la-minus-circle"
                                                                   data-icon-show="las la-plus-circle"></i>
                                                                BOM Information
                                                            </a>
                                                        </h4>
                                                    </div>
                                                    <div class="panel-collapse multi-collapse in collapse show"
                                                         id="basicInfo" aria-expanded="true" style="">
                                                        <div class="panel-body table-responsive">
                                                            <div class="profile-user-info">
                                                                <div class="widget-body">
                                                                    <div class="row" id="">
                                                                        <div class="col-sm-12">
                                                                            <table
                                                                                class="table custom-font-table"
                                                                                width="50%" cellpadding="0"
                                                                                cellspacing="0" border="0">
                                                                                <tr>
                                                                                    <th>Production Type</th>
                                                                                    <td>{{-- (!empty($style->stl_type)?($style->stl_type=='Development'?'Development':'Bulk'):null) --}}</td>
                                                                                    <th>Style Reference 1</th>
                                                                                    <td>{{ (!empty($style->stl_no)?$style->stl_no:null) }}</td>
                                                                                    <th>Operation</th>
                                                                                    <td>{{ (!empty($operations->name)?$operations->name:null) }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th>Buyer</th>
                                                                                    <td>{{ (!empty($style->b_name)?$style->b_name:null) }}</td>
                                                                                    <th>SMV/PC</th>
                                                                                    <td>{{ (!empty($style->stl_smv)?$style->stl_smv:null) }}</td>
                                                                                    <th>Speacial Machine</th>
                                                                                    <td>{{ (!empty($machines->name)?$machines->name:null) }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th>Style Reference 2</th>
                                                                                    <td>{{ (!empty($style->stl_product_name)?$style->stl_product_name:null) }}</td>
                                                                                    <th>Sample Type</th>
                                                                                    <td>{{ (!empty($samples->name)?$samples->name:null) }}</td>
                                                                                    <th>Remarks</th>
                                                                                    <td>{{ (!empty($style->stl_description)?$style->stl_description:null) }}</td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <br>
                                                                <br>
                                                                <div class="widget-body" id="">
                                                                    <table id="bomItemTable"
                                                                           class="custom-font-table table table-bordered">
                                                                           <thead>
                                                                        <tr>
                                                                            <th>Main Category</th>
                                                                            <th>Item</th>
                                                                          
                                                                            <th>Item Description</th>
                                                                            <th >Supplier</th>
                                                                            <th width="100">Article No / Item Code</th>
                                                                            <th >Color/Shade</th>
                                                                            <th>Size/Width</th>
                                                                            
                                                                            
                                                                            <th >Thread Brand</th>
                                                                           
                                                                            <th >UoM</th>
                                                                            <th>Consumption</th>
                                                                            <th>Extra (%)</th>
                                                                            <th>Extra Qty</th>
                                                                            <th>Total</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                         @if(count($styleCatMcats) == 0){ 
                                                                        <tr>
                                                                            <td colspan="15"><h4
                                                                                    class="text-center">No BOM
                                                                                    found for this style</h4>
                                                                            </td>
                                                                        </tr>
                                                                        @else
                                                                        
                                                                        @foreach ($styleCatMcats as $catwise)
                                                                            @foreach ($catwise as $styleCatMcat)

                                                                            <tr>
                                                                                <td>{{ $styleCatMcat->mcat_name}}</td>
                                                                                <td>{{ $styleCatMcat->item_name}}</td>
                                                                            
                                                                                <td>{{ $styleCatMcat->item_description}}</td>
                                                                                <td width="80">{{ $styleCatMcat->sup_name}}</td>
                                                                                <td width="80">{{ $styleCatMcat->art_name}}</td>
                                                                                <td width="80">{{ $styleCatMcat->clr_name}}</td>
                                                                                <td>{{ $styleCatMcat->size}}</td>
                                                                                
                                                                                
                                                                                <td>{{ $styleCatMcat->thread_brand}}</td>
                                                                                
                                                                                <td width="80">{{ $styleCatMcat->uom}}</td>
                                                                                <td>{{ $styleCatMcat->consumption}}</td>
                                                                                <td>{{ $styleCatMcat->extra_percent}}</td>
                                                                                <td>{{ ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 }}</td>
                                                                            
                                                                                <td>{{  $styleCatMcat->extra_percent != 0 ? (($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100) + $styleCatMcat->consumption: 0   }}</td> 
                                                                            </tr>
                                                                            @endforeach
                                                                        @endforeach
                                                                        @endif
                                                                        </tbody>
                                                                    </table>
                                                                    <br>
                                                                    <br>
                                                                </div><!-- /.col -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Advance Information -->
                                                <div class="panel panel-default printArea costClass pnintNone">
                                                    
                                                    <div class="panel-heading pagebreak" >
                                                        
                                                        <h4 class="panel-title">
                                                            
                                                            <a class="accordion-toggle collapsed"
                                                               data-toggle="collapse" data-parent="#accordion"
                                                               href="#advanceInfo">
                                                                <i class="bigger-110 las la-plus-circle"
                                                                   data-icon-hide="las la-minus-circle"
                                                                   data-icon-show="las la-plus-circle"></i>
                                                                Costing Information
                                                            </a>
                                                        </h4>
                                                    </div>
                                                    <div class="panel-collapse collapse multi-collapse"
                                                         id="advanceInfo" >
                                                        <div id="costing" class="panel-body table-responsive">
                                                            <div class="profile-user-info">
                                                                <div class="widget-body" id="" >
                                                                    <table id="bomCostingTable"
                                                                           class="custom-font-table table table-bordered">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Main Category</th>
                                                                            <th>Item</th>
                                                                            <!--th>Item Code</th-->
                                                                            <th>Item Description</th>
                                                                            <th>Supplier</th>
                                                                            <th>Color</th>
                                                                            <th>Size / Width</th>
                                                                            <th>Article</th>
                                                                            <th>Composition</th>
                                                                            <th>Construction</th>
                                                                           
                                                                            <th>Consumption</th>
                                                                            <th>Extra (%)</th>
                                                                            <th>UoM</th>
                                                                            <th>Terms</th>
                                                                            <th>FOB</th>
                                                                            <th>L/C</th>
                                                                            <th>Freight</th>
                                                                            <th>Unit Price</th>
                                                                            <th>Total Price</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                           @if(!empty($other_cost))
                                                                @if($other_cost->agent_fob != 0)
                                                                    @if(count($styleCatMcatFabs) > 0)
                                                                        <tr>

                                                                            @php
                                                                            $netFab = 0;@endphp
                                                                            @foreach ($styleCatMcatFabs as $styleCatMcat) @php
                                                                            $thisUnit = $styleCatMcat->precost_unit_price;
                                                                            $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                                                            $netFab = $netFab + $thisTotal;
                                                                            @endphp
                                                                            <td> {{ $styleCatMcat->mcat_name}}</td>
                                                                            <td>{{ $styleCatMcat->item_name}}</td>
                                                                            <!-- <td>{{ $styleCatMcat->item_code}}</td> -->
                                                                            <td>{{ $styleCatMcat->item_description}}</td>
                                                                            <td width="80">{{ $styleCatMcat->sup_name}}</td>
                                                                            <td width="80">{{ $styleCatMcat->clr_name}}</td>
                                                                            <td>{{ $styleCatMcat->size}}</td>
                                                                            <td width="80">{{ $styleCatMcat->art_name}}</td>
                                                                            <td>{{ $styleCatMcat->composition}}</td>
                                                                            <td>{{ $styleCatMcat->construction}}</td>
                                                                            
                                                                            <td>{{ $styleCatMcat->consumption}}</td>
                                                                            <td>{{ $styleCatMcat->extra_percent}}</td>
                                                                            <td width="80">{{ $styleCatMcat->uom}}</td>
                                                                            <td>{{ $styleCatMcat->bom_term}}</td>
                                                                            <td>{{ $styleCatMcat->precost_fob}}</td>
                                                                            <td>{{ $styleCatMcat->precost_lc}}</td>
                                                                            <td>{{ $styleCatMcat->precost_freight}}</td>
                                                                            <td>{{ $thisUnit}}</td>
                                                                            <th>{{ $thisTotal}}</th>
                                                                        </tr>
                                                                    @endforeach
                                                                        <tr>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18"
                                                                                class="text-center"> Total
                                                                                Fabric Price
                                                                            </th>
                                                                            <th>{{ $netFab }}</th>
                                                                        </tr>
                                                                        @endif
                                                                       @if(count($styleCatMcatSwings) > 0)
                                                                        <tr>
                                                                            @php
                                                                            $netSwings = 0; @endphp
                                                                            @foreach ($styleCatMcatSwings as $styleCatMcat) @php
                                                                            $thisUnit = $styleCatMcat->precost_unit_price;
                                                                            $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                                                            $netSwings = $netSwings + $thisTotal;
                                                                            @endphp
                                                                            <td>{{ $styleCatMcat->mcat_name}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->item_name}}</td>
                                                                            <!-- <td>{{ $styleCatMcat->item_code}}</td> -->
                                                                            <td>
                                                                            {{ $styleCatMcat->item_description}}</td>
                                                                            <td width="80">
                                                                                {{ $styleCatMcat->sup_name}}</td>
                                                                                <td>
                                                                            <td width="80">
                                                                            {{ $styleCatMcat->clr_name}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->size}}</td>
                                                                            <td width="80">
                                                                            {{ $styleCatMcat->art_name}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->composition}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->construction}}</td>
                                                                            
                                                                            {{ $styleCatMcat->consumption}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->extra_percent}}</td>
                                                                            <td width="80">
                                                                            {{ $styleCatMcat->uom}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->bom_term}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->precost_fob}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->precost_lc}}</td>
                                                                            <td>
                                                                            {{ $styleCatMcat->precost_freight}}</td>
                                                                            <td>
                                                                            {{ $thisUnit }} </td>
                                                                            <th>{{ $thisTotal }}</th>
                                                                        </tr>
                                                                        @endforeach
                                                                        <tr>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18"
                                                                                class="text-center"> Total
                                                                                Sweing Accessories Price
                                                                            </th>
                                                                            <th>{{ $netSwings }}</th>
                                                                        </tr>
                                                                        @endif
                                                                        @if(count($styleCatMcatFinishing) > 0)
                                                                        <tr>
                                                                            @php
                                                                            $netFinishing = 0; @endphp
                                                                            @foreach ($styleCatMcatFinishing as $styleCatMcat)@php
                                                                            $thisUnit = $styleCatMcat->precost_unit_price;
                                                                            $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                                                            $netFinishing = $netFinishing + $thisTotal;
                                                                            @endphp
                                                                            <td>{{ $styleCatMcat->mcat_name}}</td>
                                                                            <td>{{ $styleCatMcat->item_name}}</td>
                                                                            <!-- <td>{{ $styleCatMcat->item_code}}</td> -->
                                                                            <td>{{ $styleCatMcat->item_description}}</td>
                                                                            <td width="80">{{ $styleCatMcat->sup_name}}</td>
                                                                            <td width="80">{{ $styleCatMcat->clr_name}}</td>
                                                                            <td>{{ $styleCatMcat->size}}</td>
                                                                            <td width="80">{{ $styleCatMcat->art_name}}</td>
                                                                            <td>{{ $styleCatMcat->composition}}</td>
                                                                            <td>{{ $styleCatMcat->construction}}</td>
                                                                            
                                                                            <td>{{ $styleCatMcat->consumption}}</td>
                                                                            <td>{{ $styleCatMcat->extra_percent}}</td>
                                                                            <td width="80">{{ $styleCatMcat->uom}}</td>
                                                                            <td>{{ $styleCatMcat->bom_term}}</td>
                                                                            <td>{{ $styleCatMcat->precost_fob}}</td>
                                                                            <td>{{ $styleCatMcat->precost_lc}}</td>
                                                                            <td>{{ $styleCatMcat->precost_freight}}</td>
                                                                            <td>{{ $thisUnit }} </td>
                                                                            <th>{{ $thisTotal }}</th>
                                                                        </tr>
                                                                        @endforeach
                                                                        <tr>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18"
                                                                                class="text-center"> Total
                                                                                Finising Price
                                                                            </th>
                                                                            <th>{{ $netFinishing }}</th>
                                                                        </tr>
                                                                        @endif
                                                                        @if(count($special_operations) > 0) 
                                                                        @foreach ($special_operations as $special_operation) 
                                                                        <tr>
                                                                            <td colspan='10'
                                                                                class='text-center'>{{$special_operation->opr_name}}</td>
                                                                            <td>1</td>
                                                                            <td>0</td>
                                                                            <td>
                                                                                {{$special_operation->uom}}
                                                                            </td>
                                                                            <td colspan='4'></td>
                                                                            <td>
                                                                                {{$special_operation->unit_price}}
                                                                            </td>
                                                                            <td>
                                                                                {{$special_operation->unit_price}}
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach
                                                                    @endif
                                                                        <tr>
                                                                            <td colspan="10"
                                                                                class="text-center">Testing Cost
                                                                            </td>
                                                                            <td class="consumption">1</td>
                                                                            <td>0</td>
                                                                            <td>Piece</td>
                                                                            <td colspan="4"></td>
                                                                            <td>
                                                                                {{ isset($other_cost->testing_cost)?$other_cost->testing_cost:''}}
                                                                            </td>
                                                                            <td>
                                                                                {{ isset($other_cost->testing_cost)?$other_cost->testing_cost :''}}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="10"
                                                                                class="text-center">CM
                                                                            </td>
                                                                            <td class="consumption">1</td>
                                                                            <td>0</td>
                                                                            <td>Piece</td>
                                                                            <td colspan="4"></td>
                                                                            <td>
                                                                                {{ isset($other_cost->cm)?$other_cost->cm:''}}
                                                                            </td>
                                                                            <td>
                                                                                {{ isset($other_cost->cm)?$other_cost->cm:''}}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="10" class="text-right">
                                                                                Commertial Cost
                                                                            </td>
                                                                            <td>
                                                                            </td>
                                                                            <td colspan="6"
                                                                                class="text-left"></td>
                                                                            <td>
                                                                                {{ isset($other_cost->commercial_cost)?$other_cost->commercial_cost:''}}
                                                                            </td>
                                                                            <td>
                                                                                {{ isset($other_cost->commercial_cost)?$other_cost->commercial_cost:''}}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18"
                                                                                class="text-center">Net FOB
                                                                            </th>
                                                                            <th>
                                                                                {{ isset($other_cost->net_fob)?$other_cost->net_fob:''}}
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="10" class="text-right">
                                                                                Buyer Commision
                                                                            </td>
                                                                            <td>
                                                                                {{ isset($other_cost->buyer_comission_percent)?$other_cost->buyer_comission_percent:''}}
                                                                            </td>
                                                                            <td colspan="6" class="text-left">
                                                                                %
                                                                            </td>
                                                                            <td>
                                                                                @php
                                                                                $buyer_comm = number_format(($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100)), 2, '.', '');
                                                                                @endphp
                                                                                {{ $buyer_comm }}
                                                                            </td>
                                                                            <td>
                                                                                {{ $buyer_comm }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18"
                                                                                class="text-center">Buyer FOB
                                                                            </th>
                                                                            <th>
                                                                                {{ isset($other_cost->buyer_fob)?$other_cost->buyer_fob:''}}
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="10" class="text-right">
                                                                                Agent Commision
                                                                            </td>
                                                                            <td>
                                                                                {{ isset($other_cost->agent_comission_percent)?$other_cost->agent_comission_percent:''}}
                                                                            </td>
                                                                            <td colspan="6" class="text-left">
                                                                                %
                                                                            </td>
                                                                            <td>
                                                                                @php
                                                                                $agent_comm = number_format(($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100)), 2, '.', '');
                                                                                @endphp
                                                                                {{ $agent_comm }}
                                                                            </td>
                                                                            <td>
                                                                                {{ $agent_comm }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18"
                                                                                class="text-center">Agent FOB
                                                                            </th>
                                                                            <th>
                                                                                {{ isset($other_cost->agent_fob)?$other_cost->agent_fob:''}}
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18"
                                                                                class="text-center">Total FOB
                                                                            </th>
                                                                            <th>
                                                                                {{ isset($other_cost->agent_fob)?$other_cost->agent_fob:''}}
                                                                            </th>
                                                                        </tr>
                                                                        @else
                                                                        <tr>
                                                                            <td colspan="19"><h4
                                                                                    class="text-center">No
                                                                                    Costing found for this
                                                                                    style</h4></td>
                                                                        </tr>
                                                                        @endif
                                                                        @else
                                                                        <tr>
                                                                            <td colspan="19"><h4
                                                                                    class="text-center">No
                                                                                    Costing found for this
                                                                                    style</h4></td>
                                                                        </tr>
                                                                        @endif
                                                                        </tbody>
                                                                    </table>
                                                                    <br>
                                                                    <br>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Order Informantion  -->
                                                 <!-- end order information --.
                                            </div>
                            </div> <!-- END col md 12 -->
                            
                        
                        </div><!-- end row -->
                        
                    </div>  <!-- panel body  -->
                </div><!-- panel  -->
            </div> <!--/* page-content */ -->

    

