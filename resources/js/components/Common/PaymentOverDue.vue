<template>
    <div>
        <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
            <div class="card-header bg-primary">
                <h5 class="font-weight-bold text-white">Payment Overdue</h5>
            </div>
            <div class="card-body" style="align-items: center;display: flex;justify-content: center;">
            <template v-if="loader">
                    <div style="width:100%;margin: 0 auto;text-align: center;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
            </template>
            <template v-else>
                    <table class="table table-bordered table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center">Buyer</th>
                                <th class="text-center">Total Value ($)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="buyerData.length > 0">
                                <tr v-for="(buyer,i) in buyerData" :key="i">
                                    <td class="text-center">{{ buyer.b_name }}</td>
                                    <td class="text-right text-primary" style="cursor: pointer;" @click="showDetails(buyer,1)">{{ numberFormat(buyer.total_value) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-center font-weight-bold">Total</td>
                                    <td class="text-right text-primary font-weight-bold" style="cursor: pointer;" @click="showDetails(buyerData,2)">{{ numberFormat(buyerData.reduce((total,b) => parseFloat(total)+parseFloat(b.total_value||0),0)) }}</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
            </template>
            </div>

        </div>
        <!-- Start:: PO Details Modal-->
        <div id="right_modal_item" v-if="detailsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-8">
                                <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back" class="view prev_btn"
                                    @click="detailsModal=false;"><i class="las la-chevron-left"></i></a>
                                <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">Invoice List</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                    @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                    data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <div class="row" style="display: grid; grid-template-columns: repeat(9, 1fr);">
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.b_name" class="form-control">
                                        <label>Buyer</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.bnk" class="form-control">
                                        <label>Bank</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.fno" class="form-control">
                                        <label>File</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.invno" class="form-control">
                                        <label>Invoice No.</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.cnt_name" class="form-control">
                                        <label>Country</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.bl_from_date" class="form-control">
                                        <label>BL From Date</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.bl_to_date" class="form-control">
                                        <label>BL TO Date</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.expected_from_date" class="form-control">
                                        <label>Expected From Date</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.expected_to_date" class="form-control">
                                        <label>Expected TO Date</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.stl_no" class="form-control">
                                        <label>Style</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.order_code" class="form-control">
                                        <label>Order No.</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.po_no" class="form-control">
                                        <label>PO No.</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label text-right">
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetAll"><i class="fa fa-refresh"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="printArea">
                            <div class="panel">
                                <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                    <table class="table table-bordered table-sm w-100" border="1" id="dataTable">
                                        <thead class="bg-primary">
                                            <tr class="sticky-head">
                                                <th class="text-center font-weight-bold">SL</th>
                                                <th class="text-center font-weight-bold">Unit</th>
                                                <th class="text-center font-weight-bold">Buyer</th>
                                                <th class="text-center font-weight-bold">Bank</th>
                                                <th class="text-center font-weight-bold">File</th>
                                                <th class="text-center font-weight-bold">Invoice No.</th>
                                                <th class="text-center font-weight-bold">Invoice Date</th>
                                                <th class="text-center font-weight-bold">Country</th>
                                                <th class="text-center font-weight-bold">BL Date</th>
                                                <th class="text-center font-weight-bold">Expected Rcv. Date</th>
                                                <th class="text-center font-weight-bold">Statement Date</th>
                                                <th class="text-center font-weight-bold">Overdue Days</th>
                                                <th class="text-center font-weight-bold">Style</th>
                                                <th class="text-center font-weight-bold">Order</th>
                                                <th class="text-center font-weight-bold">PO NO.</th>
                                                <th class="text-center font-weight-bold">Qty</th>
                                                <th class="text-center font-weight-bold">Price ($)</th>
                                                <th class="text-center font-weight-bold">Value ($)</th>
                                                <th class="text-center font-weight-bold">Total Value ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="sticky-head3">
                                                <td colspan="18" style="text-align: right;"><b>Total</b></td>
                                                <td class="text-right"><b>{{ totalValue }}</b></td>
                                            </tr>
                                            <template v-if="invoiceList.length > 0">
                                                <template v-for="(invoice,i) in invoiceList">
                                                    <tr v-for="(po,j) in invoice.po_list" :key="i+'_'+j">
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length" class="text-center">{{i+1}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.unit_name}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.b_name}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.bnk}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.fno}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.invno}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.invdt}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.cnt_name}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.bl_date}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.expected_dt}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.statement_date}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center" :class="parseInt(invoice.overdue_days) > 15 ? 'text-danger' : ''">{{invoice.overdue_days}}</td>
                                                        <td class="text-center">{{po.stl_no}}</td>
                                                        <td class="text-center">{{po.order_code}}</td>
                                                        <td class="text-center">{{po.po_no}}</td>
                                                        <td class="text-center">{{po.qty}}</td>
                                                        <td class="text-right">{{po.unit_price}}</td>
                                                        <td class="text-right">{{parseFloat(po.po_value).toFixed(2)}}</td>
                                                        <td v-if="j===0" :rowspan="invoice.po_list.length" class="text-right">{{parseFloat(invoice.value).toFixed(2)}}</td>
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
            </div>
        </div>
        <!-- End:: PO Details Modal-->
    </div>
</template>

<script>
export default {
    name:"BuyerPaymentOverdue",
    data() {
        return {
            buyerData:[],
            buyerDetails:[],
            detailsModal:false,
            loader:false,
            search:{
                b_name:'',
                bnk:'',
                fno:'',
                invno:'',
                cnt_name:'',
                bl_from_date:'',
                bl_to_date:'',
                expected_from_date:'',
                expected_to_date:'',
                stl_no:'',
                order_code:'',
                po_no:'',
            }
        }
    },
    mounted() {
        this.fetchPOShipmentFailedData();
    },
    computed:{
        invoiceList()
        {
            let invoiceData = JSON.parse(JSON.stringify(this.buyerDetails));
            if(invoiceData.length > 0)
            {
                if(this.search.b_name || this.search.stl_no || this.search.order_code ||
                    this.search.po_no || this.search.cnt_name || this.search.bnk || this.search.fno || this.search.invno ||
                    this.search.bl_from_date || this.search.bl_to_date || this.search.expected_from_date || this.search.expected_to_date
                )
                {
                    return  Object.values(invoiceData).filter(invoice => {
                        const matchesFields = (
                        (!this.search.b_name || invoice.b_name.includes(this.search.b_name)) &&
                        (!this.search.bnk || invoice.bnk.includes(this.search.bnk)) &&
                        (!this.search.fno || invoice.fno.includes(this.search.fno)) &&
                        (!this.search.invno || invoice.invno.includes(this.search.invno)) &&
                        (!this.search.cnt_name || invoice.cnt_name.includes(this.search.cnt_name)) &&
                        (!this.search.bl_from_date || new Date(invoice.bl_date) >= new Date(this.search.bl_from_date)) &&
                        (!this.search.bl_to_date || new Date(invoice.bl_date) <= new Date(this.search.bl_to_date)) &&
                        (!this.search.expected_from_date || new Date(invoice.expected_dt) >= new Date(this.search.expected_from_date)) &&
                        (!this.search.expected_to_date || new Date(invoice.expected_dt) <= new Date(this.search.expected_to_date))
                        );

                        if (!matchesFields) {
                            return false;
                        }
                        if(this.search.po_no || this.search.stl_no || this.search.order_code)
                        {
                            invoice.po_list =  Object.values(invoice.po_list).filter(po => (
                                (!this.search.po_no || po.po_no.includes(this.search.po_no)) &&
                                (!this.search.stl_no || po.stl_no.includes(this.search.stl_no)) &&
                                (!this.search.order_code || po.order_code.includes(this.search.order_code))
                            ));
                            return invoice.po_list.length > 0;
                        }
                        return true;
                    });
                }else{
                    return Object.values(invoiceData);
                }
            }
            return [];
        },

        totalValue()
        {
            return this.invoiceList.length > 0 ? this.numberFormat(this.invoiceList.reduce((total,{value}) => parseFloat(total) + parseFloat(value||0),0)) : 0;
        },
    },
    methods: {
        async fetchPOShipmentFailedData()
        {
            this.loader = true;
            await axios.get(`/dashboard/buyer-payment-overdue`)
                .then((response) => {
                    this.loader = false;
                    this.buyerData = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        showDetails(b_data,type)
        {
            if(type === 1)
            {
                this.buyerDetails = b_data.invoices.sort((a, b) => b.overdue_days - a.overdue_days);
            }else{
                this.buyerDetails = b_data.flatMap(item => item.invoices).sort((a, b) => b.overdue_days - a.overdue_days);
            }
            this.detailsModal = true;
        },
        resetAll(){
            this.search={
                b_name:'',
                bnk:'',
                fno:'',
                invno:'',
                cnt_name:'',
                bl_from_date:'',
                bl_to_date:'',
                expected_from_date:'',
                expected_to_date:'',
                stl_no:'',
                order_code:'',
                po_no:'',
            };
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "payment-overdue-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
#dataTable th,
#dataTable td{
    white-space: nowrap;
    font-size: 10px;
}
#dataTable input{height:25px !important}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: linear-gradient(to right,#089bab 0,#0db5c8 100%)!important;
}
.sticky-head3{
    position: sticky;
    top: 28px;
    z-index: 999;
    background: white;
}
</style>
