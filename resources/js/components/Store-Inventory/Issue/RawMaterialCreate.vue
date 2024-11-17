<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col pb-0">
                        <div class="row mb-1" style="background-color: #eeeeee; border-radius: 5px;">
                            <div class="col-9">
                                <p><b>BUYER NAME :</b>&nbsp;{{attributes.requisition.buyer_name}}</p>
                                <p><b>STYLE : </b> &nbsp;{{attributes.requisition.style_no}}</p>
                                <p><b>ORDER NO : </b> &nbsp;{{attributes.requisition.order_code}}</p>
                                <p><b>GROUP Qty : </b> &nbsp;{{ attributes.requisition.group_qty }}</p>
                            </div>
                            <div class="col-3 text-right">
                                
                                <p><b>REQ#NO :</b> &nbsp;{{attributes.requisition.requisition_no}}</p>
                                <p><b>REQ#BY :</b> &nbsp;{{attributes.requisition.created_name}}</p>
                                <p><b>REVIEW#BY :</b> &nbsp;{{attributes.requisition.approve_name}}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="panel panel-info border-panel" v-if="attributes.requisition">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-2">Issue Details</div>
                    <div class="col-2">
                        <a class="btn btn-xs btn-outline-success" @click="onClickRollDetails()"><i class="fa fa-list"></i> Roll info</a>
                    </div>
                    <div class="col-8">
                        <p class="text-center"><b>Requisition For - {{ attributes.requisition.requisition_category }}, {{ attributes.requisition.requisition_item }}</b></p>
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div>
                    <div class="panel border-1">
                        <div class="panel-body pb-0" :class="attributes.requisition.details.length > 5?'fixed_making':''">
                            <div class="row ">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                    <thead class="top_fixed_area">
                                        <tr class="text-center active ">
                                            <!-- <th class="vertical-align" width="120">Item</th> -->
                                            <th class="vertical-align" width="250">Item Description</th>
                                            <!-- <th class="vertical-align" width="120">UOM</th> -->
                                            <!-- <th class="vertical-align" width="100">Article</th> -->
                                            <th class="vertical-align" width="100">Garment Qty</th>
                                            <th class="vertical-align" width="80">Receive Qty</th>
                                            <th class="vertical-align" width="80">
                                                <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Consumption">Cons.</a>
                                            </th>
                                            <th class="vertical-align" width="80">
                                                <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="App Consumption">App Cons.</a>
                                            </th>
                                            <th class="vertical-align" width="80">
                                                Shrinkage, Width
                                            </th>
                                            <th v-if="attributes.requisition.requisition_type == 4">
                                                Shade
                                            </th>
                                            <th class="vertical-align" width="80">Total Required</th>
                                            
                                            <th class="vertical-align" width="80">Approved Qty</th>
                                            <th class="vertical-align" width="80">Partial Issued</th>
                                            <th class="vertical-align" width="100">Issue Inventory</th>
                                            <th class="vertical-align" width="100">Issue Stock</th>
                                            <th class="vertical-align" width="80">Total Issued</th>
                                            <th class="vertical-align" width="100">Inventory</th>
                                            <th class="vertical-align" width="100">Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody class="xyz-body">
                                        
                                        <template v-for="(value, i) in attributes.requisition.details">
                                            <tr>
                                                <!-- <td>{{ value.item_name }}</td> -->
                                                <td v-html="value.description"></td>
                                                <!-- <td>{{ value.art_name }}</td> -->
                                                <td>
                                                    {{ value.garment_qty }} 
                                                    <!-- <input type="number" step="any" v-model="value.garment_qty" class="form-control cursor-pointer" @input="onChangeReq(value)"> -->
                                                </td>
                                                <td> {{ value.receive_qty }}</td>
                                                <td>{{ value.unit_consumption }}</td>
                                                <td :class="value.approved_consumption > 0?'table-success':'table-warning'">
                                                    {{ value.approved_consumption }}
                                                </td>
                                                <td>SG#{{ value.shrinkage }}, W#{{ value.width }}</td>
                                                <td v-if="attributes.requisition.requisition_type == 4">
                                                    SHADE#{{ value.shade }}
                                                </td>
                                                <td>
                                                    {{ value.total_require_qty }}
                                                    <span v-if="attributes.requisition.requisition_type == 4 || attributes.requisition.requisition_type == 3">Roll</span> <span v-else>
                                                        {{ value.uom_name }}
                                                    </span>
                                                </td>
                                                
                                                <td> {{ value.require_qty }}</td>
                                                <td> {{ value.already_issue }}</td>
                                                <td class="text-center">
                                                    <p v-if="value.require_qty == 0 || value.qty == 0">-</p>
                                                    <div v-else class="info-box1 has-float-text">
                                                        <a @click="onClickIssue(value, i, 'inventory', 'issue_qty')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll" class="number fwb">{{ value.issue_qty }}</a>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <p v-if="value.require_qty == 0 || value.stock == 0">-</p>
                                                    <div v-else class="info-box1 has-float-text">
                                                        <a @click="onClickIssue(value, i, 'stock', 'issue_stock')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll" class="number fwb">{{ value.issue_stock }}</a>
                                                    </div>
                                                </td>
                                                <td>{{ parseFloat(parseFloat(value.issued_qty)+parseFloat(value.issued_stock)).toFixed(2) }} {{ value.uom_name }}</td>
                                                <td>{{ value.qty }} {{ value.uom_name }}</td>
                                                <td>{{ value.stock }} {{ value.uom_name }}</td>
                                                <!-- <td class="table-warning">
                                                    <input type="text" step="any" v-model="value.issue_qty" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()" :readonly="value.require_qty == 0 || value.qty == 0">
                                                </td>
                                                <td class="table-warning">
                                                    <input type="text" step="any" v-model="value.issue_stock" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()" :readonly="value.require_qty == 0 || value.stock == 0">
                                                </td> -->
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        
                        <div class='row'>
                            <div class='col-sm-3 pr-0'>
                                <div class="form-group has-float-label mb-0">
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="1"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div>
                            <div class='col-sm-9'>
                                <div class='row'>
                                    
                                    <div class="col-md-4 pr-0 pb-0">
                                        <div class="form-group m-0 has-float-label select-search-group has-required">
                                            <v-select v-model="fields.employee_id" :options="employees" label="name" :reduce="employee=>employee.id" id="employee_id" @search="onSearch" placeholder="Type to search employee ...">
                                                <template slot="no-options">
                                                Type to search employee ...
                                                </template>
                                            </v-select>
                                            <label for="employee_id">Employee ID</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-2 pr-0 pb-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.issue_date" required>
                                            <label for="issueDate"> Issue Date</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pb-0">
                                        <div class="form-group has-required has-float-label">
                                            <div class="info-box1 has-float-text">
                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Yds" class="number fwb">{{ total_yds }}</a> 
                                                <p >Total Yds</p>
                                            </div>
                                        </div>
                                    </div>
                                     <!-- <div class="col-sm-2 pb-0">
                                        <div class="form-group has-required has-float-label">
                                            <div class="info-box1 has-float-text">
                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Rolls" class="number fwb">{{ total_rolls }}</a> 
                                                <p >Total Rolls</p>
                                            </div>
                                        </div>
                                    </div> -->
                                    
                                    <div class='col-sm-2 pr0 pb-0'>
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-0">
                                    <div class="col pt-1">
                                        <div v-if="attributes.requisition.remarks != ''" class="comment">
                                            <h5 class="fwb">Remarks: {{ attributes.requisition.remarks }}</h5>
                                        </div>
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
                <h4 v-if="fields.unit_id === ''" class="text-center text-red">Please Select Unit </h4>
                <h4 v-else-if="fields.buyer_id === ''" class="text-center text-red">Please Select Buyer </h4>
                <h4 v-else-if="fields.order_id === ''" class="text-center text-red">Please Select Order </h4>
                <h4 v-else class="text-center text-red">Please Select items for issue </h4>
            </div>
        </div>
        <!-- search load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-4 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Requisition Info </h5>
                        </div>
                        <div class="col-4 p-0 text-center">
                             <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" >
                                      <i class="las la-print"></i>
                                  </button>
                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <!-- <div class="icon-input">
                                <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                <i class="fa fa-search"></i>
                            </div> -->
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="h-min-400">
                      <div class="modal-content-result" id="content-result-common">
                        <div v-if="itemLoading" class="animationLoading">
                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                        </div>
                        <div v-else class="item_section" id="printArea">
                            <div class="panel">
                                <div class="panel-body pl-0 pr-0">
                                    
                                    <div class="headline">
                                        <h4>Requisition - {{ attributes.requisition.requisition_no }}, Order - {{ attributes.requisition.order_code }}, Requisition Qty - {{ attributes.requisition.requisition_qty }}, Group Qty - {{ attributes.requisition.group_qty }}</h4>
                                    </div>
                                    <hr>
                                    <!-- <table class="table table-bordered table-fixed table-head table-quick mb-0" id="itemList" style= "width:100%">
                                        <tr>
                                            <td><b>Requisition Date: </b></td>
                                            <td>{{ attributes.requisition.requisition_date }}</td>
                                            <td><b>Printed Date: </b></td>
                                            <td>{{ attributes.current_date }}</td>
                                        </tr>
                                    </table> -->
                                    <div class="panel">
                                        <div class="panel-headline">
                                            
                                        </div>
                                        <div class="panel-body">
                                            <table v-for="(r, rk) in attributes.roll_color_wise" class="table table-bordered table-fixed table-head table-quick mb-0 page-break mb-5" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <th>Requisition Date</th>
                                                        <td colspan="4">: {{ attributes.requisition.requisition_date }}</td>
                                                        <th colspan="2">Printed Date</th>
                                                        <td colspan="4">: {{ attributes.current_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Buyer</th>
                                                        <td colspan="4">: {{ r.summary.buyer }}</td>
                                                        <th colspan="2">Order Gmt. Qty.</th>
                                                        <td colspan="4">: {{ r.summary.order_qty }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>PC9/ Style</th>
                                                        <td colspan="4">: {{ r.summary.pc9 }}/ {{ r.summary.style }}</td>
                                                        <th colspan="2">Order Ex. Fty.</th>
                                                        <td colspan="4">: {{ r.summary.order_ex_fty }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Orders</th>
                                                        <td colspan="4">: {{ r.summary.order }}</td>
                                                        <th colspan="2">PI</th>
                                                        <td colspan="4">: {{ r.summary.pis }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Invoice</th>
                                                        <td colspan="4">: {{ r.summary.challan_no }}</td>
                                                        <th colspan="2">Package</th>
                                                        <td colspan="4">: {{ r.summary.package }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Color</th>
                                                        <td colspan="4">: {{ r.summary.color }}</td>
                                                        <th colspan="2">Supplier</th>
                                                        <td colspan="4">: {{ r.summary.supplier }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: center;" width="10%">Cutting request</th>
                                                        <th style="text-align: center;" width="10%">ERP Roll</th>
                                                        <th style="text-align: center;" width="5%">Sup Roll</th>
                                                        <th style="text-align: center;" width="20%">Color</th>
                                                        <th style="text-align: center;" width="5%">Qty (Yds.)</th>
                                                        <th style="text-align: center;" width="5%">Qty (Mtr.)</th>
                                                        <th style="text-align: center;" width="10%">Shrinkage</th>
                                                        <th style="text-align: center;" width="5%">Shade</th>
                                                        <th style="text-align: center;" width="5%">Width</th>
                                                        <th style="text-align: center;" width="10%">Package</th>
                                                        <th style="text-align: center;" width="20%">Bin</th>
                                                    </tr>
                                                    <tr v-for="(roll, k) in r.rolls" :key="k">
                                                        <td style="text-align: center;">{{ roll.cutting_req }}</td>
                                                        <td style="text-align: center;">{{ roll.roll_no }}</td>
                                                        <td style="text-align: center;">{{ roll.sup_roll_no }}</td>
                                                        <td style="text-align: center;">{{ roll.color.split(" (")[0] }}</td>
                                                        <td style="text-align: center;">{{ roll.remaining_qty }}</td>
                                                        <td style="text-align: center;">{{ numberFormat(parseFloat(roll.remaining_qty) * 0.9144, '2', '.', ',') }}</td>
                                                        <td style="text-align: center;">{{ roll.shrinkage_group }}</td>
                                                        <td style="text-align: center;">{{ roll.shade }}</td>
                                                        <td style="text-align: center;">{{ roll.fab_width }}</td>
                                                        <td style="text-align: center;">{{ roll.package }}</td>
                                                        <td style="text-align: center;">
                                                            {{ roll.relaxation_status == '2' && roll.roll_stage == '1' ? 'Already Issued for Relaxation' : '' }}
                                                            {{ roll.relaxation_status != '2' && roll.roll_stage == '1' ? 'Inventory' : '' }}
                                                            {{ roll.relaxation_status == '2' && roll.roll_stage == '2' ? 'Already Issued for Relaxation' : '' }}
                                                            {{ roll.relaxation_status != '2' && roll.roll_stage == '2' ? 'Stock' : '' }}
                                                            {{ roll.relaxation_status == '2' && roll.roll_stage == '3' ? 'Already Issued for Relaxation' : '' }}
                                                            {{ roll.relaxation_status != '2' && roll.roll_stage == '3' ? 'Leftover' : '' }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <!-- <table class="table table-bordered table-fixed table-head table-quick mb-0" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <th>Requisition Date</th>
                                                        <td colspan="4">: {{ attributes.requisition.requisition_date }}</td>
                                                        <th colspan="2">Printed Date</th>
                                                        <td colspan="4">: {{ attributes.current_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Buyer</th>
                                                        <td colspan="4">: {{ attributes.summary.buyer }}</td>
                                                        <th colspan="2">Order Gmt. Qty.</th>
                                                        <td colspan="4">: {{ attributes.summary.order_qty }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>PC9/ Style</th>
                                                        <td colspan="4">: {{ attributes.summary.pc9 }}/ {{ attributes.summary.style }}</td>
                                                        <th colspan="2">Order Ex. Fty.</th>
                                                        <td colspan="4">: {{ attributes.summary.order_ex_fty }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Orders</th>
                                                        <td colspan="4">: {{ attributes.summary.order }}</td>
                                                        <th colspan="2">PI</th>
                                                        <td colspan="4">: {{ attributes.summary.pis }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Invoice</th>
                                                        <td colspan="4">: {{ attributes.summary.challan_no }}</td>
                                                        <th colspan="2">Package</th>
                                                        <td colspan="4">: {{ attributes.summary.package }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Color</th>
                                                        <td colspan="4">: {{ attributes.summary.color }}</td>
                                                        <th colspan="2">Supplier</th>
                                                        <td colspan="4">: {{ attributes.summary.supplier }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: center;" width="10%">Cutting request</th>
                                                        <th style="text-align: center;" width="10%">ERP Roll</th>
                                                        <th style="text-align: center;" width="5%">Sup Roll</th>
                                                        <th style="text-align: center;" width="20%">Color</th>
                                                        <th style="text-align: center;" width="5%">Qty (Yds.)</th>
                                                        <th style="text-align: center;" width="5%">Qty (Mtr.)</th>
                                                        <th style="text-align: center;" width="10%">Shrinkage</th>
                                                        <th style="text-align: center;" width="5%">Shade</th>
                                                        <th style="text-align: center;" width="5%">Width</th>
                                                        <th style="text-align: center;" width="10%">Package</th>
                                                        <th style="text-align: center;" width="20%">Bin</th>
                                                    </tr>
                                                    <tr v-for="(roll, k) in attributes.rolls" :key="k">
                                                        <td style="text-align: center;">{{ roll.cutting_req }}</td>
                                                        <td style="text-align: center;">{{ roll.roll_no }}</td>
                                                        <td style="text-align: center;">{{ roll.sup_roll_no }}</td>
                                                        <td style="text-align: center;">{{ roll.color.split(" (")[0] }}</td>
                                                        <td style="text-align: center;">{{ roll.remaining_qty }}</td>
                                                        <td style="text-align: center;">{{ numberFormat(parseFloat(roll.remaining_qty) * 0.9144, '2', '.', ',') }}</td>
                                                        <td style="text-align: center;">{{ roll.shrinkage_group }}</td>
                                                        <td style="text-align: center;">{{ roll.shade }}</td>
                                                        <td style="text-align: center;">{{ roll.fab_width }}</td>
                                                        <td style="text-align: center;">{{ roll.package }}</td>
                                                        <td style="text-align: center;">
                                                            {{ roll.relaxation_status == '2' && roll.roll_stage == '1' ? 'Already Issued for Relaxation' : '' }}
                                                            {{ roll.relaxation_status != '2' && roll.roll_stage == '1' ? 'Inventory' : '' }}
                                                            {{ roll.relaxation_status == '2' && roll.roll_stage == '2' ? 'Already Issued for Relaxation' : '' }}
                                                            {{ roll.relaxation_status != '2' && roll.roll_stage == '2' ? 'Stock' : '' }}
                                                            {{ roll.relaxation_status == '2' && roll.roll_stage == '3' ? 'Already Issued for Relaxation' : '' }}
                                                            {{ roll.relaxation_status != '2' && roll.roll_stage == '3' ? 'Leftover' : '' }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table> -->
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div style="display: flex; justify-content: center;">
                        
                    </div>
                    <div style="display: flex; justify-content: center;">
                        
                    </div>
                  <div class="inner_buttons">
                    <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                  </div>
                </div>
            </div>
          </div>
        </div>
        <!--  -->
        <div class="modal fade apps-modal apps-data-modal" id="sizeQtyModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;left:5%;width: 55%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Roll Info</h4>
                        <hr>
                        <div class="item_section row">
                            <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" v-model="roll_info.checked" style="width:20px; height: 20px;" @change="onChangeCheckAll()">
                                            </th>
                                            <th>Roll</th>
                                            <th>Shrinkage</th>
                                            <th>Width</th>
                                            <th>Shade</th>
                                            <th>Qty</th>
                                            <th>Remaining</th>
                                            <th>Cutting request</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="roll in roll_info.data">
                                            <tr :class="roll.relaxation_status == '2'?'table-warning':''">
                                                <td>
                                                    <input type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.id" style="width:20px; height: 20px;" @change="onChangeCheckRoll('single')">
                                                </td>
                                                <td>{{ roll.roll }}</td>
                                                <td>{{ roll.shrinkage_group }}</td>
                                                <td>{{ roll.fab_width }}</td>
                                                <td>{{ roll.shade }}</td>
                                                <td>{{ roll.qty }}</td>
                                                <td>{{ roll.remaining_qty }}</td>
                                                <td>{{ roll.cutting_selected }} {{ roll.relaxation_status == '2'?' - relaxation':''}}</td>
                                            </tr>
                                        </template>
                                        <tr v-if="roll_info.data.length === 0">
                                            <td colspan="8" class="text-center">No roll found!</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div> 
                        <hr>
                        <div class="row">
                            <div class="col">
                                <div class="info-box1 has-float-text">
                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Qty"  class="number">{{ total_roll_yds(roll_info.data) }}</a>
                                    <p>Total Yds</p>
                                </div>
                            </div>
                            <div class="col pl-0">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="okModal"> <i class="fa fa-check"></i> OK &nbsp; </button> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    import { range } from "lodash";
import { VueAutosuggest } from "vue-autosuggest";
    export default {
        name: "RawIssueCreate",
        components: { VueAutosuggest },
        data() {
            return {
                url: window.location.origin,
                order_list:[],
                clr_list:[],
                items:[],
                errors:{},
                fields:{
                    unit_id:"",
                    order_id:"",
                    ref_order_id:"",
                    style_id:"",
                    buyer_id:"",
                    remarks:"",
                    stl_no:"",
                    issue_date: '',
                    floor_id:'',
                    line_id:'',
                    employee_id:'',
                    department_id:'65',
                    requisition:{
                        requisition_no: '',
                        requisition_qty: 0,
                        issue_qty: 0,
                    }
                    
                },
                roll_info:{
                    category: '',
                    total_yds: 0,
                    key: '',
                    qty_column: '',
                    data:[]
                },
                unitList: [],
                buyerList: [],
                poList: [],
                itemList: [],
                selectedItems: [],
                uomList: [],
                employees: [],
                departments: [],
                lines: [],
                floors: [],
                item_type: [{key:"Fabric",value:1},{key:"Accessories",value:2}],
                loading:false,
                itemLoading:false,
                req_flag:false,
                ord_search_flag:false,
                total_yds: 0,
                total_rolls: 0,
            };
        },
        props: ["attributes"],
        created() {
            this.buyerList = this.attributes.buyerList;
            this.uomList = this.attributes.uomList;
            this.unitList = this.attributes.unitList;
            this.fields.issue_date = this.attributes.current_date;
            this.fields.type = 1;
            this.fields.unit_id = this.attributes.unit_id;
            this.fields.buyer_id = this.attributes.buyer_id;
            this.departments = this.attributes.departments;
            this.getFloors();
        },
        methods: {
            dataChange(type){

            },
            getFloorLines(category) {
                let floor_id = this.fields.floor_id;
                this.fields.line_id = '';
                this.lines = [];
                axios.get('/production-tracking/floor-lines?floor_id=' + floor_id)
                    .then(response => {
                        this.lines = response.data;
                        if(category == 'initial'){
                            if(this.fields.unit_id == 1){
                                this.fields.line_id = 620;
                            }else if(this.fields.unit_id == 2){
                                this.fields.line_id = 290;
                            }else if(this.fields.unit_id == 3){
                                this.fields.line_id = 241;
                            }  
                        }
                    })
                    .catch(err => {
                        console.error(err)
                    })
            },
            getEmployees() {
                let unit_id =  this.fields.unit_id;
                this.employees = [];
                this.fields.employee_id = '';
                if (unit_id !== null) {
                    axios.get('/store_inventory/direct-issue-employees?unit_id=' + unit_id)
                        .then(response => {
                            this.employees = response.data
                        })
                        .catch(err => {
                            console.error(err)
                        })
                }
            },
            getFloors() {
                let unit_id =  this.fields.unit_id;
                this.floors = [];
                this.lines = [];
                this.fields.floor_id = '';
                this.fields.line_id = '';
                if (unit_id !== null) {
                    axios.get('/production-tracking/floors?unit_id=' + unit_id)
                        .then(response => {
                            this.floors = response.data;
                            if(unit_id == 1){
                                this.fields.floor_id = 112;
                            }else if(unit_id == 2){
                                this.fields.floor_id = 85;
                            }else if(unit_id == 3){
                                this.fields.floor_id = 67;
                            }
                            this.getFloorLines('initial');
                        })
                        .catch(err => {
                            console.error(err)
                        })
                }
            },
            onSearch(search, loading){
                if(this.attributes.requisition.unit_id != '' && search.length) {
                    loading(true);
                    axios.get('/hr/unit-associate-search', {
                        params: {
                          keyword: search,
                          unit_id: this.attributes.requisition.unit_id
                        }
                    })
                    .then(response => {
                        this.employees = response.data
                        // console.log(response.data)
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true
                    })
                    .finally(() => {
                        loading(false);
                    })
                }
            },
            setData(loadType)
            {
                this.fields.style_id = this.fields.order.stl_id;
                this.fields.order_qty = this.fields.order.order_qty;
                this.fields.stl_no = this.fields.order.stl_no;
                this.fields.order_id = this.fields.order.order_id;
                this.onClickFilter(loadType);
            },
            onOrderSearch(search, loading) {
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.order_list = [];
                        axios
                            .get(`/production/buyer-order-list?search_text=${search}&b_id=${this.fields.buyer_id}`)
                            .then((response) => {
                                // console.log(response);
                                this.order_list = response.data;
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
            onClickFilter(loadType){
                let flag = 0;
                let message = 'Something wrong, please try again!';
                if(this.fields.unit_id === ''){
                    flag = 1;
                    message = 'Unit fields is required';
                }else if(this.fields.buyer_id === ''){
                    flag = 1;
                    message = 'Buyer fields is required';
                }else if(this.fields.order_id === ''){
                    flag = 1;
                    message = 'Order fields is required';

                }
                if(flag === 0){
                    $("#right_modal_common").modal('show');
                    this.selectedItems = [];
                    this.filterIssueSearch(loadType);
                }else{
                    $.notify(message, 'error');
                }
            },
            filterIssueSearch(loadType){
                this.itemLoading = true;
                axios.get(this.url+'/store_inventory/stock-order-wise-items', {
                    params: this.fields,
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        this.itemList = response.data.value;
                        this.fields.ref_order_id = this.fields.order_id;
                        if(loadType == 'auto'){
                            this.setItemsAuto();
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }

                    setTimeout(() => this.itemLoading = false, 500);

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            setItemsAuto(){
                Object.values(this.fields.requisition.req_items).forEach(item_id => {
                    this.selectedItems.push(this.itemList[item_id]);
                });
                setTimeout(() => this.selectedOk(), 500);
            },
            selectedOk(){
                if(this.selectedItems.length > 0){
                    $('.close').click();
                }else{
                    $.notify('No item choose!', 'error');
                }
            },
            onGlobalChagne(data, col){
                let self = this;
                // let setValue = data.approved_consumption;
                $.each(data.values, function(key, val){
                    if(col == 'approved_consumption'){
                        val.approved_consumption = data.approved_consumption;
                    }
                });
            },
            onChangeReq(value){
                // console.log(value)
                value.total_require_qty = 0;
                if(parseFloat(value.approved_consumption) > 0 && parseFloat(value.order_qty) > 0){
                    value.required_qty = parseFloat((value.approved_consumption*value.order_qty)-value.issued_qty).toFixed(2);
                    value.total_require_qty = parseFloat(value.approved_consumption*value.order_qty).toFixed(2);
                    if(value.required_qty < 0){
                        value.required_qty = 0;
                    }
                }else{
                    value.required_qty = 0;
                }
            },
            onClickIssue(value, key, type, total_yds){
                let column = type+'_roll';
                this.roll_info = {
                    'category': type,
                    'data': value[column],
                    'key': key,
                    'qty_column': total_yds,
                    'total_yds': value[total_yds],
                };
                $('#sizeQtyModal').modal('show');
            },
            onChangeCheckAll(){
                if(this.roll_info.checked){
                    $.each(this.roll_info.data, function(index, val){
                        val.checked = true;
                    });
                }else{
                    $.each(this.roll_info.data, function(index, val){
                        val.checked = false;
                    });
                }
                this.onChangeCheckRoll('all');
                this.totalCalculate();
            },
            onChangeCheckRoll(type){
                let total = 0;
                $.each(this.roll_info.data, function(index, val){
                    if(val.checked){
                        total += parseFloat(val.remaining_qty);
                    }
                });
                let key = this.roll_info.key;
                let qty_column = this.roll_info.qty_column;
                this.attributes.requisition.details[key][qty_column] = parseFloat(total).toFixed(2);
                if(type == 'single'){
                    this.totalCalculate();
                }
                // this.roll_info.total_yds = total;
            },
            totalCalculate(){
                let totalYds = 0;
                let totalRoll = 0;
                $.each(this.attributes.requisition.details, function(index, val){
                    let countQty = 0;
                    let countStock = 0;
                    if(parseFloat(val.issue_qty) > 0 && typeof val.inventory_roll.length != 'undefined'){
                        countQty = val.inventory_roll.length;
                    }
                    if(parseFloat(val.issue_stock) > 0 && typeof val.stock_roll.length != 'undefined'){
                        countStock = val.stock_roll.length;
                    }
                    // console.log(val)
                    // totalRoll += (parseInt(countQty) + parseInt(countStock));
                    totalYds += (parseFloat(val.issue_qty) + parseFloat(val.issue_stock));
                });
                this.total_yds = parseFloat(totalYds).toFixed(2);
                // console.log(totalRoll)
                // this.total_rolls = totalRoll;
            },
            total_roll_yds(data){
                let total = 0;
                $.each(data, function(index, val){
                    if(val.checked){
                        total += parseFloat(val.remaining_qty);
                    }
                });
                return total;
            },
            okModal(){
                
                $('#sizeQtyModal').modal('hide');
            },
            formSubmit(){
                let count = 0;
                let qty = 0;
                let msg = '';
                Object.values(this.attributes.requisition.details).forEach((item) => {
                    qty += parseFloat(item.issue_qty) + parseFloat(item.issue_stock)??0;
                });
                
                if(parseFloat(qty) < 0.1){
                    msg = 'Issue qty can not be null!';
                    count++; 
                }
                
                if(count === 0)
                {
                    $('.app-loader').show();
                    this.attributes.issue_date = this.fields.issue_date;
                    this.attributes.employee_id = this.fields.employee_id;
                    axios.post(this.url + "/store_inventory/raw-material/issue-store", this.attributes)
                    .then((response) => {
                        $('.app-loader').hide();
                        // console.log(response);
                        if (response.data.type === "success") {
                            window.location.href = response.data.url;
                        }
                        $.notify(response.data.message, response.data.type);
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                    });
                }else{
                    $.notify(msg, "error");
                }
            },
            reqInputOnSelected(item) {
                if (item) {
                    // this.fields.requisition_no = item.item.requisition_no;
                    // this.fields.requisition_qty = item.item.requisition_qty;
                    this.req_flag = false;
                    this.fields.requisition = item.item;
                    this.order_list = [];
                    if(item.item.order_no != ''){
                        let order = {
                            order_code: item.item.order_no,
                            order_id: item.item.order_id,
                            order_qty: item.item.order_qty,
                            stl_id: item.item.order_id,
                            stl_no: item.item.stl_no,
                            unit_id:this.fields.unit_id,
                        };
                        this.order_list = [order];
                        this.fields.order = order;
                        this.setData('auto');
                        this.req_flag = true;
                    }
                }
            },
            reqInputOnInputChange(text,loading) {
                if (text === '' || text === undefined) {
                    return;
                }
                if (this.fields.unit_id === '' || this.fields.unit_id === undefined) {
                    $.notify('Please select unit first', 'error');
                    return;
                }
                if(this.req_flag){
                    this.resetData();
                }
                if (text.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        this.requisitions = [];
                        axios.post('/store_inventory/search-requisition-no', {
                                s: text,
                                unit_id: this.fields.unit_id
                            })
                            .then((response) => {
                                // console.log(response);
                                this.items = [{data: response.data}];
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                
                            });
                    }, 500);
                }
            },
            getReqValue(item){
                return item.item.requisition_no;
            },
            resetData(){
                let requisitionNo = this.fields.requisition.requisition_no;
                this.fields.requisition_qty = 0;
                this.fields.issue_qty = 0;
                this.fields.order = {};
                this.order_list = [];
                this.selectedItems = [];
                this.fields.order_id = '';
                this.fields.requisition = {
                    requisition_no: requisitionNo,
                    requisition_qty: 0,
                    issue_qty: 0,
                };
                this.fields.stl_no = '';
                this.fields.style_id = '';
                this.req_flag = false;
            },
            onClickRollDetails(){
                this.itemLoading = false
                $("#right_modal_common").modal('show');
            },
            printReport(){
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/print/production/bundle_slip2.css",
                    ],
                });
                print.render(document.getElementById("printArea"));
            },
        },
    };
</script>

<style scoped>
.has-float-text p {
    top: -5px;
}
.info-box1 {
    margin-top: 0;
}
.info-box1 {
    width: 100px;
    border: 1px solid #d1d1d1;
    border-radius: 5px;
    padding: 5px;
    text-align: center;
    margin: 5px;
}
.fixed_making{
    height: calc(48vh);
    overflow: auto;
}
.form-group {
    margin-bottom: 0px;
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
    top: -16px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 5;
}
.border-panel {
    border-radius: 7px;
    border: 1px solid #ccc;
}
.form-group input{
    height:33px !important;
}

#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 5px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1) > .autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
</style>
