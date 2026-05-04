<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header py-1 d-flex">
                    <div class="col-md-4 d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Wash Challan Tracking
                        </h5>
                    </div>
                    <div class="col-md-8 d-flex justify-content-end">
                        <div class="form-group mb-0 has-required has-float-label">
                            <v-select id="unit" class="select-data" v-model="unit" style="width:150px;"
                                :options="units"
                                placeholder="Select Unit..."></v-select>
                            <label for="unit">Unit</label>
                        </div>
                        <div class="form-group mb-0 has-required has-float-label mx-3">
                            <input type="date" v-model="date" id="date" class="form-control text-right">
                        </div>
                        <div class="form-group mb-0 has-required has-float-label">
                            <button type="button" class="btn btn-sm btn-success" @click="fetchData()">Generate</button>
                        </div>

                        <div class="form-group mb-0 has-required has-float-label ml-3" v-if="washItem.length > 0">
                            <button class="btn btn-sm btn-success" @click="downloadExcel">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>

                    </div>
                    
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <div class="col-md-12 p-0"  style="height: calc(100vh - 100px);overflow: scroll;">
                        <table class="table table-bordered table-sm w-100 itemTable m-0">
                            <thead  class="bg-primary">
                                <tr class="text-center sticky-head">
                                    <th rowspan="2">SL</th>
                                    <th rowspan="2">Challan No</th>
                                    <th rowspan="2">To Unit</th>
                                    <th rowspan="2">Buyer</th>
                                    <th rowspan="2">Style</th>
                                    <th rowspan="2">Order Code</th>
                                    <th rowspan="2">Color</th>
                                    <th rowspan="2">PO No.</th>
                                    <th rowspan="2">Country</th>
                                    <th rowspan="2">PO Ex-Fty</th>
                                    <th rowspan="2">PO Qty</th>
                                    <th colspan="4" class="bg-success">Wash Information</th>
                                    <th colspan="4" class="bg-warning">Rhinestone Information</th>
                                </tr>
                                <tr class="sticky-head2">
                                    <th>Send Qty</th>
                                    <th>Rcvd Qty</th>
                                    <th>Return Send Qty</th>
                                    <th>Return Rcvd Qty</th>
                                    <th>Send Qty</th>
                                    <th>Rcvd Qty</th>
                                    <th>Return Send Qty</th>
                                    <th>Return Rcvd Qty</th>
                                </tr>
                                <tr class="sticky-head3">
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="resetFilter()"><i class="fa fa-undo"></i></button>
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.challan_no"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.to_unit"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.b_name"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.stl_no"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.order_code"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.clr_name"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.po_no"
                                            placeholder="Search...">
                                    </td>
                                    <td>
                                        <input type="search" class="form-control form-control-sm" v-model="search.cnt_name"
                                            placeholder="Search...">
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group column-hide-show" role="group">
                                            <a id="per-page-dropdown" type="button"
                                                class="dropdown-toggle bg-white text-primary" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-calendar"></i>
                                            </a>
                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                                                style="padding: 25px;width:250px;">
                                                <div class="dropdown-item p-0">
                                                    <div class="row">
                                                        <div class="col-md-6 pl-0">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" class="form-control form-control-sm"
                                                                    v-model="search.from_date">
                                                                <label for="from" class="text-dark"
                                                                    style="font-weight: bold;">From</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 pl-1 pr-0">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" class="form-control form-control-sm"
                                                                    v-model="search.to_date">
                                                                <label for="from" class="text-dark"
                                                                    style="font-weight: bold;">To</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 p-0 text-right">
                                                            <button class="btn btn-sm btn-danger" type="button"
                                                                @click="search.from_date=null;search.to_date=null;">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right"><b>Total</b></td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalWashSendQty }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalWashRcvQty }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalWashReturnSendQty }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalWashReturnRcvQty }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalStoneSendQty }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalStoneRcvQty }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalStoneReturnSendQty }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{  totalStoneReturnRcvQty }}</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loader">
                                    <tr>
                                        <td class="text-center" colspan="19"><i
                                                class="fa fa-spinner fa-spin fa-2x text-primary"></i></td>
                                    </tr>
                                </template>
                                <template v-else>
                                <template v-if="washItem.length > 0">
                                        <tr v-for="(po,i) in washItem" :key="`${i}`" class="text-center">
                                            <td>{{ i+1 }}</td>
                                            <td>{{ po.challan_no }}</td>
                                            <td>{{ po.to_unit }}</td>
                                            <td>{{ po.b_name }}</td>
                                            <td>{{ po.stl_no }}</td>
                                            <td>{{ po.order_code }}</td>
                                            <td>{{ po.clr_name }}</td>
                                            <td>{{ po.po_no }}</td>
                                            <td>{{ po.cnt_name }}</td>
                                            <td>{{ po.po_ex_fty }}</td>
                                            <td>{{ po.po_qty }}</td>
                                            <template v-if="Number(po.wash_type) === 1 ">
                                                <td>{{  po.shift_qty }}</td>
                                                <td :class="Number(po.shift_qty) > 0 && Number(po.received_qty) <= 0 ? 'table-danger' : ''">{{  po.received_qty }}</td>
                                            </template>
                                            <template v-else>
                                                <td></td>
                                                <td></td>
                                            </template>
                                            <template v-if="[4,5].includes(Number(po.wash_type)) && Number(po.wash_return_type) === 1">
                                                <td>{{  po.shift_qty }}</td>
                                                <td :class="Number(po.shift_qty) > 0 && Number(po.received_qty) <= 0 ? 'table-danger' : ''">{{  po.received_qty }}</td>
                                            </template>
                                            <template v-else>
                                                <td></td>
                                                <td></td>
                                            </template>
                                            <template v-if="Number(po.wash_type) === 3 ">
                                                <td>{{  po.shift_qty }}</td>
                                                <td :class="Number(po.shift_qty) > 0 && Number(po.received_qty) <= 0 ? 'table-danger' : ''">{{  po.received_qty }}</td>
                                            </template>
                                            <template v-else>
                                                <td></td>
                                                <td></td>
                                            </template>
                                            <template v-if="[4,5].includes(Number(po.wash_type)) && Number(po.wash_return_type) === 2">
                                                <td>{{  po.shift_qty }}</td>
                                                <td :class="Number(po.shift_qty) > 0 && Number(po.received_qty) <= 0 ? 'table-danger' : ''">{{  po.received_qty }}</td>
                                            </template>
                                            <template v-else>
                                                <td></td>
                                                <td></td>
                                            </template>
                                     
                                        </tr>
                                        
                                </template>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import moment from 'moment';
import * as XLSX from "xlsx-js-style";

export default {
    name: "WashProduction",
    data() {
        return {
            loader: false,
            btnLoader: false,
            po_index:null,
            wash_data:[],
            unit:null,
            date:null,
            units:['MBM','CEIL','AQL','CEW'],
            search:{
                challan_no:null,
                to_unit:null,
                order_code:null,
                from_date:null,
                to_date:null,
                stl_no:null,
                b_name:null,
                clr_name:null,
                po_no:null,
                cnt_name:null
            },
        };
    },
    created() {
       this.date = moment().format('YYYY-MM-DD');
    },
    computed:{
        washItem()
        {
            let list = Object.values(this.wash_data);
            if(list.length === 0) return [];
            list = list.filter(item => {
                return Object.entries(this.search).every(([key, conditionValue]) => {
                    if (['from_date', 'to_date'].includes(key)) return true;

                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
            if (this.search.from_date || this.search.to_date) {
                const start = this.search.from_date ? new Date(this.search.from_date) : null;
                const end = this.search.to_date ? new Date(this.search.to_date) : null;

                list = list.filter(item => {
                    const dates = (item.po_ex_fty || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!start || date >= start) && (!end || date <= end));
                });
            }
            return list;
        },

        totalWashSendQty()
        {
            return this.washItem.length ? this.washItem.filter(po => Number(po.wash_type) === 1).reduce((total,{shift_qty}) => parseFloat(total)+parseFloat(shift_qty||0),0) : 0;
        },
        totalWashRcvQty()
        {
            return this.washItem.length ? this.washItem.filter(po => Number(po.wash_type) === 1).reduce((total,{received_qty}) => parseFloat(total)+parseFloat(received_qty||0),0) : 0;
        },
        totalWashReturnSendQty()
        {
            return this.washItem.length ? this.washItem.filter(po => [4,5].includes(Number(po.wash_type)) && Number(po.wash_return_type) === 1).reduce((total,{shift_qty}) => parseFloat(total)+parseFloat(shift_qty||0),0) : 0;
        },
        totalWashReturnRcvQty()
        {
            return this.washItem.length ? this.washItem.filter(po => [4,5].includes(Number(po.wash_type)) && Number(po.wash_return_type) === 1).reduce((total,{received_qty}) => parseFloat(total)+parseFloat(received_qty||0),0) : 0;
        },

        totalStoneSendQty()
        {
            return this.washItem.length ? this.washItem.filter(po => Number(po.wash_type) === 3).reduce((total,{shift_qty}) => parseFloat(total)+parseFloat(shift_qty||0),0) : 0;
        },
        totalStoneRcvQty()
        {
            return this.washItem.length ? this.washItem.filter(po => Number(po.wash_type) === 3).reduce((total,{received_qty}) => parseFloat(total)+parseFloat(received_qty||0),0) : 0;
        },
       totalStoneReturnSendQty()
        {
            return this.washItem.length ? this.washItem.filter(po => [4,5].includes(Number(po.wash_type)) && Number(po.wash_return_type) === 2).reduce((total,{shift_qty}) => parseFloat(total)+parseFloat(shift_qty||0),0) : 0;
        },
        totalStoneReturnRcvQty()
        {
            return this.washItem.length ? this.washItem.filter(po => [4,5].includes(Number(po.wash_type)) && Number(po.wash_return_type) === 2).reduce((total,{received_qty}) => parseFloat(total)+parseFloat(received_qty||0),0) : 0;
        },
    },
    methods: {

        resetFilter()
        {
            this.search = {
                challan_no:null,
                order_code:null,
                from_date:null,
                to_date:null,
                stl_no:null,
                b_name:null,
                clr_name:null,
                po_no:null,
                cnt_name:null
            };
        },
        async fetchData()
        {
            this.loader = true;
            await axios
            .get(`/production/newchallan/challan-tracking/${this.unit}/${this.date}`)
            .then((res) => {
                this.wash_data = res.data;
                this.loader = false;
            });
        },

        downloadExcel() {
    const header1 = [
        "SL","Challan No","Buyer","Style","Order Code","Color","PO No.","Country",
        "PO Ex-Fty","PO Qty",
        "Wash Information","","","",
        "Rhinestone Information","","",""
    ];

    const header2 = [
        "","","","","","","","","","",
        "Send Qty","Rcvd Qty","Return Send Qty","Return Rcvd Qty",
        "Send Qty","Rcvd Qty","Return Send Qty","Return Rcvd Qty"
    ];

    const rows = this.washItem.map((po, i) => ([
        i + 1,
        po.challan_no,
        po.b_name,
        po.stl_no,
        po.order_code,
        po.clr_name,
        po.po_no,
        po.cnt_name,
        po.po_ex_fty,
        po.po_qty,

        Number(po.wash_type) === 1 ? po.shift_qty : "",
        Number(po.wash_type) === 1 ? po.received_qty : "",

        ([4,5].includes(Number(po.wash_type)) && po.wash_return_type == 1) ? po.shift_qty : "",
        ([4,5].includes(Number(po.wash_type)) && po.wash_return_type == 1) ? po.received_qty : "",

        Number(po.wash_type) === 3 ? po.shift_qty : "",
        Number(po.wash_type) === 3 ? po.received_qty : "",

        ([4,5].includes(Number(po.wash_type)) && po.wash_return_type == 2) ? po.shift_qty : "",
        ([4,5].includes(Number(po.wash_type)) && po.wash_return_type == 2) ? po.received_qty : "",
    ]));

    const totalRow = [
        "","","","","","","","","Total",
        this.totalWashSendQty,
        this.totalWashRcvQty,
        this.totalWashReturnSendQty,
        this.totalWashReturnRcvQty,
        this.totalStoneSendQty,
        this.totalStoneRcvQty,
        this.totalStoneReturnSendQty,
        this.totalStoneReturnRcvQty
    ];

    const sheetData = [header1, header2, ...rows, totalRow];

    const ws = XLSX.utils.aoa_to_sheet(sheetData);

    // column widths
    ws["!cols"] = [
        {wch:5},{wch:15},{wch:20},{wch:12},{wch:15},{wch:12},{wch:12},{wch:12},
        {wch:12},{wch:10},
        {wch:12},{wch:12},{wch:15},{wch:15},
        {wch:12},{wch:12},{wch:15},{wch:15},
    ];

    // merges (same as HTML table)
    ws["!merges"] = [
        { s:{r:0,c:0}, e:{r:1,c:0} },
        { s:{r:0,c:1}, e:{r:1,c:1} },
        { s:{r:0,c:2}, e:{r:1,c:2} },
        { s:{r:0,c:3}, e:{r:1,c:3} },
        { s:{r:0,c:4}, e:{r:1,c:4} },
        { s:{r:0,c:5}, e:{r:1,c:5} },
        { s:{r:0,c:6}, e:{r:1,c:6} },
        { s:{r:0,c:7}, e:{r:1,c:7} },
        { s:{r:0,c:8}, e:{r:1,c:8} },
        { s:{r:0,c:9}, e:{r:1,c:9} },

        { s:{r:0,c:10}, e:{r:0,c:13} },
        { s:{r:0,c:14}, e:{r:0,c:17} },
    ];

    // style headers
    for (let c = 0; c <= 17; c++) {
        ws[XLSX.utils.encode_cell({ r: 0, c })].s = {
            font: { bold: true, color:{rgb:"FFFFFF"} },
            alignment: { horizontal:"center", vertical:"center" },
            fill: { fgColor:{rgb:"4472C4"} }
        };
        ws[XLSX.utils.encode_cell({ r: 1, c })].s = {
            font: { bold: true },
            alignment: { horizontal:"center" }
        };
    }

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Wash & Rhinestone");

    XLSX.writeFile(wb, "Daily_Challan_Report.xlsx");
}


    },
};
</script>

<style scoped>
.remarks {
    border-radius: 6px !important;
    border: 1px solid #d7dbda !important;
    height: 35px;
    border-color: #d7dbda !important;
}

.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

.form-control {
    height: 35px !important;
    width: 100% !important;
}

.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #0baabc;
    
}
.sticky-head2{
    position: sticky;
    top: 30px;
    z-index: 999;
    background: #0baabc;
    
}
.sticky-head3{
    position: sticky;
    top: 60px;
    background: white;
    z-index: 999;
    box-shadow: 0px 1px 10px 0px rgba(0, 0, 0, 0.2);
}
.form-control-sm {
    height: 25px !important;
    line-height: 25px !important;
    min-width: 65px !important;
    border-radius: 4px !important;
}
.sticky-head2 .form-control-sm{
    min-width: 65px !important;
}
.itemTable th{font-size: 11px !important;white-space: nowrap;vertical-align: middle;}
.itemTable tbody td{
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 11px !important;
    padding: 2px !important;
    vertical-align: middle;
}
.itemTable tbody td:nth-child(6) {
  white-space: nowrap;
  max-width: none;
  overflow: visible;
  text-overflow: unset;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 9999;
    background: white;
}
</style>
