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
                            <div class="col-7 pb-0 pl-0 d-flex justify-content-end align-items-end" v-if="prodData.length > 0">
                                <button type="button" class="btn btn-sm btn-success mb-3 pull-right" @click="exportExcel">
                                    <i class="fa fa-file-excel-o"></i> Export Excel
                                </button>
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
                                                <th colspan="12" rowspan="2" class="text-center"></th>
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
                                                <th>Day OP Total</th>
                                                <th>2nd Quality Ship Qty</th>
                                                <th>Order To Cut Ratio</th>
                                                <th>Order To Ship Ratio</th>
                                                <th>Cut To Ship Ratio</th>
                                                <th>Remarks</th>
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
                                                    <td>{{ data.clr_addt_name }}</td>
                                                    <td>{{ data.po_qty }}</td>
                                                    <td>{{ data.po_ex_fty }}</td>
                                                    <td>{{ data.audit_status }}</td>
                                                    <td>{{ getMinus7Date(data.po_ex_fty) }}</td>
                                                    <td>{{ getMinus7Date(data.po_ex_fty) }}</td>
                                                    <td>{{ getShipQtyTotal(data.challan) > 0 ? "ShipOut" : "" }}</td>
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
                                                    <td>{{ data.po_qty - getCuttingTotal(data.cutting_out) }}</td>
                                                    <td>{{ (getCuttingTotal(data.cutting_out) / data.po_qty).toFixed(2) }}</td>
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
                                                    <td>CE</td>
                                                    <td></td>
                                                    <td>{{ data.wash_in.total }}</td>
                                                    <td>{{ getSewingOutTotal(data.sewing_out) - data.wash_in.total }}</td>
                                                    <td></td>
                                                    <td>{{ data.wash_out.total }}</td>
                                                    <td>{{ data.wash_in.total - data.wash_out.total }}</td>
                                                    <td></td>
                                                    <td>{{ getFinishingInTotal(data.finishing_in) }}</td>
                                                    <td></td>
                                                    <td>{{ getFinishingOutTotal(data.finishing_out) }}</td>
                                                    <td>{{ data.wash_out.total - getFinishingOutTotal(data.finishing_out) }}</td>
                                                    <td>{{ getFinishingInTotal(data.finishing_in) - getFinishingOutTotal(data.finishing_out) }}</td>
                                                    <td>{{ getSewingOutTotal(data.sewing_out) - getFinishingOutTotal(data.finishing_out) - (getFinishingInTotal(data.finishing_in) - getFinishingOutTotal(data.finishing_out)) }}</td>
                                                    <td>{{ data.challan.length ? data.challan[0].challan_date : '' }}</td>
                                                    <td>{{ getShipQtyTotal(data.challan) }}</td>
                                                    <td>{{ getShipQtyTotal(data.challan) }}</td>
                                                    <td>{{ getShipQtyTotal(data.challan) - data.po_qty }}</td>                                                    
                                                    <td>
                                                    {{ data.invoice && data.invoice.length 
                                                        ? data.invoice.map(inv => inv.invoice_no).join(', ')
                                                        : '' 
                                                    }}
                                                    </td>                                                   
                                                    <td>
                                                    {{ getShipQtyTotal(data.challan) > 0 ? 0 : getFinishingOutTotal(data.finishing_out) }}
                                                    </td>
                                                   
                                                    <td></td>                                                    
                                                    <td>{{ getFinishingOutTotal(data.finishing_out) - getShipQtyTotal(data.challan) }}</td>                                                    
                                                    <td>
                                                    {{
                                                        data.po_qty
                                                        ? ((getCuttingTotal(data.cutting_out) / data.po_qty) * 100).toFixed(2) + '%'
                                                        : '0.00%'
                                                    }}
                                                    </td>                                                    
                                                    <td>
                                                    {{
                                                        data.po_qty
                                                        ? ((getShipQtyTotal(data.challan) / data.po_qty) * 100).toFixed(2) + '%'
                                                        : '0.00%'
                                                    }}
                                                    </td>                                                   
                                                    <td>
                                                    {{
                                                        getCuttingTotal(data.cutting_out)
                                                        ? ((getShipQtyTotal(data.challan) / getCuttingTotal(data.cutting_out)) * 100).toFixed(2) + '%'
                                                        : '0.00%'
                                                    }}
                                                    </td>                                                   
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
import * as XLSX from "xlsx";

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
                return sum + Number(item.shift_qty || 0);
            }, 0);
        },

        exportExcel() {
            if (!this.prodData || this.prodData.length === 0) {
                $.notify("No data available for export", "error");
                return;
            }

            // Prepare Excel data
            const data = this.prodData.map((row, index) => {
                const cuttingTotal   = this.getCuttingTotal(row.cutting_out);
                const sewingInTotal  = this.getSewingInTotal(row.sewing_in);
                const sewingOutTotal = this.getSewingOutTotal(row.sewing_out);
                const washInTotal    = row.wash_in?.total || 0;
                const washOutTotal   = row.wash_out?.total || 0;
                const finishingIn    = this.getFinishingInTotal(row.finishing_in);
                const finishingOut   = this.getFinishingOutTotal(row.finishing_out);
                const shipQty        = this.getShipQtyTotal(row.challan);
                const poQty          = row.po_qty || 0;

                const orderToCutRatio  = poQty
                    ? ((cuttingTotal / poQty) * 100).toFixed(2) + '%'
                    : '0.00%';

                const orderToShipRatio = poQty
                    ? ((shipQty / poQty) * 100).toFixed(2) + '%'
                    : '0.00%';

                const cutToShipRatio   = cuttingTotal
                    ? ((shipQty / cuttingTotal) * 100).toFixed(2) + '%'
                    : '0.00%';

                const targetLineName =
                    row.sewing_in &&
                    row.sewing_in.length &&
                    row.sewing_in[0].pt_details &&
                    row.sewing_in[0].pt_details.length
                        ? row.sewing_in[0].pt_details[0].target_line_name
                        : '';

                return {
                    "Month of Shipment Schedule": this.formatPoDate(row.po_ex_fty),
                    "Buyer": row.b_shortname || "",
                    "MBMOrderNo": row.order_code || "",
                    "Group Qty": row.order_qty || "",
                    "Brand": row.br_name || "",
                    "Style No": row.stl_no || "",
                    "Color": row.clr_name || "",
                    "Country": row.cnt_name || "",
                    "Contract/Po": row.po_no || "",
                    "Finish Name": row.clr_addt_name || "",
                    "Order Qty": row.po_qty || "",
                    "FOB DATE": row.po_ex_fty || "",
                    "Inspection Status / Date": row.audit_status || "",
                    "Early Shipment": this.getMinus7Date(row.po_ex_fty) || "",
                    "Planned Ship Date": this.getMinus7Date(row.po_ex_fty) || "",
                    "Goods Status": shipQty > 0 ? "ShipOut" : "",
                    "Actual Cutting Start Date": (
                        row.cutting_out && row.cutting_out.length > 0
                            ? row.cutting_out[0].prod_date
                            : ""
                    ),
                    "Day Cutting": "",
                    "Total Cutting": cuttingTotal,
                    "Cutting Balance": poQty - cuttingTotal,
                    "Cutting Balance 2": poQty
                        ? (cuttingTotal / poQty).toFixed(2)
                        : "0.00",
                    "Line No": targetLineName,
                    "Day Sew Input": "",
                    "Total Sew Input": sewingInTotal,
                    "Input Balance": cuttingTotal - sewingInTotal,
                    "Day Sewing": "",
                    "Total Sewing": sewingOutTotal,
                    "Line WIP": sewingInTotal - sewingOutTotal,
                    "Sewing Balance": (cuttingTotal - sewingInTotal) + (sewingInTotal - sewingOutTotal),
                    "Wash Plan": "CE",
                    "Day W. Send": "",
                    "Total W. Send": washInTotal,
                    "W. Send Balance": sewingOutTotal - washInTotal,
                    "Day W. Receive": "",
                    "Total Wash Receive": washOutTotal,
                    "Wash WIP": washInTotal - washOutTotal,
                    "Day Finish Input": "",
                    "Total Finish Input": finishingIn,
                    "Day Finishing": "",
                    "Total Finishing": finishingOut,
                    "Finishing Balance": washOutTotal - finishingOut,
                    "Finishing WIP": finishingIn - finishingOut,
                    "Finishing Back-Log": sewingOutTotal - finishingOut - (finishingIn - finishingOut),
                    "Actual Shipout Date": (row.challan && row.challan.length ? row.challan[0].challan_date : ""),
                    "Ship Qty": shipQty,
                    "Inspection Qty": shipQty,
                    "Deviation of Shipment": shipQty - poQty,
                    "Invoice No.": (
                        row.invoice && row.invoice.length
                            ? row.invoice.map(inv => inv.invoice_no).join(', ')
                            : ""
                    ),
                    "Finishing Goods": shipQty > 0 ? 0 : finishingOut,
                    "Day OP Total": "",
                    "2nd Quality Ship Qty": finishingOut - shipQty,
                    "Order To Cut Ratio": orderToCutRatio,
                    "Order To Ship Ratio": orderToShipRatio,
                    "Cut To Ship Ratio": cutToShipRatio,
                    "Remarks": ""
                };
            });

            // Create worksheet and workbook
            const worksheet = XLSX.utils.json_to_sheet(data);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Production Data Bank");

            // Auto column width
            const firstRow = data[0] || {};
            const colWidths = Object.keys(firstRow).map(key => ({
                wch: Math.max(15, String(key).length + 2)
            }));
            worksheet["!cols"] = colWidths;

            // Generate Excel file
            const fileName = `ProductionDataBank_${new Date().toISOString().slice(0, 10)}.xlsx`;
            XLSX.writeFile(workbook, fileName);
        }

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

