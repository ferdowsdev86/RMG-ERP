<template>
    <div>
        <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
            <div class="card-header bg-primary">
                <h5 class="font-weight-bold text-white">PO Shipment Date Failed (Last 6 Month)</h5>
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
                                <th class="text-center">Total PO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="buyerData.length > 0">
                                <tr v-for="(buyer,i) in buyerData" :key="i">
                                    <td class="text-center">{{ buyer.b_name }}</td>
                                    <td class="text-center text-primary" style="cursor: pointer;" @click="showDetails(buyer,1)">{{ buyer.po_list.length }}</td>
                                </tr>
                                <tr>
                                    <td class="text-center font-weight-bold">Total</td>
                                    <td class="text-center text-primary font-weight-bold" style="cursor: pointer;" @click="showDetails(buyerData,2)">{{ buyerData.reduce((total,b) => parseInt(total)+parseInt(b.po_list.length),0) }}</td>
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
                                <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">PO List</h5>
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
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="search.po_no" class="form-control">
                                        <label>PO No.</label>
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
                                        <input type="text" v-model="search.clr_name" class="form-control">
                                        <label>Color</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.po_from_ex_fty" class="form-control mr-3">
                                        <label>From Ex-Fty Date</label>
                                    </div>
                                </div>
                                <div class="col pb-2">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" v-model="search.po_to_ex_fty" class="form-control">
                                        <label>To Ex-Fty Date</label>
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
                                                <th class="text-center font-weight-bold">PO NO.</th>
                                                <th class="text-center font-weight-bold">Country</th>
                                                <th class="text-center font-weight-bold">Color</th>
                                                <th class="text-center font-weight-bold">PO Ex-Fty</th>
                                                <th class="text-center font-weight-bold">PO Qty</th>
                                                <th class="text-center font-weight-bold">Price ($)</th>
                                                <th class="text-center font-weight-bold">Value ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr class="sticky-head2">
                                                <td colspan="9" class="text-right"><b>Total</b></td>
                                                <td class="text-center"><b>{{ totalQty }}</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ totalValue }}</b></td>
                                            </tr>
                                            <template v-if="poList.length > 0">
                                                <tr v-for="(po,i) in poList" :key="i">
                                                    <td class="text-center">{{i+1}}</td>
                                                    <td class="text-center">{{po.b_name}}</td>
                                                    <td class="text-center">{{po.br_name}}</td>
                                                    <td class="text-center">{{po.stl_no}}</td>
                                                    <td class="text-center">{{po.order_code}}</td>
                                                    <td class="text-center">{{po.po_no}}</td>
                                                    <td class="text-center">{{po.cnt_name}}</td>
                                                    <td class="text-center">{{po.clr_name}}</td>
                                                    <td class="text-center">{{po.po_ex_fty}}</td>
                                                    <td class="text-center">{{po.po_qty}}</td>
                                                    <td class="text-right">{{po.selling_fob}}</td>
                                                    <td class="text-right">{{po.value}}</td>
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
            buyerData:[],
            buyerDetails:[],
            detailsModal:false,
            loader:false,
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
            }
        }
    },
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
                        (!this.search.po_from_ex_fty || new Date(po.po_ex_fty) >= new Date(this.search.po_from_ex_fty)) &&
                        (!this.search.po_to_ex_fty || new Date(po.po_ex_fty) <= new Date(this.search.po_to_ex_fty))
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
            return this.poList.length > 0 ? this.numberFormat(this.poList.reduce((total,{po_qty}) => parseInt(total) + parseInt(po_qty||0),0)) : 0;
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
        showDetails(b_data,type)
        {
            if(type === 1)
            {
                this.buyerDetails = b_data.po_list;
            }else{
                this.buyerDetails = b_data.flatMap(item => item.po_list);
            }
            this.detailsModal = true;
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
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "po-shipment-date-failed-report.xls";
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
</style>
