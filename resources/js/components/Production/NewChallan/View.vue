<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Challan View
                    </h5>
                    <v-spacer></v-spacer>
                    <!-- <button @click="slipPrint()" v-if="resultData.master_data && resultData.master_data.challan_type == '2' && Number(resultData.master_data.draft_status) === 2" class="mr-5 btn btn-sm btn-secondary"><i class="las la-print"></i> Slip Print </button> -->
                    <!-- <template v-if="Object.keys(resultData).length &&  parseInt(resultData.master_data.to_unit_id) !== 16"> -->
                    <template v-if="Object.keys(resultData).length">
                        <button type="button" v-if="Number(resultData.master_data.draft_status) === 2" class="btn btn-sm btn-primary" @click="printFunction()" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                            <i class="las la-print"></i>
                        </button>

                        <a
                            v-if="resultData.master_data && resultData.master_data.os_unit_id"
                            target="_blank"
                            class="btn btn-sm btn-danger ml-2"
                            :href="pdfUrl"
                        >
                            <i class="fa fa-file-pdf-o text-white"></i>
                        </a>


                        <button type="button" class="btn btn-sm btn-success" @click="printExcelFunction()" data-toggle="tooltip"
                            data-placement="top" title="Print Excel Report" data-original-title="Print Excel Report" style="font-size: 14px; margin-left: 6px;">
                            <i class="las la-file-excel"></i>
                        </button>
                    </template>


                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModal', '')">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px">
                    <div class="row" v-if="loader">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading">
                                            <div id="container-loader">
                                                <div id="one"></div>
                                                <div id="two"></div>
                                                <div id="three"></div>
                                            </div>
                                            <div id="four"></div>
                                            <div id="five"></div>
                                            <div id="six"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <wash-slip v-if="resultData.wash_colors.length > 0 && (Number(resultData.master_data.unit_id) === 2 || Number(resultData.master_data.to_unit_id) === 2)" :resultData="resultData"></wash-slip>
                        <!-- slip section -->
                        <!-- <div id="slip_print_area" v-if="parseInt(resultData.master_data.challan_type) === 2" class="hide" style="margin:5px;">
                            <table class="table table-bordered" style="width:55mm; border:1px solid #000; margin-top: 20px; margin-left:20px;">
                                
                                <tr>
                                    <td colspan="3" class="w-50" style="padding:2px; 5px;">
                                        <b style="display:block; font-size:11px; line-height:11px;">FROM:{{ resultData.master_data?.factory_information?.hr_unit_short_name || null }}</b>
                                    </td>
                                    <td colspan="3" class="w-50" style="padding:2px; 5px;">
                                        <b style="display:block; font-size:11px; line-height:11px;">TO:{{ resultData.master_data?.to_unit_short_name || null }}</b>
                                    </td>
                                    
                                </tr>
                                <tr>
                                    <td colspan="6" class="w-100 text-center" style="padding:2px; 5px; text-align: center">
                                        <barcode :value="resultData.master_data?.id" tag="svg" :options="{
                                            height: 20,
                                            width: 1.5,
                                            displayValue: true,
                                        }"></barcode>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Order No.</th>
                                    <th colspan="2">Style</th>
                                    <th>Color</th>
                                    <th>PO</th>
                                    <th>Qty</th>
                                </tr>
                                <tr v-for="(data, d) in resultData.child_data" :key="d">
                                    <td style="padding:2px 5px;">{{ data.order_code }}</td>
                                    <td colspan="2" style="padding:2px 5px;">{{ data.stl_no }}</td>
                                    <td style="padding:2px 5px;">{{ data.clr_name }}</td>
                                    <td style="padding:2px 5px;">{{ data.po_no }}</td>
                                    <td style="padding:2px 5px;">{{ data.shift_qty }}</td>
                                </tr>
                                
                            </table>
                        </div> -->
                        <!-- main section -->
                        <div class="px-4" id="printArea">
                            <div style="position: relative;" class="d-flex flex-row-reverse" v-if="parseInt(resultData.master_data.unit_id) && parseInt(resultData.master_data.to_unit_id) !== 16">
                                <div v-if="Number(resultData.master_data.challan_type) === 2" style="position: absolute;top:0;left:0px;border: 1px solid black;">
                                    <barcode
                                            :value="resultData.master_data.id"
                                            tag="svg"
                                            :options="barcodeOptions"
                                        />
                                </div>
                                <div>
                                    <img class="unit-logo" style="height: 55px"
                                        :src="'../../..' + resultData.master_data.factory_information.hr_unit_logo"
                                        :alt="resultData.master_data.factory_information.hr_unit_short_name" />
                                </div>
                            </div>
                            <template v-if="resultData.master_data.challan_type != 4">
                                <table class="w-100"
                                style="display: table; font-weight: 600; font-size: 14px;">
                                    <tr>
                                        <td style="width: 50%;vertical-align: top !important;">
                                            <template v-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.to_unit_id) === 16">
                                                Factory Address :<br />
                                                GSL
                                                <br />
                                                East Sadarpur, Ashulia, Savar, Dhaka
                                            </template>
                                            <template v-else-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.to_unit_id) != 16">
                                                Factory Address :<br />
                                                
                                                <span v-if="resultData.master_data.os_unit_id">
                                                    {{ resultData.master_data?.os_unit_info?.replaced_by ??  resultData.master_data?.os_unit_info?.unit_name }}
                                                    <br />{{ resultData.master_data?.os_unit_info?.address }}
                                                </span>
                                                <span v-else-if="resultData.master_data.unit_id">
                                                    {{ resultData.master_data.factory_information.hr_unit_name }}
                                                    <br />
                                                    {{ resultData.master_data.factory_information.hr_unit_address }}
                                                    <br />
                                                    {{ resultData.master_data.factory_information.hr_unit_telephone }}
                                                </span>                                        
                                            </template>
                                            <template v-else>
                                                Factory Address :<br />
                                                {{ resultData.master_data.factory_information.hr_unit_name }}
                                                <br />
                                                {{ resultData.master_data.factory_information.hr_unit_address }}
                                                <br />
                                                {{ resultData.master_data.factory_information.hr_unit_telephone }}
                                            </template>

                                        </td>
                                        <td style="
                                                width: 50%;
                                                border-left: 1px solid;
                                                padding-left: 35px;vertical-align: top !important;
                                            ">
                                            <template v-if="parseInt(resultData.master_data.challan_type) === 2 && resultData.master_data.destination_address !== null">
                                                To Address : <br />
                                                {{ resultData.master_data.destination_unit }}
                                                <br />
                                                {{ resultData.master_data.destination_address }}
                                                <br />
                                                {{ resultData.master_data.destination_telephone }}
                                            </template>
                                            <template v-if="parseInt(resultData.master_data.challan_type) === 3">
                                                To Address: <br />
                                                <template v-if="resultData.master_data.is_transfer_to_other_unit == '1'">
                                                    {{ resultData.master_data.to_address }}
                                                </template>
                                                <template v-else>
                                                    <template v-if="(resultData.master_data.unit_id == '' || resultData.master_data.unit_id == null) && resultData.master_data.to_unit_id">
                                                        {{ resultData.master_data.destination_unit }}<br />
                                                        {{ resultData.master_data.destination_address }}
                                                    </template>
                                                    <template v-else-if="resultData.master_data.unit_id && parseInt(resultData.master_data.to_unit_id) == 16 && resultData.master_data.os_unit_id">
                                                        {{ resultData.master_data?.os_unit_info?.unit_name }}<br />
                                                        {{ resultData.master_data?.os_unit_info?.address }}
                                                    </template>
                                                    <template v-else-if="parseInt(resultData.master_data.os_unit_id) != 16 && resultData.master_data.to_unit_id">
                                                        {{ resultData.master_data.destination_unit }}<br />
                                                        {{ resultData.master_data.destination_address }}
                                                    </template>
                                                    <template v-else-if="resultData.master_data.os_unit_id">
                                                        {{ osUnitLabel }}<br />
                                                        {{ $parent.attributes.os_units[resultData.master_data.os_unit_id]?.address || '' }}
                                                    </template>
                                                </template>
                                            </template>
                                            <template v-else>
                                                To Address : <br />
                                                <template v-if="parseInt(resultData.master_data.challan_type) === 1 || parseInt(resultData.master_data.challan_type) === 3">
                                                    <template v-if="parseInt(resultData.master_data.to_unit_id) === -1">
                                                    {{ resultData.master_data.to_address }}
                                                    </template>
                                                    <template v-else>
                                                        {{ resultData.master_data.destination_unit }}
                                                        <br />
                                                        {{ resultData.master_data.destination_address }}
                                                        <br />
                                                        {{ resultData.master_data.destination_telephone }}
                                                    </template>
                                                </template>
                                                <template v-else-if="parseInt(resultData.master_data.challan_type) === 6">
                                                    {{ resultData.master_data.destination_address }}
                                                </template>
                                                <template v-else>
                                                    {{ resultData.master_data.to_address }}
                                                </template>

                                            </template>

                                        </td>
                                    </tr>
                                </table>
                                <div id="excelArea">

                                <p style="text-align: center;margin-top: 12px;font-weight: 800;font-size: large;" v-if="[0,1,3].includes(parseInt(resultData.master_data.challan_type))">{{parseInt(resultData.master_data.receive_challan) === 1 ? 'Delivery Challan' : 'Delivery Challan'}}</p>
                                <p style="text-align: center;margin-top: 12px;font-weight: 800;font-size: large;" v-else-if="parseInt(resultData.master_data.challan_type) === 2 || parseInt(resultData.master_data.challan_type) === 5">Wash Delivery Challan</p>

                                <table class="border-none" style="display: table;" :border="view_type=='excel' ? 1 : 0 " :style="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 && parseInt(resultData.master_data.material_type) === 1 && (parseInt(resultData.master_data.to_unit_id) === 16  || resultData.master_data.os_unit_id) ? 'width: 75%;float: left;' : 'width:100%;'">
                                    <tr>
                                        <td style="font-weight: 800;">
                                            Challan No :
                                            {{ resultData.master_data.challan_no }}
                                        </td>
                                        <td>
                                            Driver Name :
                                            {{ resultData.master_data.driver_name }}
                                        </td>
                                        <td>
                                            <template v-if="![8,17].includes(Number(resultData.master_data.unit_id))">
                                            Shipping Mode :
                                            {{
                                                    resultData.master_data
                                                        .shipping_mode_name
                                            }}
                                            </template>
                                            <template v-if="[8,17].includes(Number(resultData.master_data.unit_id))">
                                                Send By: {{ resultData.master_data.wash_sender }}
                                            </template>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Transport Name :
                                            {{ resultData.master_data.transport_name }}
                                        </td>
                                        <td>
                                            Driver License No :
                                            {{ resultData.master_data.licence_no }}
                                        </td>
                                        <td>
                                            Challan Date :
                                            {{ resultData.master_data.challan_date }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Lock No :
                                            {{ resultData.master_data.lock_no }}
                                        </td>
                                        <td>
                                            Driver Contact No :
                                            {{ resultData.master_data.contact }}
                                        </td>
                                        <td>
                                            <template v-if="parseInt(resultData.master_data.challan_type) !== 2">
                                            Transport In Date :
                                            {{ resultData.master_data.transport_in_date }}
                                            </template> 
                                            <template v-else>
                                            <template v-if="resultData.master_data.wash_type && parseInt(resultData.master_data.wash_type) > 0">
                                                Type: <span v-if="[1,2].includes(Number(resultData.master_data.wash_return_type))" >{{ Number(resultData.master_data.wash_return_type) === 1 ? 'Wash ' : 'Rhinestone ' }}</span> {{ wash_types[parseInt(resultData.master_data.wash_type)] }}
                                            </template> 
                                            </template>
                                        </td>

                                    </tr>
                                    <template v-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 && parseInt(resultData.master_data.material_type) === 1 && (parseInt(resultData.master_data.to_unit_id) === 16  || resultData.master_data.os_unit_id)">
                                        <tr>
                                            <td>
                                                Vehicle No :
                                                {{ resultData.master_data.vehicle_no }}
                                            </td>
                                            <td>
                                                Order No. :
                                                {{ resultData.master_data.order_code }}
                                            </td>
                                            <td>
                                                Style No. :
                                                {{ resultData.master_data.style_no }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <!-- Color:
                                                {{ resultData.master_data.clr_name }} -->
                                            </td>
                                            <td colspan="2">
                                                <!-- Article: {{resultData.master_data.art_name}} -->
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 && parseInt(resultData.master_data.material_type) === 2">
                                        <template v-if="(parseInt(resultData.master_data.to_unit_id) === 16 || resultData.master_data.os_unit_id)">
                                            <tr>
                                                <td>
                                                    Vehicle No :
                                                    {{ resultData.master_data.vehicle_no }}
                                                </td>
                                                <td>
                                                    Order No. :
                                                    {{ resultData.master_data.order_code }}
                                                </td>
                                                <td>
                                                    Style No. :
                                                    {{ resultData.master_data.style_no }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3">
                                                    Type: {{resultData.acc_challan_type}}
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td>
                                                    Vehicle No :
                                                    {{ resultData.master_data.vehicle_no }}
                                                </td>
                                                <td colspan="2">
                                                    Type: {{resultData.acc_challan_type}}
                                                </td>
                                            </tr>
                                        </template>
                                        
                                    </template>
                                    <template v-else-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 && parseInt(resultData.master_data.material_type) === 1 && parseInt(resultData.master_data.to_unit_id) !== 16 && !resultData.master_data.os_unit_id">
                                        <tr>
                                            <td>
                                                Vehicle No :
                                                {{ resultData.master_data.vehicle_no }}
                                            </td>
                                        <td>
                                            PI No. :
                                            {{ resultData.pi_no }}
                                        </td>

                                        <td colspan="2">
                                            Style No. :
                                            {{ resultData.stl_no }}
                                        </td>
                                    
                                    </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td v-if="parseInt(resultData.master_data.challan_type) === 0">
                                                Destination :
                                                {{ resultData.master_data.destination }}
                                            </td>
                                            <td>
                                                Vehicle No :
                                                {{ resultData.master_data.vehicle_no }}
                                            </td>
                                            <td>
                                                
                                            </td>
                                        </tr>
                                    </template>

                                </table>
                                <table class="table table-bordered table-sm" style="width: 25%;float: left;" v-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 
                                && parseInt(resultData.master_data.material_type) === 1 && (parseInt(resultData.master_data.to_unit_id) === 16 || resultData.master_data.os_unit_id) && resultData.shrinkage_group.length > 0">
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;"><b>Shrinkage</b></td>
                                            <td style="text-align: center;"><b>No. off Rolls</b></td>
                                            <td style="text-align: center;"><b>Qty (Yds)</b></td>
                                        </tr>
                                        <tr v-for="(sg,i) in resultData.shrinkage_group" :key="i">
                                            <td style="text-align: center;">{{ sg.sg }}</td>
                                            <td style="text-align: center;">{{ sg.roll }}</td>
                                            <td style="text-align: right;">{{ sg.qty }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table v-if="resultData.master_data.challan_type == 0"
                                    class="table table-sm table-bordered  mt-2" style="display: table" border="1">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;" scope="col">SL#</th>
                                            <th style="text-align: center;" scope="col">Order No</th>
                                            <th style="text-align: center;" scope="col">Invoice</th>
                                            <th style="text-align: center;" scope="col">Buyer</th>
                                            <th style="text-align: center;" scope="col">Brand</th>
                                            <th style="text-align: center;" scope="col">Style No</th>
                                            <th style="text-align: center;" scope="col">Description</th>
                                            <th style="text-align: center;" scope="col">Po NO</th>
                                            <th style="text-align: center;" scope="col">Color</th>
                                            <th style="text-align: center;" scope="col">Country</th>
                                            <th style="text-align: center;" scope="col">Shipped Qty</th>
                                            <th style="text-align: center;" scope="col">UOM</th>
                                            <th style="text-align: center;" scope="col">Carton Qty</th>
                                            <th style="text-align: center;" scope="col">UOM</th>
                                            <th style="text-align: center;" scope="col">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="14" style="text-align: center"
                                                v-if="resultData.child_data.length == 0">
                                                No Po Found
                                            </td>
                                        </tr>
                                        <tr v-for="(
                                                order_item, index
                                            ) in resultData.child_data" :key="index">
                                            <td>{{ index + 1 }}</td>
                                            <td>
                                                {{ order_item.order_code }}
                                            </td>
                                            <td>
                                                {{ order_item.invoice }}
                                            </td>
                                            <td>
                                                {{ resultData.master_data.b_name }}
                                            </td>
                                            <td>
                                                {{ order_item.brand ?? '' }}
                                            </td>
                                            <td>{{ order_item.stl_no }}</td>
                                            <td>{{ order_item.stl_description }}</td>
                                            <td>{{ order_item.po_no }}</td>
                                            <td>
                                                {{ order_item.clr_name }}
                                            </td>
                                            <td>
                                                {{ order_item.cnt_name }}
                                            </td>

                                            <td>
                                                {{ order_item.shift_qty }}
                                            </td>
                                            <td>
                                                {{ order_item.shift_uom_name }}
                                            </td>
                                            <td>
                                                {{ order_item.carton_qty }}
                                            </td>
                                            <td>
                                                {{ order_item.carton_uom_name }}
                                            </td>
                                            <td>
                                                {{ order_item.remarks }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9"></td>
                                            <td>Total</td>
                                            <td>{{ total_shift_qty }}</td>
                                            <td></td>
                                            <td>{{ total_carton_qty }}</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table v-if="resultData.master_data.challan_type == 1" class="table table-sm table-bordered mt-2" style="display: table">
                                    <thead>
                                        <tr>

                                            <th scope="col" style="text-align:center;">SL#</th>
                                            <template v-for="(column,i) in challan_table_columns">
                                                <th scope="col" :key="i" v-if="column.isVisible" :style="{textAlign: column.textAlign}">{{ column.title }}</th>
                                            </template>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td :colspan="totalColspan+5" style="text-align: center"
                                                v-if="resultData.child_data.length == 0">
                                                No Po Found
                                            </td>
                                        </tr>
                                        <tr v-for="( order_item, index) in resultData.child_data" :key="index">
                                            <td style="text-align:center;">{{ index + 1 }}</td>
                                            <template v-for="(column,i) in challan_table_columns">
                                                <td v-if="column.key === 'item' && column.isVisible" :key="`${index}_${i}`"  :style="{textAlign: column.textAlign}">
                                                    {{ order_item.item_name }}
                                                </td>
                                                <td v-if="column.key === 'buyer_id' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.buyer ? order_item.buyer : order_item.b_name }}
                                                </td>
                                                <td v-if="column.key === 'br_id' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">{{ order_item.br_name }}</td>
                                                <td v-if="column.key === 'stl_no' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">{{ order_item.stl_no }}</td>
                                                <td v-if="column.key === 'order_code' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.order_code }}
                                                </td>

                                                <td v-if="column.key === 'po_no' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">{{ order_item.po_no }}</td>
                                                <td v-if="column.key === 'stl_description' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">{{ order_item.stl_description }}</td>
                                                <td v-if="column.key === 'clr_name' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.clr_name }}
                                                </td>

                                                <td v-if="column.key === 'po_qty' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.po_qty }}
                                                </td>
                                                <td v-if="column.key === 'shift_qty' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.shift_qty }}
                                                </td>
                                                <td v-if="column.key === 'shift_uom_id' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.shift_uom_name }}
                                                </td>
                                                <td v-if="column.key === 'carton_qty' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.carton_qty }}
                                                </td>
                                                <td v-if="column.key === 'uom' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.carton_uom_name }}
                                                </td>
                                                <td v-if="column.key === 'invoice' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.invoice }}
                                                </td>
                                                <td v-if="column.key === 'rmks' && column.isVisible" :key="`${index}_${i}`" :style="{textAlign: column.textAlign}">
                                                    {{ order_item.remarks }}
                                                </td>
                                            </template>

                                        </tr>
                                        <tr>
                                            <td style="font-weight: 600 !important;text-align: right;" :colspan="totalColspan+1">Total</td>
                                            <td style="font-weight: 600 !important;text-align: center;">{{ total_shift_qty }}</td>
                                            <td></td>
                                            <td style="font-weight: 600 !important;text-align: center;" v-if="parseFloat(total_carton_qty) > 0">{{ total_carton_qty }}</td>
                                            <td :colspan="parseFloat(total_carton_qty) > 0 ? 2  : 1 "></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table v-if="parseInt(resultData.master_data.challan_type) === 2" class="table table-sm table-bordered  mt-2" style="display: table"  >
                                    <template v-if="resultData.wash_colors.length">
                                        <thead>
                                        <tr>
                                            <th scope="col" style="text-align: center;">SL</th>
                                            <th scope="col" style="text-align: center;">Buyer</th>
                                            <th scopr="col" style="text-align: center;">Brand</th>
                                            <th scope="col" style="text-align: center;">Order No</th>
                                            <th scope="col" style="text-align: center;">Style No</th>
                                            <th scope="col" style="text-align: center;">Color</th>
                                            <!-- <th scope="col" style="text-align: center;" v-if="Number(resultData.master_data.unit_id) !== 1 && Number(resultData.master_data.to_unit_id) !== 1">PO No</th> -->
                                            <th scope="col" style="text-align: center;">PO No</th>
                                            <th scope="col" style="text-align: center;">Qty</th>
                                            <th scope="col" style="text-align: center;">Shipped Qty</th>
                                            <th scope="col" style="text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">Reject Qty</th>
                                            <th scope="col" style="text-align: center;">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="( order_item, index ) in resultData.child_general_data" :key="index">
                                        <!-- <tr v-for="( order_item, index ) in Number(resultData.master_data.unit_id) !== 1 && Number(resultData.master_data.to_unit_id) !== 1 ? resultData.child_general_data : resultData.wash_colors" :key="index"> -->
                                            <td style="text-align: center;">{{ index + 1 }}</td>
                                            <td style="text-align: center;">
                                                {{ order_item.b_name }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ order_item.br_name }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ order_item.order_code }}
                                            </td>
                                            <td style="text-align: center;">{{ order_item.stl_no }}</td>
                                            <td style="text-align: center;">
                                                {{ order_item.clr_name }}
                                            </td>
                                            <td style="text-align: center;" >
                                                {{ order_item.po_no }}
                                            </td>
                                            <td style="text-align: center;">
                                                <!-- {{ Number(resultData.master_data.unit_id) !== 1 && Number(resultData.master_data.to_unit_id) !== 1 ? order_item.po_qty : order_item.clr_qty }} -->
                                                {{ order_item.po_qty }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ order_item.shift_qty }}
                                            </td>
                                            <td style="text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">
                                                {{ order_item.reject_qty }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ order_item.remarks }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="font-weight: 600 !important;text-align: right;" colspan="7">Total</td>
                                            <!-- <td style="font-weight: 600 !important;text-align: right;" :colspan="Number(resultData.master_data.unit_id) !== 1 && Number(resultData.master_data.to_unit_id) !== 1 ? 7 : 6">Total</td> -->
                                            <td style="font-weight: 600 !important;text-align: center;">{{ resultData.wash_colors.reduce((total,item) => parseInt(total)+parseInt(item.clr_qty||0),0) }}</td>
                                            <td style="font-weight: 600 !important;text-align: center;">{{ resultData.wash_colors.reduce((total,item) => parseInt(total)+parseInt(item.shift_qty||0),0) }}</td>
                                            <td style="font-weight: 600 !important;text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">{{ resultData.wash_colors.reduce((total,item) => parseInt(total)+parseInt(item.reject_qty||0),0) }}</td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                    </template>
                                    <template v-else>
                                        <thead>
                                            <tr>
                                                <th scope="col" style="text-align: center;">SL#</th>
                                                <th scope="col" style="text-align: center;">Buyer</th>
                                                <th scope="col" style="text-align: center;">Order No</th>
                                                <th scope="col" style="text-align: center;">Style No</th>
                                                <th scope="col" style="text-align: center;">Po No</th>
                                                <th scope="col" style="text-align: center;">Country</th>
                                                <th scope="col" style="text-align: center;">Color</th>
                                                <th scope="col" style="text-align: center;">PO Qty</th>
                                                <th scope="col" style="text-align: center;">Shipped Qty</th>
                                                <th scope="col" style="text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">Reject Qty</th>
                                                <th scope="col" style="text-align: center;">Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="9" style="text-align: center"
                                                    v-if="resultData.child_general_data.length == 0">
                                                    No Po Found
                                                </td>
                                            </tr>
                                            <tr v-for="(
                                                    order_item, index
                                                ) in resultData.child_general_data" :key="index">
                                                <td style="text-align: center;">{{ index + 1 }}</td>
                                                <td style="text-align: center;">
                                                    {{ order_item.b_name }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ order_item.order_code }}
                                                </td>
                                                <td style="text-align: center;">{{ order_item.stl_no }}</td>
                                                <td style="text-align: center;">{{ order_item.po_no }}</td>
                                                <td style="text-align: center;">
                                                    {{ order_item.cnt_name }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ order_item.clr_name }}
                                                </td>


                                                <td style="text-align: center;">
                                                    {{ order_item.po_qty }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ order_item.shift_qty }}
                                                </td>
                                                <td style="text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">
                                                    {{ order_item.reject_qty }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ order_item.remarks }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 600 !important;text-align: right;" colspan="7">Total</td>
                                                <td style="font-weight: 600 !important;text-align: center;">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.po_qty||0),0) }}</td>
                                                <td style="font-weight: 600 !important;text-align: center;">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.shift_qty||0),0) }}</td>
                                                <td style="font-weight: 600 !important;text-align: center;" v-if="[8,17].includes(parseInt(resultData.master_data.unit_id))">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.reject_qty||0),0) }}</td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </template>
                                </table>
                                <table v-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 2"
                                    class="table table-sm table-bordered mt-2" style="display: table" >
                                    <thead>
                                        <tr>
                                            <th scope="col" style="text-align: center;">SL#</th>
                                            <th scope="col" style="text-align: center;">Buyer</th>
                                            <th scope="col" style="text-align: center;">Style No</th>
                                            <th scope="col" style="text-align: center;">Order No</th>
                                            <th scope="col" style="text-align: center;" v-if="!resultData.master_data.os_unit_id">Po No</th>
                                            <!-- <th scope="col" style="text-align: center;">Country</th> -->
                                            <th scope="col" style="text-align: center;">Color</th>
                                            <th scope="col" style="text-align: center;">PO Qty</th>
                                            <th scope="col" style="text-align: center;">Shipped Qty</th>
                                            <th scope="col" style="text-align: center;">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="10" style="text-align: center"
                                                v-if="resultData.child_general_data.length == 0">
                                                No Po Found
                                            </td>
                                        </tr>
                                        <tr v-for="( order_item, index) in resultData.child_general_data" :key="index">
                                            <td class="text-center">{{ index + 1 }}</td>
                                            <td class="text-center">{{ order_item.buyer ? order_item.buyer_shortname : order_item.b_shortname }}</td>
                                            <td class="text-center">{{ order_item.stl_no }}</td>
                                            <td class="text-center">{{ order_item.order_code }}</td>
                                            <td class="text-center" v-if="!resultData.master_data.os_unit_id">{{ order_item.po_no }}</td>
                                            <!-- <td class="text-center">{{ order_item.cnt_name }}</td> -->
                                            <td class="text-center">{{ order_item.clr_id }}</td>
                                            <td class="text-center">{{ order_item.po_qty }}</td>
                                            <td class="text-center">{{ order_item.shift_qty }}</td>
                                            <td class="text-center">{{ order_item.remarks }}</td>
                                        </tr>
                                        <tr>
                                            <td style="font-weight: 600 !important;text-align: right;" :colspan="resultData.master_data.os_unit_id ? 5 : 6">Total</td>
                                            <td style="font-weight: 600 !important;text-align: center;">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.po_qty||0),0) }}</td>
                                            <td style="font-weight: 600 !important;text-align: center;">{{ resultData.child_general_data.reduce((total,item) => parseInt(total)+parseInt(item.shift_qty||0),0) }}</td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-sm table-bordered  mt-2" style="display: table;margin-top: 10px;"  v-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 && parseInt(resultData.master_data.material_type) === 1 && (parseInt(resultData.master_data.to_unit_id) === 16 || resultData.master_data.os_unit_id)">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">Sl</th>
                                            <th style="text-align: center;">Roll No.</th>
                                            <th style="text-align: center;">Supplier Roll No.</th>
                                            <th style="text-align: center;">Color</th>
                                            <th style="text-align: center;">Shade</th>
                                            <th style="text-align: center;">Pattern</th>
                                            <th style="text-align: center;">Package</th>
                                            <th style="text-align: center;">Qty (Yds)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="resultData.child_general_data.length > 0">
                                            <tr v-for="(roll,i) in resultData.child_general_data" :key="i">
                                                <td style="text-align: center;">{{i+1}}</td>
                                                <td style="text-align: center;">{{roll.roll_no+(roll.ref_roll_no ? `(${roll.ref_roll_no})` : '')}}</td>
                                                <td style="text-align: center;">{{roll.sup_roll_no}}</td>
                                                <td style="text-align: center;">{{roll.final_clr_id}}</td>
                                                <td style="text-align: center;">{{roll.shade}}</td>
                                                <td style="text-align: center;">{{roll.shrinkage_group}}</td>
                                                <td style="text-align: center;">{{roll.package}}</td>
                                                <td style="text-align: center;">{{ parseFloat(roll.transfer_qty).toFixed(2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="7" style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ resultData.master_data.total_roll_qty }}</b></td>
                                            </tr>
                                        </template>
                                        <template v-else><tr><td colspan="8" class="text-center text-danger font-weight-bold">No Data Available</td></tr></template>

                                    </tbody>
                                </table>
                                <table class="table table-sm table-bordered  mt-2" style="display: table;margin-top: 10px;"  v-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 && parseInt(resultData.master_data.material_type) === 1 && parseInt(resultData.master_data.to_unit_id) !== 16 && !resultData.master_data.os_unit_id">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">Sl</th>
                                            <th style="text-align: center;">Roll No.</th>
                                            <th style="text-align: center;">Supplier Roll No.</th>
                                            <th style="text-align: center;">Order</th>
                                            <th style="text-align: center;">Style</th>
                                            <th style="text-align: center;">Color</th>
                                            <th style="text-align: center;">Qty (Yds)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="resultData.child_general_data.length > 0">
                                            <tr v-for="(roll,i) in resultData.child_general_data" :key="i">
                                                <td style="text-align: center;">{{i+1}}</td>
                                                <td style="text-align: center;">{{roll.roll_no}}</td>
                                                <td style="text-align: center;">{{roll.sup_roll_no}}</td>
                                                <td style="text-align: center;">{{roll.order_code}}</td>
                                                <td style="text-align: center;">{{roll.stl_no}}</td>
                                                <td style="text-align: center;">{{roll.clr_name}}</td>
                                                <td style="text-align: center;">{{roll.transfer_qty ?? roll.inv_yds}}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="6" style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ resultData.master_data.total_roll_qty }}</b></td>
                                            </tr>
                                        </template>
                                        <template v-else><tr><td colspan="7" class="text-center text-danger font-weight-bold">No Data Available</td></tr></template>

                                    </tbody>
                                </table>
                                <table class="table table-sm table-bordered mt-2" style="display: table;margin-top: 10px;" v-if="parseInt(resultData.master_data.challan_type) === 3 && parseInt(resultData.master_data.rm_garment) === 1 && parseInt(resultData.master_data.material_type) === 2">
                                    <template v-if="resultData.master_data.os_unit_id">

                                   
                                    <thead>
                                        <tr>
                                            <th  style="text-align: center;">SL</th>
                                            <th  style="text-align: center;">Item</th>
                                            <th  style="text-align: center;">Description</th>
                                            <th  style="text-align: center;">Quantity</th>
                                            <th  style="text-align: center;">UOM</th>
                                            <th  style="text-align: center;">Carton</th>
                                            <th  style="text-align: center;">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="resultData.accessories.length">
                                            <tr v-for="(acc,i) in resultData.accessories" :key="i">
                                                <td style="text-align: center;">{{ i+1 }}</td>
                                                <td style="text-align: center;">{{ acc.item_name }}</td>
                                                <td>
                                                    <template  v-if="acc.shade_name"><strong>Shade:</strong> {{ acc.shade_name }}</template>
                                                    <template  v-if="acc.tex_name"><strong>Tex:</strong> {{ acc.tex_name }}</template>
                                                    <template  v-if="acc.size_no"><strong>Size:</strong> {{ acc.size_no }}</template>
                                                    <template  v-if="acc.tape_color"><strong>Tape Color:</strong> {{ acc.tape_color }}</template>
                                                    <template  v-if="acc.size_length"><strong>Measurement:</strong> {{ acc.size_length }} (Inch)</template>
                                                </td>
                                                <td style="text-align: center;">{{ acc.transfer_qty }}</td>
                                                <td style="text-align: center;text-transform: uppercase;">{{ acc.uom_id ? $parent.attributes.uom[acc.uom_id]?.label : '' }}</td>
                                                <td style="text-align: center;">{{ acc.ctn_qty }}</td>
                                                <td style="text-align: center;">{{ acc.remarks }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ resultData.accessories.reduce((a, b) => parseFloat(a) + parseFloat(b.transfer_qty||0), 0) }}</b></td>
                                                <td></td>
                                                <td style="text-align: center;"><b>{{ resultData.accessories.reduce((a, b) => parseFloat(a) + parseFloat(b.ctn_qty||0), 0) }}</b></td>
                                                <td></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                     </template>
                                     <template v-else>
                                        <thead>
                                        <tr>
                                            <th  style="text-align: center;">SL</th>
                                            <th  style="text-align: center;">Buyer</th>
                                            <th  style="text-align: center;">Challan No</th>
                                            <th  style="text-align: center;">Style</th>
                                            <th  style="text-align: center;">Order No</th>
                                            <th  style="text-align: center;">Item</th>
                                            <th  style="text-align: center;">Description</th>
                                            <th  style="text-align: center;">Quantity</th>
                                            <th  style="text-align: center;">UOM</th>
                                            <th  style="text-align: center;">Carton</th>
                                            <th  style="text-align: center;">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="resultData.accessories.length">
                                            <tr v-for="(acc,i) in resultData.accessories" :key="i">
                                                <td style="text-align: center;">{{ i+1 }}</td>
                                                <td style="text-align: center;">{{ acc.b_name }}</td>
                                                <td style="text-align: center;">{{ acc.challan_no }}</td>
                                                <td style="text-align: center;">{{ acc.stl_no }}</td>
                                                <td style="text-align: center;">{{ acc.order_code }}</td>
                                                <td style="text-align: center;">{{ acc.item_name }}</td>
                                                <td>
                                                    <template  v-if="acc.art_name"><strong>Article:</strong> {{ acc.art_name }}</template>
                                                    <template  v-if="acc.po_no"><strong>PO No:</strong> {{ acc.po_no }}</template>
                                                    <template  v-if="acc.cnt_name"><strong>Country:</strong> {{ acc.cnt_name }}</template>
                                                    <template  v-if="acc.clr_name"><strong>Color:</strong> {{ acc.clr_name }}</template>
                                                    <template  v-if="acc.shade_name"><strong>Shade:</strong> {{ acc.shade_name }}</template>
                                                    <template  v-if="acc.tex_name"><strong>Tex:</strong> {{ acc.tex_name }}</template>
                                                    <template  v-if="acc.brand_name"><strong>Brand:</strong> {{ acc.brand_name }}</template>
                                                    <template  v-if="acc.size_no"><strong>Size:</strong> {{ acc.size_no }}</template>
                                                    <template  v-if="acc.tape_color"><strong>Tape Color:</strong> {{ acc.tape_color }}</template>
                                                    <template  v-if="acc.size_length"><strong>Measurement:</strong> {{ acc.size_length }} (Inch)</template>
                                                </td>
                                                <td style="text-align: center;">{{ acc.transfer_qty }}</td>
                                                <td style="text-align: center;text-transform: uppercase;">{{ acc.uom_id ? $parent.attributes.uom[acc.uom_id]?.label : '' }}</td>
                                                <td style="text-align: center;">{{ acc.ctn_qty }}</td>
                                                <td style="text-align: center;">{{ acc.remarks }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="7" style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ resultData.accessories.reduce((a, b) => parseFloat(a) + parseFloat(b.transfer_qty||0), 0) }}</b></td>
                                                <td></td>
                                                <td style="text-align: center;"><b>{{ resultData.accessories.reduce((a, b) => parseFloat(a) + parseFloat(b.ctn_qty||0), 0) }}</b></td>
                                                <td></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                     </template>
                                </table>
                            </div>
                            <div class="w-100 ">
                                <p><b>Remarks: </b>{{ resultData.master_data.remarks }}</p>
                            </div>
                                <div class="w-100 footer-part" v-if="resultData.master_data.challan_type == 0">
                                    <ul style="line-height: 26px">
                                        <li>Sample</li>
                                        <li>Gum Tape</li>
                                        <li>Empty Ctn =</li>
                                        <li>Ok to shift Certificate</li>
                                    </ul>
                                    <table class="w-100" style="
                                            display: table;
                                            text-align: center;
                                            margin-top: 20px;
                                        ">
                                        <tr>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;width: 80%;">{{ resultData.master_data.send_by }} <br/> ({{ resultData.master_data.associate_id }}) </p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Send By</p>
                                            </td>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;"></p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Receive By</p>
                                            </td>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;"></p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Check By</p>
                                            </td>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;"></p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Authorized By</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="w-100 " v-else>
                                    <table class="w-100" style="
                                            display: table;
                                            text-align: center;
                                            margin-top: 20px;
                                        ">
                                        <tr>
                                            <template v-if="parseInt(resultData.master_data.receive_challan) === 1">
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;width: 80%;">{{ resultData.master_data.send_by }} <br/> ({{ resultData.master_data.associate_id }}) </p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Send By</p>
                                                </td>
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;"></p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Receive By</p>
                                                </td>
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;"></p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Check By</p>
                                                </td>
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;"></p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Authorized By</p>
                                                </td>   
                                            </template>
                                            <template v-else>
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;width: 80%;">{{ resultData.master_data.send_by }} <br/> ({{ resultData.master_data.associate_id }}) </p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Send By</p>
                                                </td>
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;"></p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Receive By</p>
                                                </td>
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;"></p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Check By</p>
                                                </td>
                                                <td width="25%" style="text-align: center;">
                                                    <p style="margin: 0 auto;height: 45px;"></p>
                                                    <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Authorized By</p>
                                                </td>   
                                            </template>
                                            
                                        </tr>
                                    </table>

                                </div>
                            </template>
                            <template v-else>
                                <div id="excelArea">
                                    <div class="row">
                                        <div class="col">
                                            <h4><b>Factory Address:</b></h4>
                                            <ul style="list-style-type: none;">
                                                <li>{{ resultData.master_data.factory_information.hr_unit_name }}</li>
                                                <li>{{ resultData.master_data.factory_information.hr_unit_telephone }}</li>
                                                <li>{{ resultData.master_data.factory_information.hr_unit_emergency_contract }}</li>
                                            </ul>
                                        </div>
                                        <div class="col">
                                            <ul style="list-style-type: none;">
                                                <li><b>Challan:</b> {{ resultData.master_data.challan_no }}</li>
                                                <li><b>Challan Date:</b> {{ resultData.master_data.challan_date }}</li>
                                                <li><b>Buyer:</b> {{ resultData.master_data.b_name }}</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <p style="font-weight: 800; font-size: large; text-align: center;">Finish Challan</p>

                                    <table class="table table-sm table-bordered">
                                        <tr>
                                            <th class="text-center">Serial</th>
                                            <th class="text-center">Style</th>
                                            <th class="text-center">Order</th>
                                            <th class="text-center">PO</th>
                                            <th class="text-center">Color</th>
                                            <th class="text-center">PO Qty</th>
                                            <th class="text-center">Production Qty (PO)</th>
                                            <th class="text-center">Line</th>
                                            <th class="text-center">Size</th>
                                            <th class="text-center">Production Qty (Size)</th>
                                        </tr>
                                        <template v-for="(size, idx) in resultData.finish_sizes">
                                            <tr v-for="(sz, s) in size" :key="`${s}_${idx}`">
                                                <td v-if="s === 0" :rowspan="Object.keys(size).length">{{ idx + 1 }}</td>
                                                <td class="text-center" v-if="s === 0" :rowspan="Object.keys(size).length">{{ sz.stl_no }}</td>
                                                <td class="text-center" v-if="s === 0" :rowspan="Object.keys(size).length">{{ sz.order_code }}</td>
                                                <td class="text-center" v-if="s === 0" :rowspan="Object.keys(size).length">{{ sz.po_no }}</td>
                                                <td class="text-center" v-if="s === 0" :rowspan="Object.keys(size).length">{{ sz.clr_name }}</td>
                                                <td class="text-center" v-if="s === 0" :rowspan="Object.keys(size).length">{{ sz.po_qty }}</td>
                                                <td class="text-center" v-if="s === 0" :rowspan="Object.keys(size).length">{{ sz.shift_qty }}</td>
                                                <td class="text-center">{{ sz.hr_line_name }}</td>
                                                <td class="text-center">{{ sz.size }}</td>
                                                <td class="text-center">{{ sz.prod_qty }}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td colspan="6" class="text-right"><b>Total</b></td>
                                            <td class="text-center"><b>{{ resultData.finish_sizes.reduce((sum, group) => sum + (Number(group[0]?.shift_qty) || 0), 0) }}</b></td>
                                            <td colspan="2">&nbsp;</td>
                                            <td class="text-center"><b>{{ resultData.finish_sizes.reduce((total, group) => 
                                                total + Object.values(group).reduce((sum, item) => 
                                                sum + (Number(item.prod_qty) || 0), 0
                                                ), 0
                                            )
                                            }}</b></td>
                                        </tr>
                                        
                                    </table>

                                    <table class="w-100" style="
                                            display: table;
                                            text-align: center;
                                            margin-top: 20px;
                                        ">
                                        <tr>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;width: 80%;">{{ resultData.master_data.send_by }} <br/> ({{ resultData.master_data.associate_id }}) </p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Send By</p>
                                            </td>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;"></p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Receive By</p>
                                            </td>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;"></p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Check By</p>
                                            </td>
                                            <td width="25%" style="text-align: center;">
                                                <p class="signature-height" style="margin: 0 auto;"></p>
                                                <p style="margin: 0 auto;border-top: 1px dashed black;width: 60%;font-weight: bold;">Authorized By</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>
</template>
<script>
import SimplePrint from "simple-print";
import WashSlip from "./WashSlip.vue";

export default {
    name: "Challan_View",
    props: ["data", "challan_id"],
    components: { WashSlip },
    data() {
        return {
            loader: true,
            resultData: [],
            total_shift_qty: null,
            total_carton_qty: null,
            view_type:'print',
            challan_table_columns: [
                { key: 'item', title: 'Item', isVisible: true,textAlign:'left' },
                { key: 'buyer_id', title: 'Buyer', isVisible: false,textAlign:'left' },
                { key: 'br_id', title: 'Brand', isVisible: false,textAlign:'left' },
                { key: 'stl_no', title: 'Style', isVisible: false,textAlign:'left' },
                { key: 'order_code', title: 'Order Code', isVisible: false,textAlign:'center' },
                { key: 'po_no', title: 'PO No', isVisible: false,textAlign:'center' },
                { key: 'stl_description', title: 'Description', isVisible: true,textAlign:'left' },
                { key: 'clr_name', title: 'Color', isVisible: false,textAlign:'left' },
                { key: 'po_qty', title: 'PO Qty', isVisible: false,textAlign:'center' },
                { key: 'shift_qty', title: 'Shift Qty', isVisible: true,textAlign:'center'  },
                { key: 'shift_uom_id', title: 'Shift UOM', isVisible: true,textAlign:'center'  },
                { key: 'carton_qty', title: 'Qty', isVisible: false,textAlign:'center' },
                { key: 'uom', title: 'PKG UOM', isVisible: false,textAlign:'center' },
                { key: 'invoice', title: 'Invoice', isVisible: false,textAlign:'left' },
                { key: 'rmks', title: 'Remarks', isVisible: true,textAlign:'left'  }
            ],
            wash_types:{
                1:'Wash',
                2:'Rewash',
                3:'Rhinestone',
                4:'Return Production',
                5:'Return Sewing',
            },
            barcodeOptions: {
                height: 30,
                width: 1.5,
                displayValue: true,
                fontSize: 12,
                margin: 5
            }
        };
    },
     mounted() {
        window.addEventListener("keydown", this.preventPrintShortcut);
        window.addEventListener("beforeunload", () => {
          if (qz && qz.websocket.isActive()) {
            qz.websocket.disconnect();
          }
        });
    },
    beforeDestroy() { // use beforeUnmount in Vue 3
        window.removeEventListener("keydown", this.preventPrintShortcut);
    },
    created() {
        axios
            .get("/production/newchallan/list/" + this.challan_id)
            .then((response) => {
                if (response.data.type === "success") {
                    this.resultData = response.data.value;
                    Object.entries(this.resultData.child_general_data).forEach(
                        ([key, value]) => {
                            this.resultData.child_data.push({
                                id: value.id,
                                item: value.mr_cat_item_id,
                                item_name: value.item_name,
                                b_name: value.b_name ? value.b_name : null,
                                br_name: value.br_name ? value.br_name : null,
                                buyer: value.buyer ? value.buyer : null,
                                po_no: value.po_no,
                                order_code: value.order_code,
                                stl_no: value.stl_no,
                                brand: value.brand,
                                stl_description: value.stl_description,
                                clr_name: value.clr_name,
                                po_qty: value.po_qty,
                                shift_qty: value.shift_qty,
                                shift_uom_name: value.shift_uom_name,
                                carton_qty: value.carton_qty,
                                carton_uom_name: value.carton_uom_name,
                                invoice: value.invoice,
                                remarks: value.remarks,
                            });
                        }
                    );
                    if (this.resultData.child_data.length != 0) {
                        Object.entries(this.resultData.child_data).forEach(
                            ([key, value]) => {
                                if (value.shift_qty) {
                                    this.total_shift_qty += parseFloat(value.shift_qty);
                                }
                                if (value.carton_qty) {
                                    this.total_carton_qty += parseFloat(value.carton_qty);
                                }
                            }
                        );
                    }

                    if(parseInt(this.resultData.master_data.challan_type) === 1){
                        const keyFieldMap = {
                            // item: 'item_name',
                            buyer_id: (d) => d.buyer || d.b_name,
                            stl_no: 'stl_no',
                            order_code: 'order_code',
                            po_no: 'po_no',
                            // stl_description: 'stl_description',
                            clr_name: 'clr_name',
                            po_qty: 'po_qty',
                            // shift_qty: 'shift_qty',
                            // shift_uom_id: 'shift_uom_name',
                            carton_qty: 'carton_qty',
                            uom: 'carton_uom_name',
                            invoice: 'invoice',
                            // rmks: 'remarks',
                        };

                        this.challan_table_columns.forEach(col => {
                            const field = keyFieldMap[col.key];

                            if (typeof field === 'function') {
                                col.isVisible = this.resultData.child_data.some(field);
                            } else if (typeof field === 'string') {
                                col.isVisible = this.resultData.child_data.some(d => !!d[field]);
                            } else {
                                col.isVisible = true;
                            }
                        });
                    }
                    this.loader = false;
                    if(this.resultData && this.resultData.master_data && this.resultData.master_data.challan_type == '2' && typeof qz !== 'undefined') {
                        this.$nextTick(() => {
                            this.autoPosPrint();
                        });
                    }
                }
            });
    },
    computed: {
        pdfUrl() {
            return `/production/newchallan/downloadpdf/${this.challan_id}`;
        },
        totalColspan()
        {
            let total = 0;
            this.challan_table_columns.forEach(col => {
                if(!['shift_qty','shift_uom_id','carton_qty','uom','invoice','rmks'].includes(col.key) && col.isVisible)
                {
                    console.log(col.key);

                    total++;
                }
            });
            return total;
        },
        osUnitLabel() {
            const osUnit = this.$parent.attributes.os_units?.[this.resultData.master_data.os_unit_id];
            return osUnit?.replaced_by || osUnit?.name || '';
        },
        uniqueStyleNos() {
          if (!Array.isArray(this.resultData.wash_colors)) return "";
          return Array.from(
            new Set(this.resultData.wash_colors.map(i => i?.stl_no).filter(Boolean))
          ).join(", ");
        },
        uniqueOrderNos() {
          if (!Array.isArray(this.resultData.wash_colors)) return "";
          return Array.from(
            new Set(this.resultData.wash_colors.map(i => i?.order_code).filter(Boolean))
          ).join(", ");
        },
        uniqueClrNos() {
          if (!Array.isArray(this.resultData.wash_colors)) return "";
          return Array.from(
            new Set(this.resultData.wash_colors.map(i => i?.color).filter(Boolean))
          ).join(", ");
        },
    },
    methods: {
        preventPrintShortcut(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'p') {
            e.preventDefault();
            e.stopPropagation();
            $.notify("Printing is disabled on this page.","error");
            }
        },
        printFunction() {
            this.view_type= 'print';
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/fontawesome.css",
                    base_url + "/assets/css/print/production/challanview.css",
                ],
            });
            let fitsOnA4 = false;
            const duplicateGslAllowed = parseInt(this.resultData.master_data.challan_type) === 3 && parseInt(this.resultData.master_data.to_unit_id) === 16;
            if(duplicateGslAllowed) {
                const measureHeight = (el) => {
                    const clone = el.cloneNode(true);
                    clone.style.position = "absolute";
                    clone.style.left = "-99999px";
                    clone.style.top = "-99999px";
                    clone.style.width = getComputedStyle(el).width;
                    document.body.appendChild(clone);
                    const height = clone.scrollHeight || clone.getBoundingClientRect().height;
                    document.body.removeChild(clone);
                    return height;
                };

                // ---------------------------------------
                // Helper: get A4 height in px
                // ---------------------------------------
                const getA4Height = () => {
                    const test = document.createElement("div");
                    test.style.position = "absolute";
                    test.style.left = "-99999px";
                    test.style.top = "-99999px";
                    test.style.height = "297mm";
                    document.body.appendChild(test);
                    const h = test.getBoundingClientRect().height;
                    document.body.removeChild(test);
                    return h;
                };

                // ---------------------------------------
                // Measure sizes
                // ---------------------------------------
                const contentHeight = measureHeight(printArea);
                const a4Height = getA4Height();
                // measure separator height
                const sep = document.createElement("div");
                sep.style.position = "absolute";
                sep.style.left = "-99999px";
                sep.style.top = "-99999px";
                sep.innerHTML =
                    '<p style="white-space:nowrap;text-align:center;">' +
                    '<i class="fa fa-scissors" style="font-size:16px"></i>' +
                    '--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------' +
                    "</p>";
                document.body.appendChild(sep);
                const sepHeight = sep.scrollHeight || sep.getBoundingClientRect().height;
                document.body.removeChild(sep);

                const combinedHeight = contentHeight + sepHeight + contentHeight;

                fitsOnA4 = combinedHeight <= a4Height;
            }

            if (this.resultData.master_data.challan_type == 1 || (duplicateGslAllowed && fitsOnA4)) {
                var combined = document.createElement('div');
                combined.innerHTML = document.getElementById("printArea").outerHTML + '<br/> <p style="white-space: nowrap;text-align:center;"><i class="fa fa-scissors" aria-hidden="true" style="font-size:16px"></i>--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</p> <br/><br/>' + document.getElementById("printArea").outerHTML;
                combined.id = 'new';
                print.render(combined);
            } else {

                print.render(document.getElementById("printArea"));
            }
        },
        slipPrint() {
            this.view_type= 'print';
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/fontawesome.css",
                    base_url + "/assets/css/print/production/challanview.css",
                ],
            });

            if (this.resultData.master_data.challan_type == 1) {
                var combined = document.createElement('div');
                combined.innerHTML = document.getElementById("printArea").outerHTML + '<br/> <p style="white-space: nowrap;text-align:center;"><i class="fa fa-scissors" aria-hidden="true" style="font-size:16px"></i>--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</p> <br/><br/>' + document.getElementById("slip_print_area").outerHTML;
                combined.id = 'new';
                print.render(combined);
            } else {

                print.render(document.getElementById("slip_print_area"));
            }


        },
        ensureQzConnection() {
          if (typeof qz === 'undefined') {
            return Promise.reject("QZ Tray library not loaded");
          }
          if (qz.websocket.isActive()) {
            return Promise.resolve();
          }
          return qz.websocket.connect();
        },
        autoPosPrint() {
          const slipArea = document.getElementById('slip_print_area');
          if (!slipArea) {
            console.error("Slip print area not found!");
            return;
          }

          // Grab your HTML
          const slipHtml = slipArea.outerHTML;

          // Add CSS links inside a <style> or <link>
          const baseUrl = window.location.origin;
          const htmlWithStyles = `
            <html>
              <head>
                <link rel="stylesheet" href="${baseUrl}/assets/css/bootstrap-5-2-0.css">
                <link rel="stylesheet" href="${baseUrl}/assets/css/fontawesome.css">
                <link rel="stylesheet" href="${baseUrl}/assets/css/print/production/challanview.css">
                <style>
                  /* Optional inline CSS overrides */
                  body { font-size: 11px; }
                </style>
              </head>
              <body>${slipHtml}</body>
            </html>
          `;

          this.ensureQzConnection()
            .then(() => qz.printers.getDefault())
            .then(printer => {
              const config = qz.configs.create(printer);
              const data = [{
                type: 'html',
                format: 'plain',
                data: htmlWithStyles
              }];
              return qz.print(config, data);
            })
            .then(() => console.log(" Printed successfully!"))
            .catch(err => console.error(" Print failed:", err));
        },

        printExcelFunction()
        {
            this.view_type= 'excel';
            var location = 'data:application/vnd.ms-excel;base64,';
            var excelTemplate = '<html> ' +
                '<head> ' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                '</head> ' +
                '<body> ' +
                document.getElementById("excelArea").innerHTML +
                '</body> ' +
                '</html>'
            window.location.href = location + window.btoa(excelTemplate);

            this.view_type= 'print';

        },

    },
};
</script>

<style scoped>
.signature-height{height:45px;}
</style>