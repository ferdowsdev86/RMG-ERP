<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ Number(this.fields.type) === 1 ? 'Invoice-Details' : 'Challan-Details' }}</h5>
                        </div>
                        <div class="col-md-4 text-right">

                            <button @click="excelBFDetailsDownload" type="button"
                                class="btn btn-sm btn-info hidden-print"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Excel Download"
                                style="font-size: 14px"
                            >
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>
                    </div>

                </div>
                <div class="modal-body" id="detailsData">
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
                    <div class="row m-0" v-else>
                        <div class="col-md-12 p-0" style="height: calc(100vh - 100px);overflow: scroll;">
                            <table class="table table-bordered table-sm custom-table" border="1"  style="width: 100%;">
                                <thead>
                                    <tr class="sticky-head bg-primary">
                                        <th>SL</th>
                                        <th>{{ Number(fields.unit_type) === 1 ? 'Contract Unit' : 'Factory' }}</th>
                                        <th>Buyer</th>
                                        <th>Style</th>
                                        <th>Order Code</th>
                                        <th>PO No</th>
                                        <th>Country</th>
                                        <th>Color</th>
                                        <th>Po Ex-Fty</th>
                                        <th>Po Qty (Pcs)</th>
                                        <template v-if="Number(fields.type) === 1">
                                            <th>Invoice No.</th>
                                            <th>Ex-Factory Date</th>
                                            <th>Shipped Qty (Pcs)</th>
                                            <th>Unit Price</th>
                                            <th>Value ($)</th>
                                            <th>HUB</th>
                                        </template>
                                        <template v-else>
                                            <th>Challan No.</th>
                                            <th>Challan Date</th>
                                            <th>Shipped Qty (Pcs)</th>
                                            <th>Unit Price</th>
                                            <th>Value ($)</th>
                                            <th>HUB</th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="sticky-head2 hidden-print" v-if="!columnShow">
                                        <td></td>
                                        <td>
                                            <v-select v-model="invoice_search.unit_id"
                                                :options="units" label="unit_name" :reduce="(u) => u.unit_id" style="width: 100px;"
                                                placeholder="Select Please...">
                                            </v-select>
                                        </td>
                                        <td>
                                            <v-select v-model="invoice_search.buyer_id"
                                                :options="Object.values(buyers)" label="b_name" :reduce="(u) => u.b_id" style="width: 100px;"
                                                placeholder="Select Please...">
                                            </v-select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" v-model="invoice_search.stl_no">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" v-model="invoice_search.order_code">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" v-model="invoice_search.po_no">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" v-model="invoice_search.cnt_name">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" v-model="invoice_search.clr_name">
                                        </td>
                                        <td colspan="2"></td>
                                        <td>
                                            <input type="text" class="form-control" v-model="invoice_search.invoice_no">
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group column-hide-show" role="group">
                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-calendar"></i>
                                                </a>
                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                    <div class="dropdown-item p-0">
                                                        <div class="row">
                                                            <div class="col-md-6 pl-0">
                                                                <div class="form-group has-float-label">
                                                                    <input type="date" :max="fields.to_date" class="form-control" v-model="invoice_search.ex_factory_start">
                                                                    <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 pl-1 pr-0">
                                                                <div class="form-group has-float-label">
                                                                    <input type="date" :max="fields.to_date" class="form-control" v-model="invoice_search.ex_factory_end">
                                                                    <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 p-0 text-right">
                                                                <button class="btn btn-sm btn-danger" type="button" @click="invoice_search.ex_factory_start=null;invoice_search.ex_factory_end=null;">Clear</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan="3"></td>
                                        <td>
                                        <v-select v-model="invoice_search.is_hub"
                                                :options="Object.values(hub)" label="key" :reduce="(acc) => acc.value" style="width: 100px;"
                                                placeholder="Select Please...">
                                        </v-select>
                                        </td>
                                    </tr>
                                    <template v-for="(chunk,i) in invoiceRecords">
                                        <tr v-for="(po,j) in chunk" :key="i+'_'+j">
                                            <td style="text-align: center;">{{ parseInt((i*200))+parseInt(j+1) }}</td>
                                            <td style="text-align: center;">{{  po.unit_id ? units.find(u => parseInt(u.unit_id) === parseInt(po.unit_id))?.unit_name : null }}</td>
                                            <td style="text-align: center;white-space: nowrap;">{{ po.buyer }}</td>
                                            <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="po.stl_no">{{ po.stl_no }}</td>
                                            <td style="text-align: center;white-space: nowrap;">{{ po.order_code }}</td>
                                            <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                            <td style="text-align: center;white-space: nowrap;">{{ po.cnt_name }}</td>
                                            <td style="text-align: left;white-space: nowrap;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="po.clr_name">{{ po.clr_name }}</td>
                                            <td style="text-align: center;white-space: nowrap;">{{ po.po_ex_fty }}</td>
                                            <td style="text-align: center;">{{ po.po_qty }}</td>
                                            <td style="text-align: center;white-space: nowrap;">{{ po.invoice_no }}</td>
                                            <td style="text-align: center;white-space: nowrap;">{{ po.ex_factory_date }}</td>
                                            <td style="text-align: center;">{{  po.inv_qty }}</td>
                                            <td style="text-align: center;">{{  $parent.numberFormat(po.unit_price,2) }}</td>
                                            <td style="text-align: center;">{{  $parent.numberFormat(po.inv_value,2) }}</td>
                                            <td style="text-align: center;">
                                                <span class="badge badge-success" v-if="parseInt(po.is_hub) === 1">Yes</span>
                                                <span class="badge badge-danger" v-else>No</span>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr class="sticky-footer bg-primary">
                                        <td colspan="12" class="text-right"><strong>Total</strong></td>
                                        <td style="text-align: center;"><strong>{{ $parent.numberFormat(invoiceTotalQty) }}</strong></td>
                                        <td></td>
                                        <td style="text-align: center;"><strong>{{ $parent.numberFormat(invoiceTotalValue,2) }}</strong></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                               
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";
export default {
    name: "ExportChallanInvoiceDetails",
    props: ["fields"],
    data() {
        return {
           details:[],
           loader:false,
            invoice_search:{
                unit_id:'',
                buyer_id:'',
                po_no:'',
                stl_no:'',
                order_code:'',
                cnt_name:'',
                clr_name:'',
                invoice_no:'',
                ex_factory_start:'',
                ex_factory_end:'',
                is_hub:null
            },
            units:[{unit_id:1,unit_name:'MBM'},{unit_id:2,unit_name:'CEIL'},{unit_id:3,unit_name:'AQL'}],
            buyers:[],
            hub:[{key:'Yes',value:1},{key:'No',value:2}],
            columnShow: false,
        };
    },
    computed:{
        invoiceRecords()
        {
            let list = JSON.parse(JSON.stringify(Object.values(this.details)));
            list = list.filter(item => {
                return Object.entries(this.invoice_search).every(([key, conditionValue]) => {
                    if (['ex_factory_start', 'ex_factory_end'].includes(key)) return true;

                    if (typeof conditionValue !== "string") {
                        conditionValue = conditionValue ? conditionValue.toString() : "";
                    }
                    if (!conditionValue.trim()) return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
            if (this.invoice_search.ex_factory_start || this.invoice_search.ex_factory_end) {
                const start = this.invoice_search.ex_factory_start ? new Date(this.invoice_search.ex_factory_start) : null;
                const end = this.invoice_search.ex_factory_end ? new Date(this.invoice_search.ex_factory_end) : null;

                list = list.filter(item => {
                    const dates = (item.ex_factory_date || '').split(',').map(d => new Date(d.trim()));
                    return dates.some(date => (!start || date >= start) && (!end || date <= end));
                });
            }
            return _.chunk(list, 200);
        },
        invoiceTotalQty()
        {
            return this.invoiceRecords.flatMap(item => item).length > 0 ? this.invoiceRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.inv_qty||0), 0) : 0;
        },
        invoiceTotalValue()
        {
            return this.invoiceRecords.flatMap(item => item).length > 0 ? this.invoiceRecords.flatMap(item => item).reduce((acc, order) => parseInt(acc) + parseInt(order.inv_value||0), 0) : 0;
        }
    },
    methods: {
       async fetchData()
       {
        this.loader = true;
        await axios
                .get('/commercial/management-reports/export-challan-invoice-details-report', {params:this.fields})
                .then((res) => {
                    this.loader = false;
                    this.details = res.data;
                    const unique = new Map(
                        this.details.map(item => [item.buyer_id, item.buyer])
                    );

                    this.buyers = Array.from(unique, ([b_id, b_name]) => ({ b_id, b_name }));
                })
                .catch((err) => {
                    this.loader = false;
                    console.log(err);
                });
       },
       excelBFDetailsDownload() {
            this.columnShow = true;
            setTimeout(() => {
                var myBlob =  new Blob( [$("#detailsData").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = (Number(this.fields.type) === 1 ? 'Invoice-Details' : 'Challan-Details')+".xls";
                a.click();
                //adding some delay in removing the dynamically created link solved the problem in FireFox
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            }, 500);
            setTimeout(() => {
                this.columnShow = false;
            }, 500);

        },
    },
    created()  {
        this.fetchData();
    },
}
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:48px;
    color: #000;
    background: #fff;
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0px;
    color: #fff;
    background: #089bab;
    z-index: 999;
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
.custom-table th,
.custom-table td{
    font-size: 11px !important;
}
</style>
