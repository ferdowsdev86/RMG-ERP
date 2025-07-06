<template>
    <div>
        <div class="card border flex-grow-1 m-2">
            <div class="card-header bg-primary">
                <h5 class="font-weight-bold text-white">Order & PO Shipment Date Failed {{ Array.isArray(buyerData?.buyers) && buyerData.buyers.length > 0 ? `(${buyerData?.from_date} To ${buyerData?.to_date})` : '' }}</h5>
            </div>
            <div class="card-body" style="align-items: center;display: flex;justify-content: center;">
            <template v-if="loader">
                    <div style="width:100%;margin: 0 auto;text-align: center;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
            </template>
            <template v-else>
                    <table class="table table-bordered table-sm summary-table" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center" rowspan="2" style="vertical-align: middle;">Buyer</th>
                                <th style="width:2px;border-top: none;border-bottom: none;" rowspan="2"></th>
                                <th class="text-center" :colspan="buyerData.months.length+1">Order/Month</th>
                                <th style="width:2px;border-top: none;border-bottom: none;"></th>
                                <th class="text-center" :colspan="buyerData.months.length+1">PO/Month</th>
                            </tr>
                            <tr>
                                <th class="text-center" v-for="(month,i) in buyerData.months" :key="i+'_order'">{{ month.short_name }}</th>
                                <th class="text-center">Total</th>
                                <th style="width:2px;border-top: none;border-bottom: none;"></th>
                                <th class="text-center" v-for="(month,i) in buyerData.months" :key="i+'_po'">{{ month.short_name }}</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="buyerData.buyers.length > 0">
                                <tr v-for="(buyer,i) in buyerData.buyers" :key="i">
                                    <td class="text-center font-weight-bold">{{ buyer.b_name }}</td>
                                    <td style="width:2px;border-top: none;border-bottom: none;"></td>
                                    <td class="text-center" v-for="(month,i) in buyerData.months" :key="i+'_order'" @click="showDetails(buyer,month,'order','no')" :class="buyer.months[month.month_year].order_list.length > 0 ? 'table-success cursor-pointer' : ''">{{ buyer.months[month.month_year].order_list.length > 0 ? buyer.months[month.month_year].order_list.length : null }}</td>
                                    <td class="text-center font-weight-bold text-primary cursor-pointer" @click="showDetails(buyer,null,'order','yes')">{{ buyer.total_order }}</td>
                                    <td style="width: 2px;border-top: none;border-bottom: none;"></td>
                                    <td class="text-center" v-for="(month,i) in buyerData.months" :key="i+'_po'" @click="showDetails(buyer,month,'po','no')" :class=" buyer.months[month.month_year].po_list.length > 0 ? 'table-success cursor-pointer' : ''">{{ buyer.months[month.month_year].po_list.length > 0 ? buyer.months[month.month_year].po_list.length : null }}</td>
                                    <td class="text-center font-weight-bold text-primary cursor-pointer" @click="showDetails(buyer,null,'po','yes')">{{ buyer.total_po }}</td>
                                </tr>
                                <tr>
                                    <td class="text-center"><b>Total</b></td>
                                    <td style="width:2px;border-top: none;border-bottom: none;"></td>
                                    <td :colspan="buyerData.months.length"></td>
                                    <td class="text-center text-primary cursor-pointer" @click="ShowAllDetails('order')"><b>{{ Object.values(buyerData.buyers).reduce((total,{total_order}) => parseInt(total)+parseInt(total_order||0),0)}}</b></td>
                                    <td style="width: 2px;border-top: none;border-bottom: none;"></td>
                                    <td :colspan="buyerData.months.length"></td>
                                    <td class="text-center text-primary cursor-pointer" @click="ShowAllDetails('po')"><b>{{ Object.values(buyerData.buyers).reduce((total,{total_po}) => parseInt(total)+parseInt(total_po||0),0)}}</b></td>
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
                                <h5 style="float:left;text-transform: uppercase;" id="modal-title-right" class="modal-title right-modal-title text-center">{{ subject }} List</h5>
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
                            <div class="row" style="display: grid; grid-template-columns: repeat(10, 1fr);">

                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                    <input type="text" style="width:100px" v-model="search.b_name" class="form-control">
                                    <label>Buyer</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.br_name" class="form-control">
                                        <label>Brand</label>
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
                                <div class="col pb-2" v-if="subject !== 'order'">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.po_no" class="form-control">
                                        <label>PO No.</label>
                                    </div>
                                </div>
                                <div class="col pb-2" v-if="subject !== 'order'">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.cnt_name" class="form-control">
                                        <label>Country</label>
                                    </div>
                                </div>
                                <div class="col pb-2" v-if="subject !== 'order'">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.clr_name" class="form-control">
                                        <label>Color</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.po_from_ex_fty" class="form-control mr-3">
                                        <label>{{subject === 'order' ? 'From Ex-Fty Date' : 'From Delivery Date'}}</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.po_to_ex_fty" class="form-control">
                                        <label>{{subject === 'order' ? 'To Ex-Fty Date' : 'To Delivery Date'}}</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetAll"><i class="fa fa-refresh"></i></button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-sm-12 p-0" id="printArea">
                            <div class="panel">
                                <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                    <table class="table table-bordered table-sm w-100" border="1" id="dataTable">
                                        <thead class="bg-primary">
                                            <tr class="sticky-head">
                                                <th class="text-center font-weight-bold">SL</th>
                                                <th class="text-center font-weight-bold">Buyer</th>
                                                <th class="text-center font-weight-bold">Brand</th>
                                                <th class="text-center font-weight-bold">Style</th>
                                                <th class="text-center font-weight-bold">Order</th>
                                                <th class="text-center font-weight-bold" v-if="subject === 'po'">PO NO.</th>
                                                <th class="text-center font-weight-bold" v-if="subject === 'po'">Country</th>
                                                <th class="text-center font-weight-bold" v-if="subject === 'po'">Color</th>
                                                <th class="text-center font-weight-bold">{{subject === 'order' ? 'Delivery Date' : 'Ex-Fty Date'}}</th>
                                                <th class="text-center font-weight-bold">Qty</th>
                                                <th class="text-center font-weight-bold">Price ($)</th>
                                                <th class="text-center font-weight-bold">Value ($)</th>
                                                <th class="text-center font-weight-bold" v-if="subject === 'po'">Status</th>
                                                <th class="text-center font-weight-bold" v-if="action_perform && !excel">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr class="sticky-head2">
                                                <td :colspan="subject === 'po' ? 9 : 6" class="text-right"><b>Total</b></td>
                                                <td class="text-center"><b>{{ totalQty }}</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ totalValue }}</b></td>
                                                <td></td>
                                                <td v-if="action_perform && !excel"></td>
                                            </tr>
                                            <template v-if="poList.length > 0">
                                                <tr v-for="(po,i) in poList" :key="i">
                                                    <td class="text-center">{{i+1}}</td>
                                                    <td class="text-center">{{po.b_name}}</td>
                                                    <td class="text-center">{{po.br_name}}</td>
                                                    <td class="text-center">{{po.stl_no}}</td>
                                                    <td class="text-center">{{po.order_code}}</td>
                                                    <td class="text-center" v-if="subject === 'po'">{{po.po_no}}</td>
                                                    <td class="text-center" v-if="subject === 'po'">{{po.cnt_name}}</td>
                                                    <td class="text-center" v-if="subject === 'po'">{{po.clr_name}}</td>
                                                    <td class="text-center">
                                                        <template v-if="excel">{{ po.ex_fty_dt }}</template>
                                                        <template v-else>
                                                            <input type="date" v-model="po.ex_fty_dt" :id="`ex_fty_dt_${i}`" class="form-control">
                                                        </template>
                                                    </td>
                                                    <td class="text-center">{{po.qty}}</td>
                                                    <td class="text-right">{{po.selling_fob}}</td>
                                                    <td class="text-right">{{po.value}}</td>
                                                    <td class="text-center font-weight-bold" v-if="subject === 'po'">{{buyerData.challan_po_list.includes(po.id) ? 'HUB' : ''}}</td>
                                                    <td class="text-center" v-if="action_perform && !excel">
                                                        <button type="button" class="btn btn-sm btn-outline-primary mr-2" @click="updateData(po,i)"><i :class="i === update_index ? 'fa fa-spinner fa-spin' : 'fa fa-save'"></i>Save</button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="closeData(po,i)"><i :class="i === close_index ? 'fa fa-spinner fa-spin' : 'fa fa-check-circle'"></i>Close</button>
                                                    </td>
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
        <!-- End:: PO Details Modal-->
    </div>
</template>

<script>
export default {
    name:"BuyerWisePOShipmentDateFailed",
    data() {
        return {
            buyerData:{
                buyers:[],
                months:[],
                challan_po_list:[],
                from_date:null,
                to_date:null
            },
            buyerDetails:[],
            detailsModal:false,
            loader:false,
            subject:null,
            update_index:null,
            close_index:null,
            search:{
                b_name:'',
                stl_no:'',
                order_code:'',
                po_no:'',
                cnt_name:'',
                br_name:'',
                clr_name:'',
                po_from_ex_fty:'',
                po_to_ex_fty:'',
            },
            excel:false,
        }
    },
    props:['action_perform'],
    mounted() {
        this.fetchPOShipmentFailedData();
    },
    computed:{
        poList()
        {
            let poData = JSON.parse(JSON.stringify(this.buyerDetails));
            if(poData.length > 0)
            {
                if(this.search.b_name || this.search.stl_no || this.search.order_code ||
                    this.search.po_no || this.search.cnt_name || this.search.br_name ||
                        this.search.po_from_ex_fty || this.search.po_to_ex_fty || this.search.clr_name
                )
                {
                    return  Object.values(poData).filter(po => {
                        const matchesFields = (
                        (!this.search.b_name || po.b_name.includes(this.search.b_name)) &&
                        (!this.search.br_name || po.br_name.includes(this.search.br_name)) &&
                        (!this.search.stl_no || po.stl_no.includes(this.search.stl_no)) &&
                        (!this.search.order_code || po.order_code.includes(this.search.order_code)) &&
                        (!this.search.po_no || po.po_no.includes(this.search.po_no)) &&
                        (!this.search.cnt_name || po.cnt_name.includes(this.search.cnt_name)) &&
                        (!this.search.clr_name || po.clr_name.includes(this.search.clr_name)) &&
                        (!this.search.po_from_ex_fty || new Date(po.ex_fty_dt) >= new Date(this.search.po_from_ex_fty)) &&
                        (!this.search.po_to_ex_fty || new Date(po.ex_fty_dt) <= new Date(this.search.po_to_ex_fty))
                        );

                        if (!matchesFields) {
                            return false;
                        }
                        return true;
                    });
                }else{
                    return Object.values(poData);
                }
            }
            return [];
        },
        totalQty()
        {
            return this.poList.length > 0 ? this.numberFormat(this.poList.reduce((total,{qty}) => parseInt(total) + parseInt(qty||0),0)) : 0;
        },
        totalValue()
        {
            return this.poList.length > 0 ? this.numberFormat(this.poList.reduce((total,{value}) => parseFloat(total) + parseFloat(value||0),0)) : 0;
        },
    },
    methods: {
        async fetchPOShipmentFailedData()
        {
            this.loader = true;
            await axios.get(`/dashboard/po-shipment-date-failed`)
                .then((response) => {
                    this.loader = false;
                    this.buyerData = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        showDetails(buyer,month = null,type,full='no')
        {
            this.update_index  = null;
            this.close_index  = null;
            this.subject = type;
            this.buyerDetails =  full === 'no' ? buyer.months[month.month_year][`${this.subject}_list`] : Object.values(buyer.months).flatMap(item => item[`${this.subject}_list`]);
            this.detailsModal = true;
            this.excel = false;
        },
        ShowAllDetails(type)
        {
            this.update_index  = null;
            this.close_index  = null;
            this.subject = type;
            this.buyerDetails = Object.values(this.buyerData.buyers).flatMap(buyer => Object.values(buyer.months)).flatMap(item => item[`${this.subject}_list`]);
            this.detailsModal = true;
            this.excel = false;
        },
        async closeData(po,index)
        {
            if(confirm(`Are you sure to close this ${this.subject} ${this.subject === 'order' ? po.order_code : po.po_no}?`))
            {
                this.close_index = index;
                await axios.post(`/dashboard/order-po-closed`,{id:po.id,subject:this.subject})
                .then((response) => {
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status === 'success')
                    {
                        this.buyerDetails.splice(this.buyerDetails.findIndex(item => parseInt(item.id) === parseInt(po.id)),1);
                        this.fetchPOShipmentFailedData();
                    }
                    this.close_index  = null;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            }
        },
        async updateData(po,index)
        {
            if(confirm(`Are you sure to update this ${this.subject} ${this.subject === 'order' ? po.order_code : po.po_no}?`))
            {
                this.update_index = index;
                await axios.post(`/dashboard/order-po-date-update`,{id:po.id,date:po.ex_fty_dt,subject:this.subject})
                .then((response) => {
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status === 'success')
                    {
                        if (new Date(this.buyerData.to_date) < new Date(po.ex_fty_dt)) {
                            this.buyerDetails.splice(this.buyerDetails.findIndex(item => parseInt(item.id) === parseInt(po.id)),1);
                        }
                        this.fetchPOShipmentFailedData();
                    }
                    this.update_index  = null;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            }
        },
        resetAll(){
            this.search={
                b_name:'',
                stl_no:'',
                order_code:'',
                po_no:'',
                cnt_name:'',
                br_name:'',
                po_from_ex_fty:'',
                po_to_ex_fty:'',
            };
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        excelDownload() {
            this.excel = true;
            this.$nextTick(() => {
                const htmlContent = $("#printArea").html();
                const myBlob = new Blob([htmlContent], { type: 'application/vnd.ms-excel' });
                const url = window.URL.createObjectURL(myBlob);
                const a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = this.subject + "-shipment-date-failed-report.xls";
                a.click();
                setTimeout(() => {
                    window.URL.revokeObjectURL(url);
                    this.excel = false;
                }, 100);
            });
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
.sticky-head2{
    position: sticky;
    top: 27px;
    z-index: 999;
    background: white;
}
.sticky-head3{
    position: sticky;
    top: 65px;
    z-index: 999;
    background: white;
}
.summary-table th,
.summary-table td{font-size:11px !important;}
.cursor-pointer{cursor: pointer;font-weight: 500;}
.table-success, .table-success > th, .table-success > td {
    background-color: #c7eed8 !important;
}
</style>
