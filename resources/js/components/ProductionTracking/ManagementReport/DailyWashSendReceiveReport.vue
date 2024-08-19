<template>
    <div>
        <div class="panel m-0 border-bottom" v-if="searchSection">
            <div class="row px-3 pb-4" style="display: grid; grid-template-columns: repeat(6, 1fr);">

                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label has-required select-search-group">
                        <v-select
                            v-model="fields.type"
                            label="key"
                            :reduce="t => t.value"
                            :options="types"
                            id="unit"
                            placeholder="Select Please"
                        >
                        </v-select>
                        <label for="unit"> Type</label>
                    </div>
                </div>
                <div class="col pb-0">
                    <div v-if="productionDateSection" class="form-group mb-0 has-float-label has-required">
                        <input type="date" v-model="fields.production_date" class="form-control" id="incentive-date" required />
                        <label for="incentive-date">Production Date</label>
                    </div>
                </div>

                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label has-required select-search-group">
                        <v-select
                            v-model="fields.unit_id"
                            label="hr_unit_short_name"
                            :reduce="unit => unit.hr_unit_id"
                            :filterable="false"
                            :options="attributes.units"
                            id="unit"
                            placeholder="Type to search unit ..."
                        >
                        </v-select>
                        <label for="unit"> From Unit</label>
                    </div>
                </div>
                <div class="col pb-0" v-if="fields.type === 1">
                    <div class="form-group mb-0 has-float-label has-required select-search-group">
                        <v-select
                            v-model="fields.factory_id"
                            label="hr_unit_short_name"
                            :reduce="unit => unit.hr_unit_id"
                            :filterable="false"
                            :options="attributes.units"
                            id="factory"
                            placeholder="Type to search factory ..."
                        >
                        </v-select>
                        <label for="factory"> To Unit</label>
                    </div>
                </div>

                <div class="col pb-0"  v-if="fields.type === 1">
                    <div class="form-group mb-0 m-0 has-float-label select-search-group">
                        <v-select  v-model="fields.buyer_id" :options="attributes.buyers" label="b_shortname" :reduce="b=>b.b_id" id="b_id" placeholder="Type to search buyer ...">
                        </v-select>
                        <label for="b_id">Buyer</label>
                    </div>
                </div>

                <div class="col pb-0"  v-if="fields.type === 1">
                    <div class="form-group mb-0 m-0 has-float-label select-search-group">
                        <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true" :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="ind_style_id" placeholder="Type to search style ...">
                            <template slot="no-options">
                                Type to search style ...
                            </template>
                        </v-select>
                        <label for="ind_style_id">Style</label>
                    </div>
                </div>
                <div class="col pb-0"  v-if="fields.type === 1">
                    <div class="form-group mb-0 has-float-label">
                        <v-select v-model="fields.order_id" :filterable="true" :options="order_list" label="order_code"
                         :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                            <template slot="no-options">
                                Type to search Order No. ...
                            </template>
                        </v-select>
                        <label for="order_id">Order No.</label>
                        <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                    </div>
                </div>

                <div class="col pb-0"  v-if="fields.type === 1">
                    <div class="form-group mb-0 has-float-label">
                        <input type="text" v-model="fields.po_no" class="form-control" id="input_po_id" placeholder="Search PO" autocomplete="off" />
                        <label for="input_po_id">PO</label>
                    </div>
                </div>

                <div class="col pb-0" style="grid-column: 6/6;">
                    <div class="form-group mb-0 text-center pull-right">
                        <button type="button" class="btn btn-primary" @click="filter()">
                            <i class="fa fa-search"></i> Generate
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-section bg-white">
            <div class="section border-top mt-1 pt-3">
                    <div v-if="loading" class="animationLoading w-100" id="report">
                        <div id="container-loader">
                            <div id="one"></div>
                            <div id="two"></div>
                            <div id="three"></div>
                        </div>
                        <div id="four"></div>
                        <div id="five"></div>
                        <div id="six"></div>
                        <div id="seven"></div>
                    </div>
                    <div v-else >
                        <div class="report-section" id="report-section-container">
                            <div class="row">
                                <div class="col-sm-12 pt-0" id="printarea">
                                    <div class="panel">
                                        <div class="panel-body" id="report-section">

                                            <div class="col-md-12 py-0" style="font-family: Poppins, sans-serif;" v-if="Object.values(tableData).length > 0">
                                                <table class="table table-sm table-borderless" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width:25%;text-align: left;;">
                                                                <button type="button" class="btn btn-sm btn-primary mr-2" @click="searchSection = !searchSection"><i class="fa" :class="!searchSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                                                                <button type="button"   class="btn btn-sm btn-warning hidden-print mr-2" @click="printReport()"><i class="fa fa-print"></i></button>
                                                                <a :href="urldata" target="_blank" class="btn btn-sm btn-success hidden-print"><i class="fa fa-file-excel-o"></i></a>
                                                            </td>
                                                            <td style="width:50%;text-align: center;">
                                                                <b>{{ attributes.units.find(unit => unit.hr_unit_id === fields.unit_id)?.hr_unit_name }}</b><br>
                                                                <b>{{ fields.type === 1 ? 'Daily In House Received & Delivery Report' : 'Daily Sub Con Received & Delivery Report' }} Month Of {{ monthFormat(fields.production_date) }}</b><br>
                                                                <b>Date: {{dateFormat(fields.production_date)}}</b>
                                                            </td>
                                                            <td style="width:25%;text-align: right;">
                                                                <!-- <template v-if="fields.type === 1" >
                                                                    <template v-if="!editReport">
                                                                        <button type="button" class="btn btn-sm btn-info mr-2" @click="editReport = !editReport"><i class="fa fa-edit" aria-hidden="true"></i> Edit</button>
                                                                    </template>

                                                                    <template v-else>
                                                                        <button type="button" v-if="closed_po.length > 0" class="btn btn-sm btn-success mr-2" @click="closeSelectedPO"><i v-if="btnCheckLoader" class="fa fa-spinner fa-spin"></i> <i v-else
                                                                            class="fa fa-check-circle"></i> Close {{ closed_po.length }} PO</button>
                                                                        <button type="button" class="btn btn-sm btn-info mr-2" :disabled="btnDisable" @click="updateData"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else
                                                                            class="fa fa-save"></i> Save</button>
                                                                        <button type="button" class="btn btn-sm btn-danger mr-2" @click="editReport = !editReport"><i class="fa fa-window-close-o" aria-hidden="true"></i> Cancel</button>

                                                                    </template>
                                                                </template> -->



                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-12 pt-0 table-responsive report-section-fixed"  v-if="Object.values(tableData).length > 0">
                                                <template v-if="parseInt(fields.type) === 1">
                                                    <table class="table table-sm table-bordered custom-table" style="width:100%;">
                                                        <thead>
                                                            <tr class="sticky-header text-center bg-primary text-white">
                                                                <th style="white-space: nowrap;font-size: 10px;">Factory</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Buyer</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Items</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Style</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">PO No.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Country</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Color</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Order Qty</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Wash Type</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">{{ ([1,2,3]).includes(parseInt(fields.unit_id)) ? 'Prev. Send' : 'Prev. Rcv.' }}</th>
                                                                <th style="white-space: nowrap;font-size: 10px;" v-if="editReport">Act. Rcv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;" v-if="editReport">Adj. Rcv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">{{ ([1,2,3]).includes(parseInt(fields.unit_id)) ? 'Day Send' : 'Day Rcv.' }}</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Total {{ ([1,2,3]).includes(parseInt(fields.unit_id)) ? 'Send' : 'Rcv.' }}</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">{{ ([1,2,3]).includes(parseInt(fields.unit_id)) ? 'Prev. Rcv.' : 'Prev. Delv.' }}</th>
                                                                <th style="white-space: nowrap;font-size: 10px;" v-if="editReport">Act. Delv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;" v-if="editReport">Adj. Delv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">{{ ([1,2,3]).includes(parseInt(fields.unit_id)) ? 'Day Rcv.' : 'Day Delv.' }}</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Total {{ ([1,2,3]).includes(parseInt(fields.unit_id)) ? 'Rcv.' : 'Delv.' }}</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Balance</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Shipment Date</th>
                                                                <th style="white-space: nowrap;font-size: 10px;" v-if="editReport">
                                                                    <input type="checkbox" v-model="checkAll" @change="selectAll">
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-for="(buyer,b) in tableData.value">
                                                                <tr v-for="(po,p) in buyer" :key="b+'_'+p" style="text-align: center;">
                                                                    <!-- <td v-if="p === 0" :rowspan="buyer.length" style="vertical-align: top;font-size: 10px;">{{ buyer[0].factory }}</td>
                                                                    <td v-if="p === 0" :rowspan="buyer.length" style="vertical-align: top;font-size: 10px;">{{ b }}</td>
                                                                    <td v-if="p === 0" :rowspan="buyer.length" style="vertical-align: top;font-size: 10px;">{{ buyer[0].item }}</td> -->
                                                                    <td style="font-size: 10px;">{{ buyer[0].factory }}</td>
                                                                    <td style="font-size: 10px;white-space: nowrap;">{{ b }}</td>
                                                                    <td style="font-size: 10px;white-space: nowrap;">{{ buyer[0].item }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;overflow: hidden;text-overflow: ellipsis;max-width: 120px;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;" :title="po.po_no">{{ po.po_no }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.cnt_name }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.clr_name }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.po_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.wash_type }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prev_rcvd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;padding: 0 !important;" v-if="editReport">
                                                                        <input type="text" class="form-control bg-primary text-white text-center" style="height: 24px;border-radius: 0;margin: 0;border: 1px solid white;" placeholder="0" :id="`adjusted_rcvd_qty_${b}_${p}`" v-model="po.act_rcvd_qty" @input="setRcvQty(po)">
                                                                    </td>
                                                                    <td style="white-space: nowrap;font-size: 10px;padding: 0 !important;" v-if="editReport">
                                                                        <input type="text" class="form-control bg-primary text-white text-center" style="height: 24px;border-radius: 0;margin: 0;border: 1px solid white;" placeholder="0" :id="`adjusted_rcvd_qty_${b}_${p}`" v-model="po.rcvd_qty" @input="po.update_status = true">
                                                                    </td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prod_date_rcvd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.total_rcvd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prev_dlvrd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;padding: 0 !important;" v-if="editReport">
                                                                        <input type="text" class="form-control bg-primary text-white text-center" style="height: 24px;border-radius: 0;margin: 0;border: 1px solid white;" placeholder="0" :id="`adjusted_dlvrd_qty_${b}_${p}`" v-model="po.act_send_qty" @input="setDlvrQty(po)">
                                                                    </td>
                                                                    <td style="white-space: nowrap;font-size: 10px;padding: 0 !important;" v-if="editReport">
                                                                        <input type="text" class="form-control bg-primary text-white text-center" style="height: 24px;border-radius: 0;margin: 0;border: 1px solid white;" placeholder="0" :id="`adjusted_dlvrd_qty_${b}_${p}`" v-model="po.send_qty" @input="po.update_status = true">
                                                                    </td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prod_date_dlvrd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.total_dlvrd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.balance_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ dateFormat(po.shipment_date) }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;padding: 0 !important;" v-if="editReport">
                                                                        <input type="checkbox" :id="`po_id_${b}_${p}`" v-model="closed_po" :value="po.po_id">
                                                                    </td>
                                                                </tr>
                                                                <tr :key="b" style="background:#e7ffdd;text-align: center;">
                                                                    <td style="white-space: nowrap;text-align: left !important;" colspan="7"><b style="font-size: 10px;">{{ b }} Total</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{po_qty}) => parseInt(total) + parseInt(po_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prev_rcvd_qty}) => parseInt(total) + parseInt(prev_rcvd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;" colspan="2" v-if="editReport"></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prod_date_rcvd_qty}) => parseInt(total) + parseInt(prod_date_rcvd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{total_rcvd_qty}) => parseInt(total) + parseInt(total_rcvd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prev_dlvrd_qty}) => parseInt(total) + parseInt(prev_dlvrd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;" colspan="2" v-if="editReport"></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prod_date_dlvrd_qty}) => parseInt(total) + parseInt(prod_date_dlvrd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{total_dlvrd_qty}) => parseInt(total) + parseInt(total_dlvrd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{balance_qty}) => parseInt(total) + parseInt(balance_qty||0),0) }}</b></td>
                                                                    <td></td>
                                                                    <td style="white-space: nowrap;" v-if="editReport"></td>
                                                                </tr>
                                                            </template>
                                                            <tr style="background:#e7ffdd;text-align: center;">
                                                                <td style="white-space: nowrap;text-align: left !important;" colspan="7"><b style="font-size: 10px;">Grand Total</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.po_qty }}</b></td>
                                                                <td style="white-space: nowrap;"></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prev_rcvd_qty }}</b></td>
                                                                <td style="white-space: nowrap;" colspan="2" v-if="editReport"></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prod_date_rcvd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.total_rcvd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prev_dlvrd_qty }}</b></td>
                                                                <td style="white-space: nowrap;" colspan="2" v-if="editReport"></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prod_date_dlvrd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.total_dlvrd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.balance_qty }}</b></td>
                                                                <td></td>
                                                                <td style="white-space: nowrap;" v-if="editReport"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </template>
                                                <template v-else>
                                                    <table class="table table-sm table-bordered custom-table" style="width:100%;">
                                                        <thead>
                                                            <tr class="sticky-header text-center bg-primary text-white">
                                                                <th style="white-space: nowrap;font-size: 10px;">Factory</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Buyer</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Items</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Style</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Color</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Wash Type</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Prev. Rcv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Day Rcv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Total Rcv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Prev. Delv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Day Delv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Total Delv.</th>
                                                                <th style="white-space: nowrap;font-size: 10px;">Balance</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-for="(buyer,b) in tableData.value">
                                                                <tr v-for="(po,p) in buyer" :key="b+'_'+p" style="text-align: center;">
                                                                    <td v-if="p === 0" :rowspan="buyer.length" style="vertical-align: top;font-size: 10px;">{{ buyer[0].factory }}</td>
                                                                    <td v-if="p === 0" :rowspan="buyer.length" style="vertical-align: top;font-size: 10px;">{{ b }}</td>
                                                                    <td style="vertical-align: top;font-size: 10px;">{{ po.item }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.style }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.color }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.wash_category }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prev_rcvd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prod_date_rcvd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.total_rcvd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prev_dlvrd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.prod_date_dlvrd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.total_dlvrd_qty }}</td>
                                                                    <td style="white-space: nowrap;font-size: 10px;">{{ po.balance_qty }}</td>
                                                                </tr>
                                                                <tr :key="b" style="background:#e7ffdd;text-align: center;">
                                                                    <td style="white-space: nowrap;text-align: left !important;" colspan="6"><b style="font-size: 10px;">{{ b }} Total</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prev_rcvd_qty}) => parseInt(total) + parseInt(prev_rcvd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prod_date_rcvd_qty}) => parseInt(total) + parseInt(prod_date_rcvd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{total_rcvd_qty}) => parseInt(total) + parseInt(total_rcvd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prev_dlvrd_qty}) => parseInt(total) + parseInt(prev_dlvrd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{prod_date_dlvrd_qty}) => parseInt(total) + parseInt(prod_date_dlvrd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{total_dlvrd_qty}) => parseInt(total) + parseInt(total_dlvrd_qty||0),0) }}</b></td>
                                                                    <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ buyer.reduce((total,{balance_qty}) => parseInt(total) + parseInt(balance_qty||0),0) }}</b></td>
                                                                </tr>
                                                            </template>
                                                            <tr style="background:#e7ffdd;text-align: center;">
                                                                <td style="white-space: nowrap;text-align: left !important;" colspan="6"><b style="font-size: 10px;">Grand Total</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prev_rcvd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prod_date_rcvd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.total_rcvd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prev_dlvrd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.prod_date_dlvrd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.total_dlvrd_qty }}</b></td>
                                                                <td style="white-space: nowrap;"><b style="font-size: 10px;">{{ tableData.balance_qty }}</b></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </template>
                                            </div>
                                        </div>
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
export default {
    name: "DailyWashSendReceiveReport",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow: true,
            loading:false,
            searchSection:true,
            editReport:false,
            btnDisable:false,
            btnLoader:false,
            btnCheckLoader:false,
            types:[{key:'In House Wash',value:1},{key:'Sub Contract Wash',value:2}],
            fields: {
                type:1,
                unit_id: null,
                factory_id: null,
                production_date: null,
                stl_id:null,
                order_id:null,
                buyer_id:null,
                po_no:null
            },
            floors: [],
            styleList:[],
            poList:[],
            order_list:[],
            tableData: [],
            closed_po:[],
            floorSection:true,
            styleSection:false,
            indStyleSection:false,
            orderSection:false,
            poInputSection:false,
            poSection:false,
            dateSection:false,
            productionDateSection:true,
            ship_flag:false,
            filterSection:false,
            urldata:null,
            checkALl:false,
            search_params:{
                buyer:null,
                stl_no:null,
                po_no:null,
                clr_name:null,
                cnt_name:null,
                po_qty:null
            }
        };
    },
    props: ["attributes"],
    computed: {
        // poDataList()
        // {
        //     if (this.tableData.value.length > 0) {

        //         let products = this.tableData.value.filter((item) => {
        //             const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
        //                 if (value) {
        //                     return value.trim() !== ''
        //                 }
        //                 return false;
        //             });
        //             if (!anyConditionNonEmpty) {
        //                 // If all conditions are empty, return true for all items
        //                 return true;
        //             }
        //             return Object.entries(this.search_params).every(([key, conditionValue]) => {
        //                 const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
        //                 // Check if condition is non-empty before filtering
        //                 if (conditionValue && conditionValue.trim() === '') {
        //                     return true;
        //                 }
        //                 return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
        //             });
        //         });

        //         return products;
        //     }
        //     return [];
        // }

    },
    created() {
        this.fields.production_date = this.attributes.current_date;
    },
    methods: {
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },
        headerDateFormat(date)
        {
            return date ? moment(date).format('DD MMMM') : null;
        },
        currentDateFormat(date)
        {
            return date ? moment(date).add(1, 'days').format('DD MMMM') : null;
        },
        monthFormat(date)
        {
            return date ? moment(date).format('MMMM YYYY') : null;
        },

        async filter() {
            let flag = false;
            if(!this.fields.type)
            {
                flag = true;
                $.notify('Please select type','error');
            }
            if(this.fields.type === 1)
            {
                if(!this.fields.unit_id)
                {
                    flag = true;
                    $.notify('Please select wash unit','error');
                }
                if(!this.fields.factory_id)
                {
                    flag = true;
                    $.notify('Please select factory','error');
                }
                if(!this.fields.production_date)
                {
                    flag = true;
                    $.notify('Please select date','error');
                }
            }
            if(!flag)
            {
                var query = $.param(this.fields);
                const url = "/production-tracking/daily-wash-send-receive-report-data";
                this.tableData = [];
                this.closed_po = [];
                this.loading = true;
                await axios.get(url, {params:this.fields})
                    .then((response) => {
                            this.editReport = false;
                            this.loading = false;
                            this.searchSection = false;
                            this.btnDisable=false;
                            this.btnLoader=false;
                            this.btnCheckLoader=false;
                            this.checkALl = false;
                            this.tableData = response.data;
                            this.urldata = url + '?excel=download&'+query;


                    }).catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });

            }


        },


        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.styleList = response.data;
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

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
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

        excelDownload(type) {
            var myBlob =  new Blob( [$("#excelArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.fields.report_type+"-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

        printReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/production/wash-report.css",
                ],
            });

            print.render(document.getElementById("printarea"));
        },

        async updateData()
        {
            if(this.btnDisable)
            {
                return;
            }
            let formData = {
                wash_unit_id: this.fields.unit_id,
                factory_unit_id: this.fields.factory_id,
                date: moment(this.fields.production_date).subtract(1,'days').format('YYYY-MM-DD'),
                po_list: Object.values(this.tableData.value).flatMap(item => item).filter((item) => item.update_status === true)
            };
            if(formData.po_list.length > 0)
            {
                this.btnLoader = this.btnDisable = true;
                await axios.post('/production/wash-balance',formData)
                    .then(res => {
                        this.btnLoader = this.btnDisable = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.filter();
                            this.editReport = false;
                        }
                    })
                    .catch(err=>{
                        console.log(err);
                    });
            }else{
                $.notify('Please modify any data','error');
            }

        },

        selectAll()
        {
            this.checkALl = !this.checkALl;
            this.closed_po = this.checkALl ? Object.values(this.tableData.value).flatMap(item => item).map(item => item.po_id) : [];
        },

        setRcvQty(po){
            po.rcvd_qty = parseInt(po.prev_rcvd_qty) > 0 ? (parseInt(po.act_rcvd_qty||0) - parseInt(po.prev_rcvd_qty||0)) : parseInt(po.act_rcvd_qty||0);
            po.update_status = true;
        },
        setDlvrQty(po){
            po.send_qty = parseInt(po.prev_dlvrd_qty) > 0 ? (parseInt(po.act_send_qty||0) - parseInt(po.prev_dlvrd_qty||0)) : parseInt(po.act_send_qty||0);
            po.update_status = true;
        },
        closeSelectedPO()
        {
            if(this.closed_po.length > 0)
            {
                if(confirm(`Are you sure to closed ${this.closed_po.length} selected PO?`))
                {
                    this.btnCheckLoader = true;
                    axios.post('/production-tracking/wash-po-closed',{po_ids:this.closed_po})
                    .then(res => {
                        this.btnCheckLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.filter();
                            this.editReport = false;
                            this.closed_po = [];
                        }
                    })
                    .catch(err=>{
                        console.log(err);
                    });
                }
            }

        }

    },

};
</script>
<style scoped>
body {
    font-family: Poppins, sans-serif;
        }
.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 0;
    left: 0;
    display: inline-block;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}
.nav-pills .nav-link {
    color: #089bab;
    background: #ceebee;
    border-radius: 25px;
}
.nav-pills .nav-link.active, .nav-pills .show>.nav-link,.nav-pills .nav-link:hover {
    color: #ffffff;
    background: #099fb0;
    border-radius: 25px;
    box-shadow: 0px 0px 5px rgba(0,0,0,0.5);
}
#pills-tab li{
    min-width: 220px;
}
#pills-tab li a{
    text-align: center;
}
#cutting-report table{
    font-size: 10px !important;
}
.sticky-header{
    position: sticky;
    top: 0;
}
.filter-div{
    position: fixed;
    top: 80px;
    right: 0px;
    width: 30px;
    height: 30px;
    background: #2fa360;
    box-shadow: 0 0px 1px rgba(0, 0, 0, 0.5);
    text-align: center;
    padding-top: 0px;
    box-sizing: border-box;
    font-size: 18px;
    color: white;
    border-radius: 3px;
    z-index: 9999;
}
.report-section-fixed {
    height: calc(100vh - 200px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
</style>
