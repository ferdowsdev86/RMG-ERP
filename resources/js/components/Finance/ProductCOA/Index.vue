<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <form>
                        <div class="row">
                            <div class="col-md-12 d-flex pb-3">
                                <div class="col-md-1">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="per_page"
                                                :options="Object.values(showing_per_page)" id="per_page"
                                                placeholder="Select Please...">
                                        </v-select>
                                        <label class="per_page">Show</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group has-float-label">
                                        <input type="text" id="category" class="form-control" v-model="search_params.category_name">
                                        <label for="category">Category</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group has-float-label">
                                        <input type="text" id="sub_category" class="form-control" v-model="search_params.sub_category_name">
                                        <label for="sub_category">Sub Category</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group has-float-label">
                                        <input type="text" id="product_name" class="form-control" v-model="search_params.name">
                                        <label for="product_name">Product</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="show_ledger" v-model="show_all" @change="fetchProducts" />
                                        <label class="custom-control-label" for="show_ledger" style="padding-left: 15px;font-weight: bold;"> Show All Product</label>
                                    </div>
                                </div>
                                <div class="col-md-2 text-right">
                                    <button type="button" class="btn btn-sm btn-outline-danger" @click="refresh()"><i class="fa fa-undo"></i>Refresh</button>
                                    <button type="button" v-if="productList.flatMap(chunk => chunk).filter(item => item.status).length > 0" class="btn btn-sm btn-outline-primary ml-3" @click="save()" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>Save</button>
                                </div>
                            </div>
                            <div class="col-md-12 table-responsive p-0" style="height:70vh;overflow-y:scroll;">
                                <table class="table table-bordered table-sm m-0 p-0" style="widows: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="sticky-head bg-primary text-center" style="width:20px;">SL</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 130px;">Category</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 130px;">Sub Category</th>
                                            <th class="sticky-head bg-primary text-center">Product</th>
                                            <th class="sticky-head bg-primary text-center">UOM</th>
                                            <th class="sticky-head bg-primary text-center">Inventory/Expense Ledger</th>
                                            <th class="sticky-head bg-primary text-center">CWIP/Asset Ledger</th>
                                            <th class="sticky-head bg-primary text-center">Asset Dep./Expense Ledger</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <template v-if="searchBtnLoader">
                                            <tr><td colspan="11" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td></tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="productList.length > 0">
                                                <template v-for="(item,i) in productList">
                                                    <tr :key="i" :class="!item.inventory_account_id && !item.expense_account_id && !item.cwip_asset_account_id ? '' : 'table-success'">
                                                        <td class="text-center" style="font-size: 11px;width:20px;">{{ parseInt(current_page*per_page)+parseInt(i+1) }}</td>
                                                        <td style="font-size: 11px;white-space:nowrap;width: 130px;" class="text-center">{{ item.category_name }}</td>
                                                        <td style="font-size: 11px;white-space:nowrap;width: 130px;" class="text-center">{{ item.sub_category_name }}</td>
                                                        <td style="font-size: 11px;white-space:nowrap;word-wrap: break-word; word-break: break-word;width: 250px !important;" :title="item.name">
                                                            {{ item.name }}<br><small><strong style="font-size: 11px;">Code: </strong> {{ item.sku }}</small>
                                                        </td>
                                                        <td style="font-size: 11px;text-align: center;">{{ item.uom }}</td>
                                                        <td class="text-center">
                                                            <div class="col-md-12 pt-3">
                                                                <div class="form-group has-float-label">
                                                                    <v-select v-model="item.inventory_account_id"
                                                                        :options="Object.values(attributes.coa_list)" style="width:350px;" :id="`inventory_account_id_${i}`" label="value"
                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable" @input="() => item.status = true"
                                                                        placeholder="Select Please...">
                                                                    </v-select>
                                                                    <label :for="`inventory_account_id_${i}`"><i class="fa fa-check-circle text-success" v-if="item.inventory_account_id"></i> <i v-else class="fa fa-warning text-danger"></i> Inventory Head</label>
                                                                </div>

                                                                <div class="form-group has-float-label">
                                                                    <v-select v-model="item.expense_account_id"
                                                                        :options="Object.values(attributes.coa_list)" style="width:350px;" :id="`expense_account_id_${i}`" label="value"
                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable" @input="() => item.status = true"
                                                                        placeholder="Select Please...">
                                                                    </v-select>
                                                                    <label :for="`expense_account_id_${i}`"><i class="fa fa-check-circle text-success" v-if="item.expense_account_id"></i> <i v-else class="fa fa-warning text-danger"></i> Expense Head</label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="col-md-12 pt-3">
                                                                <div class="form-group has-float-label">
                                                                    <v-select v-model="item.cwip_asset_account_id"
                                                                        :options="Object.values(attributes.coa_list)" style="width:350px;" :id="`cwip_asset_account_id_${i}`" label="value"
                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable" @input="() => item.status = true"
                                                                        placeholder="Select Please...">
                                                                    </v-select>
                                                                    <label :for="`cwip_asset_account_id_${i}`"><i class="fa fa-check-circle text-success" v-if="item.cwip_asset_account_id"></i> <i v-else class="fa fa-warning text-danger"></i> CWIP Head</label>
                                                                </div>

                                                                <div class="form-group has-float-label">
                                                                    <v-select v-model="item.asset_account_id"
                                                                        :options="Object.values(attributes.coa_list)" style="width:350px;" :id="`asset_account_id_${i}`" label="value"
                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable" @input="() => item.status = true"
                                                                        placeholder="Select Please...">
                                                                    </v-select>
                                                                    <label :for="`asset_account_id_${i}`"><i class="fa fa-check-circle text-success" v-if="item.asset_account_id"></i> <i v-else class="fa fa-warning text-danger"></i> Asset Head</label>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td class="text-center">
                                                            <div class="col-md-12 pt-3">
                                                                <div class="form-group has-float-label">
                                                                    <v-select v-model="item.asset_acc_dep_account_id"
                                                                        :options="Object.values(attributes.coa_list)" style="width:350px;" :id="`asset_acc_dep_account_id_${i}`" label="value"
                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable" @input="() => item.status = true"
                                                                        placeholder="Select Please...">
                                                                    </v-select>
                                                                    <label :for="`asset_acc_dep_account_id_${i}`"><i class="fa fa-check-circle text-success" v-if="item.asset_acc_dep_account_id"></i> <i v-else class="fa fa-warning text-danger"></i> Asset Dep. Head</label>
                                                                </div>

                                                                <div class="form-group has-float-label">
                                                                    <v-select v-model="item.asset_dep_exp_account_id"
                                                                        :options="Object.values(attributes.coa_list)" :id="`asset_dep_exp_account_id_${i}`" label="value"
                                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable" @input="() => item.status = true"
                                                                        placeholder="Select Please...">
                                                                    </v-select>
                                                                    <label :for="`asset_dep_exp_account_id_${i}`"><i class="fa fa-check-circle text-success" v-if="item.asset_dep_exp_account_id"></i> <i v-else class="fa fa-warning text-danger"></i> Asset Dep. Expense Head</label>
                                                                </div>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <tr><td colspan="11"></td></tr>
                                            </template>

                                        </template>
                                    </tbody>
                                </table>

                            </div>
                            <div class="col-md-12 d-flex justify-content-between pt-3" v-if="productList.length > 0">
                                <div class="col-md-6">
                                    <b>Total Products: {{ total_products }}</b>
                                </div>
                                <div class="col-md-6 text-right">
                                    <b style="text-align: left;margin-right: 5px;">Total Page: {{ total_page }}</b>
                                    <button type="button" class="btn btn-sm" :class="current_page === 0 ? 'btn-outline-secondary' : 'btn-outline-success'"  @click="current_page--" :disabled="current_page === 0"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i> Prev</button>
                                    <button type="button" class="btn btn-sm" :class="total_page !== 0 && current_page === (parseInt(total_page) - 1) ? 'btn-outline-secondary' : 'btn-outline-success'" @click="current_page++" :disabled="total_page !== 0 && current_page === (parseInt(total_page) - 1)">Next <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                                    <b style="text-align: right;margin-left: 5px;">Showing Page: {{ parseInt(current_page) + 1 }}</b>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    name:'ProductCOASetup',
    components:{},
    data() {
        return {
            searchBtnLoader:false,
            btnDisable:false,
            btnLoader:false,
            inventory_account_id:null,
            cwip_asset_account_id:null,
            product_list:[],
            search_params:{
                category_name:null,
                sub_category_name:null,
                name:null,
            },
            show_all:false,
            total_page:0,
            current_page:0,
            total_products:0,
            showing_per_page:[50,100,200,300,400,500,600,700,800,900,1000,'All'],
            per_page:50
        };
    },
    props: ['attributes'],
    created() {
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
        refresh() {
            this.search_params = {
                category_name:null,
                sub_category_name:null,
                name:null,
            };
            this.show_all = false;
            this.fetchProducts();
        },

        async fetchProducts() {
            this.product_list      = [];
            this.searchBtnLoader   = true;
            await axios.post(`/accounting/product-coa-list`,{show_all:this.show_all})
                .then((res) => {
                    this.searchBtnLoader  = false;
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

        async save()
        {
            this.errors = {};
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(this.product_list.flatMap(chunk => chunk).filter(item => item.status).length === 0){
                flag = true;
                $.notify('No updates were made','error');
            }
            if(!flag)
            {
                this.btnDisable = this.btnLoader = true;
                await axios
                .post('/accounting/product-coa-update', {products: this.product_list.flatMap(chunk => chunk).filter(item => item.status)})
                .then((res) => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    this.fetchProducts();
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
