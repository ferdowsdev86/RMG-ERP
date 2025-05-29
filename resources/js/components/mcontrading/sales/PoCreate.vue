<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            
        </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <!-- order transfer -->
        <div class="row">
             <div class="col-sm-9 pb-0">
                <div class="panel mb-2">
                    <div class="panel-body pb-0">
                        <div class="filter-option row">
                            <div class="col-sm-5 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                        <v-select  class="select-data sales-pos" id="Warehouse" v-model="fields.warehouse_id"
                                            :options="attributes.warehouse_list"
                                            label="name" :reduce="(warehouse) => warehouse.id"
                                            placeholder="Select Warehouse Name"
                                            @input="onChangeWareHouse()"
                                        ></v-select>
                                        <label for="Warehouse">Warehouse</label>
                                </div>
                            </div>
                             <div class="col-sm-1 pb-0">
                                <!-- <div class="form-group has-float-label has-required select-search-group">
                                     <v-select  class="select-data sales-pos" id="categorie" v-model="fields.category_id"
                                            :options="attributes.categoriesList"
                                            label="name" :reduce="(categorie) => categorie.id"
                                            placeholder="Select Warehouse Name"
                                    ></v-select>
                                    <label for="categorie">Categories</label>
                                </div> -->
                            </div>
                             <!-- <div class="col-sm-3 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.unit_id" label="unit_name"
                                        :reduce="unit_name => unit_name.id"
                                        :filterable="false" :options="attributes.unit_select_list" id="unit"
                                        placeholder="Type to search unit ..." @input="onChangeOperation">
                                    </v-select>
                                    <label for="unit"> Unit</label>
                                </div>
                            </div> -->
                            
                            <div class="col-sm-2 pb-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" v-model="fields.po_date"
                                        class="form-control" id="po-date" required>
                                    <label for="po-date">PO Date</label>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
                 <div class="panel">
                    <div class="panel-body pb-0">
                        <div class="filter-option row">
                            <div class="col-sm-12 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select class="select-data sales-pos" id="productsList" v-model="fields.product_id"
                                            :options="productsList"
                                            label="name" :reduce="(product) => product.id"  @input="addToCard"
                                            placeholder="Select Product"
                                    ></v-select>
                                    <!-- <v-select v-model="fields.unit_id" label="unit_name"
                                        :reduce="unit_name => unit_name.id"
                                        :filterable="false" :options="attributes.unit_select_list" id="unit"
                                        placeholder="Type to search product ..." @input="onChangeOperation">
                                    </v-select> -->
                                    <!-- <label for="unit"> Unit</label> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel">
                    <div class="panel-body pb-0">
                        <div class="filter-option row">
                            <div class="table-container" style="width: 100%; text-align: end;">
                                <!-- {{ fields.products }} -->
                                <table class="table table-striped table-bordered table-sm datatable-custom-grid w-100" >
                                    <thead class="tabel-hader">
                                        <tr>
                                            <th style="width: 1%;">Sl</th>
                                            <th style="width: 5%;">SKU</th>
                                            <th style="width: 20%;">Product Name</th>
                                            <th style="width: 1%;">UOM</th>
                                            <th style="width: 2%;">Available Qty</th>
                                            <th style="width: 2%;">Sales Margin</th>
                                            <th style="width: 10%;">Unit Price</th>
                                            <th style="width: 10%;">Qty</th>
                                            <!-- <th style="width: 2%;">Avg Unit Price</th> -->
                                            <!-- <th style="width: 10%;">Price X QTY</th> -->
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
                                            <td class="text-right">{{ p.rem_qty }}</td>
                                            <td class="text-right" @click="addSalesMargin(p)">{{ p.sales_margin }}</td>
                                            <td class="text-right">
                                                <input type="text" v-model="p.unit_price" @input="amountCalculation(p)" class="form-control text-right" />
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="p.po_qty" @input="amountCalculation(p)" class="form-control text-center" />
                                            </td>
                                            
                                            <!-- <td class="text-left">{{ p.unit_price }}</td> -->
                                            <td class="text-right">{{ p.total_price }}</td>
                                            <td class="text-center"><button class="btn btn-danger btn-xs" @click="removeProduct(p)"><i class="fa fa-trash"></i></button></td>
                                        </tr>
                                        <!-- <tr>
                                            <td colspan="8" class="text-right">Total</td>
                                            <td class="text-right">{{ fields.total_amount || 0 }}</td>
                                             <td class="text-right"></td>
                                        </tr>
                                         <tr>
                                            <td colspan="7" class="text-right">Discount Amount(%) (-)</td>
                                            <td class="text-right">
                                                <input type="text" v-model="fields.discount" @change="totalAmountCalculation()" placeholder="0%" class="form-control text-right" />
                                            </td>
                                            <td class="text-right">{{ fields.discount_amount || 0}}</td>
                                            <td class="text-right"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="7" class="text-right">Vat Amount(%) (+)</td>
                                            <td class="text-right">
                                                <input type="text" v-model="fields.vat" placeholder="0%"  @change="totalAmountCalculation()" class="form-control text-right" />
                                            </td>
                                            <td class="text-right">{{ fields.vat_amount || 0}}</td>
                                             <td class="text-right"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="text-right">Net Amount</td>
                                            <td class="text-right">{{ fields.net_amount || 0}}</td>
                                             <td class="text-right"></td>
                                        </tr> -->
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="10" class="text-center">No Data Found</td>
                                        </tr>
                                    </tbody>
                                </table>
                               

                                <!-- <div class="offcanvas-footer p-3 border-top"  style="position: fixed; bottom: 0px; background: #fff; width: 100%; padding: 6px 16px !important;"> -->
                                    <!-- <button type="button" style="width: 12%;" class="btn btn-secondary" @click="closeStyleModal">Close</button> -->
                                    <!-- <button  v-if="fields.products.length > 0" type="button" style="width: 12%;" class="btn btn-primary" @click="saveProd(fields)">Save</button> -->
                                <!-- </div> -->
                            </div>
                        </div>
                    </div>
                </div>
             </div>
             <div class="col-sm-3 pb-0">
                <div class="card shadow-sm h-100">
                    <div class="card-body pb-0">
                        <div class="row">
                            <!-- Customer Select -->
                            <div class="col-12 mb-3">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select class="select-data sales-pos" id="customers" v-model="fields.customer_id"
                                        :options="attributes.customers"
                                        label="name"
                                        :reduce="(customer) => customer.id"
                                        placeholder="Select Customer Name"
                                    ></v-select>
                                    <label for="customers">Customer</label>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="col-12 mb-3">
                                <div class="form-group has-float-label has-required">
                                    <textarea v-model="fields.address" readonly
                                        id="customer_address"
                                        class="form-control"
                                        rows="2"
                                        placeholder="Customer Address"
                                        style="width: 100%; resize: none;"></textarea>
                                    <label for="customer_address">Address</label>
                                </div>
                            </div>

                            <!-- Summary Table -->
                            <div class="col-12 mb-2">
                                <table class="table table-sm mb-0">
                                    <tbody>
                                        <tr>
                                            <td style=""><strong>Subtotal:</strong></td>
                                            <td style=""></td>
                                            <td style="" class="text-right">{{ fields.total_amount || 0 }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 0px; padding-right: 0px; margin-left: 0px; margin-right: 0px;"><strong>(-) Discount:</strong></td>
                                            <td style="padding-left: 0px; padding-right: 0px; margin-left: 0px; margin-right: 0px;">
                                                <div class="input-group" style="width: 59%;">
                                                    <input type="number" v-model="fields.discount" 
                                                        @input="totalAmountCalculation()"
                                                        class="form-control text-right" 
                                                        placeholder="0" />
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                                            <td style="" class="text-right">{{ fields.discount_amount || 0 }}</td>
                                        </tr>
                                        <!-- <tr>
                                            <td><strong>Discount Amt:</strong></td>
                                            <td class="text-end">{{ fields.discount_amount || 0 }}</td>
                                        </tr> -->
                                        <tr>
                                            <td style="padding-left: 0px; padding-right: 0px; margin-left: 0px; margin-right: 0px;"><strong>(+) VAT:</strong></td>
                                            <td style="padding-left: 0px; padding-right: 0px; margin-left: 0px; margin-right: 0px;">
                                                <div class="input-group" style="width: 59%;">
                                                    <input type="number" v-model="fields.vat" 
                                                        @input="totalAmountCalculation()"
                                                        class="form-control text-right"
                                                        placeholder="0" />
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                                            <td style="" class="text-right">{{ fields.vat_amount || 0 }}</td>
                                        </tr>
                                        <!-- <tr>
                                            <td><strong>VAT Amt:</strong></td>
                                            <td class="text-end">{{ fields.vat_amount || 0 }}</td>
                                        </tr> -->
                                        <tr class="tabel-hader">
                                            <td style=""><strong>Total:</strong></td>
                                            <td style=""></td>
                                            <td style="" class="text-right fw-bold">{{ fields.net_amount || 0 }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row mt-3 pl-3" v-if="fields.products.length > 0">
                                <div class="col-12 d-flex justify-content-end">
                                    <div class="form-group mr-2">
                                        <button class="btn btn-outline-danger" type="button" @click="clearForm()">
                                            <i class="fa fa-refresh"></i> Clear
                                        </button>
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-outline-success" type="button" @click="saveProd()">
                                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                                            <i v-else class="fa fa-save"></i>
                                            {{ buttonType === 'Add' ? 'Save' : 'Update' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="salesMarginVisible" class="modal fade show d-block" @click.self="close" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                        <h5 class="modal-title">Sales Margin</h5>
                        <button type="button" class="close" @click="salesMarginClose">
                            <span>&times;</span>
                        </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <div class="table-responsive">
                                    <div class="row m-0">
                                        <div class="form-group col-sm-6">
                                            <label for="product_name"><strong>Product Name:</strong> {{ salesMarginData.name }} </label>
                                        </div>
                                        <div class="form-group col-sm-6">
                                            <label for="product_name"><strong>SKU:</strong> {{ salesMarginData.sku }} </label>
                                        </div>
                                    </div>


                                    <table class="table table-bordered table-hover table-sm align-middle text-center">
                                        <thead class="table-primary">
                                        <tr>
                                            <th scope="col">SL</th>
                                            <th scope="col">Qty</th>
                                            <th scope="col">Sales Margin Price</th>
                                            <th scope="col">Selling Price</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(pd, index) in salesMarginData.details" :key="index">
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ pd.qty }}</td>
                                            <td class="text-right">{{ parseFloat(pd.sales_margin) > 0?parseFloat(pd.sales_margin).toFixed(2):0 }}</td>
                                            <td class="text-right">{{ parseFloat(pd.unit_price).toFixed(2) }}</td>
                                        </tr>
                                        <tr v-if="salesMarginData.details.length > 0">
                                            <td colspan="3" class="text-muted">Sales Margin Price</td>
                                            <td class="text-right">{{ salesMarginData.unit_price }}</td>
                                        </tr>
                                        <tr v-if="salesMarginData.length === 0">
                                            <td colspan="4" class="text-muted">No data available</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="salesMarginClose">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
            
        </div>
    </div>
</template>
<script>
import moment from 'moment'

export default {
    name: "MconPoCreate",
    props: ["attributes"],
    components: {
        //
    },
    data() {
        return {
            salesMarginVisible: false,
            btnDisable:false,
            buttonType:'Add',
            btnLoader:false,
            base_url: window.location.origin,
            pageLoader: false,
            resultLoader: false,
            loader: false,
            productsList: [],
            salesMarginData:[],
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
        }
    },
    computed: {
         selectedWarehouse() {
            return this.attributes.warehouse_list.find(
                (w) => w.id == this.fields.warehouse_id
            );
        }, 
        selectedCustomer() {
            return this.attributes.customers.find(
                (w) => w.id == this.fields.customer_id
            );
        },
        selectedCategoriesList() {
            return this.attributes.categoriesList.find(
                (w) => w.id == this.fields.category_id
            );
        },
        selectedProductsList() {
            return this.productsList.find(
                (w) => w.id == this.fields.product_id
            );
        },
        
        // selectedUnit() {
        //     return this.attributes.units.find(
        //         (w) => w.id == this.fields.unit_id
        //     );
        // },
        

    },
    created() {
        this.setPoDate();
    },
    methods: {
        setPoDate() {
            var now = moment(new Date());
            this.fields.po_date = moment(now).format('YYYY-MM-DD');
        },
        addSalesMargin(product) {
            console.log(product);
            this.salesMarginData = product;
            this.salesMarginVisible = true;
        },
        salesMarginClose() {
            this.salesMarginVisible = false;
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
             // console.log(product);
            // Find full product details from list
            const getproduct = this.productsList.find(p => p.id === product);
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
                sales_margin: getproduct.sales_margin || 0,
                rem_qty: getproduct.rem_qty || 0,
                unit_price: getproduct.unit_price || 0,
                po_qty: 0,
                cost_price: getproduct.cost_price || 0,
                avg_unit_price: getproduct.avg_unit_price || getproduct.cost_price || 0,
                total_price: 0,
                details: getproduct.details,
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
            let price = p.unit_price.replace(/,/g, "");
            p.total_price = parseFloat(price * p.po_qty).toFixed(2);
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
                warehouse_id:this.fields.warehouse_id,
                category_id:null,
                customer_id:null,
                product_id:null,
                unit_id:null,
                opr_id:null,
                po_date: this.fields.po_date,
                total_amount:0,
                discount_amount:0,
                discount:0,
                vat_amount:0,
                vat:0,
                net_amount:0,
                products: []
            }
        },
        onChangeWareHouse() {
            $('.app-loader').show();
            
            this.productsList = [];
            axios.get('/mcontrading/sales/sales-product-filter', {
                params: {warehouse_id: this.fields.warehouse_id}
            })
            .then(res => {
                // console.log(res.data)
                $('.app-loader').hide();
                if(res.data.type == 'success'){
                    this.productsList = res.data.productsList;
                }else {
                    $.notify(res.data.message, res.data.status);
                }
                this.clearForm();
            })
            .catch(err => {
                console.log(err);
            });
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
                axios.post('/mcontrading/sales/sales-po', this.fields)
                .then(res => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message, res.data.status);
                    this.dialog = false;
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
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
.select-data > .vs__dropdown-toggle > .vs__selected-options > .vs__search{
        height: 34px !important;
    }
    .select-search-group {
    height: 45px;
}
    .tabel-hader{
        text-align: center;
        background: rgb(8 155 171);
        color: #fff;
        border: 1px solid #0899a9;
    }
    .entry-control {
        height: 40px;
        line-height: 40px;
    }
    .lh-add{
        line-height:20px;
    }
    ul.vs__dropdown-menu {
       z-index: 1111 !important;
    }
    .bg-custom {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
    }
    .vs__search{
        height: 34px !important;
    }
    .input-group-adjust{
        width: auto;
    }
    .vs__search{
        height: 34px !important;
    }
    .vs__search, .vs__search:focus{
        height: 34px !important;
    }
    @media (max-width: 479px) {
        .right-modal-width {
            width: 93% !important;
        }
        .input-group-adjust{
            width: 105px;
        }
    }

    
</style>
