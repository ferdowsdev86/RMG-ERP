<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info mb-0">
                <div class="panel-body p-0">
                    <div class="col-md-12 p-0">
                        <div class="panel panel-info">
                            <div class="panel-body pb-0">
                                <div class="row">

                                    <div class="col-md-2 px-1">
                                        <!-- Start :: Brand Select Box -->
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="query.unit" multiple id="unit"
                                                :options="attributes.units" label="hr_unit_short_name"
                                                :reduce="(unit) => unit.hr_unit_id"
                                                placeholder="Choose Production Unit..."></v-select>
                                            <label for="unit">Production Unit</label>
                                        </div>
                                        <!-- End :: Brand Select Box -->
                                    </div>
                                    <div class="col-md-2 px-1">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="query.buyer" multiple :options="attributes.buyers"
                                                label="b_name" :reduce="(buyer) => buyer.b_id"
                                                placeholder="Choose Buyer..."></v-select>
                                            <label for="buyer">Buyer</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 px-1">
                                        <!-- Start :: Brand Select Box -->
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="query.brand" multiple :options="attributes.brands"
                                                label="br_name" :reduce="(brand) => brand.br_id"
                                                placeholder="Choose Brand..."></v-select>
                                            <label for="brand">Brand</label>
                                        </div>
                                        <!-- End :: Brand Select Box -->
                                    </div>
                                    <div class="col-md-3 px-1">
                                        <!-- Start :: Style Select Box -->
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="style_items" multiple :options="Object.values(style_list)"
                                                label="stl_no" @search="onStyleSearch" :filterable="true" @close="style_list = style_items"
                                                placeholder="Choose Style..." :close-on-select="true" clear-search-on-select></v-select>
                                            <label for="style">Style</label>
                                        </div>
                                        <!-- End :: Style Select Box -->
                                    </div>
                                    <div class="col-md-3 px-1">
                                        <!-- Start :: Order Select Box -->
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="order_items" multiple :options="Object.values(order_list)" :filterable="true"
                                                label="order_code" @search="onOrderSearch"  @close="order_list = order_items"
                                                placeholder="Choose Order..." :close-on-select="true" clear-search-on-select></v-select>
                                            <label for="order">Order</label>
                                        </div>
                                        <!-- End :: Order Select Box -->
                                    </div>
                                    <div class="col-md-6 px-1">
                                        <!-- Start :: PO Number Input Box -->
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="po_items" multiple :options="Object.values(po_list)" :filterable="true"
                                                label="po_text"  @search="onPOSearch" @close="po_list = po_items"
                                                placeholder="Choose PO..." :close-on-select="true" clear-search-on-select></v-select>
                                            <label for="po_id">PO No.</label>
                                        </div>
                                        <!-- End :: PO Number Input Box -->
                                    </div>
                                    
                                    <div class="col-md-2 px-1">
                                        <div class="form-group mb-0">
                                            <label for="type" style="top: -3px;left: 25px;outline: none;background: #fff;position: absolute;cursor: text;line-height: 1;padding: 0 1px;color: #9a9a9a !important;"> Type </label>
                                            <div class="custom-input-div m-0 d-flex">
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="form-week"
                                                        class="date_type custom-control-input"
                                                        v-model="query.date_type" value="week" checked />
                                                    <label class="custom-control-label cursor-pointer"
                                                        for="form-week">
                                                        Week
                                                    </label>
                                                </div>

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="form-range"
                                                        class="date_type custom-control-input"
                                                        v-model="query.date_type" value="range" />
                                                    <label class="custom-control-label cursor-pointer"
                                                        for="form-range">
                                                        Range
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-2 px-0" v-if="query.date_type === 'week'">
                                        <div class="form-group mb-0 has-float-label">
                                            <input type="week" id="week" v-model="query.week"
                                                placeholder="Enter week" required="required"
                                                autocomplete="off" class="form-control" />
                                            <label for="week">Week</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 px-0" id="range-form" v-if="query.date_type === 'range'">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-0 has-float-label">
                                                    <input type="date" v-model="query.from_date"
                                                        @change="setFromDate"
                                                        class="report_date datepicker form-control"
                                                        id="from_date" placeholder="Y-m-d"
                                                        autocomplete="off" />
                                                    <label for="from_date">From Delivery Date</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 pl-2">
                                                <div class="form-group mb-0 has-float-label">
                                                    <input type="date" v-model="query.to_date"
                                                        @change="setToDate"
                                                        class="report_date datepicker form-control"
                                                        id="to_date" placeholder="Y-m-d"
                                                        autocomplete="off" />
                                                    <label for="to_date">To Delivery Date</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                       
                                    <div class="col-md-2">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="query.request_status" label="value"
                                                :reduce="comment => comment.key" :options="requesting"
                                                placeholder="Choose Status..."></v-select>
                                            <label for="requesting">Request Type</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-2 px-1">
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select v-model="query.sender_ids" multiple
                                                :options="Object.values(attributes.sender_list)" label="name"
                                                :reduce="(sender) => sender.id"
                                                placeholder="Choose Sender..."></v-select>
                                            <label for="sender_id">Sender</label>
                                        </div>
                                    </div> -->
                                    <div class="col-md-2 px-1">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="query.country_ids" multiple
                                                :options="Object.values(attributes.country_list)" label="cnt_name"
                                                :reduce="(country) => country.cnt_id"
                                                placeholder="Choose Country..."></v-select>
                                            <label for="country_id">Country</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 px-1">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <input type="date" v-model="query.sent_date"
                                                class="report_date datepicker form-control"
                                                id="sent_date" placeholder="Y-m-d"
                                                autocomplete="off" />
                                            <label for="sent_date">Sent Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 px-1">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="query.comments" label="value"
                                                :reduce="remarks => remarks.value" :options="remarks"
                                                placeholder="Choose remarks..." id="remarks"></v-select>
                                            <label for="remarks">Remarks</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 px-1">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <v-select v-model="query.carton_status" label="value"
                                                :reduce="ctn_status => ctn_status.key" :options="carton_status"
                                                placeholder="Choose Status..." id="carton-qty-status"></v-select>
                                            <label for="carton-qty-status">Carton & Qty Status</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0 text-center pull-right">
                                            <button type="button" class="btn btn-success mr-3" title="Search"
                                                @click="getData()">
                                                <i class="fa fa-search"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" title="Reset"
                                                @click="reload()">
                                                <i class="fa fa-refresh"></i>
                                            </button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 pt-0">
            <div class="panel panel-info mb-0">
                <div class="panel-body">
                    <div class="row">
                        <!-- Start :: PO Number Input Box -->
                        <!-- <div class="col-md-6" v-if="!loader">
                         <div class="col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="limit"
                                    :options="per_page_data" @input="getData()"
                                ></v-select>
                                <label for="po_id">Show</label>
                            </div>
                        </div>
                    </div> -->
                        <!-- End :: PO Number Input Box -->
                        <div class="col mb-3" v-if="!loader">
                            <button type="button" class="btn btn-md btn-primary hidden-print mr-3" @click="printReport"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                                style="font-size: 14px; position: absolute; top: 12px; right: 80px">
                                <i class="las la-print"></i>
                            </button>

                            <a :href="urldata" target="_blank" class="btn btn-md btn-info hidden-print mr-3" id="excel"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"
                                style="position: absolute; right: 28px; top: 12px"><i
                                    class="fa fa-file-excel-o"></i></a>
                            <button v-if="inputField.po_id.length > 0" type="button" class="btn btn-primary btn-sm"
                                @click="returnToMerchandiser = true"
                                style="position: absolute; right: 285px; top: 12px"><i
                                    class="ace-icon fa fa-share-square-o "></i>Return to Merchandiser</button>
                            <button v-if="inputField.po_id.length > 0" type="button" class="btn btn-primary btn-sm"
                                @click="poDownload" style="position: absolute; right: 147px; top: 12px"><i
                                    class="ace-icon fa fa-download "></i>Download PO</button>
                        </div>
                    </div>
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

                    <div class="row" v-else>
                        <div class="col-md-12" id="printArea">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-hover table-bordered table-striped table-sm"
                                    style="width:100%;">
                                    <thead>
                                        <tr class="sticky-top bg-primary" style="z-index: 2;">
                                            <th scope="col" class="text-center print-hide">
                                                <input v-if="tableData.length != 0" type="checkbox"
                                                    v-model="inputField.po_all_check" @change='poAllCheck()'>
                                            </th>
                                            <th class="capitalize cursor-pointer text-center">Order Unit</th>
                                            <th class="capitalize cursor-pointer text-center">Prod Unit</th>
                                            <th class="capitalize cursor-pointer text-center">Buyer&nbsp;Contract</th>
                                            <th class="capitalize cursor-pointer text-center">Invoice No</th>
                                            <th class="capitalize cursor-pointer text-center">Style</th>
                                            <th class="capitalize cursor-pointer text-center">Order&nbsp;No</th>
                                            <th class="capitalize cursor-pointer text-center">Buyer</th>
                                            <th class="capitalize cursor-pointer text-center">Brand</th>
                                            <th class="capitalize cursor-pointer text-center">PO&nbsp;No</th>
                                            <th class="capitalize cursor-pointer text-center">Sender</th>
                                            <th class="capitalize cursor-pointer text-center">Country</th>
                                            <th class="capitalize cursor-pointer text-center">Storage&nbsp;Location</th>
                                            <th class="capitalize cursor-pointer text-center">PO&nbsp;QTY</th>
                                            <th class="capitalize cursor-pointer text-center">Color&nbsp;Name</th>
                                            <th class="capitalize cursor-pointer text-center">Color&nbsp;Qty</th>
                                            <th class="capitalize cursor-pointer text-center">Carton&nbsp;Qty</th>
                                            <th class="capitalize cursor-pointer text-center">Carton&nbsp;Size</th>
                                            <th class="capitalize cursor-pointer text-center">Carton&nbsp;&&nbsp;Qty Status</th>
                                            <th class="capitalize cursor-pointer text-center">Final&nbsp;inspection&nbsp;<br>Date</th>
                                            <th class="capitalize cursor-pointer text-center">PO&nbsp;<br>Ex-fty</th>
                                            <th class="capitalize cursor-pointer text-center">Actual Ex-fty</th>
                                            <th class="cursor-pointer text-center">Time&nbsp;Of&nbsp;Delivery</th>
                                            <th class="cursor-pointer text-center">Month</th>
                                            <th class="cursor-pointer text-center">Year</th>
                                            <th class="cursor-pointer text-center">DC&nbsp;Code&nbsp;/&nbsp;Plant</th>
                                            <th class="cursor-pointer text-center">Mill&nbsp;Name</th>
                                            <th class="cursor-pointer text-center">Article</th>
                                            <th class="cursor-pointer text-center">Garment Description</th>
                                            <th class="cursor-pointer text-center">Mill&nbsp;Country</th>
                                            <th class="cursor-pointer text-center">Season&nbsp;Code</th>
                                            <th class="cursor-pointer text-center">RFID&nbsp;Requirement</th>
                                            <th class="cursor-pointer text-center">Hanger&nbsp;status</th>
                                            <th class="cursor-pointer text-center">Sales&nbsp;Contract</th>
                                            <th class="cursor-pointer text-center">ELC No.</th>
                                            <th class="cursor-pointer text-center">File&nbsp;Number</th>
                                            <th class="cursor-pointer text-center">Ship&nbsp;Mode</th>
                                            <th class="cursor-pointer text-center">Inco&nbsp;Term</th>
                                            <th class="cursor-pointer text-center">Tier&nbsp;Position</th>
                                            <th class="cursor-pointer text-center">Unit&nbsp;Price</th>
                                            <th class="cursor-pointer text-center">Remarks</th>
                                            <th class="cursor-pointer text-center">D8 With Pack and Hold</th>
                                            <th class="cursor-pointer text-center">Shipment Priority</th>
                                            <th class="cursor-pointer text-center">Seller</th>
                                            <th class="cursor-pointer text-center">Pre Recycled</th>
                                            <th class="cursor-pointer text-center">Vendor&nbsp;Code</th>
                                            <th class="cursor-pointer text-center">
                                                Ex-fty&nbsp;date<br>(7&nbsp;days&nbsp;earlier)</th>
                                            <th class="cursor-pointer text-center">Sent&nbsp;Date</th>
                                            <th class="cursor-pointer text-center">PO&nbsp;Type</th>
                                            <th class="cursor-pointer text-center">Teckpack</th>
                                            <!-- <th class="cursor-pointer text-center">CM</th>
                                                    <th class="cursor-pointer text-center">FOB</th>
                                                    <th class="cursor-pointer text-center">Wash</th>
                                                    <th class="cursor-pointer text-center">SMV</th> -->

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!tableData.length">
                                            <td class="text-center text-danger" colspan="43">No Data Found</td>
                                        </tr>
                                        <tr v-show="tableData.length" v-for="(item, i) in tableData" :key="i"
                                            :class="item.request_status === '1' ? 'table-warning' : ''">
                                            <!-- <td class="text-center">{{ i+1 }}</td> -->
                                            <td class="text-center print-hide">
                                                <input type="checkbox" v-model="inputField.po_id" :id="'checkbox_' + i"
                                                    :value="item.po_id" @change='individualCheck()'>
                                            </td>
                                            <td class="text-left">{{ item.unit }}</td>
                                            <td class="text-left">{{ item.prod_unit }}</td>
                                            <td class="text-left">{{ item.buyer_contract }}</td>
                                            <td class="text-left">{{ item.invoice_no }}</td>
                                            <td class="text-left">{{ item.style }}</td>
                                            <td class="text-left">{{ item.order_no }}</td>
                                            <td class="text-center">{{ item.buyer }}</td>
                                            <td class="text-center">{{ item.brand }}</td>
                                            <td class="text-center">{{ item.po_no }}</td>
                                            <td class="text-center">{{ item.sender_name }}</td>
                                            <td class="text-center">{{ item.country }}</td>
                                            <td class="text-center">{{ parseInt(item.buyer_id) === 49 ?
                                                (item.country_address ? item.country_address.split(", ")[1] : '') : ''
                                            }}</td>
                                            <td class="text-center">{{ item.po_qty }}</td>
                                            <td class="text-center">{{ item.color_name }}</td>
                                            <td class="text-center">{{ item.color_qty }}</td>
                                            <td class="text-center">{{ item.carton_qty }}</td>
                                            <td class="text-center">{{ item.carton_size }}</td>
                                            <td class="text-center" :class="item.carton_status == 2?'bg-warning':''">
                                                {{ item.carton_status == 2?"Not OK":"OK" }}
                                            </td>
                                            <td class="text-center">{{ item.final_inspection_date }}</td>
                                            <td class="text-center">{{ item.po_ex_fty }}</td>
                                            <td class="text-center">{{ item.ex_factory_date }}</td>
                                            <td class="text-center">{{ item.tod }}</td>
                                            <td class="text-center">{{ item.order_month }}</td>
                                            <td class="text-center">{{ item.order_year }}</td>
                                            <td class="text-center">{{ item.dc_code_plant }}</td>
                                            <td class="text-center">{{ item.sup_name }}</td>
                                            <td class="text-center">{{ item.article }}</td>
                                            <td class="text-center">{{ item.stl_garment_description }}</td>
                                            <td class="text-center">{{ item.cnt_name }}</td>
                                            <td class="text-center">{{ item.season_code }}</td>
                                            <td class="text-center">{{ item.rfid_requirement == 1 ? 'Yes' : (item.rfid_requirement == 0 ? 'No' : item.rfid_requirement) }}</td>
                                            <td class="text-center">{{ item.hanger_status == 1 ? 'Yes' : 'No' }}</td>
                                            <td class="text-center">{{ item.lc_contract_no }}</td>
                                            <td class="text-center">{{ item.elc_no }}</td>
                                            <td class="text-center">{{ item.file_no }}</td>
                                            <td class="text-center">{{ item.ship_mode }}</td>
                                            <td class="text-center">{{ item.inco_term }}</td>
                                            <td class="text-center"></td>
                                            <td class="text-center">{{ item.unit_price_po }}</td>
                                            <td class="text-center"
                                                v-bind:style="[item.comments == 'Price Ok' ? {} : { 'background-color': 'lightyellow' }]">
                                                <b>{{ item.comments }}</b>
                                            </td>
                                            <td class="text-center"
                                                v-bind:style="[item.priority_flag == '0' ? {} : { 'background-color': 'green' }]">
                                                <b>{{ item.priority_flag == '1'?'Yes':'No' }}</b>
                                            </td>
                                            <td class="text-center"
                                                v-bind:style="[item.ship_priority_flag == '0' ? {} : { 'background-color': 'green' }]">
                                                <b>{{ item.ship_priority_flag == '1'?'HOT':'Regular' }}</b>
                                            </td>
                                            <td class="text-center">
                                                {{ item.seller }}
                                            </td>
                                            <td class="text-center"
                                                v-bind:style="[item.re_cycle_flag == '0' ? {} : { 'background-color': 'green' }]">
                                                <b>{{ item.re_cycle_flag == '1'?'Pre Recycled':'No' }}</b>
                                            </td>
                                            <td class="text-center">{{ item.vendor_code }}</td>
                                            <td class="text-center">{{ item.priority_flag == '1'?'':item.ex_fty_date }}</td>
                                            <td class="text-center">{{ item.sent_date }}</td>
                                            <td class="text-center">{{ item.po_type }}</td>
                                            <td class="text-center">
                                            <a v-if="item.techpack" type="button" class="btn btn-xs text-white article-update btn-success hidden-print" target="_blank"
                                                :href="item.techpack? first_part+item.techpack:'#'"
                                            ><i class="ace-icon fa fa-download bigger-120"></i></a>
                                            <a v-else type="button" class="btn btn-xs text-white article-update btn-secondary hidden-print" disabled><i class="ace-icon fa fa-download bigger-120"></i></a>
                                            </td>
                                            <!-- <td class="text-center">{{ item.cm }}</td>
                                                    <td class="text-center">{{ item.fob }}</td>
                                                    <td class="text-center">{{ item.wash }}</td>
                                                    <td class="text-center">{{ item.smv }}</td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="row">
                    <div class="col-md-12">
                        <pagination v-if="pagination.last_page > 1" :pagination="pagination" :offset="5"
                        @paginate="getData()"
                        />
                    </div>
                </div> -->

                </div>
            </div>
        </div>
        <v-app>
            <!-- Return modal -->
            <v-dialog v-model="returnToMerchandiser" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6>Return to Merchandiser</h6>
                        <v-spacer></v-spacer>
                        <button type="button" class="close" @click="returnToMerchandiser = false">
                            <i class="fa fa-times"></i>
                        </button>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="form-group has-required has-float-label">
                                <textarea rows="3" v-model="inputField.comment" class="form-control" autocomplete="off"
                                    style="height: auto !important"></textarea>
                                <label for="comment">Comment</label>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>

                        <v-btn color="cyan darken-1" style="color: white" @click="returnToMerch">
                            Return
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- Return modal -->
        </v-app>
    </div>
</template>

<script>
import Pagination from '../../../Pagination.vue';
export default {
    name: "ShipmentScheduleList",
    components: {
        Pagination
    },
    data() {
        return {
            loader: true,
            returnToMerchandiser: false,
            tableData: [],
            urldata: "",
            po_id: [],
            style_list:[],
            order_list:[],
            po_list: [],
            requesting: [
                { 'key': 1, 'value': 'Yes' },
                { 'key': 0, 'value': 'No' },
                { 'key': 2, 'value': 'Already Back' },
            ],
            carton_status: [
                { 'key': 1, 'value': 'OK' },
                { 'key': 2, 'value': 'Not OK' },
            ],
            remarks:[
                {'key':1,'value':'Price OK'},
                {'key':2,'value':'Price Not OK'},
                {'key':3,'value':'PO Split'},
                {'key':4,'value':'PO Actual Shipment'},
                {'key':5,'value':'D8 with pack and hold'},
                {'key':6,'value':'Carton Info Not OK'},
            ],
            inputField: {
                po_all_check: false,
                comment: "",
                po_id: [],
            },
            query: {
                unit: [],
                buyer: [],
                brand: [],
                style: [],
                order: [],
                po_id: [],
                sender_ids: [],
                country_ids: [],
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
                request_status: '',
                sent_date:"",
                comments:""
            },
            pagination: {
                current_page: 1
            },
            limit: 25,
            per_page_data: [5, 10, 15, 25, 50, 100, 1000, 10000, "All"],
            first_part:'',
            delayTimeout:null,
            style_items:[],
            order_items:[],
            po_items:[]
        };
    },

    props: ["attributes"],
    created() {
        // this.getData();
        this.loader = false;
        this.first_part = window.location.origin;

    },
    methods: {
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            const selected = Array.isArray(this.style_items)
                                ? this.style_items
                                : [];

                            const results = Array.isArray(response.data)
                                ? response.data
                                : Object.values(response.data); 

                            const map = new Map();

                            selected.forEach(item => map.set(item.stl_id, item));
                            results.forEach(item => map.set(item.stl_id, item));

                            this.style_list = Array.from(map.values());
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
                    // this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            // this.order_list = response.data;
                             const selected = Array.isArray(this.order_items)
                                ? this.order_items
                                : [];

                            const results = Array.isArray(response.data)
                                ? response.data
                                : Object.values(response.data);

                            const map = new Map();

                            selected.forEach(item => map.set(item.order_id, item));
                            results.forEach(item => map.set(item.order_id, item));

                            this.order_list = Array.from(map.values());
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
        onPOSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    // this.order_list = [];
                    axios.get(`/production/newchallan/buyer-po-list?po_no=${search}&b_id=`)
                        .then((response) => {
                            // this.order_list = response.data;
                            //  const selected = Array.isArray(this.po_items)
                            //     ? this.po_items
                            //     : [];

                            // const results = Array.isArray(response.data)
                            //     ? response.data
                            //     : Object.values(response.data); 

                            // this.po_list = [
                            //     ...new Map(
                            //         [...selected, ...results].map(item => [item.po_id, item])
                            //     ).values()
                            // ];

                            const selected = Array.isArray(this.po_items)
                                ? this.po_items
                                : [];

                            const results = Array.isArray(response.data)
                                ? response.data
                                : Object.values(response.data);

                            const map = new Map();

                            selected.forEach(item => map.set(item.po_id, item));
                            results.forEach(item => map.set(item.po_id, item));

                            this.po_list = Array.from(map.values());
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
        getData() {
            this.loader = true;
            this.tableData = [];
            this.inputField.po_id = [];
            this.inputField.po_all_check = false;
            this.query.style = this.style_items.length ? Object.values(this.style_items).map(st => st.stl_id) : [];
            this.query.order = this.order_items.length ? Object.values(this.order_items).map(ord => ord.order_id) : [];
            this.query.po_id = this.po_items.length ? Object.values(this.po_items).map(po => po.po_id) : [];

            const query = $.param(this.query);
            // this.tableData = [];
            // this.pagination.current_page =  1;
            const limit = this.limit ? this.limit : "All"
            axios
                .get("shipment_schedule_data?page=" + this.pagination.current_page + "&limit=" + limit + "&" + query)
                .then(res => {
                    this.tableData = res.data.data;
                    console.log(res.data);
                    if (res.data.meta) {
                        this.pagination = res.data.meta;
                        this.urldata = "shipment_schedule_data?page=" + this.pagination.current_page + "&limit=" + limit + "&" + query + '&excel=download';
                    } else {
                        this.urldata = "shipment_schedule_data?limit=" + limit + "&" + query + '&excel=download';
                        this.pagination = {};
                    }

                    this.loader = false;

                })
                .catch(e => {
                    console.log(e);
                });
        },
        reload() {
            this.query = {
                unit: [],
                buyer: [],
                brand: [],
                style: [],
                order: [],
                po_id: [],
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
                sent_date:"",
                comments:""
            };
            this.tableData = [];
            this.inputField.po_id = [];
            this.inputField.po_all_check = false;
            this.pagination = {
                current_page: 1
            },
                this.limit = 25;
            // this.getData();
        },
        setFromDate() {
            if (this.query.from_date) {
                this.query.to_date = this.query.from_date;
            }
        },
        setToDate() {
            if (this.query.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.query.from_date && this.query.to_date) {
                if (
                    Date.parse(this.query.to_date) <
                    Date.parse(this.query.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        printReport() {
            var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/commercial-shipment-schedule.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        individualCheck() {
            if (this.inputField.po_id.length > 0) {
                Object.values(this.tableData).forEach((item) => {
                    if (this.inputField.po_id.includes(item.po_id)) {
                        item.checked = "1";
                    }
                    else {
                        item.checked = "0";
                    }
                });
            }
        },
        poAllCheck() {
            if (this.inputField.po_all_check) {
                this.inputField.po_id = [];
                Object.values(this.tableData).forEach((item) => {
                    item.checked = "1";
                    this.inputField.po_id.push(item.po_id);
                });
            } else {
                Object.values(this.tableData).forEach((item) => {
                    item.checked = "0";
                });
                this.inputField.po_id = [];
            }
        },
        returnToMerch() {
            if (("return", this.inputField.comment.trim() == "")) {
                $.notify("Provide a valid Reason", "error");
            } else {
                try {
                    axios
                        .post(
                            "/commercial/export/shipment_schedule_data/return_to_merch",
                            this.inputField
                        )
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type == "success") {
                                //this.tableData[this.selectedIndex].po_status = 2;
                                // this.tableData.splice(this.selectedIndex, 1);
                                this.returnToMerchandiser = false;
                                this.inputField = {
                                    comment: "",
                                    po_id: [],
                                };
                                window.location.reload();

                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            }
        },
        poDownload() {
            axios
                .post(
                    "/commercial/export/shipment_schedule_data/po_download",
                    this.inputField.po_id, { responseType: "blob" }
                )
                .then((response) => {
                    const blob = new Blob([response.data], { type: 'application/zip' });
                    const link = document.createElement("a");
                    link.href = URL.createObjectURL(blob);
                    link.download = 'po.zip';
                    link.click();
                    URL.revokeObjectURL(link.href);
                });
        },

    },
};
</script>
<style scoped>
tr>th:first-child,
tr>td:first-child {
    position: sticky !important;
    left: 0;
}
tr>td:first-child {
    background: white;
}
tr>th:first-child {
    background: #089eaf;
}

th {
white-space: nowrap !important;
 }
 td {
white-space: nowrap !important;
 }
 .custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 2px 5px;
}
</style>
