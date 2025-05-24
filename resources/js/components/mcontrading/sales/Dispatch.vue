<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body color-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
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
                        <button type="button" class="btn btn-primary btn-sm ml-2 text-white" @click="closeStyleModal" aria-label="Close"> <i class="las la-chevron-circle-right" style=" font-size: 20px;margin-top: 3px; margin-right: 10px;"></i> </button>

                    <h5 style="    margin-top: 6px;margin-left: 12px;" class="offcanvas-title">PO View</h5>
                    </div>
                    <!-- Body -->
                    <div class="offcanvas-body p-3">
                           <div class="panel">
                                <div class="panel-body pb-0">
                                    <div class="filter-option row">
                                        <div class="table-container" style="width: 100%; text-align: end;">
                                             <div class="panel mb-2">
                                                <div class="panel-body pb-0">
                                                    <div class="filter-option row">
                                                        <div class="col-sm-3 pb-0">
                                                            <div class="form-group has-float-label has-required select-search-group">
                                                                    <v-select  class="select-data sales-pos" id="Warehouse" v-model="fields.warehouse_id"
                                                                        :options="fields.warehouse_list"
                                                                        label="name" :reduce="(warehouse) => warehouse.id"
                                                                        placeholder="Select Warehouse Name"
                                                                    ></v-select>
                                                                    <label for="Warehouse">Warehouse</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-2 pb-0">
                                                            <div class="form-group has-float-label has-required select-search-group">
                                                                <v-select  class="select-data sales-pos" id="categorie" v-model="fields.category_id"
                                                                        :options="fields.categoriesList"
                                                                        label="name" :reduce="(categorie) => categorie.id"
                                                                        placeholder="Select Warehouse Name"
                                                                ></v-select>
                                                                <label for="categorie">Categorie</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-2 pb-0">
                                                            <div class="form-group has-float-label has-required">
                                                                <input type="date" v-model="fields.po_date"
                                                                    class="form-control" id="po-date" required>
                                                                <label for="po-date">PO Date</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-2 pb-0">
                                                            <div class="form-group has-float-label has-required select-search-group">
                                                               <v-select class="select-data sales-pos" id="customers" v-model="fields.customer_id"
                                                                    :options="fields.customers"
                                                                    label="name"
                                                                    :reduce="(customer) => customer.id"
                                                                    placeholder="Select Customer Name"
                                                                ></v-select>
                                                                <label for="customers">Customer</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-3 pb-0">
                                                                <div class="form-group has-float-label has-required">
                                                                    <div id="customer_address"
                                                                        class="form-control customer-address text-left"
                                                                        style="width: 100%; resize: none; height: auto; white-space: pre-wrap;"
                                                                        v-html="fields.address">
                                                                    </div>
                                                                    <label for="customer_address">Address</label>
                                                                </div>
                                                        </div>
                                                    </div>
                                                
                                                </div>
                                            </div>
                                            <table class="table table-striped table-bordered table-sm datatable-custom-grid w-100" >
                                                <thead class="tabel-hader">
                                                    <tr>
                                                        <th style="width: 1%;">Sl</th>
                                                        <th style="width: 5%;">SKU</th>
                                                        <th style="width: 20%;">Product Name</th>
                                                        <th style="width: 1%;">UOM</th>
                                                        <th style="width: 10%;">Unit Price</th>
                                                        <th style="width: 10%;">PO Qty</th>
                                                        <th style="width: 10%;">Dispatch Qty</th>
                                                         <th style="width: 10%;">Remaining Qty</th>
                                                        <th style="width: 2%;">Avg Unit Price</th>
                                                        <th style="width: 10%;">Price X QTY</th>
                                                        <th style="width: 5%;">Total Price</th>
                                                        <th style="width: 2%;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody v-if="fields.products.length > 0">
                                                    <tr v-for="(p, index) in fields.products" :key="p.id">
                                                        <td class="text-center">{{ index + 1 }}</td>
                                                        <td class="text-left">{{ p.sku }}</td>
                                                        <td class="text-left">{{ p.name }}</td>
                                                        <td class="text-center">{{ p.uom ?? 'Kg' }}</td>
                                                        <td class="text-right">
                                                            <input type="text" v-model="p.unit_price" @change="amountCalculation(p)" class="form-control text-center" />
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" readonly v-model="p.po_qty" @change="amountCalculation(p)" class="form-control text-center" />
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" readonly v-model="p.dispatch_qty" @change="amountCalculation(p)" class="form-control text-center" />
                                                        </td>
                                                         <td class="text-center">
                                                            <input type="text"  v-model="p.remaining_qty" @change="amountCalculation(p)" class="form-control text-center" />
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" v-model="p.avg_unit_price" @change="amountCalculation(p)" class="form-control text-right" />
                                                        </td>
                                                        <td class="text-left">{{ p.unit_price }}</td>
                                                        <td class="text-right">{{ p.total_price }}</td>
                                                        <td class="text-center"><button class="btn btn-danger btn-xs" @click="removeProduct(p)"><i class="fa fa-trash"></i></button></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="10" class="text-right">Total</td>
                                                        <td class="text-right">{{ fields.total_amount || 0 }}</td>
                                                        <td class="text-right"></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="9" class="text-right">Discount Amount(%) (-)</td>
                                                        <td class="text-right">
                                                            <input type="text" v-model="fields.discount" @change="totalAmountCalculation()" placeholder="0%" class="form-control text-right" />
                                                        </td>
                                                        <td class="text-right">{{ fields.discount_amount || 0}}</td>
                                                        <td class="text-right"></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="9" class="text-right">Vat Amount(%) (+)</td>
                                                        <td class="text-right">
                                                            <input type="text" v-model="fields.vat" placeholder="0%"  @change="totalAmountCalculation()" class="form-control text-right" />
                                                        </td>
                                                        <td class="text-right">{{ fields.vat_amount || 0}}</td>
                                                        <td class="text-right"></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="10" class="text-right"><strong>Net Amount </strong></td>
                                                        <td class="text-right"><strong>{{ fields.net_amount || 0}}</strong></td>
                                                        <td class="text-right"></td>
                                                    </tr>
                                                </tbody>
                                                <tbody v-else>
                                                    <tr>
                                                        <td colspan="10" class="text-center">No Data Found</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        

                                            <!-- <div class="offcanvas-footer p-3 border-top"  style="position: fixed; bottom: 0px; background: #fff; width: 100%; padding: 6px 16px !important;">
                                                <button type="button" style="width: 12%;" class="btn btn-secondary" @click="closeStyleModal">Close</button>
                                                <button  v-if="fields.products.length > 0" type="button" style="width: 12%;" class="btn btn-primary" @click="saveProd(fields)">Save</button>
                                            </div> -->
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
            dialog: false,
            loading: false,
            displayPOForm: false,
            loading: false,
            result_data_all: [],
            dataUrl: "/mcontrading/po-sales/dispatch-list",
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
                 {
                    title: "Rem. Qty",
                    type: "text",
                    key: "remaining_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Total Amount",
                    type: "text",
                    key: "total_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                 {
                    title: "Discount Amount",
                    type: "text",
                    key: "discount_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                 {
                    title: "Vat Amount",
                    type: "text",
                    key: "vat_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
                 {
                    title: "Net Amount",
                    type: "text",
                    key: "net_amount",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'right',
                },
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
                    title: "Action",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => '<button type="button" class="btn btn-primary btn-sm"><i class="ace-icon fa fa-pencil bigger-120 text-white"></i></button>',
                    icon: row => 'ace-icon fa fa-pencil bigger-120',
                    action: row => this.viewData(row),
                },
            ],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            dialog: false,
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

            tapeColors: [],
            articles: [],
        };
    },
    created() {
        // this.dataListGet();
    },
    computed: { },
    methods: {
        // dataListGet(){
            // let url = '/mcontrading/po-sales/data-list';
            // axios.get(url)
            // .then(res => {
            //     this.tapeColors = res.data.tape_color;
            //     this.articles = res.data.article;
            // })
            // .catch(err=>{
            //     console.log(err);
            // });
        // },
        openStyleModal() {
            this.displayPOForm = true;
        },
        closeStyleModal() {
            this.displayPOForm = false;
        },
        viewData(row) {
            let url = '/mcontrading/po-sales/po-info/'+row.id;
            axios.post(url)
            .then(res => {
                console.log(res);
                this.fields = res.data;
                 this.openStyleModal();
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
        saveProd(){
            if(this.btnDisable) return;
            let flag = false;
            if(!this.fields.warehouse_id)
            {
                $.notify('Warehouse is required','error');
                flag = true;
            }
            if(!this.fields.customer_id)
            {
                $.notify('Customer is required','error');
                flag = true;
            }
            if(!this.fields.products)
            {
                $.notify('Product Lists is required','error');
                flag = true;
            }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                axios.post('/mcontrading/po-sales/challan-store', this.fields)
                .then(res => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message, res.data.status);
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
       
    }
};
</script>
<style scoped>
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
  width: 70%;
  background: #fff;
  z-index: 1050;
  box-shadow: -2px 0 5px rgba(0,0,0,0.3);
  overflow-y: auto;
}


</style>
