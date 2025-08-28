<template>
    <div class="row">
        <div class="col-sm-12 store-issue-list">
            <div class="card card-info mb-2">
                <div class="card-header py-2">
                    <h4 class="card-title mb-0 font-weight-bold">
                        <i class="fa fa-list"></i> Sample Courier Docuemnt - Payment Collection
                    </h4>
                </div>
            </div>
            <div class="card card-info">
                <div class="card-body p-3">
                    <div class="form-group row mb-0">
                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="filter.shipper_id" multiple :options="iData.units" label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id" :id="'unit_id'" placeholder="Unit"></v-select>
                                <label :for="'unit_id'">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="filter.receiver_id" multiple :options="iData.buyers" label="b_shortname" :reduce="buyer=>buyer.b_id" :id="'buyer_id'" placeholder="Buyer"></v-select>
                                <label :for="'buyer_id'">Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="filter.courier_id" multiple :options="iData.couriers" label="courier_code" :reduce="courier=>courier.id" :id="'courier_id'" placeholder="Courier"></v-select>
                                <label :for="'courier_id'">Courier</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <input v-model="filter.way_bill_number" class="form-control" :id="'way_bill_number'" placeholder="Way Bill Number">
                                <label>Way Bill Number</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <input v-model="filter.invoice_number" class="form-control" :id="'invoice_number'" placeholder="Invoice Number">
                                <label>Invoice Number</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <span class="zindex99 bg-white">Courier Date Filter</span>
                                <div class="input-group w-100">
                                    <div class="input-group-prepend w-45">
                                        <input type="date" v-model="filter.courier_date_from" class="form-control ">
                                    </div>
                                    <div class="input-group-append w-10 d-block text-center">
                                        <div class="input-group-text d-block">To</div>
                                    </div>
                                    <div class="input-group-append w-45">
                                        <input type="date" v-model="filter.courier_date_to" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <span class="zindex99 bg-white">Payment Submission Date Filter</span>
                                <div class="input-group w-100">
                                    <div class="input-group-prepend w-45">
                                        <input type="date" v-model="filter.invoice_date_from" class="form-control ">
                                    </div>
                                    <div class="input-group-append w-10 d-block text-center">
                                        <div class="input-group-text d-block">To</div>
                                    </div>
                                    <div class="input-group-append w-45">
                                        <input type="date" v-model="filter.invoice_date_to" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <span class="zindex99 bg-white">Payment Value Date Filter</span>
                                <div class="input-group w-100">
                                    <div class="input-group-prepend w-45">
                                        <input type="date" v-model="filter.payment_date_from" class="form-control ">
                                    </div>
                                    <div class="input-group-append w-10 d-block text-center">
                                        <div class="input-group-text d-block">To</div>
                                    </div>
                                    <div class="input-group-append w-45">
                                        <input type="date" v-model="filter.payment_date_to" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0">
                            <button @click="getDataList()" class="btn btn-sm btn-primary">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-12">                        
                            <div v-if="masterDataLoader" class="modal-content-loader">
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
                            <div v-else class='table-responsive'>
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th class="py-1">Sl</th>
                                            <th class="py-1">Shipper</th>
                                            <th class="py-1">Buyer</th>
                                            <th class="py-1">Destination</th>
                                            <th class="py-1">Order Code</th>
                                            <th class="py-1">Way Bill No</th>
                                            <th class="py-1">Invoice</th>
                                            <th class="py-1">Invoice Date</th>
                                            <th class="py-1">Courier</th>
                                            <th class="py-1">Courier Date</th>
                                            <th class="py-1">Payment Submission Date</th>
                                            <th class="py-1">Payment Value Status</th>
                                            <th class="py-1">Payment Value Date</th>
                                            <th class="py-1">Created by</th>
                                            <th class="py-1">Input Date</th>
                                            <th class="py-1">#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in rspData" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ dt.shipper }}</td>
                                            <td>{{ dt.buyer }}</td>
                                            <td class="text-center">{{ dt.destination }}</td>
                                            <td class="text-center">{{ dt.order_details }}</td>
                                            <td class="text-center">
                                                <a class="text-primary" @click="getInfo('way_bill_number', dt.way_bill_number)">
                                                    {{ dt.way_bill_number }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a class="text-primary" @click="getInfo('invoice_number', dt.invoice_number)">
                                                    {{ dt.invoice_number }}
                                                </a>
                                            </td>
                                            <td class="text-center">{{ dt.invoice_date }}</td>
                                            <td class="text-center">{{ dt.courier }}</td>
                                            <td class="text-center">{{ dt.courier_date }}</td>
                                            <td class="text-center">{{ dt.bill_submission_date }}</td>
                                            <td class="text-center">
                                                <label v-if="parseInt(dt.payment_receive_sts) === 1">
                                                    <i class="fa fa-check text-success fa-2x"></i>
                                                </label>
                                                <label v-else><i class="fa fa-times-circle text-danger fa-2x"></i></label>
                                            </td>
                                            <td class="text-center">{{ dt.payment_receive_date ?? "" }}</td>
                                            <td class="text-center">
                                                {{ dt.invoice_created_by ? dt.invoice_created_by : "" }}
                                            </td>
                                            <td class="text-center">{{ dt.created_at }}</td>
                                            <td class="text-center">
                                                <button class="btn btn-xs btn-primary" @click="editModalInfo(dt)">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="modal fade show" id="supplier-aging-report-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="modalShow" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel">
                            <i class="fa fa-book"></i> Details
                        </h4>
                        <button type="button" @click="modalShow = false" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="modalLoader" class="modal-content-loader">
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
                        <template v-if="parseFloat(modalData.length) > 0">
                            <h4 class="mb-3">
                                <i class="fa fa-info-circle"></i> Master Info
                                <a @click="downloadExcel(modalInfo?.id)" class="btn btn-sm btn-primary float-right">
                                    <i class="fa fa-download"></i>
                                </a>
                            </h4>
                            <table class="table table-bordered">
                                <tr>
                                    <th class="bg-aliceblue py-1">Disposal Code</th>
                                    <td class="py-1">{{ modalInfo?.code }}</td>
                                    <th class="bg-aliceblue py-1">Unit</th>
                                    <td class="py-1">{{ modalInfo?.unit }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-aliceblue py-1">Qty</th>
                                    <td class="py-1">{{ modalInfo?.total_qty }}</td>
                                    <th class="bg-aliceblue py-1">Stage</th>
                                    <td class="py-1">
                                        <label v-if="parseInt(modalInfo?.stage) === 1">Inventory</label>
                                        <label v-if="parseInt(modalInfo?.stage) === 2">Stock</label>
                                        <label v-if="parseInt(modalInfo?.stage) === 3">Leftover</label>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-aliceblue py-1">Created by</th>
                                    <td class="py-1">{{ modalInfo?.user }}</td>
                                    <th class="bg-aliceblue py-1">Created at</th>
                                    <td class="py-1">{{ modalInfo?.created_at }}</td>
                                </tr>
                            </table>
                            <h4><i class="fa fa-eye"></i> Details</h4>
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th class="py-1">Sl</th>
                                        <th class="py-1">Buyer</th>
                                        <th class="py-1">Style</th>
                                        <th class="py-1">Season</th>
                                        <th class="py-1">Order Code</th>
                                        <th class="py-1">Item Name</th>
                                        <th class="py-1">Type</th>                                        
                                        <th class="py-1">Color</th>
                                        <th class="py-1">Article</th>
                                        <th class="py-1">Order Qty</th>
                                        <th class="py-1">Qty</th>
                                        <th class="py-1">UoM</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, i) in modalData" :key="i">
                                        <td>{{ i+1 }}</td>
                                        <td>{{ dt.buyer }}</td>
                                        <td>{{ dt.style }}</td>
                                        <td>{{ dt.season }}</td>
                                        <td class="text-center">{{ dt.order_code }}</td>
                                        <td>{{ dt.item_name }}</td>
                                        <td class="text-center">{{ dt.type == 1 ? 'Fabric' : 'Accessories' }}</td>
                                        <td>{{ dt.color }}</td>
                                        <td>{{ dt.article }}</td>
                                        <td class="text-center">{{ dt.order_qty }}</td>
                                        <td class="text-center">
                                            <a class="text-primary" @click="showRollInfo(dt.roll_data)">{{ dt.qty }}</a>
                                        </td>
                                        <td class="text-center">{{ dt.uom }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </template>
                    </div>
                </div>
            </div>
        </div> -->

        <div class="modal fade show" id="rollModalToggle" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="editModalShow" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel">
                            <i class="fa fa-book"></i> Bill Submission
                        </h4>
                        <button type="button" @click="editModalShow = false" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="rollModalLoader" class="modal-content-loader">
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
                        <template v-else>
                            <div class="row">
                                <div class="col-lg-12 pb-1">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <input type="date" v-model="fields.bill_submission_date" class="form-control" placeholder="Payment Submission Date">
                                        <label>Payment Submission Date</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 pb-1">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <input type="date" v-model="fields.payment_receive_date" class="form-control" placeholder="Payment Value Date">
                                        <label>Payment Value Date</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 pb-1">
                                    <label>
                                        <input type="checkbox" v-model="fields.is_rejected"> Reject
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 pb-1">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <textarea v-model="fields.payment_reject_reason" class="form-control" placeholder="Remarks"></textarea>
                                        <label>Remarks</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <button class="btn btn-sm btn-primary" :disabled="submitDisabled" @click="save">
                                        <i class="fa fa-spin fa-spinner" v-if="submitLoader"></i>
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "SampleCourierDocumentPaymentCollection",
    components: {},
    props: ["attributes"],
    data() {
        return {
            submitLoader: false,
            submitDisabled: false,
            masterDataLoader: false,
            modalLoader: false,
            rollModalLoader: false,
            modalShow: false,
            editModalShow: false,
            iData: [],
            dataUrl: "/commercial/export/sample-courier/payment-collection-data",
            rspData: [],
            modalData: [],
            modalInfo: {},
            rollData: [],
            filter: {
                'shipper_id': [],
                'receiver_id': [],
                'courier_company_id': '',
                'way_bill_number': '',
                'invoice_number': ''
            },
            fields: {
                id: '',
                bill_submission_date: '',
                payment_receive_date: '',
                is_rejected: '',
                payment_reject_reason: ''
            },
            meta: {},
            links: {},
            request: {
                per_page: 50,
            },
        };
    },
    created() {
        this.getDataList();
        this.iData = this.attributes;
    },
    computed: { },
    methods: {
        getDataList(url = null){
            this.rspData = [];
            this.meta = {};
            this.links = {};
            this.masterDataLoader = true;
            axios.get(url ?? this.dataUrl, { params: Object.assign(this.request, this.filter) })
            .then((rsp) => {                
                this.rspData = rsp.data.data;
                console.log(this.rspData);
                this.masterDataLoader = false;
                this.meta = rsp.data.meta;
                this.links = rsp.data.links;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        editModalInfo(inf){
            this.editModalShow = true;
            this.fields = {
                id: inf.id,
                bill_submission_date: inf.bill_submission_date,
                payment_receive_date: inf.payment_receive_date,
                is_rejected: inf.is_rejected,
                payment_reject_reason: inf.payment_reject_reason
            }
        },
        save(){
            this.submitLoader = this.submitDisabled = true;
            axios.post('/commercial/export/sample-courier/payment-collection', this.fields)
            .then((rsp) => {
                console.log(rsp);
                this.getDataList();
                this.editModalShow = false;
                this.submitLoader = this.submitDisabled = false;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        getInfo(type, data){
            this.modalLoader = this.modalShow = true;
            this.modalData = [];
            this.modalInfo = {};
            axios.get('/commercial/export/sample-courier/payment-collection-data/get-info', {
                params: {
                    type: type,
                    data: data
                }
            })
            .then((rsp) => {
                console.log(rsp);
                this.modalData = rsp.data;
                this.modalLoader = false;
                this.modalInfo = data;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        downloadExcel(val){
            window.location = '/store_inventory/issue-disposal-details/'+val+'?type=excel';
            console.log(val);
        }
    }
};
</script>
<style>
.bg-aliceblue{
    background: aliceblue;
}
.zindex99{
    z-index: 99 !important;
}
.w-45{
    width: 45%;
}
.w-10{
    width: 10%;
}
.form-control{
    border-radius: 0.25rem !important;
}
</style>