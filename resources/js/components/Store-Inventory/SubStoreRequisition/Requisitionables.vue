<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            
            <div class="report-section-fixed">
                <div class="" id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                        <thead>
                            <tr class="sticky-top" style="height: 45px; z-index: 2;">
                                <th scope="col" class="table-customization-flat text-center">SL.</th>
                                <th scope="col" class="table-customization-flat text-center">Item</th>
                                <th scope="col" class="table-customization-flat text-center">UOM</th>
                                <th scope="col" class="table-customization-flat text-center">Unit Consumption</th>
                                <th scope="col" class="table-customization-flat text-center">Extra %</th>
                                <th scope="col" class="table-customization-flat text-center">Req. Qty.</th>
                                <th scope="col" class="table-customization-flat text-center">Avail. Qty</th>
                                <th scope="col" class="table-customization-flat text-center">Already Issued</th>
                                <th scope="col" class="table-customization-flat text-center">ISSUE</th>
                                <th scope="col" class="table-customization-flat text-center" style="width: 90px;">Issue</th>
                            </tr>

                        </thead>
                        <template v-for="(order, order_code) in $parent.data.requisitionables">

                            <tbody>
                                <tr class="sticky-top" style="top:42px; height: 50px; z-index: 2;">
                                    <th colspan="8" style="background: #e0e9e5;">
                                        Order: <a target="_blank" :href="url+'/merch/orders/costingView/'+order.order_id+'/view'">{{ order_code }}</a>, Style: {{ order.stl_no }}, Line: {{ order.line_name }}, Sewing input date: {{ order.statement_date }}, 
                                        Input Qty: 
                                        <span class="prod-qty"
                                            @mouseenter="showPoTooltip(order.po_details, $event)"
                                            @mouseleave="hidePoTooltip">
                                            {{ order.prod_qty }}
                                        </span>
                                    </th>
                                    <th rowspan="1" style="background: #e0e9e5;" class="text-center">
                                        <div class="form-check" style="z-index: 1; position: relative;">
                                            <input class="form-check-input" style="position: absolute; top: -10px; width: 25px; height: 25px;" type="checkbox" v-model="$parent.data.requisitionables[order_code].checked" :id="`checkbox_${order_code}`" @change="toggleCheckNestedAll(order_code)">
                                            <label class="form-check-label" :for="`checkbox_${order_code}`">
                                                &nbsp;
                                            </label>
                                        </div>
                                    </th>
                                    <th style="background: #e0e9e5; text-align: center">
                                        <span class="text-success fwb">
                                        {{ getOrderIssueQty(order) }}
                                    </span>
                                    </th>
                                </tr>
                                <template v-for="(item, i) in order.details">
                                    <tr style="height: 42px;" :style='item.checked?"color: #212529;background-color: rgba(0, 0, 0, 0.075);":""'>
                                        <td>{{ i + 1 }}</td>
                                        <td>{{ item.item_name }}</td>
                                        <td class="text-center">{{ item.uom }}</td>
                                        <td class="text-center">{{ item.consumption }}</td>
                                        <td class="text-center">{{ item.extra_percent }}</td>
                                        <td class="text-center">{{ item.req_qty }}</td>
                                        <td class="text-center">
                                            {{ item.stock }}
                                        </td>
                                        <td class="text-center">{{ item.already_issued }}</td>
                                        <td class="text-center">
                                            <div class="form-check" style="z-index: 1; position: relative;">
                                                <input class="form-check-input" style="position: absolute; top: -18px; width: 25px; height: 25px;" type="checkbox" v-model="$parent.data.requisitionables[order_code]['details'][i].checked" @change="showIssueField(item, $event)">
                                                
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <template v-if="item.checked">
                                                <a class="text-success fwb" @click="setQty(item)">{{ item.issue_qty }}</a>
                                            </template>
                                            <template v-else>&nbsp;</template>
                                            
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </template>
                    </table>
                    <div class="bottom-action-bar" v-if="total_issue_qty > 0">
                        <div class="row">
                            <div class="col">
                                <div class="info-box1 has-float-text">
                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Issue Qty"  class="number fwb">{{ total_issue_qty }}</a>
                                    <p><b>Total Issue Qty</b></p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group m-0 has-float-label select-search-group has-required">
                                    <v-select v-model="fields.employee_id" :options="employees" label="associate_name" :reduce="employee=>employee.id" id="employee_id" @search="onSearch" placeholder="Type to search employee ...">
                                        <template slot="no-options">
                                        Type to search employee ...
                                        </template>
                                    </v-select>
                                    <label for="employee_id">Employee ID</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group m-0 has-float-label">
                                    <input type="text" v-model="fields.remarks" class="form-control" placeholder="Enter remarks...">
                                    <label for="employee_id">Remarks</label>
                                </div>
                            </div>
                            <div class="col">
                                <!-- <button type="button" class="btn btn-outline-danger">
                                    Cancel
                                </button> -->

                                <button type="button" class="btn btn-outline-success" @click="saveData()">
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
        <!-- details modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Item - {{ item_details?.item_name || null }} </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                <a class="btn btn-md btn-outline-primary" @click="getOtherOrder"><i class="fa fa-plus-circle"></i> Get Other Order</a>
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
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
                            <div class="item_section">
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0">
                                        <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top table-success">
                                                    <th class="vertical-align" style="width:10% !important">Order</th>
                                                    <th class="vertical-align" style="width:26% !important">Item Description</th>
                                                    <th class="vertical-align" style="width:6% !important">Article</th>
                                                    <th class="vertical-align" style="width:6% !important">UOM</th>
                                                    <th class="vertical-align" style="width:6% !important">Inventory</th>
                                                    <th class="vertical-align" style="width:6% !important">Booking</th>
                                                    <th class="vertical-align nowrap" style="width:6% !important">Issue Inv</th>
                                                    <th class="vertical-align nowrap" style="width:6% !important">Issue Booking</th>
                                                    <th class="vertical-align nowrap" style="width:6% !important">Remarks</th>
                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <tr v-for="(item, f) in item_details?.stock_info">
                                                    <td class="text-center"> {{ item.order_code }}</td>
                                                    <td> {{ item.description }}</td>
                                                    <td class="text-center"> {{ item.art_name }}</td>
                                                    <td class="text-center"> {{ item.uom_name }}</td>
                                                    <td class="text-center"> {{ item.remaining_qty }}</td>
                                                    <td class="text-center"> {{ item.booking_qty }}</td>
                                                    <td>
                                                        <input
                                                            type="number"
                                                            v-model.number="item.issue_inv"
                                                            class="form-control"
                                                            min="0"
                                                            :max="Number(item.remaining_qty || 0)"
                                                            @input="calculateIssueQty"
                                                            style="width:75px;"
                                                        />
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="number"
                                                            v-model.number="item.issue_booking"
                                                            class="form-control"
                                                            min="0"
                                                            :max="Number(item.booking_qty || 0)"
                                                            :disabled="Number(item.booking_qty || 0) <= 0"
                                                            @input="calculateIssueQty"
                                                        />
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control" v-model="item.remarks" placeholder="Entry remarks ..."
                                                        />
                                                    </td>
                                                </tr>
                                                <tr v-if="item_details?.stock_info?.length === 0" >
                                                    <td colspan="9"> <h4 class="text-center"> No data found! </h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: flex; justify-content: center;">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Issue Qty"  class="number fwb">{{ item_details?.issue_qty }}</a>
                                <p><b>Issue Qty</b></p>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center;">
                            &nbsp;
                        </div>
                        <div class="inner_buttons">
                            <button class="btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                                <i class="las la-check"></i> Done
                            </button>
                            <a class="prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- details other modal -->
        <div class="modal right fade" id="right_modal_other_info" tabindex="-1" role="dialog" aria-labelledby="right_modal_other_info" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Item - {{ item_details?.item_name || null }} </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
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
                            <div class="item_section">
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0">
                                        <div v-if="otherInfo.loader" class="animationLoading">
                                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                        </div>
                                        <div v-else class="table-responsive" style="max-height: calc(100vh - 190px); overflow-y: auto;" @scroll="handleOtherScroll">
                                            <table class="table table-bordered table-fixed table-quick" id="itemList" style= "width:100%">
                                                <thead>
                                                    <tr class="text-center sticky-top table-secondary">
                                                        <th class="vertical-align p-1">&nbsp;</th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.style" class="form-control filter-input" placeholder="Style search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.order" class="form-control filter-input" placeholder="order search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.po" class="form-control filter-input" placeholder="po search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.article" class="form-control filter-input" placeholder="article search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            &nbsp;
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.color" class="form-control filter-input" placeholder="color search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.shade" class="form-control filter-input" placeholder="shade search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.tex" class="form-control filter-input" placeholder="style search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.brand" class="form-control filter-input" placeholder="brand search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.tape" class="form-control filter-input" placeholder="tape color search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.size" class="form-control filter-input" placeholder="size search">
                                                        </th>
                                                        <th class="vertical-align p-1">
                                                            <input type="text" v-model="otherInfo.filter.size_length" class="form-control filter-input" placeholder="size length search">
                                                        </th>
                                                        <th colspan="4">
                                                            
                                                        </th>
                                                        
                                                    </tr>
                                                    <tr class="text-center sticky-sec table-primary">
                                                        <th class="vertical-align">&nbsp;</th>
                                                        <th class="vertical-align">Style</th>
                                                        <th class="vertical-align">Order</th>
                                                        <th class="vertical-align">PO</th>
                                                        <th class="vertical-align">Article</th>
                                                        <th class="vertical-align">UOM</th>
                                                        <th class="vertical-align">Color</th>
                                                        <th class="vertical-align">Shade</th>
                                                        <th class="vertical-align">Tex</th>
                                                        <th class="vertical-align">Brand</th>
                                                        <th class="vertical-align">Tape</th>
                                                        <th class="vertical-align">Size</th>
                                                        <th class="vertical-align">Size Length</th>
                                                        <th class="vertical-align">Inventory</th>
                                                        <th class="vertical-align">Booking</th>
                                                        <th class="vertical-align">Issue Inventory</th>
                                                        <th class="vertical-align">Issue Booking</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="xyz-body">
                                                    <tr v-for="(item, f) in visibleOtherInfoData" :key="item.id">
                                                        <td class="text-center">
                                                            {{ f + 1 }}
                                                        </td>

                                                        <td>{{ item.stl_no }}</td>
                                                        <td>{{ item.order_code }}</td>
                                                        <td>{{ item.poNo }}</td>
                                                        <td>{{ item.art_name }}</td>
                                                        <td class="text-center">{{ item.uom_name }}</td>
                                                        <td>{{ item.clr_name }}</td>
                                                        <td>{{ item.shade_name }}</td>
                                                        <td>{{ item.tex_name }}</td>
                                                        <td>{{ item.thread_brand }}</td>
                                                        <td>{{ item.tape_name }}</td>
                                                        <td>{{ item.size_name }}</td>
                                                        <td>{{ item.size_length }}</td>
                                                        <td class="text-center">{{ item.remaining_qty }}</td>
                                                        <td class="text-center">{{ item.booking_qty }}</td>

                                                        <td>
                                                            <input
                                                                type="number"
                                                                v-model.number="item.issue_inv"
                                                                class="form-control"
                                                                min="0"
                                                                :max="Number(item.remaining_qty || 0)"
                                                                @input="calculateOtherIssueQty(item)"
                                                            >
                                                        </td>

                                                        <td>
                                                            <input
                                                                type="number"
                                                                v-model.number="item.issue_booking"
                                                                class="form-control"
                                                                min="0"
                                                                :max="Number(item.booking_qty || 0)"
                                                                :disabled="Number(item.booking_qty || 0) <= 0"
                                                                @input="calculateOtherIssueQty(item)"
                                                            >
                                                        </td>
                                                    </tr>
                                                    <tr v-if="filteredOtherInfoData.length > visibleOtherInfoData.length">
                                                        <td colspan="17" class="text-center text-muted">
                                                            Scroll down to load more...
                                                        </td>
                                                    </tr>
                                                    <tr v-if="otherInfo?.data?.length === 0" >
                                                        <td colspan="15"> <h4 class="text-center"> No data found! </h4></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: flex; justify-content: center;">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Issue Qty"  class="number fwb">{{ otherInfo?.issue_qty }}</a>
                                <p><b>Issue Qty</b></p>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center;">
                            &nbsp;
                        </div>
                        <div class="inner_buttons">
                            <button class="btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOtherItem">
                                <i class="las la-check"></i> Done
                            </button>
                            <a class="prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- tooltip -->
        <div 
            v-if="tooltip.show" 
            class="po-tooltip"
            :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }"
        >
            <table class="table table-sm table-bordered mb-0">
                <thead>
                    <tr>
                        <th>PO No</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="po in tooltip.data" :key="po.po_id">
                        <td>{{ po.po_no }}</td>
                        <td class="text-right">{{ po.qty }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>

export default {
    name: "Requisitionables",
    data() {
        return {
            url: window.location.origin,
            item_details: null,
            total_issue_qty: 0,
            otherInfo: {
                loader: false,
                data: [],
                filter: [],
                issue_qty: 0,
                visibleLimit: 20,
                perPage: 20,
            },
            fields:{
                issue_date: '',
                employee_id:'',
                token: '',
                remarks: null
            },
            employees: [],
            inv_ids: [],
            tooltip: {
                show: false,
                x: 0,
                y: 0,
                data: []
            }
        };
    },
    props: ["data"],
    watch: {
        'otherInfo.filter': {
            deep: true,
            handler() {
                this.otherInfo.visibleLimit = 20;
            }
        }
    },
    computed: {
        filteredOtherInfoData() {
            let rows = Array.isArray(this.otherInfo.data) ? this.otherInfo.data : [];
            let f = this.otherInfo.filter || {};

            return rows.filter(row => {
                return (!f.style || String(row.style || '').toLowerCase().includes(f.style.toLowerCase()))
                    && (!f.order || String(row.order_code || '').toLowerCase().includes(f.order.toLowerCase()))
                    && (!f.po || String(row.po_no || '').toLowerCase().includes(f.po.toLowerCase()))
                    && (!f.article || String(row.art_name || '').toLowerCase().includes(f.article.toLowerCase()))
                    && (!f.color || String(row.color || '').toLowerCase().includes(f.color.toLowerCase()))
                    && (!f.shade || String(row.shade || '').toLowerCase().includes(f.shade.toLowerCase()))
                    && (!f.tex || String(row.tex || '').toLowerCase().includes(f.tex.toLowerCase()))
                    && (!f.brand || String(row.brand || '').toLowerCase().includes(f.brand.toLowerCase()))
                    && (!f.tape || String(row.tape || '').toLowerCase().includes(f.tape.toLowerCase()))
                    && (!f.size || String(row.size || '').toLowerCase().includes(f.size.toLowerCase()))
                    && (!f.size_length || String(row.size_length_size || '').toLowerCase().includes(f.size_length.toLowerCase()));
            });
        },

        visibleOtherInfoData() {
            return this.filteredOtherInfoData.slice(0, this.otherInfo.visibleLimit);
        }
    },
    methods: {
        handleOtherScroll(event) {
            let el = event.target;

            let bottomReached = el.scrollTop + el.clientHeight >= el.scrollHeight - 50;

            if (bottomReached) {
                if (this.otherInfo.visibleLimit < this.filteredOtherInfoData.length) {
                    this.otherInfo.visibleLimit += this.otherInfo.perPage;
                }
            }
        },
        showPoTooltip(poDetails, event) {
            this.tooltip.data = poDetails;
            this.tooltip.show = true;

            this.tooltip.x = event.clientX + 10;
            this.tooltip.y = event.clientY + 10;
        },

        hidePoTooltip() {
            this.tooltip.show = false;
        },
        toggleCheckNestedAll(a)
        {
            let checked = this.$parent.data.requisitionables[a].checked;

            this.$parent.data.requisitionables[a]['details'] = this.$parent.data.requisitionables[a]['details'].map(item => {
                item.checked = checked;

                return item;
            });
        },

        /*showIssueField(item, event) {
            if (event.target.checked) {
                item.checked = true;

                if (!item.issue_qty) {
                    item.issue_qty = 0;
                }

                this.setQty(item);
            } else {
                this.resetIssueItem(item);
            }
        },*/
        showIssueField(item, event) {

            if (event.target.checked) {

                let currentOrderId = item.order_id;

                let otherOrderSelected = false;

                Object.values(this.$parent.data.requisitionables).forEach(order => {

                    if (order.order_id !== currentOrderId) {
                        let hasChecked = order.details.some(d => d.checked);
                        if (hasChecked) {
                            otherOrderSelected = true;
                        }
                    }

                });

                if (otherOrderSelected) {
                    event.target.checked = false;
                    item.checked = false;

                    $.notify("You can issue only one order at a time!", "error");
                    return;
                }

                item.checked = true;

                if (!item.issue_qty) {
                    item.issue_qty = 0;
                }

                this.setQty(item);

            } else {
                this.resetIssueItem(item);
                this.calculateGlobalIssueQty();
            }
        },

        setQty(item) {
            this.item_details = item;

            if (!Array.isArray(this.item_details.stock_info)) {
                this.$set(this.item_details, 'stock_info', []);
            }

            this.item_details.stock_info.forEach(row => {
                if (row.issue_inv === null || row.issue_inv === undefined || row.issue_inv === '') {
                    this.$set(row, 'issue_inv', 0);
                }

                if (row.issue_booking === null || row.issue_booking === undefined || row.issue_booking === '') {
                    this.$set(row, 'issue_booking', 0);
                }
            });

            this.calculateIssueQty();
            $("#right_modal_common").modal('show');
        },
        calculateGlobalIssueQty() {

            let total = 0;

            Object.values(this.$parent.data.requisitionables).forEach(order => {
                order.details.forEach(item => {
                    total += Number(item.issue_qty || 0);
                });
            });

            this.total_issue_qty = total;
        },
        calculateIssueQty() {
            if (!this.item_details || !Array.isArray(this.item_details.stock_info)) return;

            let total = this.item_details.stock_info.reduce((sum, row) => {
                let inv = Number(row.issue_inv || 0);
                let booking = Number(row.issue_booking || 0);

                let maxInv = Number(row.remaining_qty || 0);
                let maxBooking = Number(row.booking_qty || 0);

                if (inv > maxInv) {
                    inv = maxInv;
                    row.issue_inv = maxInv;
                }

                if (booking > maxBooking) {
                    booking = maxBooking;
                    row.issue_booking = maxBooking;
                }

                return sum + inv + booking;
            }, 0);

            this.$set(this.item_details, 'issue_qty', total);
            this.$set(this.item_details, 'new_issue', total);

            this.calculateGlobalIssueQty();
        },

        resetIssueItem(item) {
            item.checked = false;
            item.issue_qty = 0;
            item.new_issue = 0;

            if (Array.isArray(item.stock_info)) {
                item.stock_info.forEach(row => {
                    row.issue_inv = 0;
                    row.issue_booking = 0;
                });
            }
        },

        selectedOk() {
            this.calculateIssueQty();

            if (Number(this.item_details.issue_qty || 0) <= 0) {
                $.notify("Issue quantity must be greater than 0", "error");
                return;
            }

            this.item_details.checked = true;

            $("#right_modal_common").modal('hide');
        },
        getOrderIssueQty(order) {
            if (!order || !Array.isArray(order.details)) return 0;

            return order.details.reduce((total, item) => {
                return total + Number(item.issue_qty || 0);
            }, 0);
        },

        calculateOtherIssueQty(item) {
            let inv = Number(item.issue_inv || 0);
            let booking = Number(item.issue_booking || 0);

            let maxInv = Number(item.remaining_qty || 0);
            let maxBooking = Number(item.booking_qty || 0);

            if (inv > maxInv) {
                inv = maxInv;
                this.$set(item, 'issue_inv', maxInv);
            }

            if (booking > maxBooking) {
                booking = maxBooking;
                this.$set(item, 'issue_booking', maxBooking);
            }

            this.$set(item, 'issue_qty', inv + booking);

            this.calculateOtherTotalIssueQty();
        },
        calculateOtherTotalIssueQty() {
            let total = this.otherInfo.data.reduce((sum, row) => {
                return sum + Number(row.issue_inv || 0) + Number(row.issue_booking || 0);
            }, 0);

            this.$set(this.otherInfo, 'issue_qty', total);

            this.calculateGlobalIssueQty();
        },
        selectedOtherItem() {
            if (!this.item_details || !Array.isArray(this.item_details.stock_info)) return;

            this.otherInfo.data.forEach(item => {
                let issueInv = Number(item.issue_inv || 0);
                let issueBooking = Number(item.issue_booking || 0);

                if ((issueInv + issueBooking) > 0) {
                    let existsIndex = this.item_details.stock_info.findIndex(row => {
                        return String(row.id) === String(item.id);
                    });

                    let rowData = {
                        ...item,
                        issue_inv: issueInv,
                        issue_booking: issueBooking
                    };

                    if (existsIndex > -1) {
                        this.$set(this.item_details.stock_info, existsIndex, rowData);
                    } else {
                        this.item_details.stock_info.push(rowData);
                    }
                }
            });

            this.calculateIssueQty();

            $("#right_modal_other_info").modal('hide');
        },
        getOtherOrder() {
            $("#right_modal_other_info").modal('show');
            this.otherInfo.loader = true;
            let invIds = Array.isArray(this.item_details?.stock_info)
                ? this.item_details.stock_info.map(v => v.id)
                : [];

            axios.post('/store_inventory/requisition/sub-store/get-other-order-item-info', { 
                unit_id: this.item_details.unit_id,
                item_id: this.item_details.item_id,
                inv_id: invIds,
                filter: this.otherInfo.filter
            })
            .then(response => {
                let rows = response.data?.original?.values || response.data?.values || [];

                this.otherInfo.data = rows.map(row => {
                    return {
                        ...row,
                        id: String(row.id),
                        checked: false,
                        issue_inv: 0,
                        issue_booking: 0,
                        issue_qty: 0
                    };
                });

                this.otherInfo.visibleLimit = 20;
                this.otherInfo.issue_qty = 0;
                this.otherInfo.loader = false;
            })
            .catch(error => {
                if (error && error.response && error.response.status == 400 && error.response.data && error.response.data.message) {
                    $.notify(error.response.data.message, "error");
                }
            });
        },
        saveData() {

            let finalPayload = [];
            let totalIssueQty = 0;

            Object.values(this.$parent.data.requisitionables).forEach(order => {

                let orderItems = [];
                let orderTotal = 0;

                order.details.forEach(item => {

                    if (item.checked && Number(item.issue_qty || 0) > 0) {

                        let stockInfo = (item.stock_info || [])
                            .filter(row => Number(row.issue_inv || 0) > 0 || Number(row.issue_booking || 0) > 0)
                            .map(row => ({
                                inv_id: row.id,
                                inv_id: row.id,
                                order_id: row.order_id,
                                remarks: row.remarks,
                                issue_inv: Number(row.issue_inv || 0),
                                issue_booking: Number(row.issue_booking || 0)
                            }));

                        if (stockInfo.length > 0) {

                            orderItems.push({
                                item_id: item.item_id,
                                bom_id: item.bom_id,
                                order_id: item.order_id,
                                issue_qty: Number(item.issue_qty || 0),
                                stock_info: stockInfo
                            });

                            orderTotal += Number(item.issue_qty || 0);
                            totalIssueQty += Number(item.issue_qty || 0);
                        }
                    }

                });

                // only push if this order has items
                if (orderItems.length > 0) {
                    finalPayload.push({
                        unit_id: order.unit_id,
                        stl_id: order.stl_id,
                        order_no: order.order_no,
                        stl_no: order.stl_no,
                        buyer_id: order.buyer_id,
                        order_id: order.order_id,
                        order_qty: order.order_qty,
                        line_id: order.line_id || null,
                        floor_id: order.floor_id || null,
                        total_issue_qty: orderTotal,
                        items: orderItems
                    });
                }

            });

            // validation
            if (finalPayload.length === 0) {
                $.notify("No issue data found!", "error");
                return;
            }

            if (!this.fields.employee_id) {
                $.notify("Please select employee!", "error");
                return;
            }

            // assign global total
            this.total_issue_qty = totalIssueQty;

            // final API payload
            let requestData = {
                employee_id: this.fields.employee_id,
                remarks: this.fields.remarks,
                total_issue_qty: totalIssueQty,
                orders: finalPayload,
                statement_no: this.$parent?.fields?.statement_no || null
            };
            $('.app-loader').show();
            axios.post('/store_inventory/requisition/sub-store/save-issue', requestData)
                .then(res => {
                    $('.app-loader').hide();
                    if (res.data.type === 'success') {
                        $.notify("Saved Successfully!", "success");
                        // location.reload();
                        window.location.href = res.data.url;
                    } else {
                        $.notify(res.data.message || "Something went wrong", "error");
                    }

                })
                .catch(err => {
                    $.notify("Server error!", "error");
                });
        },
        onSearch(search, loading){
            if (search.length && search.length > 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.challan_list = [];
                    axios.get('/hr/associate-search', {
                            params: {
                              keyword: search
                            }
                        })
                        .then(response => {
                            this.employees = response.data
                            // console.log(response.data)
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
    },
};
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

table.table-head th {
    position: static !important;
}
.table-customization-flat {
    color: #fff;
    background: #089bab;
}
.po-tooltip {
    position: fixed;
    z-index: 9999;
    background: #fff;
    border: 1px solid #ccc;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    padding: 8px;
    border-radius: 6px;
    min-width: 200px;
}

.prod-qty {
    cursor: pointer;
    color: #007bff;
    font-weight: bold;
}
.info-box{
    width: 120px;
    border: 1px solid #d1d1d1;
    border-radius: 5px;
    padding: 10px;
    text-align: center;
    margin: 5px;
}
.info-box span{display: block;}
.info-box span.number{
    display: block;
    font-size: 24px;
    font-weight: 500;
    color: #089eaf;
}
.info-box1{
    width: 110px;
    border: 1px solid #d1d1d1;
    border-radius: 5px;
    padding: 5px;
    text-align: center;
    margin: 5px;
}
.info-box1 span{display: block;}
.info-box1 span.number{
    display: block;
    font-size: 16px;
    font-weight: 500;
    color: #089eaf;
}
.has-float-text p {
    top: 15px;
}
.sticky-sec {
    position: sticky;
    top: 30px;
    z-index: 1;
}
.print-area-scroll {
    max-height: calc(100vh - 140px);
    overflow-y: auto;
    position: relative;
}

.bottom-action-bar {
    position: sticky;
    bottom: -10px;
    z-index: 20;
    background: #fff;
    padding: 10px;
    text-align: right;
    border-top: 1px solid #ddd;
}
</style>
