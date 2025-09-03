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
                                            <!-- <th class="py-1">Order Code</th> -->
                                            <th class="py-1">Way Bill No</th>
                                            <th class="py-1">Invoice</th>
                                            <!-- <th class="py-1">Invoice Date</th> -->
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
                                            <!-- <td class="text-center">{{ dt.order_details }}</td> -->
                                            <td class="text-center">
                                                <a class="text-primary" @click="getInfo('way_bill_number', dt.id, dt.carts_id, dt.invoice_no_carts)">
                                                    {{ dt.way_bill_number }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a class="text-primary" @click="getInfo('invoice_number', dt.id, dt.carts_id, dt.invoice_no_carts)">
                                                    {{ dt.invoice_no_carts ? dt.invoice_no_carts : dt.invoice_number }}
                                                </a>
                                            </td>
                                            <!-- <td class="text-center">{{ dt.invoice_date }}</td> -->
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

        <div class="modal fade show" id="supplier-aging-report-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="modalShow" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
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
                        <template v-else>
                            <div class="form-group row mb-0">
                                <div class="col-lg-12 py-0"><h3 class="text-center font-weight-bold">Invoice</h3></div>
                            </div>
                            <div class="form-group row my-0">
                                <div class="col-lg-12 pb-0">
                                    <table class="table table-bordered mb-0">
                                        <tr>
                                            <td colspan="2"><strong>Shipper/Exporter</strong><pre class="mb-0">{{ modalInfo.shipper.hr_unit_name }}</pre><pre class="mb-0">{{ modalInfo.shipper.hr_unit_address }}</pre></td>
                                            <td><strong>Invoice Number#</strong> {{ modalInfo.invoice_number }}</td>
                                            <td><strong>Date</strong>: {{ modalInfo.courier_date }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><strong>For Account & Risk of : (Consignee)</strong><pre class="mb-0">{{ modalInfo.consignee_address }}</pre></td>
                                            <td colspan="2"><strong>{{ modalInfo.courier.short_name }} AWB</strong>: {{ modalInfo.way_bill_number }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><strong>Notify Parties</strong><pre class="mb-0">{{ modalInfo.notify_parties }}</pre></td>
                                            <td colspan="2"><strong>Remarks</strong><br>{{ modalInfo.remarks }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Port of Loading</strong><br>{{ modalInfo.port_of_loading }}</td>
                                            <td><strong>Final Destination</strong><br>{{ modalInfo.destination.cnt_name }}</td>
                                            <td colspan="2"><strong>Sample Are Sending on FOB Basis Through {{ modalInfo.receiver.b_name }} {{ modalInfo.courier.short_name }} Account</strong>: {{ modalInfo.fob_basis_sending_account }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4"><strong>Carrier</strong>: {{ modalInfo.ship_mode }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="form-group row my-0">
                                <div class="col-lg-12 py-0">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr class='text-center'>
                                                <th class='py-1' width='150'>Marks & Number</th>
                                                <th class='py-1' colspan='6'>Description of Goods</th>
                                                <th class='py-1' width='100' rowspan='3'>Qty</th>
                                                <th class='py-1' width='100' rowspan='3'>CIF Unit Price</th>
                                                <th class='py-1' width='100' rowspan='3'>Amount</th>
                                            </tr>
                                            <tr class='text-center'>
                                                <th class='py-1 text-center' width='150' :rowspan='rowspan'>
                                                    {{ modalInfo.receiver?.b_name }}
                                                </th>
                                                <th class='py-1' colspan='6'>Matilated Sample</th>
                                            </tr>
                                            <tr class='text-center bg-aliceblue'>
                                                <th class='py-1' width='150'>PO No</th>
                                                <th class='py-1' width='150'>PC#</th>
                                                <th class='py-1' width='150'>Color</th>
                                                <th class='py-1' width='150'>Art</th>
                                                <th class='py-1' width='150'>Fiber Content</th>
                                                <th class='py-1' width='150'>Mill</th>
                                            </tr>
                                            <template v-if="parseFloat(modalInfo.mr_prc_orders.length) > 0">
                                                <tr v-for="(dt, i) in modalInfo.mr_prc_orders" :key="i">
                                                    <td class="text-center">{{ dt.po_no }}</td>
                                                    <td class="text-center">
                                                        {{ modalInfo.receiver_id == 68 ? dt.po_color.clr_name : '' }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ modalInfo.receiver_id == 68 ? dt.po_color.clr_addt_name : dt.po_color.clr_name }}
                                                    </td>
                                                    <td class="text-center"></td>
                                                    <td class="text-center"></td>
                                                    <td class="text-center"></td>
                                                    <td class="text-center">{{ dt.po_qty }}</td>
                                                    <td class="text-right">{{ dt.selling_fob }}</td>
                                                    <td class="text-right">{{ parseFloat(dt.po_qty * dt.selling_fob).toFixed(2) }}</td>
                                                </tr>    
                                            </template>
                                            <tr>
                                                <td class="fs-8" colspan="6">
                                                    <div>GRS Weight: {{ modalInfo.gross_weight }} KG</div>
                                                    <div>NET Weight: {{ modalInfo.net_weight }} KG</div>
                                                    <div>Total Carton: {{ modalInfo.total_carton }}</div>
                                                    <div class="mt-3"><br>Manufacturer Name & Address<hr class="w-75 mt-0 mb-1 ml-0"></div>
                                                    <div>
                                                        {{ modalInfo.shipper.hr_unit_name }}
                                                        <pre> {{ modalInfo.shipper.hr_unit_address }}</pre>
                                                    </div>
                                                </td>
                                                <td class="text-center"></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-right font-weight-bold" colspan="6">Total</td>
                                                <td class="text-center font-weight-bold">{{ total_qty }}</td>
                                                <td class="text-right font-weight-bold"></td>
                                                <td class="text-right font-weight-bold">{{ total_price.toFixed(2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="form-group row my-0">
                                <div class="col-lg-12 py-0">In Words: {{ numberToWords(parseInt(total_price)) }}</div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
<script>
import axios from 'axios';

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
            rowspan: 0,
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
    computed: {
        total_qty() {
            return this.modalInfo.mr_prc_orders.reduce((sum, item) => sum + Number(item.po_qty || 0), 0);
        },
        total_price() {
            return this.modalInfo.mr_prc_orders.reduce((sum, item) => sum + Number(item.po_qty * item.selling_fob || 0), 0);
        }
    },
    methods: {
        getInfo(type, id, carts_id, carts_inv_no = null){
            this.modalLoader = this.modalShow = true;
            this.modalData = [];
            this.modalInfo = {};
            let urlInfo = type == 'way_bill_number' ? '' : (type == 'invoice_number' ? (carts_id ? '?carts_id='+carts_id : '') : '');
            axios.get('/merch/courier-document-view/'+id+urlInfo)
            // axios.get('/commercial/export/sample-courier/payment-collection-data/get-info', {
            //     params: {
            //         type: type,
            //         data: data
            //     }
            // })
            .then((rsp) => {
                console.log(rsp);
                // this.modalData = rsp.data;
                // this.modalLoader = false;
                this.modalInfo = rsp.data;
                console.log(this.modalInfo);
                let order_details = JSON.parse(this.modalInfo.order_json_data);
                if(order_details.length > 0){
                    this.rowspan = order_details.length + 4;
                } else if(rsp.mr_prc_orders.length > 0){
                    this.rowspan = this.modalInfo.mr_prc_orders.length + 4;
                }
                this.modalLoader = false;
                this.modalInfo.invoice_number = carts_inv_no;
            })
            .catch((err) => {
                console.log(err);
            });
        },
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
        downloadExcel(val){
            window.location = '/store_inventory/issue-disposal-details/'+val+'?type=excel';
            console.log(val);
        },
        numberToWords(num) {
            const a = [
                '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six',
                'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
                'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
                'Seventeen', 'Eighteen', 'Nineteen'
            ];
            const b = [
                '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty',
                'Sixty', 'Seventy', 'Eighty', 'Ninety'
            ];

            const g = [
                '', 'Thousand', 'Million', 'Billion', 'Trillion'
            ];

            if ((num = num.toString()).length > 15) return 'Number too large';
            if (Number(num) === 0) return 'Zero';

            let i = 0;
            let words = '';

            while (num.length > 0) {
                let n = parseInt(num.slice(-3), 10);
                num = num.slice(0, -3);

                if (n !== 0) {
                    let str = '';
                    const hundreds = Math.floor(n / 100);
                    const tensUnits = n % 100;

                    if (hundreds > 0) {
                        str += a[hundreds] + ' Hundred ';
                    }

                    if (tensUnits > 0) {
                        if (tensUnits < 20) {
                            str += a[tensUnits] + ' ';
                        } else {
                            str += b[Math.floor(tensUnits / 10)] + ' ';
                            if (tensUnits % 10) str += a[tensUnits % 10] + ' ';
                        }
                    }

                    words = str + g[i] + ' ' + words;
                }

                i++;
            }

            return words.trim();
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