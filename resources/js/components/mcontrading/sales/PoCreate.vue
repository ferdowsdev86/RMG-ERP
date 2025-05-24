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
                            <div class="col-sm-3 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                        <v-select  class="select-data sales-pos" id="Warehouse" v-model="fields.warehouse_id"
                                            :options="attributes.warehouse_list"
                                            label="name" :reduce="(warehouse) => warehouse.id"
                                            placeholder="Select Warehouse Name"
                                        ></v-select>
                                        <label for="Warehouse">Warehouse</label>
                                </div>
                            </div>
                             <div class="col-sm-3 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                     <v-select  class="select-data sales-pos" id="categorie" v-model="fields.category_id"
                                            :options="attributes.categoriesList"
                                            label="name" :reduce="(categorie) => categorie.id"
                                            placeholder="Select Warehouse Name"
                                    ></v-select>
                                    <label for="categorie">Categories</label>
                                </div>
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
                                    <v-select  class="select-data sales-pos" id="productsList" v-model="fields.product_id"
                                            :options="attributes.productsList"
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
                                            <th style="width: 2%;">Unit Price</th>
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
                                            <!-- <td class="text-right">{{ p.unit_price }}</td> -->
                                            <td class="text-right">
                                                <input type="text" v-model="p.unit_price" @change="amountCalculation(p)" class="form-control text-right" />
                                            </td>
                                            <td class="text-center">
                                                <input type="text" v-model="p.po_qty" @change="amountCalculation(p)" class="form-control text-center" />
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

        </div>
           

            <!-- <div class="panel panel-info">
                <div class="panel-body p-1" style="min-height:250px;" >
                    <div class="row mx-1" style="overflow-x:scroll;">
                        <div class="col-md-12 px-0">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                  <thead>
                                    <tr class="bg-primary sticky-top">
                                        
                                        <th width="12%" class="text-center bg-custom">
                                            Style <br>
                                            Order no
                                        </th>
                                        <th nowrap class="text-center bg-custom">
                                            Color Name <br>
                                            Color Qty
                                        </th>
                                        <th class="text-center bg-custom">Cutting Qty</th>
                                        <th class="text-center bg-custom">Sewing Qty</th>
                                        <th class="text-center bg-custom">Wash Send</th>
                                        <th class="text-center bg-custom">Wash Receive</th>
                                        <th class="text-center bg-custom">Finish Qty</th>
                                        <th class="text-center bg-custom">Packing Qty</th>
                                        <th class="text-center bg-custom">Ship Qty</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    
                                    <tr v-for="(item, index) in result_data" :key="index">
                                        
                                        <td class="bg-custom">
                                            <a class="nowrap" data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">{{ item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}</a> <br>
                                            {{ item.mr_order_code }}
                                        </td>
                                        <td class="bg-custom">
                                            <span class="nowrap">
                                                {{
                                                  (attributes.color_list[item.clr_id] || '').length >= 10
                                                    ? (attributes.color_list[item.clr_id] || '').substring(0, 10) + '..'
                                                    : attributes.color_list[item.clr_id]
                                                }}
                                              </span>
                                              <br>
                                              {{ item.clr_qty }}
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.cutting_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_cutting }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.sewing_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_sewing }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.wash_send" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_wash_send }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.wash_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_wash_prod }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.finish_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_finish }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.packing_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_packing }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3 input-group-adjust">
                                              <input v-model="item.ship_qty" type="number" class="form-control entry-control">
                                              <span class="input-group-text">{{ item.total_ship }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="result_data.length === 0">
                                      <td colspan="10"><h4 class="text-center">No records found, please add a new one.</h4></td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                            
                        </div>
                        
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="action_but_section pb-2">
                        <div v-if="result_data.length > 0">
                            <button type="button" class="btn btn-outline-primary pull-right" @click="saveProd">
                                <i class="fa fa-save"></i> Save
                            </button>
                        </div>
                    </div>
                </div>
            </div> -->
            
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
            btnDisable:false,
            buttonType:'Add',
            btnLoader:false,
            base_url: window.location.origin,
            pageLoader: false,
            resultLoader: false,
            loader: false,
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
            return this.attributes.productsList.find(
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
        var now = moment(new Date());
        this.fields.po_date = moment(now).format('YYYY-MM-DD');
    },
    methods: {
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
            // প্রথমে টোটাল এমাউন্ট রিসেট করুন
            this.fields.total_amount = 0;

            // টোটাল প্রাইসগুলো যোগ করুন
            this.fields.products.forEach(p => {
                this.fields.total_amount += parseFloat(p.total_price) || 0;
            });

            // ডিসকাউন্ট ও ভ্যাট হিসাব করুন
            this.fields.discount_amount = (this.fields.total_amount * (this.fields.discount || 0)) / 100;
            this.fields.vat_amount = (this.fields.total_amount * (this.fields.vat || 0)) / 100;

            // নেট এমাউন্ট হিসাব করুন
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
                axios.post('/mcontrading/po-sales/po-store', this.fields)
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
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
.select-data > .vs__dropdown-toggle > .vs__selected-options > .vs__search{
        height: 34px !important;
    }
</style>
<style scoped>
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
