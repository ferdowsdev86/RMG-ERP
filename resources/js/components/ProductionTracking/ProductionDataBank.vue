<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <p class="accordion-title">
                    <div class="row">
                        <div class="col-2 pb-0 pr-0">
                            <span class="header-title"> Production Data Bank </span>
                        </div>
                        <div class="col-2 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <input id="month" type="month" class="text form-control" placeholder="Month" v-model="fields.month" autocomplete="off">
                                <label for="month"> Month</label>
                            </div>
                        </div>

                        <div class="col-1 pb-0 pl-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="searchDataHistory()"><i
                                        class="fa fa-search"></i> </button>
                            </div>
                        </div>
                        <div class="col-7 pb-0 pl-0 align-self-end" v-if="prodData.length > 0">
                            <a target="_blank" :href="`${url}/production/po-production-tracking?po_no=${fields.po_no}&action=download&type=excel`" class="btn btn-sm btn-outline-primary rounded-pill mb-3 pull-right"><i class="las la-file-excel"></i> Excel</a>
                            <a target="_blank" :href="`${url}/production/po-production-tracking?po_no=${fields.po_no}&action=download&type=csv`" class="btn btn-sm btn-outline-info rounded-pill mb-3 mr-3 pull-right"><i class="las la-file-csv"></i> CSV</a>
                        </div>
                    </div>
                    </p>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.po_no === null">
                            <h4 class="text-center text-red">Please Select A PO No</h4>
                        </div>
                        <div v-else>
                            <div v-if="loading" class="animationLoading">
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
                            <div v-else class="">

                                <div class="cost_making">
                                    <table
                                        class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th colspan="16" rowspan="2" class="text-center"></th>
                                                <th colspan="5" rowspan="2" class="text-center" >Cutting Section</th>
                                                <th colspan="8" class="text-center">Sewing Section</th>
                                                <th colspan="7" class="text-center">Wash Section</th>
                                                <th colspan="7" class="text-center">Finishing & Packing Section</th>
                                                <th colspan="6" rowspan="2" class="text-center"></th>
                                            </tr>
                                            <tr>
                                                <th colspan="4" class="text-center">Input</th>
                                                <th colspan="4" class="text-center">Output</th>
                                                <th colspan="4" class="text-center">Wash Send</th>
                                                <th colspan="3" class="text-center">Wash Receive</th>
                                                <th colspan="2" class="text-center">Input</th>
                                                <th colspan="2" class="text-center">Output</th>
                                                <th colspan="3" class="text-center">Balance</th>
                                            </tr>
                                            <tr class="text-center">
                                                <th>Month of Shipmet Schedue</th>
                                                <th>Buyer</th>
                                                <th>MBMOrderNo</th>
                                                <th>Group Qty</th>
                                                <th>Brand</th>
                                                <th>Style No</th>
                                                <th>Color</th>
                                                <th>Country</th>
                                                <th>Contract/Po</th>
                                                <th>Finish Name</th>
                                                <th>Order Qty</th>
                                                <th>FOB DATE</th>
                                                <th>Inspection Status / Date</th>
                                                <th>Early Shipment</th>
                                                <th>Planned Ship Date</th>
                                                <th>Goods Status</th>
                                                <th>Actual Cutting Start Date</th>
                                                <th>Day Cutting</th>
                                                <th>Total Cutting</th>
                                                <th>Cutting Balance</th>
                                                <th>Cutting Balance 2</th>
                                                <th>Line No</th>
                                                <th>Day Sew Input</th>
                                                <th>Total Sew Input</th>
                                                <th>Input Balance</th>
                                                <th>Day Sewing</th>
                                                <th>Total Sewing</th>
                                                <th>Line WIP</th>
                                                <th>Sewing Balance</th>
                                                <th>Wash Plan</th>
                                                <th>Day W. Send</th>
                                                <th>Total W. Send</th>
                                                <th>W. Send Balance</th>
                                                <th>Day W. Receive</th>
                                                <th>Total Wash Receive</th>
                                                <th>Wash WIP</th>
                                                <th>Day Finish Input</th>
                                                <th>Total Finish Input</th>
                                                <th>Day Finishing</th>
                                                <th>Total Finishing</th>
                                                <th>Finishing Balance</th>
                                                <th>Finishing WIP</th>
                                                <th>Finishing Back-Log</th>
                                                <th>Actual Shipout Date</th>
                                                <th>Ship Qty</th>
                                                <th>Inspection Qty</th>
                                                <th>Deviation of Shipment</th>
                                                <th>Invoice No.</th>
                                                <th>Finishing Goods</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            <template v-for="(data, i) in prodData">
                                                <tr :key="i">
                                                    <td>{{ formatPoDate(data.po_ex_fty) }}</td>
                                                    <td>{{ data.b_shortname }}</td>
                                                    <td>{{ data.order_code }}</td>
                                                    <td>{{ data.order_qty }}</td>
                                                    <td>{{ data.br_name }}</td>
                                                    <td>{{ data.stl_no }}</td>
                                                    <td>{{ data.clr_name }}</td>
                                                    <td>{{ data.cnt_name }}</td>
                                                    <td>{{ data.po_no }}</td>
                                                    <td></td>
                                                    <td>{{ data.po_qty }}</td>
                                                    <td>{{ data.po_ex_fty }}</td>
                                                    <td>{{ data.audit_status }}</td>
                                                    <td>{{ getMinus7Date(data.po_ex_fty) }}</td>
                                                    <td>{{ getMinus7Date(data.po_ex_fty) }}</td>
                                                    <td></td>
                                                    <td>
                                                        {{ data.cutting_out && data.cutting_out.length > 0 ? data.cutting_out[0].prod_date : '' }}
                                                    <!-- <div v-if="data.cutting_out && data.cutting_out.length">
                                                        <div
                                                        v-for="(cut, idx) in data.cutting_out"
                                                        :key="idx"
                                                        >
                                                        {{ cut.prod_date }}
                                                        </div>
                                                    </div> -->
                                                    </td>
                                                    <td></td>
                                                    <td>{{ getCuttingTotal(data.cutting_out) }}</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        {{ 
                                                            data.sewing_in && 
                                                            data.sewing_in.length && 
                                                            data.sewing_in[0].pt_details && 
                                                            data.sewing_in[0].pt_details.length 
                                                            ? data.sewing_in[0].pt_details[0].target_line_name 
                                                            : '' 
                                                        }}
                                                    </td>
                                                    <td></td>
                                                    <td>{{ getSewingInTotal(data.sewing_in) }}</td>
                                                    <td>{{ getCuttingTotal(data.cutting_out) - getSewingInTotal(data.sewing_in) }}</td>
                                                    <td></td>
                                                    <td>{{ getSewingOutTotal(data.sewing_out) }}</td>
                                                    <td>{{ getSewingInTotal(data.sewing_in) - getSewingOutTotal(data.sewing_out) }}</td>
                                                    <td>
                                                        {{ 
                                                            (getCuttingTotal(data.cutting_out) - getSewingInTotal(data.sewing_in)) +
                                                            getSewingInTotal(data.sewing_in) - getSewingOutTotal(data.sewing_out)
                                                         }}
                                                         </td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>{{ data.wash_in.total }}</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>{{ data.wash_out.total }}</td>
                                                    <td>{{ data.wash_in.total - data.wash_out.total }}</td>
                                                    <td></td>
                                                    <td>{{ getFinishingInTotal(data.finishing_in) }}</td>
                                                    <td></td>
                                                    <td>{{ getFinishingOutTotal(data.finishing_out) }}</td>
                                                    <td></td>
                                                    <td>{{ getFinishingInTotal(data.finishing_in) - getFinishingOutTotal(data.finishing_out) }}</td>
                                                    <td></td>
                                                    <td>{{ data.challan.length ? data.challan[0].challan_date : '' }}</td>
                                                    <td>{{ getShipQtyTotal(data.challan) }}</td>
                                                    <td></td>
                                                    <td></td>                                                    
                                                    <td></td>                                                    
                                                    <td></td>                                                    
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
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
import { get } from 'jquery';


export default {
    name: "ProductionDataBank",
    data() {
        return {
            url: window.location.origin,
            lineLoadingLoader: false,
            loading: false,
            po_loading: false,
            fields: {
                month: null,
            },
            prodData: [],
        }
    },
    computed: {
        
    },
    created() {
        // this.fields.production_date = this.attributes.current_date;
    },
    methods: {
        searchDataHistory()
        {
            this.loading = true;
            axios.post(`${this.url}/production/production-data-bank-list`, { month: this.fields.month })
                .then(res => {
                    this.loading = false;
                    this.prodData = res.data
                    console.log(this.prodData)
                })
        },

        getCuttingTotal(cuttingOut) {
            if (!cuttingOut || !cuttingOut.length) return 0;
            return cuttingOut.reduce((sum, item) => {
                return sum + Number(item.prod_qty || 0);
            }, 0);
        },

        getSewingInTotal(sewingIn) {
            if (!sewingIn || !sewingIn.length) return 0;
            return sewingIn.reduce((sum, item) => {
                return sum + Number(item.prod_qty || 0);
            }, 0);
        },

        getSewingOutTotal(sewingOut) {
            if (!sewingOut || !sewingOut.length) return 0;
            return sewingOut.reduce((sum, item) => {
                return sum + Number(item.prod_qty || 0);
            }, 0);
        },

        getFinishingInTotal(finishingIn) {
            if (!finishingIn || !finishingIn.length) return 0;
            return finishingIn.reduce((sum, item) => {
                return sum + Number(item.prod_qty || 0);
            }, 0);
        },

        getFinishingOutTotal(finishingOut) {
            if (!finishingOut || !finishingOut.length) return 0;
            return finishingOut.reduce((sum, item) => {
                return sum + Number(item.prod_qty || 0);
            }, 0);
        },

        formatPoDate(dateStr) {
            if (!dateStr) return '';

            // Expecting "YYYY-MM-DD"
            const [year, month] = dateStr.split('-');
            const d = new Date(Number(year), Number(month) - 1);

            const monthName = d.toLocaleString('en-US', { month: 'long' });
            const shortYear = year.slice(-2); // "2024" -> "24"

            return `${monthName} ${shortYear}`; // e.g. "November 24"
        },

        getMinus7Date(dateStr) {
            if (!dateStr) return '';

            // dateStr format: "YYYY-MM-DD"
            const [year, month, day] = dateStr.split('-').map(Number);
            const d = new Date(year, month - 1, day);

            // subtract 7 days
            d.setDate(d.getDate() - 7);

            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');

            return `${y}-${m}-${dd}`; // e.g. 2024-10-26
        },

        getShipQtyTotal(shipQty) {
            if (!shipQty || !shipQty.length) return 0;
            return shipQty.reduce((sum, item) => {
                return sum + Number(item.received_qty || 0);
            }, 0);
        },
    }
}
</script>
<style scoped>.modal-open .apps-modal .modal-dialog {
    max-width: 89%;
    left: 140px;
}

.add-new-line {
    padding-top: 4px !important;
}

.prod-relative {
    position: relative;
}

.prod-relative button {
    position: absolute;
    left: -8px;
    top: 7px;
    color: #089bab;
    cursor: pointer;
}

.table-quick thead tr th {
    position: sticky;
    top: 0;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.auto_fixed_sec {
    position: sticky;
    top: 45px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    background: #f9f9f9;
    z-index: 2;
    border-bottom: 1px solid #ccc;
}

.cost_making {
    height: calc(100vh - 305px);
    overflow: auto;
}

th {
    white-space: nowrap !important;
}

td {
    white-space: nowrap !important;
}

.flex-space-between {
    display: flex;
    justify-content: space-between;
}

.flex-space-between>span {
    line-height: 31px;
}

@media print {
    .pagebreak {
        page-break-before: always !important;
    }
}</style>

