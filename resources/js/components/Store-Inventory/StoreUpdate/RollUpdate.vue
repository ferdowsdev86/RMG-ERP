<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel panel-info border-panel">
                <div class="panel-heading" style="padding: 0; border: 0;">
                        <a @click="relocationModal = true" class="btn btn-sm btn-success top-right-btn" title="Roll relocation another challan">
                            <i class="fa fa-exchange"></i> Roll Relocation
                        </a>
                    </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-2 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-5 pr-0 pb-0">
                            
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="challans" :filterable="false" :options="challan_list" label="challan_key"
                                    :reduce="(challan) =>challan" id="challan_id" @search="onChallanSearch" @input="setData()" placeholder="Search challan/invoice No. ..." multiple>
                                    <template slot="no-options">
                                        Type to search Challan/Invoice No. ...
                                    </template>
                                </v-select>
                                <label for="challan_id">Challan/Invoice No.</label>
                            </div>
                        </div>
                        
                        <div class="col-sm-1 pb-0">
                            <button type="button" class="btn btn-outline-success btn-sm" @click="getAllRolls" :disabled="disableGetRollBtn"><i class="fa fa-search"></i></button>
                        </div>
                        <div class="col-sm-4 pl-0 pb-0" v-if="base_result.clrArtList && base_result.clrArtList.length > 0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="search.clr_art" multiple @input="getAllRolls()" :options="base_result.clrArtList" label="label" :reduce="(clr) =>clr.value" id="clr_id" placeholder="Search Color ...">
                                    <template slot="no-options">
                                        Type to search color ...
                                    </template>
                                </v-select>
                                <label for="clr_id">Color</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="resultFlag">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-3">
                                <b><i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="summary_expand = !summary_expand" :class="summary_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Summary</b>
                            </div>
                            <div class="col-6 p-0">
                                <ul class="color-bar m-0 pl-0 pr-0">
                                    <li><span class="color-label bg-default border-1"></span><span class="lib-label"> Not&nbsp;Approved </span></li>
                                    <li><span class="color-label color-success"></span><span class="lib-label"> Approved</span></li>
                                    <li style="width: 125px;"><span class="color-label color-primary"></span><span class="lib-label"> QC Approved</span></li>
                                    <li><span class="color-label color-warning"></span><span class="lib-label"> Relaxation</span></li>
                                </ul>
                            </div>
                            <div class="col-3 text-right pa-7">
                                <template v-if="canAny(['Shade Shrinkage Email Dispatchability'])">
                                    <button @click="openMailDispatchModal" type="button" class="btn btn-sm btn-info">
                                        <i v-if="sending" class="las la-spinner"></i>
                                        <i v-else class="las la-envelope"></i> Dispatch Email
                                    </button>
                                </template>
                                <a target="_blank" @click="excelDownloadUrl" v-if="result.rolls.length > 0" type="button" class="btn btn-sm btn-outline-primary"> <i class="fa fa-file-excel-o"></i>Generate Excel</a>
                            </div>
                        </div>
                    </div>
                    <div v-if="summary_expand" class="panel-body">
                        <div class="row">
                            <div class="col-7 p-1">
                                <div class="panel border-1 p-1 m-0 mb-1">
                                    <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="pi_expand = !pi_expand" :class="pi_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>PI Info</b></div>
                                    <div class="panel-body p-0" v-if="pi_expand">
                                        <table class="table table-bordered table-sm mb-0" id="app-table" >
                                            <tr class="table-info">
                                                <th>PI</th>
                                                <th>Style</th>
                                                <th>Order</th>
                                                <th>Item</th>
                                                <th>Color</th>
                                                <th>Gmt Qty</th>
                                                <th>Cons.</th>
                                                <th>PI Yds</th>
                                            </tr>
                                            <tr v-for="(pi, k) in pi_info">
                                                <td>{{pi.source_point}}-{{ pi.pi_no }}</td>
                                                <td>{{ pi.stl_no }}</td>
                                                <td>{{ pi.order_no }}</td>
                                                <td>{{ pi.item_name }}</td>
                                                <td>
                                                    {{ pi.clr_name }} ({{ pi.addt_clr_name }})
                                                </td>
                                                <td>{{ pi.garments_qty }}</td>
                                                <td>{{ pi.consumption }}</td>
                                                <td>{{ pi.pi_qty }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="panel border-1 p-1 m-0 mb-1">
                                    <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="ord_expand = !ord_expand" :class="ord_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>Order Allocation</b></div>
                                    <div class="panel-body p-0" v-if="ord_expand">
                                        <table class="table table-bordered table-sm mb-0" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th>Style</th>
                                                    <th>Order</th>
                                                    <th>Garment Qty</th>
                                                    <th>Consumption</th>
                                                    <th>Total Yds</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="sum_ord in base_result.orderData">
                                                    <td>{{ sum_ord.stl_no }}</td>
                                                    <td>{{ sum_ord.order_code }}</td>
                                                    <td>{{ sum_ord.qty }}</td>
                                                    <td>{{ sum_ord.consumption }}</td>
                                                    <td>{{ Math.round(sum_ord.qty*sum_ord.consumption) }}</td>
                                                    
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="panel border-1 p-1 m-0 mb-1">
                                    <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="ord_clr_expand = !ord_clr_expand" :class="ord_clr_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>Order Color Allocation</b></div>
                                    <div class="panel-body p-0" v-if="ord_clr_expand">
                                        <table class="table table-bordered table-sm mb-0" id="app-table" >
                                            <thead>
                                                <tr>
                                                    <th>Style</th>
                                                    <th>Order</th>
                                                    <th>Group Qty</th>
                                                    <th>Color Name</th>
                                                    <th>Color Qty</th>
                                                    <th>Cons.</th>
                                                    <th>Total Yds</th>
                                                    <th>Total Receive</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="sum_clr in order_clr_info">
                                                    <tr>
                                                        <td class="vertical-align" :rowspan="sum_clr.clr_count">{{ sum_clr.stl_no }}</td>
                                                        <td class="vertical-align" :rowspan="sum_clr.clr_count">
                                                            <a v-if="attributes.order_extend_status" @click="onClickOrderInclude(sum_clr.order_id)" class="text-success">{{ sum_clr.order_code }}</a>
                                                            <p v-else>{{ sum_clr.order_code }}</p>
                                                            
                                                        </td>
                                                        <td class="vertical-align" :rowspan="sum_clr.clr_count">{{ sum_clr.order_qty }}</td>
                                                    </tr>
                                                    <tr v-for="clr in sum_clr.clr_data">
                                                        <td>{{ clr.clr_name }}</td>
                                                        <td>{{ clr.clr_qty }}</td>
                                                        <td>{{ clr.consumption }}</td>
                                                        <td>{{ Math.round(clr.clr_qty*clr.consumption) }}</td>
                                                        <td>{{ clr.receive_qty }}</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <table class="table table-bordered table-sm" id="app-table" >
                                    <tr>
                                        <th>Challan No</th>
                                        <td><span v-for="challan in challans">{{ challan.challan_no }},</span>
                                        </td>
                                        <th>Invoice No</th>
                                        <td><span v-for="challan in challans">{{ challan.inv_no }},</span>
                                        </td>
                                        <th>Package</th>
                                        <td><span v-for="challan in challans">{{ challan.package }},</span>
                                        </td>
                                    </tr>
                                    
                                </table>

                                <table class="table table-bordered table-sm" id="app-table" >
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Code</th>
                                            <!-- <th>Garment Qty</th> -->
                                            <!-- <th>Yds</th> -->
                                            <th>Shrinkage</th>
                                            <th>Shade</th>
                                            <th>Assign Yds(Rolls)</th>
                                            <th>Approved Yds(Rolls)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="sum in result.roll_summary">
                                            <td>{{ sum.order_no }}</td>
                                            <td>{{ sum.clr_code }}</td>
                                            <!-- <td>{{ sum.clr_qty }}</td> -->
                                            <td>{{ sum.shrinkages }}</td>
                                            <td>{{ sum.shades }}</td>
                                            <td>{{ sum.total_yds }} ({{ sum.total_roll }})</td>
                                            <td>{{ sum.total_approval_yds }} ({{ sum.total_approval_roll }})</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-5">
                                <div class="panel border-1 p-1 m-0 mb-1">
                                    <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="pi_ord_clr_expand = !pi_ord_clr_expand" :class="pi_ord_clr_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>PI Order Color Allocation</b></div>
                                    <div class="panel-body p-0" v-if="pi_ord_clr_expand">
                                        <table class="table table-bordered table-sm mb-0" id="app-table" >
                                            <thead>
                                                <tr>
                                                    <th>Style</th>
                                                    <th>Order</th>
                                                    <th>Group Qty</th>
                                                    <th>Color Name</th>
                                                    <th>Total Roll</th>
                                                    <th>Total Yds</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="sum_clr in pi_order_clr_info">
                                                    <tr>
                                                        <td class="vertical-align">{{ sum_clr.stl_no }}</td>
                                                        <td class="vertical-align">{{ sum_clr.order_code }}</td>
                                                        
                                                        <td class="vertical-align">{{ sum_clr.order_qty }}</td>
                                                        <td class="vertical-align">{{ sum_clr.clr_name }}</td>
                                                        <td class="vertical-align">{{ sum_clr.roll }}</td>
                                                        <td class="vertical-align">{{ sum_clr.yds }}</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <table class="table table-bordered table-sm" id="app-table" >
                                    <tr>
                                        <th>SG#</th>
                                        <th>Length</th>
                                        <th>Width</th>
                                        <th>Total Roll</th>
                                        <th>Total Yds</th>
                                    </tr>
                                    <tr v-for="(sg_roll, k) in result.shrinkageWiseRoll">
                                        <td>{{ k }}</td>
                                        <td>
                                            <span v-if="k == '(Blank)'"> - </span>
                                            <span v-else> 
                                            {{ shrinkage_sheet[k]?shrinkage_sheet[k].min_length_percentage:'-' }}
                                             to 
                                            {{ shrinkage_sheet[k]?shrinkage_sheet[k].max_length_percentage:'-' }}</span>
                                        </td>
                                        <td>
                                            <span v-if="k == '(Blank)'"> - </span>
                                            <span v-else> 
                                            {{ shrinkage_sheet[k]?shrinkage_sheet[k].min_width_percentage:'' }} 
                                            to 
                                            {{ shrinkage_sheet[k]?shrinkage_sheet[k].max_width_percentage:'' }}
                                            </span>
                                        </td>
                                        <td>{{ sg_roll.count }}</td>
                                        <td>{{ sg_roll.qty }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                           
                    </div>
                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-1">
                                Details
                            </div>
                            <div class="col-3 pl-0 pr-0 text-center">
                                <b class="text-success">Total Rolls: {{ result.rolls.length }}, Total yds: {{ total_filter_yds }}</b>
                            </div>
                            <div class="col-4 pl-0 pr-0 text-center" >
                                <b class="text-red">Selected Rolls: {{ roll_ids.length }}, Total selected yds: {{ total_selected_yds }}</b>
                            </div>
                            <div class="col-4 pa-7">
                                <button v-if="roll_ids.length > 0" type="button" class="btn btn-sm btn-outline-primary text-left" @click="approvedUpdate(false)"> <i class="fa fa-check"></i>QC Approved</button>

                                <button v-if="roll_ids.length > 0" type="button" class="btn btn-sm btn-outline-success pull-right" @click="approvedUpdate(true)"> <i class="fa fa-check"></i>Approved</button>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body pa-5"> 
                        <div class="table-container" style="position: relative;">
                            <div class="fixed_making">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                    <thead class="top_fixed_area">
                                        <tr class="text-center active">
                                            <th class="capitalize cursor-pointer text-center" width="50">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                            </th>
                                            
                                            <th nowrap class="vertical-align" width="120">
                                                <!-- <v-select v-model="search.rolls" @input="onChangeSearch()" multiple :options="result.rollList" :reduce="item=>item" id="factory_rolls" placeholder="Roll"></v-select> -->
                                                <b :class="search.rolls != null && search.rolls.length > 0?'text-success':'text-default'">
                                                    Roll
                                                    <i @click="toggleFilterModal('rolls', result.rollList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                Sup&nbsp;Roll
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <!-- <v-select v-model="search.orders" @input="onChangeSearch()" multiple :options="result.orderList" :reduce="item=>item" id="orders" placeholder="Order"></v-select> -->
                                                <b :class="search.orders != null && search.orders.length > 0?'text-success':'text-default'">
                                                    Order
                                                    <i @click="toggleFilterModal('orders', result.orderList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                <!-- <v-select v-model="search.shrinkages" @input="onChangeSearch()" multiple :options="result.shrinkageList" :reduce="item=>item" id="shrinkages" placeholder="Shrinkage"></v-select> -->
                                                
                                                <b :class="search.shrinkages != null && search.shrinkages.length > 0?'text-success':'text-default'">
                                                    <a data-toggle="tooltip" data-placement="top" title="Shrinkage">SG#</a>
                                                    <i @click="toggleFilterModal('shrinkages', result.shrinkageList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="100">
                                                <!-- <v-select v-model="search.shades" @input="onChangeSearch()" multiple :options="result.shadeList" :reduce="item=>item" id="shades" placeholder="Shade"></v-select> -->
                                                
                                                <b :class="search.shades != null && search.shades.length > 0?'text-success':'text-default'">
                                                    Shade
                                                    <i @click="toggleFilterModal('shades', result.shadeList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="50">Yds</th>
                                            <th nowrap class="vertical-align" width="50">Mtr</th>
                                            <th nowrap class="vertical-align" width="80">B/Width</th>
                                            <!-- <th class="vertical-align" width="80">C/Width</th> -->
                                            <th nowrap class="vertical-align" width="100">
                                                <!-- <v-select v-model="search.widths" multiple @input="onChangeSearch()" :options="result.widthList" label="label" :reduce="(wid) =>wid.value" id="widths" placeholder="A/Width"></v-select> -->
                                                
                                                <b :class="search.widths != null && search.widths.length > 0?'text-success':'text-default'">
                                                    A/Width
                                                    <i @click="toggleFilterModal('widths', result.widthList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <!-- <th class="vertical-align" width="150">Color</th> -->
                                            <th nowrap class="vertical-align" width="420">
                                                <v-select v-model="search.child_colors" multiple @input="onChangeSearch()" :options="result.colorList" label="label" :reduce="(clr) =>clr.value" id="child_clr_id" placeholder="Color"></v-select>
                                            </th>
                                            <th class="vertical-align nowrap" width="130">
                                                <b :class="search.articles != null && search.articles.length > 0?'text-success':'text-default'">
                                                    Article
                                                    <i @click="toggleFilterModal('articles', result.articleList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="100">
                                                <!-- <v-select v-model="search.groups" @input="onChangeSearch()" multiple :options="result.groupList" :reduce="item=>item" id="groups" placeholder="Group"></v-select> -->
                                                
                                                <b :class="search.groups != null && search.groups.length > 0?'text-success':'text-default'">
                                                    Group
                                                    <i @click="toggleFilterModal('groups', result.groupList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align nowrap" width="100">
                                                <!-- <v-select v-model="search.approved" @input="onChangeSearch()" multiple :options="result.approvalList" :reduce="item=>item" id="approved" placeholder="Approved"></v-select> -->
                                                
                                                <b :class="search.approved != null && search.approved.length > 0?'text-success':'text-default'" class="nowrap">
                                                    QC Approved
                                                    <i @click="toggleFilterModal('approved', result.approvalList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align nowrap" width="100">
                                                <!-- <v-select v-model="search.approved" @input="onChangeSearch()" multiple :options="result.approvalList" :reduce="item=>item" id="approved" placeholder="Approved"></v-select> -->
                                                
                                                <b :class="search.shade_approve != null && search.shade_approve.length > 0?'text-success':'text-default'" class="nowrap">
                                                    Shade Approved
                                                    <i @click="toggleFilterModal('shade_approve', result.shadeApprovalList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">A/W&nbsp;Shrin<br> % Length</th>
                                            <th nowrap class="vertical-align" width="80">A/W&nbsp;Shrin<br> % Width</th>
                                            <th nowrap class="vertical-align" width="150">
                                                <!-- <v-select v-model="search.remarks" @input="onChangeSearch()" multiple :options="result.remarksList" :reduce="item=>item" id="remarks" placeholder="Remarks"></v-select> -->
                                                
                                                <b :class="search.remarks != null && search.remarks.length > 0?'text-success':'text-default'">
                                                    Remarks
                                                    <i @click="toggleFilterModal('remarks', result.remarksList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align text-left" width="150">
                                                <b :class="search.files != null && search.files.length > 0?'text-success':'text-default'">
                                                    Files
                                                    <i @click="toggleFilterModal('files', result.filesList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <template v-if="canAny(['Shade Shrinkage Email Dispatchability'])">
                                                <th class="capitalize cursor-pointer text-center" width="50">
                                                    <input type="checkbox" id="check_all_mail" v-model="isCheckAllMail" style="width:20px; height: 20px;" @click="checkAllMail($event)">
                                                </th>
                                            </template>
                                        </tr>
                                        
                                    </thead>
                                    <tbody class="xyz-body">
                                        <template v-if="result.rolls && result.rolls.length > 0" v-for="(roll, r) in result.rolls">
                                            <tr :class="roll.relaxation_status == '2'?'table-warning':roll.is_shade_approve == '1'?'table-success':roll.is_shade_approve == '0' ? 'table-primary': ''">
                                                <td class="text-center">
                                                    <input v-if="roll.is_bin === 'No' || roll.is_shade_approve != '1'" type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRoll($event, roll)" style="width:20px; height: 20px;">
                                                </td>
                                                <td class="text-center">{{ roll.roll_no }}</td>
                                                <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                <td class="text-center">{{ roll.order_no }}</td>
                                                <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                <td class="text-center">{{ roll.shade }}</td>
                                                <td class="text-center">{{ roll.act_yds }}</td>
                                                <td class="text-center">{{ roll.inv_mtr }}</td>
                                                <td class="text-center">{{ roll.inv_width }}</td>
                                                <td class="text-center">{{ roll.act_width }}</td>
                                                <td class="text-center">
                                                    <!-- {{ roll.color_name }} -->
                                                    <p class="nowrap">{{ roll.aw_clr_name }}</p>
                                                    {{ roll.aw_clr_addt_name }}
                                                </td>
                                                <td class="text-center">{{ roll.art_name }}</td>
                                                <td class="text-center">{{ roll.group_name }}</td>
                                                <td class="text-center">{{ roll.is_bin }}</td>
                                                <td class="text-center">{{ roll.shade_approve }}</td>
                                                <td class="text-center">{{ roll.avg_shrinkage_length }}</td>
                                                <td class="text-center">{{ roll.avg_shrinkage_width }}</td>
                                                <td class="text-center">{{ roll.remarks }}</td>
                                                <td nowrap class="text-left">{{ roll.file_name }}</td>
                                                <template v-if="canAny(['Shade Shrinkage Email Dispatchability'])">
                                                    <td class="text-center">
                                                        <input type="checkbox" v-model="roll.mail_checked" :id="'checkbox_mail_'+roll.roll_no" @change="onChangeRollForMail($event, roll)" style="width:20px; height: 20px;">
                                                    </td>
                                                </template>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="18" class="text-center">No data found!</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            
                        </div>
                        <div class="panel panel-info border-panel">
                            <div class="panel-body">
                                <div class='row'>
                                    <div class="col-md-2 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.order_id" :options="order_list" label="order_code" :reduce="order=>order.order_id" @input="onChangeOrd" placeholder="Select Order" id="order_name" append-to-body> </v-select>
                                            <label for="order_name">Order </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.clr_id" :options="order_clr_list" label="clr_name" :reduce="(clr) =>clr.clr_id" id="filter-clr-id" @input="onChangeClr" placeholder="Select Color ..." append-to-body>
                                                <template slot="no-options">
                                                    Type to search color ...
                                                </template>
                                            </v-select>
                                            <label for="filter-clr-id">PO Color </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.stl_clr_id" :options="style_clr_list" label="clr_name" :reduce="(clr) =>clr.clr_id"  @input="onChangeClr" id="filter-stl-clr-id" placeholder="Select style Color ..." append-to-body>
                                                <template slot="no-options">
                                                    Type to search style color ...
                                                </template>
                                            </v-select>
                                            <label for="filter-stl-clr-id">Style Color </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pr-0">
                                        <div v-if="!fields.auto_item" class="form-group has-float-label">
                                            <v-select v-model="fields.ord_item" :options="order_bom_list" label="item_name" :reduce="(bom) =>bom"  @input="onChangeItem" id="filter-bom-item-id" placeholder="Select order item ..." append-to-body>
                                                <template slot="no-options">
                                                    Type to search order item ...
                                                </template>
                                            </v-select>
                                            <label for="filter-bom-item-id">Item </label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-1 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="group_name" placeholder="Group" v-model="fields.group" autocomplete="off">
                                            <label for="group_name"> Group</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="shrinkage_name" placeholder="Shrinkage" v-model="fields.shrinkage_group" autocomplete="off">
                                            <label for="shrinkage_name"> Shrinkage</label>
                                        </div>
                                    </div> -->
                                    <div class="col-sm-1 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="shade_name" placeholder="Shade" v-model="fields.shade" autocomplete="off">
                                            <label for="shade_name"> Shade</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="remarks_name" placeholder="Remarks" v-model="fields.remarks">
                                            <label for="remarks_name"> Remarks</label>
                                        </div>
                                    </div>
                                    <div class='col-sm-1 pl-0 pr-0'>
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div v-else class="panel panel-info border-panel">
                <div class="panel-body">
                    <div v-if="itemLoading" class="animationLoading">
                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                    <h4 v-else class="text-center text-red">Please Type Challan/Invoice No </h4>
                </div>
            </div>
            <!-- order modal -->
            <div class="modal fade apps-modal" id="bucket-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:170px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area pt-4 pl-4 pb-0">
                            <h4 class="font-weight-bold text-center text-capitalize">Choose Order </h4>
                        </div>
                        <div class="panel">
                            <div class="panel-body">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="set_bucket.order" :filterable="false" :options="set_bucket.order_list" label="order_code" :reduce="(order) =>order" id="bucket_order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                                    </v-select>
                                    <label for="bucket_order_id">Order No.</label>
                                </div>
                                
                                <hr>
                                <button type="button" class="btn btn-primary btn-sm" @click="onClickSetBucket"><i class="fa fa-save"></i> okay</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Modal -->
            <div v-if="showFilterModal" class="filter-modal" :style="{ top: modalPosition.top + 'px', left: modalPosition.left + 'px' }">
                <div v-if="filter_modal.loader">
                    Loading ...
                </div>
                <div v-else class="filter-modal-content">
                    <b class="text-center text-capitalize"> {{ filter_modal.column == 'widths'?'Actual Width':filter_modal.column }} </b>

                    <!-- Search Bar -->
                    <div class="search-container">
                      <input
                        type="text"
                        v-model="filter_modal.search"
                        placeholder="Search"
                        class="search-input"
                      />
                    </div>

                    <!-- Select All Option -->
                    <div class="custom-control custom-checkbox filter-option select-all">
                        <input type="checkbox" class="custom-control-input" id="filterCheckAll" v-model="filter_modal.select_all" @change="toggleSelectAll($event, 'all')">
                        <label class="custom-control-label" for="filterCheckAll">Select All</label>
                    </div>

                    <!-- Filter Options -->
                    <div class="filter-options" style="height: 170px; overflow: auto;">
                        <div v-for="(option, index) in filteredOptions" :key="index" class="custom-control custom-checkbox filter-option">
                            <input type="checkbox" class="custom-control-input" :id="'filterCheck'+index" v-model="option.checked" :value="option" @change="toggleSelectAll($event, 'single', option.item)">
                            <label class="custom-control-label" :for="'filterCheck'+index">{{ option.item }}</label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="filter-action-buttons">
                      <button class="btn btn-sm btn-outline-success ok-btn" @click="applyFilter">&nbsp;<i class="fa fa-check" aria-hidden="true"></i> OK &nbsp;</button>
                      <button class="btn btn-sm btn-outline-danger cancel-btn" @click="toggleFilterModal"><i class="fa fa-times" aria-hidden="true"></i> Cancel</button>
                    </div>
                </div>
            </div>
        </div>
        <RelocationModal v-if="relocationModal" :attributes="attributes" @hideModal="relocationModal = false"></RelocationModal>

        <div v-if="isMailModalOpen" class="modal fade bd-example-modal-lg show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000078;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title">Mail Dispatch</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="isMailModalOpen = false"><i class="las la-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row">
                            <label class="control-label col-sm-3 align-self-center mb-0" style="font-weight: 700;" for="measurement_date">Measurement Date</label>
                            <div class="col-sm-9">
                                <input v-model="measurement_date" type="date" id="measurement_date" class="form-control" placeholder="measurement date">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-sm-3 align-self-center mb-0" style="font-weight: 700;">Wash/ Non-wash</label>
                            <div class="col-sm-9">
                                <div class="form-check form-check-inline form-group">
                                    <input 
                                        type="radio"
                                        id="wash"
                                        value="1"
                                        v-model="is_wash"
                                        class="form-check-input text-primary me-2"
                                    >
                                    <label class="form-check-label" for="customRadio-1"> Wash </label>
                                </div>
                                <div class="form-check form-check-inline form-group">
                                    <input 
                                        type="radio"
                                        id="non_wash"
                                        value="0"
                                        v-model="is_wash"
                                        class="form-check-input text-success me-2"
                                    >
                                    <label class="form-check-label" for="customRadio-2"> Non-wash </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-2">
                                <button type="button" class="btn btn-success" @click="dispatchEmail()">Confirm</button>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</template>

<script>
    import RelocationModal from "./RelocationModal.vue";
    // import Pagination from 'vue-pagination-2';
    import { http } from '@/http';

    export default {
        name: "RollUpdate",
        components: { 
            // Pagination,
            RelocationModal,
        },
        data() {
            return {
                sending: false,
                pageLoader: false,
                attributes: [],
                filter_modal:{
                    loader: false,
                    column: '',
                    search: '',
                    select_all: false,
                    items: [],
                    selected: [],
                },
                modalPosition: { top: 0, left: 0 }, // Modal position
                showFilterModal: false, // Show/Hide Filter Modal
                showPerPage: [10, 20, 30, 50, 100, "All"],
                url: window.location.origin,
                dataUrl: window.location.origin + "/store_inventory/transfer-inventory-data",
                itemLoading: false,
                pi_expand: false,
                ord_expand: false,
                ord_clr_expand: false,
                pi_ord_clr_expand: false,
                summary_expand: false,
                filter_expand: false,
                isCheckAll: false,
                isCheckAllMail: false,
                resultFlag: false,
                set_bucket:{
                    master_order_id: '',
                    order_list: [],
                    order: {},
                },
                challans:[],
                fields: {
                    unit_id:null,
                    order_id: null,
                    clr_id: null,
                    stl_clr_id: null,
                    shrinkage_group: null,
                    shade: null,
                    group: null,
                    remarks: null,
                    bom_id: null,
                    item_id: null,
                    auto_item: false,
                    ord_item: null
                },
                search: {
                    clr_art: [],
                    colors: null,
                    child_colors: null,
                    orders: null,
                    rolls: null,
                    approved: null,
                    shade_approve: null,
                    articles: null,
                    groups: null,
                    widths: null,
                    shades: null,
                    shrinkages: null,
                    remarks: null,
                    files: null,
                },
                pi_info:[],
                order_clr_list:[],
                order_bom_list:[],
                style_clr_list:[],
                order_clr_info:[],
                pi_order_clr_info:[],
                order_list:[],
                rolls: [],
                roll_ids: [],
                roll_mail_checked: [],
                styleFromPi: [],
                orderFromPi: [],
                poFromPi: [],
                shrinkage_sheet: [],
                order: [],
                colors: [],
                colorFromPi: [],
                articles: [],
                articleFromPi: [],
                po: [],
                unitList: [],
                challan_list: [],
                disableGetRollBtn: false,
                disableSaveBtn: false,
                relocationModal: false,
                base_result:[],
                result:[],
                checked_qty: 0,
                measurement_date: null,
                is_wash: 0,
                isMailModalOpen: false,
            };
        },
        // props:['attributes'],
        mounted() {
            //
        },

        created() {
            this.loadAttributes();
        },
        computed: {
            filteredOptions() {
              let options = [];
              const searchQuery = this.filter_modal.search.toLowerCase();
              return this.filter_modal.items.filter(option => option.item.toString().toLowerCase().includes(searchQuery));
            },
            
            total_selected_yds() {
                return this.base_result.rolls.reduce((yds, val) => {
                    if (this.roll_ids.includes(val.roll_no)) {
                        yds += parseFloat(val.act_yds);
                    }
                    return yds;
                }, 0).toFixed(2);

            },
            total_filter_yds() {
                if (typeof this.result.rolls !== 'undefined' && this.result.rolls.length > 0) {
                    return this.result.rolls.reduce((yds, val) => {
                        yds += parseFloat(val.act_yds) || 0;  // Ensure act_yds is a number
                        return yds; // Always return yds
                    }, 0).toFixed(2);
                } else {
                    return '0.00';
                }
            },
            total_filter_count() {
                return this.result?.rolls?.filter(val => val.is_bin === 'No').length || '0';
            },
        },
        methods: {
            openMailDispatchModal() {
                this.isMailModalOpen = true;
            },
            dispatchEmail() {
                if (this.roll_mail_checked.length == 0) {
                    $.notify('Please select at least one roll to dispatch email.', 'error');
                    return;
                } else if (confirm("Are you sure, you want to dispatch the email?")) {
                    let data = {
                        selected_roll_ids: this.roll_mail_checked,
                        'measurement_date': this.measurement_date,
                        'is_wash': this.is_wash
                    };
                    console.log(data);
                    // this.sending = true;
                    axios.post(`/store_inventory/dispatch-email-roll-info`, data)
                        .then(res => {
                            this.sending = false;
                            if (res.status == 200) {
                                // this.dispatchCount = parseInt(this.dispatchCount) + 1;
                                $.notify(res.data.message, res.data.status);
                            }
                            
                            this.isMailModalOpen = false;
                        })
                        .catch(err => {
                            this.sending = false;
                            if (err.response.status == 400) {
                                $.notify(err.response.data.message, err.response.data.status);
                            }
                        });
                }
            },
            loadAttributes() {
                this.pageLoader = true;
                axios.get(`/store_inventory/roll-update-attributes`)
                .then((response) => {
                    if(response.data.type == 'success'){
                        this.attributes = response.data.values;
                        this.unitList = this.attributes.unitList;
                        this.fields.unit_id = this.attributes.unit_id;
                        this.pageLoader = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
            excelDownloadUrl() {
                $('.app-loader').show();
                let rolls = [];
                $.each(this.result.rolls, function(index, val){
                    rolls.push(val.roll_no);
                });
                if(rolls.length > 0){
                    let param = $.param({
                            // unit: this.fields.unit_id,
                            rolls: rolls,
                            // order_data: JSON.stringify(this.result.orderData),
                            order_clr_info: this.result.order_clr_info
                        });

                        console.log({
                            // unit: this.fields.unit_id,
                            rolls: rolls,
                            order_clr_info: this.order_clr_info})
                    http.post(`/store_inventory/challan-roll-excel`, {
                            // unit: this.fields.unit_id,
                            rolls: rolls,
                            order_clr_info: this.order_clr_info
                        })
                        .then(res => {
                            $('.app-loader').hide();
                        })
                        .catch(err => {
                            $('.app-loader').hide()
                        });

                    // return `challan-roll-excel?${param}`;
                }

                return false
            },
            onChallanSearch(search, loading) {
                if(this.fields.unit_id == null){
                    $.notify('Unit can not be null', 'error');
                    return ;
                }
                if (search.length && search.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.challan_list = [];
                        axios.get(`/store_inventory/challan-invoice-seach?search_text=${search}&unit_id=${this.fields.unit_id}`)
                            .then((response) => {
                                this.challan_list = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            setData()
            {
                // this.fields.gate_in_ids = this.challan.gi_id;
                // this.fields.challan_no = this.challan.challan_no;
            },
            async getAllRolls() {
                if(this.challans.length == 0){
                    $.notify('No challan selected, please make sure it', 'error');
                    return;
                }
                this.resultFlag = false;
                this.itemLoading = true;
                this.disableGetRollBtn = true;
                // this.base_result = [];
                // this.result = [];
                await axios.get(this.url+'/store_inventory/challan-roll-info', {
                        params: {'challans':this.challans, 'unit_id': this.fields.unit_id}
                    })
                    .then(response => {
                        // console.log(response.data)
                        this.resultFlag = true;
                        if(response.data.type === 'success'){
                            this.disableGetRollBtn = false;
                            this.roll_ids = [];
                            this.base_result = response.data.values;
                            this.shrinkage_sheet = response.data.shrinkage_sheet;
                            this.pi_info = response.data.pi_info;
                            this.order_clr_info = response.data.order_clr_info;
                            this.pi_order_clr_info = response.data.pi_order_clr_info;
                            this.order_list = response.data.order_list;
                            this.result = JSON.parse(JSON.stringify(this.base_result));
                            this.onChangeSearch();
                            this.itemLoading = false;
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                        $('.app-loader').hide();
                    })
                    .finally(error => {
                        this.disableGetRollBtn = false;
                        $('.app-loader').hide();
                    })
            },
            async onChangeSearch(){
                let flag = 0;
                if(this.search.colors != null){
                    flag = 1;
                }else if(this.search.clr_art != null && this.search.clr_art.length > 0){
                    flag = 1;
                }else if(this.search.child_colors != null){
                    flag = 1;
                }else if(this.search.approved != null){
                    flag = 1;
                }else if(this.search.shade_approve != null){
                    flag = 1;
                }else if(this.search.orders != null){
                    flag = 1;
                }else if(this.search.shrinkages != null){
                    flag = 1;
                }else if(this.search.shades != null){
                    flag = 1;
                }else if(this.search.articles != null){
                    flag = 1;
                }else if(this.search.groups != null){
                    flag = 1;
                }else if(this.search.widths != null){
                    flag = 1;
                }else if(this.search.remarks != null){
                    flag = 1;
                }else if(this.search.files != null){
                    flag = 1;
                }else if(this.search.rolls != null){
                    flag = 1;
                }
                if (flag === 1) {
                    $('.app-loader').show();
                    // let selectedRoll = [];
                    // $.each(this.rolls, function(index, val){
                    //     selectedRoll.push(val.roll_no);
                    // });
                    let data = {
                        search: this.search,
                        rolls: this.base_result.rolls,
                        order_list: this.base_result.orderData,
                        selected_rolls: this.roll_ids,
                    };
                    await axios.post(this.url+'/store_inventory/challan-filter-roll-info', data)
                    .then(response => {
                        // console.log(this.search)
                        if(response.data.type === 'success'){
                            this.result.rolls = response.data.values.rolls;
                            this.checkStatus();
                            this.result.shrinkageWiseRoll = response.data.values.shrinkageWiseRoll;
                            this.result.roll_summary = response.data.values.roll_summary;
                            this.result.colorList = response.data.values.colorList;

                            if(this.search.orders == null || this.search.orders.length == 0){
                                this.result.orderList = response.data.values.orderList
                            }
                            if(this.search.approved == null || this.search.approved.length == 0){
                                this.result.approvalList = response.data.values.approvalList
                            }
                            if(this.search.shade_approve == null || this.search.shade_approve.length == 0){
                                this.result.shadeApprovalList = response.data.values.shadeApprovalList
                            }
                            if(this.search.rolls == null || this.search.rolls.length == 0){
                                this.result.rollList = response.data.values.rollList
                            }
                            if(this.search.shrinkages == null || this.search.shrinkages.length == 0){
                                this.result.shrinkageList = response.data.values.shrinkageList
                            }
                            if(this.search.shades == null || this.search.shades.length == 0){
                                this.result.shadeList = response.data.values.shadeList
                            }
                            if(this.search.widths == null || this.search.widths.length == 0){
                                this.result.widthList = response.data.values.widthList
                            }
                            if(this.search.articles == null || this.search.articles.length == 0){
                                this.result.articleList = response.data.values.articleList
                            }
                            if(this.search.groups == null || this.search.groups.length == 0){
                                this.result.groupList = response.data.values.groupList
                            }
                            if(this.search.remarks == null || this.search.remarks.length == 0){
                                this.result.remarksList = response.data.values.remarksList
                            }
                            if(this.search.files == null || this.search.files.length == 0){
                                this.result.filesList = response.data.values.filesList
                            }
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                        $('.app-loader').hide();
                    })
                    .finally(error => {
                        $('.app-loader').hide();
                        // this.disableGetRollBtn = false;
                    })
                }
                
            },
            async approvedUpdate(shadeApprove = false){
                let concent = confirm("Are you sure you want to approve the order roll?");
                if (concent) {
                    $('.app-loader').show();
                    let data = {
                        selected_roll_ids: this.roll_ids,
                        rolls: this.base_result.rolls,
                        fields: this.fields,
                        order_clr_data: this.order_clr_info,
                        shade_approval: shadeApprove,
                    };
                    await http.post('store_inventory/challan-roll-approved', data)
                    .then(response => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            this.rolls = [];
                            // this.roll_ids = [];
                            this.getAllRolls();
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
            },
            async formSubmit(){
                if(this.fields.order_id != null && (this.fields.clr_id == null && this.fields.stl_clr_id == null)){
                    $.notify('Order Color can not be null!', 'error');
                    return;
                }
                let concent = confirm("Are you sure you want to update?");
                if (concent) {
                    $('.app-loader').show();
                    let data = {
                        selected_roll_ids: this.roll_ids,
                        rolls: this.base_result.rolls,
                        fields: this.fields,
                        order_data: this.base_result.orderData,
                        pi_info: this.pi_info
                    };
                    await http.post('store_inventory/challan-roll-update', data)
                    .then(response => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            this.rolls = [];
                            this.resetFilter();
                            this.getAllRolls();
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
            },
            onChangeOrd(){
                this.order_clr_list = [];
                this.style_clr_list = [];
                this.fields.clr_id = null;
                this.fields.stl_clr_id = null;
                if(this.fields.order_id != null){
                    let ordId = this.fields.order_id;
                    this.order_clr_list = this.order_clr_info[ordId].clr_info;
                    this.style_clr_list = this.order_clr_info[ordId].stl_clr_info;
                }
            },
            /*onChangeClr() {
                // console.log(this.fields)
                this.order_bom_list = [];
                this.fields.ord_item = null;
                const { order_id, clr_id, stl_clr_id } = this.fields;
                const clrId = clr_id ?? stl_clr_id;

                if (!clrId) return;

                const bomInfo = this.pi_info.find(
                  ({ order_id: oId, clr_id: cId }) => oId === order_id && cId === clrId
                );
                // console.log(bomInfo)
                if (bomInfo && typeof bomInfo.item_id !== 'undefined' && typeof bomInfo.bom_id !== 'undefined') {
                  Object.assign(this.fields, {
                    auto_item: true,
                    item_id: bomInfo.item_id,
                    bom_id: bomInfo.bom_id
                  });
                  return;
                }

                const bomData = this.order_clr_info?.[order_id]?.bom_info;

                this.order_bom_list = Array.isArray(bomData)
                  ? bomData
                  : bomData
                    ? [bomData]
                    : [];

                if (this.order_bom_list.length === 1) {
                  const [{ item_id, bom_id, order_id, item_name }] = this.order_bom_list;
                  this.fields.item_id = item_id;
                  this.fields.bom_id = bom_id;
                  this.fields.ord_item = {
                    item_id: item_id,
                    bom_id: bom_id,
                    order_id: order_id,
                    item_name: item_name,
                  }
                } else {
                  this.fields.item_id = null;
                  this.fields.bom_id = null;
                }

                this.fields.auto_item = false;

            },*/
            onChangeClr() {
              // Reset dependent state
              this.order_bom_list = [];
              this.fields.ord_item = null;

              const { order_id, clr_id, stl_clr_id } = this.fields;
              const clrId = clr_id ?? stl_clr_id;

              if (!order_id || !clrId) {
                this.fields.item_id = null;
                this.fields.bom_id = null;
                this.fields.auto_item = false;
                return;
              }

              //  Try to auto-resolve from PI info
              const bomInfo = this.pi_info?.find(
                ({ order_id: oId, clr_id: cId }) => oId === order_id && cId === clrId
              );

              if (bomInfo?.item_id && bomInfo?.bom_id) {
                Object.assign(this.fields, {
                  auto_item: true,
                  item_id: bomInfo.item_id,
                  bom_id: bomInfo.bom_id,
                  ord_item: {
                    item_id: bomInfo.item_id,
                    bom_id: bomInfo.bom_id,
                    order_id: order_id,
                    item_name: bomInfo.item_name ?? null,
                  }
                });
                return;
              }

              //  Load BOM list from order → color info
              const bomData = this.order_clr_info?.[order_id]?.bom_info;

              this.order_bom_list = Array.isArray(bomData)
                ? bomData
                : bomData
                  ? [bomData]
                  : [];

              // Auto-select if only one BOM exists
              if (this.order_bom_list.length === 1) {
                const [{ item_id, bom_id, item_name }] = this.order_bom_list;

                Object.assign(this.fields, {
                  item_id,
                  bom_id,
                  ord_item: {
                    item_id,
                    bom_id,
                    order_id,
                    item_name,
                  },
                  auto_item: false,
                });
              } else {
                Object.assign(this.fields, {
                  item_id: null,
                  bom_id: null,
                  auto_item: false,
                });
              }
            },
            onChangeItem() {
                if(this.fields.ord_item) {
                    this.fields.item_id = this.fields.ord_item.item_id;
                    this.fields.bom_id = this.fields.ord_item.bom_id;
                } else {
                    this.fields.item_id = null;
                    this.fields.bom_id = null;
                }
            },
            resetFilter(){
                this.fields.order_id = null;
                this.fields.clr_id = null;
                this.fields.stl_clr_id = null;
                this.fields.shrinkage_group = null;
                this.fields.shade = null;
                this.fields.group = null;
                this.fields.remarks = null;
            },
            async excelDownload(){
                $('.app-loader').show();
                let rolls = [];
                $.each(this.result.rolls, function(index, val){
                    rolls.push(val.roll_no);
                });
                if(rolls.length > 0){
                    await http.get('store_inventory/challan-roll-excel', {
                        params: {
                            fields: this.fields,
                            rolls: rolls,
                            order_data: JSON.stringify(this.result.orderData)
                        }
                    })
                    .then(response => {
                        $('.app-loader').hide(); 
                        console.log(response.data)
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
            },
            onChangeRoll(event, roll){
                if (event.target.checked) {
                    this.roll_ids.push(roll.roll_no);
                }else{
                    const index = this.roll_ids.indexOf(roll.roll_no);
                    if (index !== -1) {
                        this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                    }
                }
                this.checkStatus()
            },
            
            onChangeRollForMail(event, roll) {
                if (event.target.checked) {
                    this.roll_mail_checked.push(roll.roll_no);
                } else {
                    const index = this.roll_mail_checked.indexOf(roll.roll_no);
                    if (index !== -1) {
                        this.roll_mail_checked.splice(index, 1); // Remove unchecked item from this.rolls
                    }
                }
                // this.checkStatus()
            },
            checkAll(event) {
                if (event.target.checked) {
                    // User is checking all items
                    this.isCheckAll = true;
                    this.result.rolls.forEach((item) => {
                        if ((item.is_bin === 'No' || item.is_shade_approve != '1') && !item.checked) {
                            item.checked = true;
                            if (!this.roll_ids.includes(item.roll_no)) {
                                this.roll_ids.push(item.roll_no);
                            }
                        }
                    });
                } else {
                    // User is unchecking all items
                    this.isCheckAll = false;
                    this.result.rolls.forEach((item) => {
                        if (item.checked) {
                            item.checked = false;
                            const index = this.roll_ids.indexOf(item.roll_no);
                            if (index !== -1) {
                                this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                            }
                        }
                    });
                }
            },
            checkAllMail(event) {
                if (event.target.checked) {
                    // User is checking all items
                    this.isCheckAllMail = true;
                    this.result.rolls.forEach((item) => {
                        // if ((item.is_bin === 'No' || item.is_shade_approve != '1') && !item.checked) {
                            item.mail_checked = true;
                            if (!this.roll_mail_checked.includes(item.roll_no)) {
                                this.roll_mail_checked.push(item.roll_no);
                            }
                        // }
                    });
                } else {
                    // User is unchecking all items
                    this.isCheckAllMail = false;
                    this.result.rolls.forEach((item) => {
                        if (item.mail_checked) {
                            item.mail_checked = false;
                            const index = this.roll_mail_checked.indexOf(item.roll_no);
                            if (index !== -1) {
                                this.roll_mail_checked.splice(index, 1); // Remove unchecked item from this.rolls
                            }
                        }
                    });
                }
            },
            checkStatus(){
                this.isCheckAll = this.result.rolls.every(item => item.checked);
            },
            onClickOrderInclude(ordId){
                this.set_bucket = {
                    master_order_id: ordId,
                    order_list: [],
                    order: null
                };
                $('#bucket-details').modal('show');
            },
            async onClickSetBucket(){
                if(this.set_bucket.order == null || this.set_bucket.master_order_id == null){
                    $.notify('Order can not be null!', 'error');
                    return;
                }
                let concent = confirm("Are you sure you want to update?");
                if (concent) {
                    // $('.app-loader').show();
                    await http.post('merch/order-ref-include', this.set_bucket)
                    .then(response => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            this.set_bucket = {
                                master_order_id: null,
                                order_list: [],
                                order: null
                            };
                            $('#bucket-details').modal('hide');
                            this.getAllRolls();
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
            },
            onOrderSearch(search, loading) { 
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.set_bucket.order_list = [];

                        axios.get(`/merch/search/buyer-order-info-list?search_text=${search}&b_id=${this.challans[0].b_id}`)
                            .then((response) => {
                                // console.log(response);
                                this.set_bucket.order_list = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            toggleFilterModal(column = "", itemData = [], event = null) {
                this.showFilterModal = !this.showFilterModal;

                if (this.showFilterModal) {
                    // Prepare filter modal and set initial loader state
                    this.filter_modal = {
                        ...this.filter_modal,
                        loader: true,
                        column: column,
                    };

                    // Default to empty array if the column is not found in search
                    const search_column = Array.isArray(this.search[column]) ? this.search[column] : [];

                    // Check if itemData is a valid array, map values accordingly
                    const itemList = Array.isArray(itemData) 
                        ? itemData.map(val => ({
                            item: val,
                            checked: search_column.includes(val),
                        }))
                        : [];

                    // Set selected items and items list in the modal
                    this.filter_modal = {
                        ...this.filter_modal,
                        selected: search_column,
                        items: itemList,
                    };

                    // Adjust modal position based on the filter icon's position if event is passed
                    if (event) {
                        const rect = event.target.getBoundingClientRect();
                        const modalOffsetX = 10; // Adjust horizontal position
                        const modalOffsetY = 20; // Adjust vertical position
                        const modalWidth = 250;
                        // let left = rect.left + window.scrollX;
                        // left = left - 170;
                        let left = rect.left + window.scrollX;
                        
                        if ((rect.left + modalWidth + modalOffsetX) > window.innerWidth) {
                            left = left - modalWidth - modalOffsetX - 30; // Align modal to the right edge
                        }else{
                            left = left - 170;
                        }
                        if (left < 0) {
                            left = modalOffsetX; // Push modal away from the left edge
                        }
                        
                        this.modalPosition = {
                            top: rect.bottom + modalOffsetY + window.scrollY - 10,  // Accurate Y position
                            // left: rect.left + modalOffsetX + window.scrollX - 180,  // Accurate X position
                            left: left,  // Accurate X position
                        };
                    }
                } else {
                    // Reset modal state when closing
                    this.resetFilterModal();
                }

                // Ensure loader is turned off after the modal has loaded
                this.filter_modal.loader = false;
            },

            toggleSelectAll(event, category, value = null) {
                if(category == 'single'){
                    if (event.target.checked) {
                        this.filter_modal.selected.push(value);
                    }else{
                        const index = this.filter_modal.selected.indexOf(value);
                        if (index !== -1) {
                            this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.rolls
                        }
                    }
                }else{
                    if (event.target.checked) {
                        // User is checking all items
                        this.filter_modal.select_all = true;
                        this.filteredOptions.forEach((item) => {
                            if (!item.checked) {
                                item.checked = true;
                                if (!this.filter_modal.selected.includes(item.item)) {
                                    this.filter_modal.selected.push(item.item);
                                }
                            }
                        });
                    } else {
                        // User is unchecking all items
                        this.filter_modal.select_all = false;
                        this.filteredOptions.forEach((item) => {
                            if (item.checked) {
                                item.checked = false;
                                const index = this.filter_modal.selected.indexOf(item.item);
                                if (index !== -1) {
                                    this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.rolls
                                }
                            }
                        });
                    }
                }
            },
            applyFilter() {
                let selectedItem = Array.isArray(this.filter_modal.selected) ? this.filter_modal.selected : [];
                let column = this.filter_modal.column;
                this.search[column] = selectedItem;
                this.onChangeSearch();
                this.showFilterModal = false;
                this.resetFilterModal();
            },
            resetFilterModal(){
                this.filter_modal = {
                    loader: false,
                    column: '',
                    search: '',
                    select_all: false,
                    items: [],
                    selected: [],
                };
            },
        },
    };
</script>
<style scoped>
    .panel{
        margin-bottom: 5px;
        margin-top: 5px;
    }
    .fixed_making{
        height: calc(60vh);
        overflow: auto;
    }
    .form-group {
        margin-bottom: 5px;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .pa-5{
        padding: 5px !important;
    }
    .pa-7{
        padding: 7px !important;
    }
    .v-select-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .v-select-list {
        z-index: 9999;
    }

    /* General modal styling */
    .filter-modal {
      position: absolute;
      background-color: white;
      border: 1px solid #ccc;
      padding: 20px;
      width: 250px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      border-radius: 4px;
    }

    .filter-modal-content {
      display: flex;
      flex-direction: column;
    }

    .search-container {
      margin-bottom: 10px;
    }

    .search-input {
      width: 100%;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .filter-option {
      margin-bottom: 10px;
      display: flex;
      align-items: center;
    }

    .filter-option input {
      margin-right: 10px;
    }

    .select-all {
      margin-bottom: 10px;
    }

    .filter-action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .filter-option label{
        margin-bottom: 0px;
    }
    .color-primary {
        background: #b0d4f1;
        color: #000000;
        border: #87c9ff;
    }
    .color-success{
        background:#c7eed8;
        color: #fff;
        border-color: #98dfb6;
    }
    .color-warning{
        background:#ffed4a;
        color: #fff;
        border-color: #ffed4a;
    }
</style>
