<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <form>
                        <div class="row">
                            <div class="col-md-12 d-flex pb-3">
                                <div class="col-md-6" style="display: flex;align-items: center;">
                                    <b>Showing </b>
                                                        <v-select v-model="per_page" style="z-index: 99999 !important;width:100px;"
                                                                :options="Object.values(showing_per_page)" id="per_page"
                                                                placeholder="Select Please...">
                                                            </v-select>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="button" class="btn btn-sm btn-outline-primary" @click="save()" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>Save</button>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search_params.unit_name" id="unit_name" class="form-control">
                                            <label for="unit_name">Unit</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search_params.po_no" id="po_no" class="form-control">
                                            <label for="po_no">PO No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search_params.grn_no" id="grn_no" class="form-control">
                                            <label for="grn_no">GRN No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search_params.name" id="name" class="form-control">
                                            <label for="name">Product</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="getFilter.project_id"
                                                :options="Object.values(projects)" label="indent_no"
                                                :reduce="(prj) => parseInt(prj.id)"
                                                placeholder="Select Please...">
                                            </v-select>
                                            <label for="indent_no">Project Indent</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <button class="btn btn-outline-danger btn-sm" @click="resetSerach()"><i class="fa fa-undo"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 table-responsive" style="height:70vh;overflow-y:scroll;">
                                <table class="table table-bordered table-sm m-0 p-0" id="product-table">
                                    <thead>
                                        <tr>
                                            <th class="sticky-head bg-primary text-center">Choose</th>
                                            <th class="sticky-head bg-primary text-center" width="200"></th>
                                            <th class="sticky-head bg-primary text-center">SL</th>
                                            <th class="sticky-head bg-primary text-center" style="width:80px;">Unit</th>
                                            <th class="sticky-head bg-primary text-center" style="width:160px;">Reference No</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 250px;">Product</th>
                                            <th class="sticky-head bg-primary text-center">Quantity</th>
                                            <th class="sticky-head bg-primary text-center">Asset Value (BDT)</th>
                                            <th class="sticky-head bg-primary text-center">Assign Type</th>
                                            <th class="sticky-head bg-primary text-center">Assign To</th>
                                            <th class="sticky-head bg-primary text-center">Assign Location</th>
                                            <th class="sticky-head bg-primary text-center" style="width:95px;">Assign Date</th>
                                            <th class="sticky-head bg-primary text-center">Cost Center</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="searchBtnLoader">
                                            <tr><td colspan="13" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td></tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="productList.length > 0">
                                                <template v-for="(item,i) in productList">
                                                    <tr :key="i" >
                                                        <td class="text-center" :class="item.asset_account_id && parseFloat(item.depreciation_rate) > 0 ? '' : 'bg-danger'">
                                                            <!-- :class="item.asset_account_id && item.expense_account_id && item.accumulated_account_id && parseFloat(item.depreciation_rate) > 0 ? '' : 'bg-danger'" -->
                                                            <input type="checkbox" :disabled="item.asset_account_id && parseFloat(item.depreciation_rate) > 0 ? false : true" :id="`id_${item.gris_id}`" v-model="selected_products" :value="item">
                                                            <!-- :disabled="item.asset_account_id && item.expense_account_id && item.accumulated_account_id && parseFloat(item.depreciation_rate) > 0 ? false : true" -->
                                                        </td>
                                                        <td>
                                                            Ast Acc ID: 
                                                            <span v-if="item.asset_account_id">{{ item.asset_account_id }}</span>
                                                            <span v-else class="fa fa-times-circle text-danger"></span>  <br>
                                                            <!-- {{ item.asset_account_id2 }} -->
                                                            Dep. Rate: 
                                                            <span v-if="item.depreciation_rate > 0">{{ item.depreciation_rate }}</span>
                                                            <span v-else class="fa fa-times-circle text-danger"></span> 
                                                            <!-- {{ item.depreciation_rate }} -->
                                                        </td>
                                                        <td class="text-center" style="font-size: 11px;width:20px;">{{ parseInt(current_page*per_page)+parseInt(i+1) }}</td>
                                                        <td class="text-center" style="font-size: 11px;width:20px;">{{ item.unit_name }}</td>
                                                        <td style="font-size: 11px;" class="text-left">
                                                            <strong style="font-size: 11px;">PO NO.: </strong>{{ item.po_no }}<br>
                                                            <strong style="font-size: 11px;">GRN NO.: </strong>{{ item.grn_no }}<br>
                                                            <strong style="font-size: 11px;">GRN Date.: </strong>{{ item.grn_date }}<br>
                                                            <template v-if="item.indent_no">
                                                                <h4 class="font-weight-bold">Project Info</h4>
                                                                <strong>Project: </strong>[{{ item.indent_no }}] {{ item.prj_name }}<br>
                                                                <strong style="font-size: 11px;">Status: </strong>
                                                                {{ item.project > 0 && item.is_closed == 1 ?  'Closed' : (item.project == 0 || item.project == '' || item.project == null ? 'N/A' : 'Running') }}<br>
                                                            </template>
                                                        </td>
                                                        <td style="font-size: 11px;" class="text-left">
                                                            {{ item.name }}
                                                            <br><small><strong style="font-size: 11px;">SKU:</strong>{{ item.sku }}</small>
                                                            <br><small><strong style="font-size: 11px;">Category:</strong>{{ item.category_name }}</small>
                                                            <br><small><strong style="font-size: 11px;">Sub Category:</strong>{{ item.sub_category_name }}</small>
                                                            <br><small><strong style="font-size: 11px;">CWIP:</strong> {{ item.cwip_acc }}</small>
                                                        </td>
                                                        <td style="font-size: 11px;text-align: center;">{{item.qty}} {{ item.uom }}</td>
                                                        <td style="font-size: 11px;text-align: right;">{{item.value}}</td>
                                                        <td class="text-center">
                                                            <v-select v-model="item.subject_type"
                                                                :options="assign_types" :id="`assign_types_${i}`" style="width: 150px;" placeholder="Select Please...">
                                                            </v-select>
                                                        </td>
                                                        <td class="text-center">
                                                            <template v-if="item.subject_type === 'Department'">
                                                                <v-select v-model="item.subject_id"
                                                                    :options="Object.values(departments)" :id="`department_id_${i}`" label="name"
                                                                    :reduce="(dep) => parseInt(dep.id)" style="width: 150px;" placeholder="Select Please...">
                                                                </v-select>
                                                            </template>
                                                            <template v-else-if="item.subject_type === 'Employee'">
                                                                <v-select v-model="item.subject_id" @search="onSearch"
                                                                    :options="Object.values(employees)" :id="`employee_id_${i}`" label="name"
                                                                    :reduce="(dep) => parseInt(dep.id)" style="width: 150px;"
                                                                    placeholder="Select Please...">
                                                                </v-select>
                                                            </template>
                                                            <template v-else-if="item.subject_type === 'Line'">
                                                                <v-select v-model="item.subject_id"
                                                                    :options="Object.values(lines)" :id="`line_id_${i}`" label="name"
                                                                    :reduce="(dep) => parseInt(dep.id)" style="width: 150px;"
                                                                    placeholder="Select Please...">
                                                                </v-select>
                                                            </template>
                                                        </td>
                                                        <td>
                                                            <v-select v-model="item.hr_location_id"
                                                                    :options="Object.values(locations).filter(l => parseInt(l.hr_location_unit_id) ===  parseInt(item.unit_id))" :id="`hr_location_id_${i}`" label="hr_location_name"
                                                                    :reduce="(hrloc) => parseInt(hrloc.hr_location_id)" style="width: 150px;"
                                                                    placeholder="Select Please...">
                                                                </v-select>
                                                        </td>
                                                        <td style="font-size: 10px;text-align: center;">
                                                            <input type="date" class="form-control" style="width:95px;" :id="`assign_date_${i}`" v-model="item.assign_date">
                                                        </td>
                                                        <td class="text-center">
                                                            <v-select v-model="item.cost_center_id"
                                                                :options="Object.values(cost_centers).filter(cc => parseInt(cc.unit_id) === parseInt(item.unit_id))" :id="`cost_center_id_${i}`" label="value"
                                                                :reduce="(cc) => parseInt(cc.id)" :selectable="acc => acc.selectable" style="width: 200px;"
                                                                placeholder="Select Please...">
                                                            </v-select>
                                                        </td>

                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <tr><td colspan="12"></td></tr>
                                            </template>
                                            <tr v-if="productList.length > 0" class="sticky-footer">
                                                <td colspan="6">
                                                    <b style="text-align: left;">Total Records {{ total_products }}</b>
                                                </td>
                                                <td colspan="7" class="text-right">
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
        <PaymentJournal v-if="journalModal" :item="journal_data" @hideModal="journalModal = false" />
    </div>
</template>

<script>
import PaymentJournal from '../../Purchase/SupplierPayments/PaymentJournal.vue';
export default {
    name:'CWIPGrnList',
    components:{PaymentJournal},
    data() {
        return {
            searchBtnLoader:false,
            btnDisable:false,
            btnLoader:false,
            inventory_account_id:null,
            cwip_asset_account_id:null,
            product_list:[],
            getFilter:{
                from_date:null,
                to_date:null,
                project_id:null
            },
            search_params:{
                unit_name:null,
                grn_no:null,
                po_no:null,
                name:null,
            },
            total_page:0,
            current_page:0,
            total_products:0,
            showing_per_page:[100,200,500],
            per_page:100,
            cost_centers:[],
            departments:[],
            lines:[],
            coa_list:[],
            employees:[],
            assign_types:['Department','Employee','Line'],
            selected_products:[],
            journalModal: false,
            journal_data:{},
            locations:[],
            projects:[]
        };
    },
    created() {
        this.fetchCostCenters();
        this.fetchDepartments();
        this.fetchLines();
        this.fetchLocations();
        this.fetchProjects();
    },
    mounted() {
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

    watch: {
        "getFilter.from_date": function () {
            this.fetchProducts();
        },
        "getFilter.to_date": function () {
            this.fetchProducts();
        },
        "getFilter.project_id": function () {
            this.fetchProducts();
        },
    },
    methods: {
        async fetchProjects(){
            this.projects = [];
            await axios.get(`/accounting/project-list`)
            .then((res) => {
                this.projects = res.data;
            })
            .catch((error) => {
                this.errors = true;
            });
        },
        async fetchCostCenters() {
            this.cost_centers      = [];
            await axios.get(`/accounting/cost-center-list`)
                .then((res) => {
                    this.cost_centers = res.data;
                })
                .catch((error) => {
                    this.errors = true;
                });
        },
        async fetchDepartments() {
            this.departments      = [];
            await axios.get(`/accounting/department-list`)
                .then((res) => {
                    this.departments = res.data;
                })
                .catch((error) => {
                    this.errors = true;
                });
        },
        async fetchLines() {
            this.lines      = [];
            await axios.get(`/accounting/line-list`)
                .then((res) => {
                    this.lines = res.data;
                })
                .catch((error) => {
                    this.errors = true;
                });
        },
        async fetchLocations() {
            this.locations      = [];
            await axios.get(`/accounting/location-list`)
                .then((res) => {
                    this.locations = res.data;
                })
                .catch((error) => {
                    this.errors = true;
                });
        },

        async fetchProducts() {
            this.product_list      = [];
            this.searchBtnLoader   = true;
            await axios.get(`/accounting/cwip-to-asset-data`, {params: Object.assign(this.getFilter)})
                .then((res) => {
                    this.searchBtnLoader  = false;
                    this.product_list = res.data;

                })
                .catch((error) => {
                    this.errors = true;
                });
        },
        onSearch(search, loading) {
            if (search.length) {
                loading(true);
                this.employees = [];
                axios
                    .get(`/accounting/employee-list?search_text=${search}`)
                    .then((response) => {
                        this.employees = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }
        },

        resetSerach()
        {
            this.search_params = {
                unit_name:null,
                grn_no:null,
                po_no:null,
                name:null,
            };
        },

        async save()
        {
            this.errors = {};
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(this.selected_products.length === 0){
                flag = true;
                $.notify('Products is required','error');
            }
            let subject_type_error = 0;
            let subject_id_error = 0;
            let hr_location_id_error = 0;
            let assign_date_error = 0;
            let cost_center_id_error = 0;
            this.selected_products.forEach(item=>{
                if(!item.subject_type)
                {
                    subject_type_error++;
                    $.notify('Assign type is required','error');
                }
                if(!item.subject_id)
                {
                    subject_id_error++;
                    $.notify('Assign to required','error');
                }
                if(!item.hr_location_id)
                {
                    hr_location_id_error++;
                    $.notify('Location is required','error');
                }
                if(!item.assign_date)
                {
                    assign_date_error++;
                    $.notify('Assign date is required','error');
                }
                if(!item.cost_center_id)
                {
                    cost_center_id_error++;
                    $.notify('Cost Center is required','error');
                }
            });
            if(subject_type_error > 0 || subject_id_error > 0 || hr_location_id_error > 0 || assign_date_error > 0 || cost_center_id_error > 0)
            {
                flag = true;
            }
            if(!flag)
            {
                this.btnDisable = this.btnLoader = true;
                await axios
                .post('/accounting/cwip-to-asset-booking', {products:this.selected_products})
                .then((res) => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if (res.data.status === 'success') {
                        if(res.msg == 'journal'){
                            this.journal_data = res.data.entry;
                            this.journalModal = true;    
                        }                        
                        this.selected_products = [];
                        this.resetSerach();
                        this.fetchProducts();
                    }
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
#product-table tbody td{
    vertical-align: top;
}
</style>
