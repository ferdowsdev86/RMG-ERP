<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body color-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        @data-fetched="handleDataFetched"
                        :exports="exports"
                    />
                </div>
            </div>
        </div>
        <!-- Show style Modal -->
        <!-- Slide-in Modal -->
        <transition name="slide">
            <div v-if="displayPOForm" class="custom-offcanvas">
                <!-- Header -->
                <div class="offcanvas-header d-flex justify-between items-center p-3 border-bottom">
                    <!-- <button type="button" class="btn btn-primary btn-sm ml-2 text-white" @click="closeStyleModal" aria-label="Close"> <i class="las la-chevron-circle-right" style=" font-size: 20px;margin-top: 3px; margin-right: 10px;"></i> </button> -->
                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="closeStyleModal">
                    <i class="las la-chevron-left"></i>
                    </a>

                <h5 style="margin-top: 6px;margin-left: 12px;" class="offcanvas-title">PO View</h5>
                </div>
                <!-- Body -->
                <div class="offcanvas-body p-3">
                       <div class="panel">
                            <div class="panel-body pb-0 pt-0">
                                <div class="filter-option row">
                                    <div class="table-container" style="width: 100%; text-align: end;">
                                         <div class="panel mb-2">
                                            <div class="panel-body pb-0">
                                                <div class="filter-option row">
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-float-label has-required select-search-group capitalize">
                                                            <v-select
                                                                v-model="dispatch_type"
                                                                :options="getType"
                                                                label="key"
                                                                :reduce="(report_type) => report_type.value"
                                                                placeholder="Type...">
                                                            </v-select>
                                                            <label for="report_type">Type </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0 pb-0">
                                                        <div class="form-group has-float-label has-required">
                                                            <input type="date" v-model="fields.po_date"
                                                                class="form-control" id="dispatch-date" required>
                                                            <label for="dispatch-date">Dispatch Date</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0 pb-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" v-model="fields.po_code"
                                                                class="form-control" id="po-date" readonly>
                                                            <label for="po-date">PO No</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0 pb-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="date" v-model="fields.po_create_date"
                                                                class="form-control" id="po-date" readonly>
                                                            <label for="po-date">PO date</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0 pb-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" v-model="fields.total_po_qty"
                                                                class="form-control" id="po-qty" readonly>
                                                            <label for="po-qty">PO Qty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0 pb-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" v-model="fields.total_dispatch_qty"
                                                                class="form-control" id="dispatch-qty" readonly>
                                                            <label for="dispatch-qty">Dispatch Qty</label>
                                                        </div>
                                                    </div>
                                                    <div v-if="dispatch_type == 1" class="col-md-3 pr-0">
                                                        <div class="form-group has-float-label mb-1">
                                                            <input type="text" v-model="product_no"
                                                                class="form-control barcode-box" id="products-no" required ref="barcodeInput" @keyup.enter="onBarcodeEnter">
                                                            <label for="products-no">Product Barcode</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0 pb-0">
                                                        <div class="form-group has-float-label mb-1">
                                                            <input type="text" v-model="fields.customer_name"
                                                                class="form-control" id="cus_name" readonly>
                                                            <label for="cus_name">Customer Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4 pr-0 pb-0">
                                                        <div class="form-group has-float-label mb-1">
                                                            <input type="text" v-model="fields.delivery_address"
                                                                class="form-control" id="delivery_address">
                                                            <!-- <textarea id="delivery_address" v-model="fields.delivery_address" class="form-control" rows="1"></textarea> -->
                                                            <label for="delivery_address">Delivery Address</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 pr-0 pb-0">
                                                        <div class="form-group has-float-label mb-1">
                                                            <input type="text" v-model="fields.remarks"
                                                                class="form-control" id="remarks">
                                                            <!-- <textarea id="remarks" v-model="fields.remarks" class="form-control" rows="1"></textarea> -->
                                                            <label for="remarks">Remarks</label>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="col-sm-2 pb-0">
                                                        <div class="form-group has-float-label has-required select-search-group">
                                                           <v-select class="select-data sales-pos" id="customers" v-model="fields.customer_id"
                                                                :options="fields.customers"
                                                                label="name"
                                                                :reduce="(customer) => customer.id"
                                                                placeholder="Select Customer Name"
                                                            ></v-select>
                                                            <label for="customers">Customer</label>
                                                        </div>
                                                    </div> -->
                                                    <!-- <div class="col-sm-5 pb-0">
                                                        <div class="form-group has-float-label has-required">
                                                            <div id="customer_address"
                                                                class="form-control customer-address text-left"
                                                                style="width: 100%; resize: none; height: auto; white-space: pre-wrap;"
                                                                v-html="fields.address">
                                                            </div>
                                                            <label for="customer_address">Address</label>
                                                        </div>
                                                    </div> -->
                                                </div>
                                            
                                            </div>
                                        </div>
                                        <table class="table table-striped table-bordered table-sm datatable-custom-grid w-100" >
                                            <template v-if="dispatch_type == 2">
                                                <thead class="tabel-hader">
                                                    <tr>
                                                        <th style="width: 1%;">Sl</th>
                                                        <th style="width: 5%;">SKU</th>
                                                        <th style="width: 20%;">Product Name</th>
                                                        <th style="width: 1%;">UOM</th>
                                                        <!-- <th style="width: 10%;">Unit Price</th> -->
                                                        <th style="width: 10%;">PO Qty</th>
                                                        <th style="width: 10%;">Dispatch Qty</th>
                                                         <!-- <th style="width: 10%;">Remaining Qty</th> -->
                                                        <!-- <th style="width: 2%;">Avg Unit Price</th> -->
                                                        <!-- <th style="width: 10%;">Price X QTY</th> -->
                                                        <!-- <th style="width: 5%;">Total Price</th> -->
                                                        <th style="width: 2%;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(p, index) in manual_products" :key="p.id">
                                                        <td class="text-center">{{ index + 1 }}</td>
                                                        <td class="text-left">{{ p.sku }}</td>
                                                        <td class="text-left">{{ p.name }}</td>
                                                        <td class="text-center">{{ p.uom ?? 'Kg' }}</td>
                                                        <!-- <td class="text-right">
                                                            <input type="text" v-model="p.unit_price" @change="amountCalculation(p)" class="form-control text-center" />
                                                        </td> -->
                                                        <td class="text-center">
                                                            <input type="text" readonly v-model="p.po_qty" class="form-control text-center" />
                                                        </td>
                                                        <!-- <td class="text-center">
                                                            <input type="text" v-model="p.dispatch_qty" @change="amountCalculation(p)" class="form-control text-center" />
                                                        </td> -->
                                                        <td class="text-center">
                                                            <input type="text"  v-model="p.remaining_qty" @change="amountCalculation(p)" class="form-control text-center" />
                                                        </td>
                                                        <!-- <td class="text-right">
                                                            <input type="text" v-model="p.avg_unit_price" @change="amountCalculation(p)" class="form-control text-right" />
                                                        </td>
                                                        <td class="text-left">{{ p.unit_price }}</td>
                                                        <td class="text-right">{{ p.total_price }}</td> -->
                                                        <td class="text-center"><button class="btn btn-danger btn-xs" @click="removeProduct(p)"><i class="fa fa-trash"></i></button></td>
                                                    </tr>
                                                </tbody>
                                            </template>
                                            <template v-if="dispatch_type == 1">
                                                <thead class="tabel-hader">
                                                    <tr>
                                                        <th style="width: 1%;">Sl</th>
                                                        <th style="width: 10%;">Product Name</th>
                                                        <th style="width: 1%;">UOM</th>
                                                        <th style="width: 5%;">Require Qty</th>
                                                        <th style="width: 5%;">Remaining Qty</th>
                                                        <th style="width: 5%;">Dispatch Qty</th>
                                                        <th style="width: 5%;">Barcode</th>
                                                        <th style="width: 10%;">Product Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  <template v-for="(product, productIndex) in barcode_products" >
                                                    <tr v-if="Array.isArray(product.data) && product.data.length > 0"
                                                        :key="product.id">
                                                      <td :rowspan="product.data.length + 1" class="text-center">{{ productIndex + 1 }}</td>
                                                      <td :rowspan="product.data.length + 1" class="text-left">{{ product.name }}</td>
                                                      <td :rowspan="product.data.length + 1" class="text-left">{{ product.unit_name }}</td>
                                                      <td :rowspan="product.data.length + 1" class="text-left">{{ product.po_qty }}</td>
                                                      <td :rowspan="product.data.length + 1" class="text-left" :class="{ 'bg-danger': sumRemQty(product) > product.remaining_qty }">{{ product.remaining_qty }}</td>
                                                      <td :rowspan="product.data.length + 1" class="text-left">{{ sumRemQty(product) }}</td>
                                                    </tr>

                                                    <tr v-for="(p, pIndex) in product.data" :key="p.id || pIndex">
                                                      <td class="text-left">{{ p.barcode }}</td>
                                                      <td class="text-right">
                                                        <input type="text" v-model="p.rem_qty" class="form-control text-center" @input="updateDispatchQty(product)" />
                                                      </td>
                                                    </tr>
                                                  </template>
                                                </tbody>
                                            </template>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>

                <!-- Footer -->
                <div class="offcanvas-footer p-3 border-top"
                    style="position: fixed; bottom: 0px; background: #fff; width: 100%; padding: 6px 16px !important;">
                <button type="button" class="btn btn-secondary" @click="closeStyleModal" style="width: 12%;">Close</button>
                <button type="button" class="btn btn-primary"  @click="saveProd(fields)" style="width: 12%;">Save</button>
                </div>
                
            </div>
        </transition>
        <!-- slip area -->
        <div v-if="slip_data != null" class="slip_area" style="display:none;">
            <div class="container bg-white pt-0" id="printSlipArea">
                <div class="container-fluid py-3" style="margin-bottom:10px;">
                    
                    <div class="row align-items-start">
                        <!-- Left: Logo and Purchase Order -->
                        <div class="col-sm-6 " style="width:49%; float: left;">
                            <div>
                                <img :src="base_url+'/images/mconlogo.png'" alt="MCon Logo" style="height: 38px;" class="mb-1" />
                                
                            </div>
                        </div>
                        <div class="col-sm-6" style="width:49%; float: left;marging-top:30px;">
                            <h4 style=" text-align:center; font-weight:600">Purchase Order Slip</h4>
                        </div>
                    </div>
                    
                </div>
                
                <div class="mx-auto">
                    <table class="table table-bordered align-middle mb-0 w-100" style="width:100%;">
                        <tbody>
                            <tr>
                                <td colspan="2" class="w-50">
                                    <p class="nowrap"><strong> &nbsp; Customer Name:</strong> {{ slip_data.customer_name }}</p>
                                    <p><strong> &nbsp; PO Date:</strong> {{ slip_data.po_date }}</p>
                                </td>
                                <td colspan="2" class="text-right" style="text-align:right">
                                    <div>
                                        <barcode :value="slip_data.po_code" tag="svg"
                                            :options="{ height: 25, displayValue: false, }">
                                        </barcode>
                                        <p><strong> &nbsp; PO Ref. No:</strong> PO-{{ slip_data.po_code }}</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- <br> -->
                <table class="table table-bordered align-middle w-100" style="width:100%;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 5%; background: #e4e4e4; border: 1px solid #000;">SL</th>
                            <!-- <th class="text-center" style="width: 10%; background: #e4e4e4; border: 1px solid #ccc;">Category</th> -->
                            <th style="width: 35%; background: #e4e4e4; border: 1px solid #000;">Item Description</th>
                            <th class="text-center" style="width: 10%; background: #e4e4e4; border: 1px solid #000;">Unit</th>
                            <th class="text-center" style="width: 10%; background: #e4e4e4; border: 1px solid #000;">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, k) in slip_data.products">
                            <td class="text-center" style="border: 1px solid #000;"> &nbsp; {{ ++k }}</td>
                            <!-- <td class="text-center">{{ item.category_name }}</td> -->
                            <td style="border: 1px solid #000;"> &nbsp; {{ item.name }}</td>
                            <td style="border: 1px solid #000;" class="text-center"> &nbsp; {{ item.unit_name }}</td>
                            <td style="border: 1px solid #000;" class="text-center"> &nbsp; {{ item.remaining_qty }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
import { http } from "@/http";
export default {
    name: "DisatchList",
    components: {
        DataTable
    },
    data() {
        return {
            base_url: window.location.origin,
            dialog: false,
            loading: false,
            displayPOForm: false,
            loading: false,
            result_data_all: [],
            dataUrl: "/mcontrading/sales/dispatch-list",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "PO Code",
                    type: "text",
                    key: "po_code",
                    isVisible: true,
                    // isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "PO Date",
                    type: "text",
                    key: "po_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Customer Name",
                    type: "text",
                    key: "customer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Warehouse",
                    type: "text",
                    key: "warehouse_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                 {
                    title: "PO Qty",
                    type: "text",
                    key: "total_po_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                 {
                    title: "Dis. Qty",
                    type: "text",
                    key: "total_dispatch_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                // {
                //     title: "Rem. Qty",
                //     type: "text",
                //     key: "remaining_qty",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'center',
                // },
                // {
                //     title: "Total Amount",
                //     type: "text",
                //     key: "total_amount",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'right',
                // },
                //  {
                //     title: "Discount Amount",
                //     type: "text",
                //     key: "discount_amount",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'right',
                // },
                //  {
                //     title: "Vat Amount",
                //     type: "text",
                //     key: "vat_amount",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'right',
                // },
                //  {
                //     title: "Net Amount",
                //     type: "text",
                //     key: "net_amount",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'right',
                // },
                {
                    title: "Created By",
                    type: "text",
                    key: "created_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Created At",
                    type: "text",
                    key: "created_at",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "View",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => '<button type="button" class="btn btn-success btn-sm"><i class="ace-icon fa fa-print text-white"></i></button>',
                    icon: row => 'ace-icon fa fa-pencil',
                    action: row => this.viewSlipData(row),
                },
                {
                    title: "Action",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => '<button type="button" class="btn btn-primary btn-sm"><i class="ace-icon fa fa-pencil text-white"></i></button>',
                    icon: row => 'ace-icon fa fa-pencil',
                    action: row => this.viewData(row),
                },
            ],
            delayTimeout:null,
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
                back_response: true
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            dialog: false,
            product_no: null,
            dispatch_type: 1,
            manual_products:[],
            barcode_products:[],
            product_ids:[],
            fields: {
                warehouse_id:null,
                category_id:null,
                customer_id:null,
                product_id:null,
                unit_id:null,
                opr_id:null,
                po_date:null,
                total_amount:0,
                discount_amount:0,
                discount:0,
                vat_amount:0,
                vat:0,
                net_amount:0,
                products: []
            },
            barcodes:[],
            getType: [
                { key: "Barcode", value: 1 },
                { key: "Manual", value: 2 },
            ],
            tapeColors: [],
            slip_data: {},
            articles: [],
        };
    },
    created() {
        // var now = moment(new Date());
        // this.fields.po_date = moment(now).format('YYYY-MM-DD');
        // this.dataListGet();
    },
    watch: {
        dispatch_type(newVal) {
          if (newVal === 1) {
            this.$nextTick(() => {
              this.$refs.barcodeInput.focus();
            });
          }
        }
    },
    computed: { },
    methods: {
        handleDataFetched(data) {
            // console.log(data)
            this.viewData(data, 'barcode');
        },
        openStyleModal() {
            this.displayPOForm = true;
        },
        closeStyleModal() {
            this.displayPOForm = false;
        },
        printReport(){
            var base_url = window.location.origin;
            var print = new SimplePrint({
              styles: [
                  base_url + "/assets/css/print/production/bundle_slip2.css",
              ],
            });
            print.render(document.getElementById("printSlipArea"));
        },
        async viewSlipData(row, type=null) {
            $('.app-loader').show();
            let url = '/mcontrading/sales/po-info/'+row.id;
            await axios.post(url)
            .then(res => {
                this.slip_data = res.data;
                this.delayTimeout = setTimeout(() => {
                    $('.app-loader').hide();
                    if(typeof this.slip_data.products != 'undefined' && this.slip_data.products.length > 0) {
                        this.printReport();
                    }
                }, 500);
            })
            .catch(err=>{
                console.log(err);
            });
           
        },
        viewData(row, type=null) {
            let url = '/mcontrading/sales/po-info/'+row.id;
            axios.post(url)
            .then(res => {
                // console.log(row);
                this.fields = res.data;
                var now = moment(new Date());
                this.fields.po_date = moment(now).format('YYYY-MM-DD');
                // if(type == null){
                //     this.dispatch_type = 2;
                // }else{
                //     this.dispatch_type = 1;
                //     // this.$refs.barcodeInput.focus();
                // }
                this.dispatch_type = 1;
                this.barcode_products = res.data.products
                this.manual_products = res.data.products
                this.product_ids = res.data.products.map(product => product.product_id);
                this.barcodes = [];
                this.openStyleModal();
                this.product_no = '';
                this.$nextTick(() => {
                    this.$refs.barcodeInput.focus();
                });
                ['products'].forEach(key => {
                  this.$delete(this.fields, key);
                });
            })
            .catch(err=>{
                console.log(err);
            });
           
        },

        addToCard(product) {
            console.log(product);
            // if (!product || !product.id) return;
            // Check if product already added
            //  console.log("product2");
            const alreadyExists = this.fields.products.find(p => p.id === product);
            if (alreadyExists) {
                $.notify('Product already added','error');
                return;
            }
             console.log(product);
            // Find full product details from list
            const getproduct = this.attributes.productsList.find(p => p.id === product);
            if (!getproduct) {
                 $.notify('Product not found in list','error');
                return;
            }
            // Create new product object
            const newProduct = {
                id: getproduct.id,
                name: getproduct.name,
                sku: getproduct.sku,
                uom: getproduct.unit_name,
                uom_id: getproduct.product_unit_id,
                category_id: getproduct.category_id,
                stock_qty: getproduct.stock_qty || 0,
                unit_price: getproduct.unit_price || 0,
                po_qty: 1,
                cost_price: getproduct.cost_price || 0,
                avg_unit_price: getproduct.avg_unit_price || getproduct.cost_price || 0,
                total_price: 0
            };
            newProduct.total_price = newProduct.unit_price * newProduct.po_qty;
            // Push to product list
            this.fields.products.push(newProduct);
            // Reset selection
            this.fields.product_id = null;
            this.amountCalculation(newProduct);
        },
        removeProduct(index) {
            this.fields.products.splice(index, 1);
            this.totalAmountCalculation();
        },
        amountCalculation(p) {
            p.total_price = p.unit_price * p.po_qty;
            this.totalAmountCalculation();
        },
        totalAmountCalculation() {
            this.fields.total_amount = 0;
            this.fields.products.forEach(p => {
                this.fields.total_amount += parseFloat(p.total_price) || 0;
            });
            this.fields.discount_amount = (this.fields.total_amount * (this.fields.discount || 0)) / 100;
            this.fields.vat_amount = (this.fields.total_amount * (this.fields.vat || 0)) / 100;
            this.fields.net_amount = this.fields.total_amount - this.fields.discount_amount + this.fields.vat_amount;
        },

        clearForm(){
            this.fields = {
                warehouse_id:null,
                category_id:null,
                customer_id:null,
                product_id:null,
                unit_id:null,
                opr_id:null,
                po_date:null,
                total_amount:0,
                discount_amount:0,
                discount:0,
                vat_amount:0,
                vat:0,
                net_amount:0,
                products: []
            }
        },
        onBarcodeEnter() {
            // console.log(this.product_no)
            let data = {
                barcodes: this.barcodes,
                sale_id: this.fields.id,
                product_no: this.product_no,
                product_ids: this.product_ids
            };
            axios.post('/mcontrading/sales/barcode-dispatch-data', data)
                .then(res => {
                    if(res.data.type == 'success') {
                        // this.barcode_products.push(res.data.value);
                        let newData = res.data.value;
                        const product = this.barcode_products.find(p => String(p.product_id) === String(newData.product_id));

                        if (product) {
                          if (!Array.isArray(product.data)) {
                            this.$set(product, 'data', []);
                          }
                          product.data.push(newData);
                        }
                        this.barcodes.push(this.product_no);
                        this.product_no = '';
                        this.$refs.barcodeInput.focus();
                    }else {
                        this.product_no = '';
                    }
                    $.notify(res.data.message, res.data.type);
                })
                .catch(err => {
                    console.log(err);
                });
        },
        saveProd(){
            // if(this.btnDisable) return;
            $(".app-loader").show();
            let flag = false;
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                let products = [];
                if(this.dispatch_type == 1){
                    products = this.manual_products;
                }else {
                    products = this.barcode_products;
                }
                let data = {
                    fields: this.fields,
                    data: products,
                    dispatch_type: this.dispatch_type
                };
                axios.post('/mcontrading/sales/challan-store', data)
                .then(res => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message, res.data.status);
                    $(".app-loader").hide();
                    this.dialog = false;
                    this.displayPOForm = false;
                    this.clearForm();
                    this.$refs.inside.getListData();
                })
                .catch(err => {
                    console.log(err);
                });
            }
        },
        sumRemQty(product) {
            if (!Array.isArray(product.data)) return 0;
            return product.data.reduce((total, p) => {
              const val = parseFloat(p.rem_qty);
              return total + (isNaN(val) ? 0 : val);
            }, 0);
        },
        updateDispatchQty(product) {
            product.dispatch_qty = this.sumRemQty(product);
        }
    }
};
</script>
<style scoped>
    .barcode-box:focus{
        outline: none !important;
        border: 2px solid #3ae702;
        box-shadow: 0 0 30px #53c823;
    }
    .customer-address{
        line-height: 20px !important;
    }
   .tabel-hader{
        text-align: center;
        background: rgb(8 155 171);
        color: #fff;
        border: 1px solid #0899a9;
    }
    .color-list .col-sm-12.col-md-12 {
        padding-top: 0px;
    }
    /* Slide from right */
.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}
.slide-enter-to, .slide-leave-from {
  transform: translateX(0);
}

/* Optional styling for offcanvas */
.custom-offcanvas {
  position: fixed;
  top: 0;
  right: 0;
  height: 100%;
  width: 82%;
  background: #fff;
  z-index: 1050;
  box-shadow: -2px 0 5px rgba(0,0,0,0.3);
  overflow-y: auto;
}


</style>
