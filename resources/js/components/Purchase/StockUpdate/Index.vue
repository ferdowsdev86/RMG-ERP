<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <form>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-4 col-sm-12 px-1 pt-0 pb-3">
                                        <div class="form-group has-float-label has-required">
                                            <v-select v-model="fields.hr_unit_id" :options="Object.values(attributes.units)"
                                            id="hr_unit_id" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Please" >
                                            </v-select>
                                            <label for="hr_unit_id">Unit</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12 px-1 pt-0 pb-3">
                                        <div class="form-group has-float-label has-requried">
                                            <v-select v-model="fields.warehouse_id"
                                                :options="Object.values(attributes.warehouses)" id="warehouse_id" label="name"
                                                :reduce="(wh) => wh.id" placeholder="Select Please...">
                                            </v-select>
                                            <label for="warehouse_id">Warehouse</label>
                                        </div>
                                    </div>
                                    <div class="col-md-1 text-left">
                                        <div class="form-group has-float-label">
                                            <button type="button" class="btn btn-sm btn-outline-success" @click="fetchProducts()" :disabled="searchBtnDisable"><i v-if="searchBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-search"></i>Search</button>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-right" v-if="productList.length > 0">
                                        <div class="form-group has-float-label">
                                            <button type="button" class="btn btn-sm btn-outline-primary" @click="save()" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 table-responsive" style="height:70vh;overflow-y:scroll;">
                                <table class="table table-bordered table-sm m-0 p-0">
                                    <thead>
                                        <tr>
                                            <th class="sticky-head bg-primary text-center">SL</th>
                                            <th class="sticky-head bg-primary text-center">Category</th>
                                            <th class="sticky-head bg-primary text-center">Sub Category</th>
                                            <th class="sticky-head bg-primary text-center">Product</th>
                                            <th class="sticky-head bg-primary text-center">Attributes</th>
                                            <th class="sticky-head bg-primary text-center">Stock UOM</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 100px;">Stock Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="sticky-head2">
                                            <td></td>
                                            <td><input type="text" style="height: 25px !important;" class="form-control" v-model="search_params.category_name"></td>
                                            <td><input type="text" style="height: 25px !important;" class="form-control" v-model="search_params.sub_category_name"></td>
                                            <td><input type="text" style="height: 25px !important;" class="form-control" v-model="search_params.name"></td>
                                            <td><input type="text" style="height: 25px !important;" class="form-control" v-model="search_params.attributes"></td>
                                            <td colspan="2"></td>
                                        </tr>
                                        <template v-if="productList.length > 0">
                                            <template v-for="(item,i) in productList">
                                                <tr :key="i">
                                                    <td class="text-center" style="font-size: 10px;">{{ parseInt(current_page*100)+parseInt(i+1) }}</td>
                                                    <!-- <td class="text-center" style="font-size: 10px;">{{ (i*100)+(j+1) }}</td> -->
                                                    <td style="font-size: 10px;" class="text-center">{{ item.category_name }}</td>
                                                    <td style="font-size: 10px;" class="text-center">{{ item.sub_category_name }}</td>
                                                    <td style="white-space: nowrap;font-size: 10px;overflow: hidden;text-overflow: ellipsis;max-width: 200px;" :title="item.name">{{ item.name }}</td>
                                                    <td style="white-space: nowrap;font-size: 10px;overflow: hidden;text-overflow: ellipsis;max-width: 250px;" :title="item.attributes">{{ item.attributes }}</td>
                                                    <td style="font-size: 10px;text-align: center;">{{ item.uom }}</td>
                                                    <td class="text-center" style="width: 100px;">
                                                        <input type="text" class="form-control text-center" @keydown.enter="focusNext($event)" style="height: 25px !important;width: 100px;" @input="setValue(item)"  v-model="item.qty" :id="`qty_${i}`" min="0">
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <tr><td colspan="7"></td></tr>
                                        </template>
                                        <tr v-if="productList.length > 0" class="sticky-footer">
                                            <td colspan="2">
                                                <b style="text-align: left;">Total Products {{ product_list.length }}</b>
                                                <b style="text-align: right;float: right;">Showing Products {{ productList.length }}</b>

                                            </td>
                                            <td colspan="5" class="text-right">
                                                <b style="text-align: left;margin-right: 5px;">Total Page {{ total_page }}</b>
                                                <button type="button" class="btn btn-sm" :class="current_page === 0 ? 'btn-outline-secondary' : 'btn-outline-warning'"  @click="current_page--" :disabled="current_page === 0"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i> Prev</button>
                                                <button type="button" class="btn btn-sm" :class="total_page !== 0 && current_page === (parseInt(total_page) - 1) ? 'btn-outline-secondary' : 'btn-outline-warning'" @click="current_page++" :disabled="total_page !== 0 && current_page === (parseInt(total_page) - 1)">Next <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
                                                <b style="text-align: right;margin-left: 5px;">Showing Page {{ parseInt(current_page) + 1 }}</b>
                                            </td>
                                        </tr>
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
    name:'PMSProductStockUpdate',
    components:{},
    data() {
        return {
            searchBtnDisable:false,
            searchBtnLoader:false,
            btnDisable:false,
            btnLoader:false,
            fields:{
                hr_unit_id:null,
                warehouse_id:null,
                products:[]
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
        };
    },
    props: ['attributes'],
    created() {
        this.fields.hr_unit_id = this.attributes.units.length === 1 ? Object.values(this.attributes.units)[0].hr_unit_id : null;
        this.fields.warehouse_id = this.attributes.warehouses.length === 1 ? Object.values(this.attributes.warehouses)[0].id : null;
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
                const product_data =  _.chunk(products,100);
                this.total_page = product_data.length;
                this.current_page = this.total_page === 1 ? 0 : ((this.total_page - 1) < this.current_page ? 0 : this.current_page);
                return product_data[this.current_page];
            }
            return [];
        }
    },


    methods: {
        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                    inputs[index + 1].focus();
            }
        },
        setValue(item)
        {
            item.total_price = parseFloat(item.qty) > 0 ? (parseFloat(item.qty) * parseFloat(item.unit_price||0)) : 0;
            item.status = true;
        },
        async fetchProducts() {
            if (this.fields.hr_unit_id && this.fields.warehouse_id) {
                if(this.searchBtnDisable)
                {
                    return;
                }
                this.product_list      = [];
                this.searchBtnDisable  = this.searchBtnLoader   = true;
                await axios.post(`/pms/product-stock-list`,{hr_unit_id:this.fields.hr_unit_id,warehouse_id:this.fields.warehouse_id})
                    .then((res) => {
                        this.searchBtnDisable  = this.searchBtnLoader  = false;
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
            }
        },

        async save()
        {
            this.errors = {};
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.hr_unit_id)
            {
                flag = true;
                $.notify('Unit is required','error');
            }
            if(!this.fields.warehouse_id)
            {
                flag = true;
                $.notify('Warehouse is required','error');
            }
            if(this.product_list.length === 0){
                flag = true;
                $.notify('Products is required','error');
            }
            if(!flag)
            {
                this.btnDisable = this.btnLoader = true;
                this.fields.products = this.product_list;
                await axios
                .post('/pms/stock-update-data', this.fields)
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
