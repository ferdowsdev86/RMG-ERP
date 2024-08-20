<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <form>
                        <div class="row">
                            <div class="col-md-12 d-flex pb-3">
                                <div class="col-md-6" style="display: flex;align-items: center;">
                                    <b>Showing Products </b>
                                                        <v-select v-model="per_page" style="z-index: 99999 !important;width:100px;"
                                                                :options="Object.values(showing_per_page)" id="per_page"
                                                                placeholder="Select Please...">
                                                            </v-select>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="button" class="btn btn-sm btn-outline-primary" @click="save()" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>Save</button>
                                </div>
                            </div>
                            <div class="col-md-12 table-responsive" style="height:70vh;overflow-y:scroll;">
                                <table class="table table-bordered table-sm m-0 p-0">
                                    <thead>
                                        <tr>
                                            <th class="sticky-head bg-primary text-center" style="width:20px;">SL</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 130px;">Category</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 130px;">Sub Category</th>
                                            <th class="sticky-head bg-primary text-center">Product</th>
                                            <th class="sticky-head bg-primary text-center">Stock UOM</th>
                                            <th class="sticky-head bg-primary text-center">Inventory Acc. Head</th>
                                            <th class="sticky-head bg-primary text-center">CWIP Acc. Head</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="sticky-head2">
                                            <td style="width:20px;"></td>
                                            <td><input type="text" style="height: 25px !important;width: 130px;" class="form-control" v-model="search_params.category_name"></td>
                                            <td><input type="text" style="height: 25px !important;width: 130px;" class="form-control" v-model="search_params.sub_category_name"></td>
                                            <td><input type="text" style="height: 25px !important;" class="form-control" v-model="search_params.name"></td>
                                            <td></td>
                                            <td>
                                                <v-select v-model="inventory_account_id"
                                                    :options="Object.values(attributes.coa_list)" id="inventory_account_id" label="value"
                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                    placeholder="Select Please...">
                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select v-model="cwip_asset_account_id"
                                                    :options="Object.values(attributes.coa_list)" id="cwip_asset_account_id" label="value"
                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                    placeholder="Select Please...">
                                                </v-select>
                                            </td>

                                        </tr>
                                        <template v-if="searchBtnLoader">
                                            <tr><td colspan="7" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td></tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="productList.length > 0">
                                                <template v-for="(item,i) in productList">
                                                    <tr :key="i">
                                                        <td class="text-center" style="font-size: 10px;width:20px;">{{ parseInt(current_page*per_page)+parseInt(i+1) }}</td>
                                                        <!-- <td class="text-center" style="font-size: 10px;">{{ (i*100)+(j+1) }}</td> -->
                                                        <td style="font-size: 10px;width: 130px;" class="text-center">{{ item.category_name }}</td>
                                                        <td style="font-size: 10px;width: 130px;" class="text-center">{{ item.sub_category_name }}</td>
                                                        <td style="white-space: nowrap;font-size: 10px;overflow: hidden;text-overflow: ellipsis;max-width: 200px;" :title="item.name">{{ item.name }}</td>
                                                        <td style="font-size: 10px;text-align: center;">{{ item.uom }}</td>
                                                        <td class="text-center">
                                                            <v-select v-model="item.inventory_account_id"
                                                                :options="Object.values(attributes.coa_list)" :id="`inventory_account_id_${i}`" label="value"
                                                                :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                placeholder="Select Please...">
                                                            </v-select>
                                                        </td>
                                                        <td class="text-center">
                                                            <v-select v-model="item.cwip_asset_account_id"
                                                                :options="Object.values(attributes.coa_list)" :id="`cwip_asset_account_id_${i}`" label="value"
                                                                :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                placeholder="Select Please...">
                                                            </v-select>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <tr><td colspan="7"></td></tr>
                                            </template>
                                            <tr v-if="productList.length > 0" class="sticky-footer">
                                                <td colspan="3">
                                                    <b style="text-align: left;">Total Products {{ total_products }}</b>


                                                </td>
                                                <td colspan="4" class="text-right">
                                                    <b style="text-align: left;margin-right: 5px;">Total Page {{ total_page }}</b>
                                                    <button type="button" class="btn btn-sm" :class="current_page === 0 ? 'btn-outline-secondary' : 'btn-outline-warning'"  @click="current_page--" :disabled="current_page === 0"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i> Prev</button>
                                                    <button type="button" class="btn btn-sm" :class="total_page !== 0 && current_page === (parseInt(total_page) - 1) ? 'btn-outline-secondary' : 'btn-outline-warning'" @click="current_page++" :disabled="total_page !== 0 && current_page === (parseInt(total_page) - 1)">Next <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                                                    <b style="text-align: right;margin-left: 5px;">Showing Page {{ parseInt(current_page) + 1 }}</b>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>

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
            total_page:0,
            current_page:0,
            total_products:0,
            showing_per_page:[100,200,500],
            per_page:100
        };
    },
    props: ['attributes'],
    created() {
        this.fetchProducts();
    },
    computed:{
        productList()
        {

            if (this.product_list.length > 0) {
                let products = this.product_list.filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                        if (value) {
                            return value.trim() !== ''
                        }
                        return false;
                    });
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue && conditionValue.trim() === '') {
                            return true;
                        }
                        return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
                    });
                });

                const product_data = products.length > 0 ?  (this.per_page !== 'All' ? _.chunk(products,this.per_page) : products) : [];
                this.total_products = products.length;
                this.total_page = product_data.length;
                this.current_page = this.total_page === 1 ? 0 : ((this.total_page - 1) < this.current_page ? 0 : this.current_page);
                return products.length > 0 ? (this.per_page !== 'All' ? product_data[this.current_page] : product_data) : [];
            }
            return [];
        }
    },


    methods: {
        setValue(item)
        {
            item.status = true;
        },
        async fetchProducts() {
            this.product_list      = [];
            this.searchBtnLoader   = true;
            await axios.post(`/accounting/product-coa-list`)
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
            if(this.product_list.length === 0){
                flag = true;
                $.notify('Products is required','error');
            }
            if(!flag)
            {
                this.btnDisable = this.btnLoader = true;
                await axios
                .post('/accounting/product-coa-update', this.product_list)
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
