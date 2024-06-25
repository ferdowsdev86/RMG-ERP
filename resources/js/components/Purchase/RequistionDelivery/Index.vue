<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="fields.reference_no" class="form-control" readonly />
                                        <label for="amount_type">Requistion No.</label>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="fields.delivery_date" class="form-control" />
                                        <label for="employee_id">Delivery Date</label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.receiver_id" :options="users"
                                         id="receiver_id" label="name" :reduce="(user) => user.associate_id"
                                         placeholder="Select Please" @search="getUsers"  :filterable="true">
                                        </v-select>
                                        <label for="receiver_id">Received By</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="cost_center_id"
                                            :options="Object.values(attributes.cost_centers)" id="cost_center_id" label="value"
                                            :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                            placeholder="Select Please...">
                                        </v-select>
                                        <label for="cost_center_id">Cost Center</label>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group has-float-label">
                                        <button type="button" class="btn btn-sm btn-primary" @click="save()" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-circle"></i>Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-md-12" v-if="errors.length > 0">
                            <ul class="m-0" style="list-style: none;">
                                <li v-for="(error,i) in errors" :key="i" class="text-danger">{{error.message}}</li>
                            </ul>
                        </div> -->
                        <div class="col-md-12 table-responsive" style="height:70vh;overflow-y:scroll;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th class="sticky-head bg-primary" style="text-align:center;">SL</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Product</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Category</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Req. Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">PO Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">QC Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Prev. Del. Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;width: 100px;">Delivery Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Left Qty</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Warehouse</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Cost Center</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;">Sub Cost Center</th>
                                        <!-- <th class="sticky-head bg-primary" style="text-align:center;">Inventory/CWIP Acc. Head</th>

                                        <th class="sticky-head bg-primary" style="text-align:center;">COGS/Asset Acc. Head</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="fields.requisition_items.length > 0">
                                        <template v-for="(item,i) in fields.requisition_items">
                                            <tr :key="i+'_one'">
                                                <td class="text-center">{{ ++i }}</td>
                                                <td>{{ item.product_name }}</td>
                                                <td class="text-center">{{ item.category }}</td>
                                                <td class="text-center">{{ item.qty }}</td>
                                                <td class="text-center">{{ item.purchase_qty }}</td>
                                                <td class="text-center">{{ item.qc_qty }}</td>
                                                <td class="text-center">{{ item.delivery_qty }}</td>
                                                <td class="text-center">
                                                    <input type="number" v-model="item.issue_qty" @input="checkQty(item)" min="0" :max="item.max_qty" class="form-control text-center" />
                                                </td>
                                                <td class="text-center">{{ (parseFloat(item.product_qty||0) - parseFloat(item.delivery_qty||0)) - parseFloat(item.issue_qty||0) }}</td>
                                                <td style="width: 180px;">
                                                    <v-select v-model="item.warehouse_id" @input="setWarehouseData(item)" :options="Object.values(item.warehouses)" label="warehouse" :reduce="(w) => w.warehouse_id " id="warehouse_id" placeholder="Select Please"></v-select>
                                                </td>
                                                <td>
                                                    <v-select v-model="item.cost_center_id"
                                                        :options="Object.values(attributes.cost_centers)" id="cost_center_id" label="value"
                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                        placeholder="Select Please..." @input="getProductCogsAccount(item)">
                                                    </v-select>
                                                    <small class="text-danger" v-if="errors[item.product_id] && errors[item.product_id].cost_center_id && !item.cost_center_id">{{errors[item.product_id].cost_center_id}}</small>
                                                </td>

                                                <td>
                                                    <template v-if="item.cost_center_id && attributes.cost_centers.find(c=>c.id === item.cost_center_id)?.account_group === null">
                                                    <v-select v-model="item.sub_cost_center_id"
                                                        :options="Object.values(attributes.sub_cost_centers)" id="sub_cost_center_id" label="value"
                                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                        placeholder="Select Please..." @input="getProductCogsAccount(item)">
                                                    </v-select>
                                                    <small class="text-danger" v-if="errors[item.product_id] && errors[item.product_id].sub_cost_center_id && !item.sub_cost_center_id">{{errors[item.product_id].sub_cost_center_id}}</small>
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr :key="i+'_two'">
                                                <td colspan="2">
                                                    <div class="form-group has-float-label mb-2 mt-3" :class="parseFloat(item.issue_qty) > 0 && item.warehouse_id ? 'has-required' : ''">
                                                        <v-select v-model="item.inv_cwip"
                                                            :options="types" id="type" label="key"
                                                            :reduce="(type) => type.value"
                                                            placeholder="Select Please...">
                                                        </v-select>
                                                        <label for="type">Type</label>
                                                    </div>
                                                    <small class="text-danger" v-if="errors[item.product_id] && errors[item.product_id].inv_cwip && !item.inv_cwip">{{errors[item.product_id].inv_cwip}}</small>
                                                </td>

                                                <td colspan="5">
                                                    <div class="form-group has-float-label mb-2 mt-3" :class="parseFloat(item.issue_qty) > 0 && item.warehouse_id ? 'has-required' : ''">
                                                        <v-select v-model="item.inv_cwip_coa_id"
                                                            :options="Object.values(attributes.coa_list)" id="inv_cwip_coa_id" label="value"
                                                            :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                            placeholder="Select Please...">
                                                        </v-select>
                                                        <label for="inv_cwip_coa_id">Inventory/CWIP Acc. Head</label>
                                                    </div>
                                                    <small class="text-danger" v-if="errors[item.product_id] && errors[item.product_id].inv_cwip_coa_id && !item.inv_cwip_coa_id">{{errors[item.product_id].inv_cwip_coa_id}}</small>
                                                </td>
                                                <td colspan="5">
                                                    <div class="form-group has-float-label mb-2 mt-3" :class="parseFloat(item.issue_qty) > 0 && item.warehouse_id ? 'has-required' : ''">
                                                        <v-select v-model="item.cc_coa_id"
                                                            :options="Object.values(attributes.coa_list)" id="cc_coa_id" label="value"
                                                            :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                            placeholder="Select Please...">
                                                        </v-select>
                                                        <label for="cc_coa_id">COGS/Asset Acc. Head</label>
                                                    </div>
                                                    <small class="text-danger" v-if="errors[item.product_id] && errors[item.product_id].cc_coa_id && !item.cc_coa_id">{{errors[item.product_id].cc_coa_id}}</small>
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import moment from 'moment';
export default {
    name:'RequistionDelivery',
    components:{},
    data() {
        return {
            btnDisable:false,
            btnLoader:false,
            saveBtn:false,
            fields:{},
            cost_center:[],
            sub_cost_center:[],
            users:[],
            cost_center_id:'',
            types:[{key:'Inventory',value:1},{key:'CWIP',value:2}],
            errors:{}
        };
    },
    props: ['attributes'],
    created() {
        this.cost_center = this.attributes.cost_centers;
        this.sub_cost_center = this.attributes.sub_cost_center;
        this.fields = {...this.attributes.requisition,requisition_items:this.attributes.requisition_items,delivery_date:this.attributes.delivery_date,receiver_id:null,previous_url:this.attributes.previous_url};
    },
    mounted() {

    },
    computed:{

    },
    watch: {
        cost_center_id(value) {
            if(this.fields.requisition_items.length > 0)
            {
                Object.values(this.fields.requisition_items).forEach(item => {
                    item.cost_center_id = value;
                });
                this.getCogsAccount();
            }
        },
        "fields.receiver_id":function(value){
            if(value)
            {
                const department_id = this.users.find(u => u.associate_id === value)?.hr_department_id;
                const costCenterId = this.attributes.cost_centers.find(c => parseInt(c.department_id) === parseInt(department_id))?.id;
                this.cost_center_id = costCenterId;
            }
        }

    },

    methods: {
        checkQty(item)
        {
            if(item.stock_qty && item.issue_qty)
            {
                if(parseFloat(item.issue_qty) > parseFloat(item.stock_qty))
                {
                    $.notify(`Delivery qty ${item.issue_qty} can\'t cross the stock qty ${item.stock_qty}`,'error');
                    item.issue_qty = '';
                }
            }else{
                if(parseFloat(item.issue_qty) > parseFloat(item.max_qty))
                {
                    item.issue_qty = '';
                    $.notify(`Delivery qty can\'t cross the available delivery qty ${item.max_qty}`,'error');
                }else if(parseFloat(item.issue_qty) < 0)
                {
                    item.issue_qty = '';
                    $.notify(`Delivery qty can\'t be less then zero`,'error');
                }
            }

        },
        setWarehouseData(item)
        {
            const warehouse = Object.values(item.warehouses).find(w => parseInt(w.warehouse_id) === parseInt(item.warehouse_id));

            item.unit_price = parseFloat(warehouse.total_price) > 0 && parseFloat(warehouse.qty) > 0 ? parseFloat(warehouse.total_price)/parseFloat(warehouse.qty) : 0;
            if(parseFloat(item.unit_price) > 0)
            {
                item.inventory_details_id = warehouse.id;
                item.stock_qty = warehouse.qty;
                this.checkQty(item);
            }else{
                item.warehouse_id = '';
                item.inventory_details_id = '';
                item.stock_qty = 0;
                $.notify('This product has no stock value','error');
            }
            this.getCogsAccount();
        },
        getUsers(search, loading) {
            if (search.length >= 3) {
                loading(true);
                this.users = [];
                axios.get(`/pms/store-manage/user-list?search_text=${search}`)
                    .then((response) => {
                        this.users = response.data;
                    })
                    .catch((error) => {
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN',{
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(parseFloat(value));
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        async save()
        {
            this.errors = {};
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.receiver_id)
            {
                flag = true;
                $.notify('Received by is required','error');
            }else if(!this.fields.delivery_date)
            {
                flag = true;
                $.notify('Delivery date is required','error');
            }else{
                let items = this.fields.requisition_items.filter(item => parseFloat(item.issue_qty) > 0 && item.warehouse_id)
                if(items.length > 0)
                {
                    items.forEach(item => {
                        let itemErrors = {};
                        if(!item.cost_center_id)
                        {
                            itemErrors.cost_center_id = 'Cost center is required';
                        }
                        if(!item.inv_cwip)
                        {
                            itemErrors.inv_cwip = 'Type is required';
                        }
                        if(!item.inv_cwip_coa_id)
                        {
                            itemErrors.inv_cwip_coa_id = 'Inventory/CWIP Acc. Head is required';
                        }
                        if(!item.cc_coa_id)
                        {
                            itemErrors.cc_coa_id = 'COGS/Asset Acc. Head is required';
                        }
                        if(item.cost_center_id && this.attributes.cost_centers.find(c=>c.id === item.cost_center_id)?.account_group === null && !item.sub_cost_center_id)
                        {
                            itemErrors.sub_cost_center_id = 'Sub cost center is required for common cost center';
                        }
                        if (Object.keys(itemErrors).length > 0) {
                            this.errors[item.product_id] = itemErrors;
                        }
                    });
                    if(Object.values(this.errors).length > 0)
                    {
                        flag = true;
                    }
                }else{
                    flag = true;
                    $.notify('Please enter product delivery qty and warehouse','error');
                }
            }
            if(!flag)
            {
                this.btnDisable = true;
                this.btnLoader = true;
                await axios
                .post('/pms/store-manage/store-confirm-delivery-submit', this.fields)
                .then((res) => {
                    this.btnDisable = false;
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        window.location.replace(this.attributes.redirect_url);
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        },
        async getCogsAccount()
        {
            const items = this.fields.requisition_items.filter((item) => item.cost_center_id).map((item)=> ({
                product_id:item.product_id,
                cost_center_id:item.cost_center_id,
                sub_cost_center_id:item.sub_cost_center_id,
                is_material:item.is_material
            }));
            if(items.length > 0)
            {
                await axios
                .post('/pms/store-manage/product-cogs-account', items)
                .then((res) => {
                    if(Object.values(res.data).length > 0)
                    {
                        this.fields.requisition_items.forEach(item => {
                            item.cc_coa_id = res.data[item.product_id] ?? null;
                        });
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        },
        async getProductCogsAccount(item)
        {
            const items = [{
                product_id:item.product_id,
                cost_center_id:item.cost_center_id,
                sub_cost_center_id:item.sub_cost_center_id,
                is_material:item.is_material
            }];
            if(item.cost_center_id)
            {
                await axios
                .post('/pms/store-manage/product-cogs-account', items)
                .then((res) => {
                    if(Object.values(res.data).length > 0)
                    {
                        item.cc_coa_id = res.data[item.product_id] ?? null;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        }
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
    top: 30px;
    z-index: 999;
    background: #089bab;
}
.employee-table td:last-child{white-space: nowrap !important;}
.f10{
    font-size:10px;
}
</style>
