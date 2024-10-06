<template>
    <div class="container-fluid px-0">
        <div class="panel panel-info">
            <div class="panel-head">
                <div class="form-group d-flex p-2 mb-0">
                    <div class="form-check" v-for="(unit,i) in attributes.units" :key="i">
                        <input class="form-check-input" type="radio" name="exampleRadios" :id="`unit_${i}`" v-model="fields.unit_id" :value="i" checked>
                        <label class="form-check-label mr-3" :for="`unit_${i}`"><b>{{ unit }}</b></label>
                    </div>
                </div>
            </div>
            <div class="panel-body px-0 pt-0">
                <div class="d-flex flex-wrap justify-content-start">
                    <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
                        <div class="card-header bg-primary">
                            <div class="row">
                                <div class="col-md-6 py-2">
                                    <h5 class="m-0 font-weight-bold text-white">Store Fabric Summary</h5>
                                </div>
                                <div class="col-md-6 py-2">
                                    <input type="month" class="form-control bg-white float-right" style="width: 150px;height: 25px;" id="cut_start_month" @change="storeSummaryData" v-model="fields.summary_month">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm" style="width: 100%;">
                                <tbody>
                                    <template v-if="storeSummaryLoader">
                                        <tr><td colspan="3" class="text-center text-primary"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="text-center">
                                            <td  style="cursor: pointer;" @click="detailsModalData('store_summary_details','receive_data')"><b class="text-success"><i class="fa fa-cubes fa-2x" aria-hidden="true"></i> {{ summary_data.total_receive_qty }}</b></td>
                                            <td  style="cursor: pointer;" @click="detailsModalData('store_summary_details','issue_data')"><b style="color: #ce8603;"><i class="fa fa-file-text-o fa-2x" aria-hidden="true"></i> {{ summary_data.total_issue_qty }}</b></td>

                                            <td  style="cursor: pointer;" @click="detailsModalData('store_summary_details','return_data')"><b class="text-primary"><i class="fa fa-retweet fa-2x" aria-hidden="true"></i> {{ summary_data.total_return_qty }}</b></td>
                                        </tr>
                                        <tr class="text-center">
                                            <td><b class="text-success">Total Receive (Yds)</b></td>
                                            <td><b style="color: #ce8603;">Total Issue (Yds)</b></td>

                                            <td><b class="text-primary">Total Return (Yds)</b></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
                        <div class="card-header bg-primary">
                            <div class="row">
                                <div class="col-md-6 py-2">
                                    <h5 class="m-0 font-weight-bold text-white">No Of Cutting Start</h5>
                                </div>
                                <div class="col-md-6 py-2">
                                    <input type="month" class="form-control bg-white float-right" style="width: 150px;height: 25px;" id="cut_start_month" @change="cutStartData()" v-model="fields.cut_start_month">
                                </div>
                            </div>

                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-sm" style="width: 100%;">
                                <thead>
                                    <tr class="text-center">
                                        <th>Order</th>
                                        <th>Qty</th>
                                        <th>Fabric Required (Yds)</th>
                                        <th>Fabric Requisition (Yds)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="cutStartLoader">
                                        <tr><td colspan="4" class="text-center text-primary"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="text-center"  @click="detailsModalData('cut_start_details')" style="cursor: pointer;">
                                            <td>{{ cut_start_data.total_order }}</td>
                                            <td>{{ cut_start_data.total_order_qty }}</td>
                                            <td>{{ cut_start_data.total_required_qty }}</td>
                                            <td>{{ cut_start_data.total_issue_qty }}</td>
                                        </tr>
                                    </template>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card border flex-grow-1 m-2" style="min-width: 300px;">

                        <div class="card-header bg-primary"><div class="row">
                                <div class="col-md-6 py-2">
                                    <h5 class="m-0 font-weight-bold text-white">No Of Cutting Complete</h5>
                                </div>
                                <div class="col-md-6 py-2">
                                    <input type="month" class="form-control bg-white float-right" style="width: 150px;height: 25px;" id="cut_start_month" @change="cutCompleteData()" v-model="fields.cut_complete_month">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-sm" style="width: 100%;">
                                <thead>
                                    <tr class="text-center">
                                        <th>Order</th>
                                        <th>Qty</th>
                                        <th>Fabric Used (Yds)</th>
                                        <th>Fabric Short (Yds)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="cutCompleteLoader">
                                        <tr><td colspan="4" class="text-center text-primary"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="text-center"  @click="detailsModalData('cut_complete_details')" style="cursor: pointer;">
                                            <td>{{ cut_complete_data.total_order }}</td>
                                            <td>{{ cut_complete_data.total_order_qty }}</td>
                                            <td>{{ cut_complete_data.total_used_qty }}</td>
                                            <td>{{ cut_complete_data.total_short_qty }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Start:: Details Modal-->
        <div v-if="detailsModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 d-flex py-0">
                            <a class="view prev_btn-job" @click="detailsModal = false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{modal_title.replace(/_/g, ' ')}}</h5>

                        </div>
                        <div class="col-md-6 text-right py-0">
                            <button type="button" class="btn btn-sm btn-success hidden-print pull-right"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Excel"
                                data-original-title="Excel Download">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body p-3" id="report-section-fixed">
                        <template v-if="modal_title === 'store_summary_details'">
                            <table class="table table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100" border="1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-primary text-white sticky-head">SL</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Unit</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Buyer</th>
                                        <th class="text-center bg-primary text-white  sticky-head" v-if="type === 'receive_data'">Consignment/PI</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Style</th>
                                        <th class="text-center bg-primary text-white  sticky-head" v-if="type !== 'receive_data'">Order</th>
                                        <th class="text-center bg-primary text-white  sticky-head" v-if="type !== 'receive_data'">Order Qty</th>
                                        <th class="text-center bg-primary text-white  sticky-head" v-if="type !== 'receive_data'">Delivery Date</th>
                                        <th class="text-center bg-primary text-white  sticky-head" v-if="type !== 'receive_data'">Color</th>
                                        <th class="text-center bg-primary text-white  sticky-head" v-if="type === 'issue_data'">Consumption</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Qty (Yds)</th>
                                        <th class="text-center bg-primary text-white  sticky-head" style="white-space: nowrap;" v-if="type === 'issue_data'">Issue Date</th>
                                        <th class="text-center bg-primary text-white  sticky-head" style="white-space: nowrap;" v-else-if="type === 'receive_data'">Receive Date</th>
                                        <th class="text-center bg-primary text-white  sticky-head" style="white-space: nowrap;" v-else-if="type === 'return_data'">Return Date</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr class="sticky-header2 bg-white">
                                        <td :colspan="type === 'receive_data' ? 5 : (type === 'issue_data' ? 9 : 8)" class="text-right"><b>Total:</b></td>
                                        <td class="text-center"><b>{{ detailsData.reduce((total,{qty}) => parseInt(total) + parseInt(qty||0),0) }}</b></td>
                                        <td></td>
                                    </tr>
                                    <tr v-for="(item, i) in detailsData" :key="i">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td class="text-center">{{ attributes.units[item.unit_id] }}</td>
                                        <td class="text-center" style="white-space: nowrap;">{{ attributes.buyers[item.b_id] }}</td>
                                        <td class="text-center" v-if="type === 'receive_data'" v-html="addNewLine(item.reference_no)"></td>
                                        <td class="text-center" style="text-wrap: balance;">{{ item.stl_no || '-' }}</td>
                                        <td class="text-center" v-if="type !== 'receive_data'">{{ item.order_code || '-'   }}</td>
                                        <td class="text-center" v-if="type !== 'receive_data'">{{ item.order_qty || '-'   }}</td>
                                        <td class="text-center" style="white-space: nowrap;" v-if="type !== 'receive_data'">{{ item.order_delivery_date || '-'   }}</td>
                                        <td class="text-center" style="white-space: nowrap;" v-if="type !== 'receive_data'">{{ item.clr_name || '-' }}</td>
                                        <td class="text-center" v-if="type === 'issue_data'">{{ item.approved_consumption }}</td>
                                        <td class="text-center">{{ item.qty }}</td>
                                        <td class="text-center" style="white-space: nowrap;">{{ item.date }}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </template>
                        <template v-else-if="modal_title === 'cut_start_details'">
                            <table class="table table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100" border="1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-primary text-white sticky-head">SL</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Unit</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Buyer</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Style</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Order</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Order Qty</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Delivery Date</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Color</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Color Qty</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Bulk Cons.</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Required Qty (Yds)</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Issue Cons.</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Req. Qty (Yds)</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Issue Qty (Yds)</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Requisition Date</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr class="sticky-header2 bg-white">
                                        <td colspan="8" class="text-right"><b>Total:</b></td>
                                        <td class="text-center"><b>{{ detailsData.total_order_qty }}</b></td>
                                        <td></td>
                                        <td class="text-center"><b>{{ detailsData.total_required_qty }}</b></td>
                                        <td></td>
                                        <td class="text-center"><b>{{ detailsData.total_requisition_qty }}</b></td>
                                        <td class="text-center"><b>{{ detailsData.total_issue_qty }}</b></td>
                                        <td></td>
                                    </tr>
                                    <tr v-for="(item, i) in detailsData.requisition_data" :key="i">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td class="text-center">{{ attributes.units[item.unit_id] }}</td>
                                        <td class="text-center">{{ attributes.buyers[item.b_id] }}</td>
                                        <td class="text-center">{{ item.stl_no || '-' }}</td>
                                        <td class="text-center">{{ item.order_code || '-'   }}</td>
                                        <td class="text-center">{{ item.order_qty || '-'   }}</td>
                                        <td class="text-center">{{ item.order_delivery_date || '-'   }}</td>
                                        <td class="text-center">{{ item.clr_name || '-' }}</td>
                                        <td class="text-center">{{ item.clr_qty }}</td>
                                        <td class="text-center">{{ item.bulk_consumption }}</td>
                                        <td class="text-center">{{ item.required_qty }}</td>
                                        <td class="text-center">{{ item.req_consumption }}</td>
                                        <td class="text-center">{{ item.qty }}</td>
                                        <td class="text-center">{{ item.issue_qty }}</td>
                                        <td class="text-center">{{ item.date }}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </template>
                        <template v-else-if="modal_title === 'cut_complete_details'">
                            <table class="table table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100" border="1">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-primary text-white sticky-head">SL</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Unit</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Buyer</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Style</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Order</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Order Qty</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Delivery Date</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Color</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Color Qty</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Issue Cons.</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Issue Qty (Yds)</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Ach. Cons.</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Used Qty (Yds)</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Short Qty (Yds)</th>
                                        <th class="text-center bg-primary text-white  sticky-head">Complete Date</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr class="sticky-header2 bg-white">
                                        <td colspan="8" class="text-right"><b>Total:</b></td>
                                        <td class="text-center"><b>{{ detailsData.total_order_qty }}</b></td>
                                        <td></td>
                                        <td class="text-center"><b>{{ detailsData.total_issue_qty }}</b></td>
                                        <td></td>
                                        <td class="text-center"><b>{{ detailsData.total_used_qty }}</b></td>
                                        <td class="text-center"><b>{{ detailsData.total_short_qty }}</b></td>
                                        <td></td>
                                    </tr>
                                    <tr v-for="(item, i) in detailsData.cut_complete" :key="i">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td class="text-center">{{ attributes.units[item.unit_id] }}</td>
                                        <td class="text-center">{{ attributes.buyers[item.b_id] }}</td>
                                        <td class="text-center">{{ item.stl_no || '-' }}</td>
                                        <td class="text-center">{{ item.order_code || '-'   }}</td>
                                        <td class="text-center">{{ item.order_qty || '-'   }}</td>
                                        <td class="text-center">{{ item.order_delivery_date || '-'   }}</td>
                                        <td class="text-center">{{ item.clr_name || '-' }}</td>
                                        <td class="text-center">{{ item.clr_qty }}</td>
                                        <td class="text-center">{{ item.consumption }}</td>
                                        <td class="text-center">{{ item.issue_qty }}</td>
                                        <td class="text-center">{{ item.achieve_consumption }}</td>
                                        <td class="text-center">{{ item.fabric_req_qty }}</td>
                                        <td class="text-center" :class="parseInt(item.short_qty) > 0 ? 'text-success' : 'text-danger'">{{ item.short_qty }}</td>
                                        <td class="text-center">{{ item.complete_date }}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </template>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm text-white mr-2"
                            @click="showEmpModal = false"><i class="las la-times"></i> Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End:: Details Modal-->

    </div>
</template>

<script>
export default {
    name:"FabricDashboard",
    data() {
        return {
            fields:{
                unit_id:null,
                summary_month:null,
                cut_start_month:null,
                cut_complete_month:null,
            },
            summary_data:[],
            cut_start_data:[],
            cut_complete_data:[],
            storeSummaryLoader:false,
            cutStartLoader:false,
            cutCompleteLoader:false,
            detailsModal:false,
            detailsData:[],
            modal_title:'',
            type:'',
        }
    },
    props:['attributes'],
    created(){
        this.fields.unit_id = this.attributes.default_unit;
        this.fields.summary_month = this.attributes.current_month;
        this.fields.cut_start_month = this.attributes.current_month;
        this.fields.cut_complete_month = this.attributes.current_month;

    },
    mounted() {
        this.storeSummaryData();
        this.cutStartData();
        this.cutCompleteData();
    },
    watch:{
        "fields.unit_id":function(){
            this.storeSummaryData();
            this.cutStartData();
            this.cutCompleteData();
        }
    },
    methods:{
        storeSummaryData()
        {
            if(this.fields.summary_month)
            {
                this.storeSummaryLoader = true;
                axios.get('/fabric-usage-dashboard-data', {
                    params: {
                        unit_id: this.fields.unit_id,
                        summary_month: this.fields.summary_month,
                        type: 'store_summary'
                    }
                })
                .then(response => {
                    this.storeSummaryLoader = false;
                    this.summary_data = response.data;
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        cutStartData()
        {
            if(this.fields.cut_start_month)
            {
                this.cutStartLoader = true;
                axios.get('/fabric-usage-dashboard-data', {
                    params: {
                        unit_id: this.fields.unit_id,
                        cut_start_month: this.fields.cut_start_month,
                        type: 'cut_start'
                    }
                })
                .then(response => {
                    this.cutStartLoader = false;
                    this.cut_start_data = response.data;
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        cutCompleteData()
        {
            if(this.fields.cut_complete_month)
            {
                this.cutCompleteLoader = true;
                axios.get('/fabric-usage-dashboard-data', {
                    params: {
                        unit_id: this.fields.unit_id,
                        cut_complete_month: this.fields.cut_complete_month,
                        type: 'cut_complete'
                    }
                })
                .then(response => {
                    this.cutCompleteLoader = false;
                    this.cut_complete_data = response.data;
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        detailsModalData(title,type=null)
        {
            this.modal_title = title;
            this.type = type;
            if(title === 'store_summary_details')
            {
                this.detailsData = this.summary_data[type];
            }else if(title === 'cut_start_details')
            {
                this.detailsData = this.cut_start_data;
            }else if(title === 'cut_complete_details')
            {
                this.detailsData = this.cut_complete_data;
            }
            this.detailsModal = true;
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.modal_title+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        addNewLine(invoices)
        {
            // Split the invoices string by ', '
            let parts = invoices.split(', ');

            // Define the threshold for new line insertion
            // let threshold = containsMBLorHBL ? 2 : 3;
            let threshold = 2;

            // Join the parts array, adding a newline after every threshold element
            let result = parts.reduce((acc, cur, index) => {
            // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ', ';
            }

            return acc;
            }, '');

            return result;
        }
    },
}
</script>

<style scoped>

</style>
