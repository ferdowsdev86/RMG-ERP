
                                                                
<table>
<tr>
    <td align="center" colspan="16" style=" font-weight: bold; font-size:15px; border:1px solid black; background:#d9d9d9;"><h4>Style Costing</h4></td>
</tr>
<tr></tr>



<tr>
    
    <th colspan="2" style="font-weight: bold; font-size:11px;border:1px solid black;">Style Reference 1</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($style->stl_no)?$style->stl_no:null) }}</td>
    <td></td>
    
    <th colspan="1" style="font-weight: bold; font-size:11px; border:1px solid black;">Style Reference 2</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($style->stl_product_name)?$style->stl_product_name:null) }}</td>
    
</tr>
<tr>
    <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Buyer</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($style->b_name)?$style->b_name:null) }}</td>
    <td></td>
    
    <th colspan="1" style="font-weight: bold; font-size:11px; border:1px solid black;">Production Type</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{-- (!empty($style->stl_type)?($style->stl_type=='Development'?'Development':'Bulk'):null) --}}</td>
    
</tr>
<tr>
    
    <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Sample Type</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($samples->name)?$samples->name:null) }}</td>
    <td></td>
    
    <th colspan="1" style="font-weight: bold; font-size:11px; border:1px solid black;">Operation</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($operations->name)?$operations->name:null) }}</td>
    
</tr>
<tr>
    <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">SMV/PC</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($style->stl_smv)?$style->stl_smv:null) }}</td>
    <td></td>
    
    <th colspan="1" style="font-weight: bold; font-size:11px; border:1px solid black;">Speacial Machine</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($machines->name)?$machines->name:null) }}</td>
    
</tr>
<tr>
    
    <th colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">Remarks</th>
    <td colspan="2" style="font-weight: bold; font-size:11px; border:1px solid black;">{{ (!empty($style->stl_description)?$style->stl_description:null) }}</td>
</tr>
</table>
                                                        

<table 
        >
    <thead>
    <tr>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Main Category</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Item</th>
        
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Item Description</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Supplier</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Article No/Item Code</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Color/Shade</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Size/Width</th>
        
        
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Thread Brand</th>
        
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">UoM</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Consumption</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Extra (%)</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Extra (%)</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Extra (%)</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Extra (%)</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Unit Price</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black; background:#d9d9d9;">Total Price</th>
    </tr>
    </thead>
    <tbody>
        <?php if(!empty($other_cost)){?>
            <?php if($other_cost->agent_fob != 0){?>
            <?php if(count($styleCatMcatFabs) > 0){?>
            <tr>
    
                <?php
                $netFab = 0;
                foreach ($styleCatMcatFabs as $styleCatMcat) {
                $thisUnit = $styleCatMcat->precost_unit_price;
                $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                $netFab = $netFab + $thisTotal;
                ?>
                <td> {{ $styleCatMcat->mcat_name}}</td>
                <td>{{ $styleCatMcat->item_name}}</td>
                <!-- <td>{{ $styleCatMcat->item_code}}</td> -->
                <td>{{ $styleCatMcat->item_description}}</td>
                <td width="80">{{ $styleCatMcat->clr_name}}</td>
                <td>{{ $styleCatMcat->size}}</td>
                <td width="80">{{ $styleCatMcat->art_name}}</td>
                <td>{{ $styleCatMcat->composition}}</td>
                <td>{{ $styleCatMcat->construction}}</td>
                <td width="80">{{ $styleCatMcat->sup_name}}</td>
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
            <?php } ?>
            <tr>
            </tr>
            <tr>
                <th colspan="18"
                    class="text-center"> Total
                    Fabric Price
                </th>
                <th>{{ $netFab }}</th>
            </tr>
            <?php } ?>
            <?php if(count($styleCatMcatSwings) > 0){?>
            <tr>
                <?php
                $netSwings = 0;
                foreach ($styleCatMcatSwings as $styleCatMcat) {
                $thisUnit = $styleCatMcat->precost_unit_price;
                $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                $netSwings = $netSwings + $thisTotal;
                ?>
                <td>{{ $styleCatMcat->mcat_name}}</td>
                <td>
                {{ $styleCatMcat->item_name}}</td>
                <!-- <td>{{ $styleCatMcat->item_code}}</td> -->
                <td>
                {{ $styleCatMcat->item_description}}</td>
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
                <td width="80">
                {{ $styleCatMcat->sup_name}}</td>
                <td>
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
            <?php } ?>
            <tr>
            </tr>
            <tr>
                <th colspan="18"
                    class="text-center"> Total
                    Sweing Accessories Price
                </th>
                <th>{{ $netSwings }}</th>
            </tr>
            <?php } ?>
            <?php if(count($styleCatMcatFinishing) > 0){?>
            <tr>
                <?php
                $netFinishing = 0;
                foreach ($styleCatMcatFinishing as $styleCatMcat) {
                $thisUnit = $styleCatMcat->precost_unit_price;
                $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                $netFinishing = $netFinishing + $thisTotal;
                ?>
                <td>{{ $styleCatMcat->mcat_name}}</td>
                <td>{{ $styleCatMcat->item_name}}</td>
                <!-- <td>{{ $styleCatMcat->item_code}}</td> -->
                <td>{{ $styleCatMcat->item_description}}</td>
                <td width="80">{{ $styleCatMcat->clr_name}}</td>
                <td>{{ $styleCatMcat->size}}</td>
                <td width="80">{{ $styleCatMcat->art_name}}</td>
                <td>{{ $styleCatMcat->composition}}</td>
                <td>{{ $styleCatMcat->construction}}</td>
                <td width="80">{{ $styleCatMcat->sup_name}}</td>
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
            <?php } ?>
            <tr>
            </tr>
            <tr>
                <th colspan="18"
                    class="text-center"> Total
                    Finising Price
                </th>
                <th>{{ $netFinishing }}</th>
            </tr>
            <?php } ?>
            <?php if(count($special_operations) > 0) {?>
            <?php foreach ($special_operations as $special_operation) {?>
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
            <?php } }?>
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
                    <?php
                    $buyer_comm = number_format(($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100)), 2, '.', '');
                    ?>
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
                    <?php
                    $agent_comm = number_format(($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100)), 2, '.', '');
                    ?>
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
            <?php }else{?>
            <tr>
                <td colspan="19"><h4
                        class="text-center">No
                        Costing found for this
                        style</h4></td>
            </tr>
            <?php    } }else{ ?>
            <tr>
                <td colspan="19"><h4
                        class="text-center">No
                        Costing found for this
                        style</h4></td>
            </tr>
            <?php } ?>
        </tbody>
</table>
                                                                 
                                                                    
                               