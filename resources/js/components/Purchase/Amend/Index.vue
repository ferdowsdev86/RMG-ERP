<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <form>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-borderless table-sm w-100">
                                    <tbody>
                                        <tr>
                                            <th>Unit</th>
                                            <td>{{ fields.unit_name }}</td>
                                            <th>Project Name</th>
                                            <td>{{ fields.project_name }}</td>
                                            <th>Reference No.</th>
                                            <td colspan="3">{{ fields.reference_no }}</td>
                                            <td v-if="fields.amends[amend_index].id && parseInt(fields.amends[amend_index].approval_status) === 5">
                                                <a :href="`/pms/billing-audit/po-invoice-print/${fields.amends[amend_index].po_id}?amend_id=${fields.amends[amend_index].id}`" target="_blank" class="btn btn-sm btn-danger"><i class="fa fa-file-pdf-o"></i></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Start :: PO Amend -->
                            <div class="row">
                                <div class="col form-horizontal">
                                    <div class="panel-heading">
                                        <h6>Amend List</h6>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-11">
                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                <li v-for="(item, k) in fields.amends" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                    <a @click="amend_index = k" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                        :href="'#tab_' + item.amend_no" :class="k === amend_index ? 'active' : ''">
                                                        <i class="green ace-icon fa fa-list bigger-120"></i>
                                                        Amend:
                                                        <span style="font-weight: 600;">{{ item.amend_no }}</span> <i class="fa" :class="parseInt(item.lock_status)===1 ? 'fa-lock text-danger' : 'fa-unlock text-danger'"></i>
                                                    </a>
                                                    <button v-if="k !== 0 && k === (fields.amends.length - 1) && [0,3,6].includes(parseInt(item.approval_status))" type="button" class="btn btn-danger btn-sm" @click="removeAmend(k)" :title="`Remove Amend: ${item.amend_no}`" style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i class="fa fa-close"></i></button>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-1 text-right">
                                            <button type="button" class="btn btn-success btn-sm" @click="addMoreAmend()" title="Add More Amend"><i class="fa fa-plus-circle"></i></button>
                                        </div>
                                        <hr />
                                        <div class="col-md-12">
                                            <div class="tabbable">
                                                <div class="tab-content no-border">
                                                    <div v-for="(amend, k) in fields.amends" :key="k" :id="'tab_' + amend.amend_no" class="tab-pane" :class="k === amend_index ? ' in active' : ''">
                                                        <div class="panel-body p-0">
                                                            <div class="row">
                                                                <div class="col-md-2 pb-0 text-right" style="padding-top:20px;">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" v-model="amend.amend_date" :id="`amend_date_${k}`" class="form-control">
                                                                        <label :for="`amend_date_${k}`">Amend Date</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-10 pb-0 " style="padding-top:20px;">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="text" v-model="amend.remarks" :id="`remarks_${k}`" class="form-control">
                                                                        <label :for="`remarks_${k}`">Remarks</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 table-responsive" style="height:500px;">
                                                                    <table class="table table-bordered table-sm m-0 p-0 w-100">
                                                                        <thead>
                                                                            <tr>
                                                                                <th class="sticky-head bg-primary text-center">
                                                                                    <div class="custom-control custom-checkbox">
                                                                                        <input type="checkbox" class="custom-control-input" id="select_all" v-model="checkAll" @click="select_all(k)">
                                                                                        <label class="custom-control-label" for="select_all"></label>
                                                                                    </div>
                                                                                </th>
                                                                                <th class="sticky-head bg-primary text-center" v-if="parseInt(amend.lock_status) === 0 && [0,3,6].includes(parseInt(amend.approval_status))"></th>
                                                                                <th class="sticky-head bg-primary text-center">SL</th>
                                                                                <th class="sticky-head bg-primary text-center">Product</th>
                                                                                <th class="sticky-head bg-primary text-center">UOM</th>
                                                                                <th class="sticky-head bg-primary text-center">Unit Price</th>
                                                                                <th class="sticky-head bg-primary text-center">Qty</th>
                                                                                <th class="sticky-head bg-primary text-center">Unit Total</th>
                                                                                <th class="sticky-head bg-primary text-center">Discount (%)</th>
                                                                                <th class="sticky-head bg-primary text-center">Discount</th>
                                                                                <th class="sticky-head bg-primary text-center">Vat (%)</th>
                                                                                <th class="sticky-head bg-primary text-center">Vat</th>
                                                                                <th class="sticky-head bg-primary text-center">Total</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr v-for="(product,l) in amend.products" :key="l">
                                                                                <template v-if="parseInt(amend.lock_status)===1">
                                                                                    <td class="text-center">
                                                                                        <div class="custom-control custom-checkbox">
                                                                                            <input type="checkbox" class="custom-control-input" :id="`${amend.amend_no}_product_${product.product_id}`" @change="select_single_item(k)" v-model="selectedProducts" :value="product">
                                                                                            <label class="custom-control-label" :for="`${amend.amend_no}_product_${product.product_id}`"></label>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="text-center" v-if="parseInt(amend.lock_status) === 0 && [0,3,6].includes(parseInt(amend.approval_status))"><button type="button"
                                                                                        class="btn btn-sm btn-outline-danger"
                                                                                        @click="removeProduct(product,l,k)"><i
                                                                                            class="fa fa-trash"></i></button>
                                                                                    </td>
                                                                                    <td>{{ l+1 }}</td>
                                                                                    <td>{{ product.product_name }}</td>
                                                                                    <td class="text-center">{{ product.product_unit_id ? attributes.uoms[product.product_unit_id] : null }}</td>
                                                                                    <td class="text-right">{{product.unit_price}}</td>
                                                                                    <td class="text-center">{{product.qty}}</td>
                                                                                    <td class="text-right">{{product.sub_total_price}}</td>
                                                                                    <td class="text-right">{{product.discount_percentage}}</td>
                                                                                    <td class="text-right">{{product.discount}}</td>
                                                                                    <td class="text-right">{{product.vat_percentage}}</td>
                                                                                    <td class="text-right">{{product.vat}}</td>
                                                                                    <td class="text-right">{{product.total_price}}</td>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <td class="text-center">
                                                                                        <div class="custom-control custom-checkbox">
                                                                                            <input type="checkbox" class="custom-control-input" :id="`${amend.amend_no}_product_${product.product_id}`" @change="select_single_item(k)" v-model="selectedProducts" :value="product">
                                                                                            <label class="custom-control-label" :for="`${amend.amend_no}_product_${product.product_id}`"></label>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="text-center"><button type="button"
                                                                                        class="btn btn-sm btn-outline-danger"
                                                                                        @click="removeProduct(l,k)"><i
                                                                                            class="fa fa-trash"></i></button>
                                                                                    </td>
                                                                                    <td>{{ l+1 }}</td>
                                                                                    <td v-if="product.id">{{ product.product_name }}</td>
                                                                                    <td v-else>
                                                                                        <v-select v-model="product.product_id"
                                                                                            @input="setProductInfo(product,l)" :options="product_list"
                                                                                            label="name" :reduce="(product) =>product.id" style="width:400px;" :id="`${k}_product_id_${l}`" placeholder="Search product. ...">
                                                                                            <template slot="no-options">
                                                                                                Type to search product ...
                                                                                            </template>
                                                                                        </v-select>
                                                                                    </td>
                                                                                    <td>{{ product.product_unit_id ? attributes.uoms[product.product_unit_id] : null }}</td>
                                                                                    <td><input type="number" min="0" v-model="product.unit_price" @input="calculateRow(product,k)" class="form-control text-right" :id="`unit_price_${l}`" /></td>
                                                                                    <td><input type="number" min="0" v-model="product.qty" @input="calculateRow(product,k)" class="form-control text-center" :id="`qty_${l}`" /></td>
                                                                                    <td class="text-right">{{ product.sub_total_price }}</td>
                                                                                    <td><input type="number" min="0" v-model="product.discount_percentage" @input="calculateRow(product,k)" class="form-control text-right" :id="`discount_percentage_${l}`" /></td>
                                                                                    <td>{{product.discount}}</td>
                                                                                    <td><input type="number" min="0" v-model="product.vat_percentage" @input="calculateRow(product,k)" class="form-control text-right" :id="`vat_percentage_${l}`" /></td>
                                                                                    <td>{{product.vat}}</td>
                                                                                    <td><input type="number" min="0" v-model="product.total_price" class="form-control text-right" :id="`total_price_${l}`" /></td>
                                                                                </template>
                                                                            </tr>
                                                                            <tr>
                                                                                <td><button v-if="parseInt(amend.lock_status)!==1" type="button" class="btn btn-sm btn-outline-success" @click="AddMoreProduct(amend)"><i class="fa fa-plus-square"></i></button></td>
                                                                                <td :colspan="parseInt(amend.lock_status) === 0 ? 6 : 5" class="text-right"><b>Total</b></td>
                                                                                <td class="text-right"><b>{{ amend.total_price }}</b></td>
                                                                                <td></td>
                                                                                <td class="text-right"><b>{{ amend.discount }}</b></td>
                                                                                <td></td>
                                                                                <td class="text-right"><b>{{ amend.vat }}</b></td>
                                                                                <td class="text-right"><b>{{ amend.gross_price }}</b></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pt-3 text-right">
                                            <button type="button" class="btn btn-sm btn-outline-primary" @click="save(1)" :disabled="btnDisable"><i class="fa" :class="btnLoader && btnIndex === 1 ? 'fa-spinner fa-spin' : 'fa-save'"></i>Save Only</button>
                                            <button type="button" class="btn btn-sm btn-outline-primary" @click="save(2)" :disabled="btnDisable"><i class="fa" :class="btnLoader && btnIndex === 2 ? 'fa-spinner fa-spin' : 'fa-save'"></i>Save & Send For Approval</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End :: PO Amend -->


                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    name:'PMSProductStockUpdate',
    components:{},
    data() {
        return {
            searchBtnDisable:false,
            searchBtnLoader:false,
            btnDisable:false,
            btnLoader:false,
            btnIndex:null,
            amend_index:null,
            checkAll:false,
            selectedProducts:[],
            product_list:[],
            fields:{
                id:null,
                reference_no:null,
                unit_name:null,
                unit_id:null,
                project_id:null,
                project_name:null,
                amends:[]
            },
            product_list:[],
            search_params:{
                category_name:null,
                sub_category_name:null,
                name:null,
                attributes:null
            },
            total_page:0,
            current_page:0,
            total_page:0,
            current_page:0,
            total_products:0,
            showing_per_page:[50,100,200,300,400,500,600,700,800,900,1000,'All'],
            per_page:50
        };
    },
    props: ['attributes'],
    created() {
        this.fields = {
            id:this.attributes.purchase_order.id,
            reference_no:this.attributes.purchase_order.reference_no,
            unit_name:this.attributes.purchase_order.unit?.hr_unit_name,
            unit_id:this.attributes.purchase_order.hr_unit_id,
            project_id:this.attributes.purchase_order.project_id,
            project_name:this.attributes.purchase_order.project?.name,
            amends:this.attributes.purchase_order_amends
        };
        this.amend_index=0;
        this.fetchProducts();
    },
    computed:{
        filteredProducts() {
            return this.product_list.filter(item => {
                return Object.entries(this.search_params).every(([key, conditionValue]) => {
                    if (!conditionValue || conditionValue.trim() === '') return true;
                    return (item[key] || '').toString().toLowerCase().includes(conditionValue.toLowerCase().trim());
                });
            });
        },
        productList() {
            const products = this.filteredProducts;
            this.total_products = products.length;

            if (this.per_page === 'All') return products;

            const paginatedProducts = _.chunk(products, this.per_page);
            this.total_page = paginatedProducts.length;
            if (this.current_page >= this.total_page) this.current_page = 0;

            return paginatedProducts[this.current_page] || [];
        }
    },


    methods: {
        select_all(index)
        {
            this.checkAll = !this.checkAll;
            this.selectedProducts = this.checkAll === true ? this.fields.amends[index].products : [];
        },
        select_single_item(index)
        {
            this.checkAll =  this.selectedProducts.length === this.fields.amends[index].products ? true : false;
        },
        removeProduct(product_index,amend_index)
        {
            this.fields.amends[amend_index].products.splice(product_index,1);
        },
        removeAmend(index)
        {
            this.fields.amends.splice(index,1);
            this.amend_index = this.fields.amends.length - 1;
        },
        addMoreAmend()
        {

                const total_amend = this.fields.amends.length;
                if(parseInt(this.fields.amends[total_amend-1].lock_status) !== 1)
                {
                    this.fields.amends[total_amend-1].lock_status = 1;
                }

                this.fields.amends.push({
                    id:null,
                    po_id:this.fields.amends[total_amend-1].po_id,
                    amend_no:this.fields.amends.length,
                    lock_status:0,
                    total_price:0,
                    discount_percentage:0,
                    discount:0,
                    vat_percentage:0,
                    vat:0,
                    gross_price:0,
                    amend_date:moment().format('YYYY-MM-DD'),
                    approval_status:0,
                    products: this.selectedProducts.length > 0 ? JSON.parse(JSON.stringify(this.selectedProducts)) : []
                });
                this.checkAll = false;
                this.selectedProducts = [];
                this.amend_index = this.fields.amends.length - 1;
                this.calculateTotal(this.amend_index);

        },
        calculateTotal(index)
        {
            this.fields.amends[index].total_price = this.fields.amends[index].products.reduce((total,{sub_total_price}) => parseFloat(total) + parseFloat(sub_total_price||0),0);
            this.fields.amends[index].discount = this.fields.amends[index].products.reduce((total,{discount}) => parseFloat(total) + parseFloat(discount||0),0);
            this.fields.amends[index].vat = this.fields.amends[index].products.reduce((total,{vat}) => parseFloat(total) + parseFloat(vat||0),0);
            this.fields.amends[index].gross_price = this.fields.amends[index].products.reduce((total,{total_price}) => parseFloat(total) + parseFloat(total_price||0),0);
        },
        calculateRow(product,amend_index)
        {
            product.sub_total_price = (parseFloat(product.unit_price||0) * parseFloat(product.qty||0)).toFixed(2);
            product.discount = parseFloat(product.discount_percentage) > 0 ? ((parseFloat(product.sub_total_price) * (parseFloat(product.discount_percentage||0)/100))).toFixed(2) : 0;
            const after_discount_subtotal = parseFloat(product.sub_total_price||0) - parseFloat(product.discount||0);
            product.vat = parseFloat(product.vat_percentage) > 0 ? ((parseFloat(after_discount_subtotal) * (parseFloat(product.vat_percentage||0)/100))).toFixed(2) : 0;
            product.total_price = (parseFloat(after_discount_subtotal||0) + parseFloat(product.vat||0)).toFixed(2);
            this.calculateTotal(this.amend_index);
        },
        async fetchProducts() {
            this.product_list      = [];
            await axios.post(`/accounting/product-coa-list`,{show_all:true})
                .then((res) => {
                    if(res.data.status === 'success')
                    {
                        this.product_list = res.data.product_data;
                    }else{
                        $.notify(res.data.message,res.data.status);
                    }
                })
                .catch((error) => {
                    this.errors = true;
                });
        },
        AddMoreProduct(amend)
        {
            amend.products.push({
                id:null,
                po_amend_id:amend.id,
                po_id:amend.po_id,
                product_id:null,
                product_unit_id:null,
                product_name:null,
                unit_price:null,
                qty:null,
                sub_total_price:null,
                discount_percentage:null,
                discount:null,
                vat_percentage:null,
                vat:null,
                total_price:null,
                inventory_account_id:null,
                cwip_asset_account_id:null,
                coa_type:null
            });
        },
        setProductInfo(product,l)
        {
            const productData = this.product_list.find(item => parseInt(item.id) === parseInt(product.product_id));
            product.product_unit_id = productData.product_unit_id;
            product.product_name = productData.name;
            product.inventory_account_id = productData.inventory_account_id;
            product.cwip_asset_account_id = productData.cwip_asset_account_id;
            product.coa_type = productData.inventory_account_id ? 1 : 2;
        },
        async save(index)
        {
            this.errors = {};
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            let dateCounter = 0;
            let productCounter = 0;
            this.fields.amends.forEach(item => {
                if(!item.amend_date)
                {
                    dateCounter++;
                }
                if(item.products.length === 0)
                {
                    productCounter++;
                }
            });
            if(dateCounter > 0){
                flag = true;
                $.notify('Amend date is required','error');
            }
            if(productCounter > 0){
                flag = true;
                $.notify('Amend product is required','error');
            }

            if(!flag)
            {
                this.btnDisable = this.btnLoader = true;
                this.btnIndex = index;
                this.fields.products = this.product_list;
                this.fields.type = index;
                await axios
                .post('/pms/purchase/amend/update', this.fields)
                .then((res) => {
                    this.btnDisable = this.btnLoader = false;
                    this.btnIndex = null;
                    $.notify(res.data.message,res.data.status);
                    window.location.reload();
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        },
    }
}
</script>

<style scoped>
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #089bab;
}
.sticky-head2{
    position: sticky;
    top: 25px;
    z-index: 999;
    background: #fff;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 999;
    background: #fff;
}
</style>
