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
                                <div class="col-md-6 text-right"></div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="getFilter.unit_id"
                                                :options="Object.values(units)" label="name"
                                                :reduce="(unit) => parseInt(unit.id)"
                                                placeholder="Select Please...">
                                            </v-select>
                                            <label for="unit_id">Unit</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search_params.unit_name" id="unit_name" class="form-control">
                                            <label for="unit_name">Unit</label>
                                        </div>
                                    </div> -->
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
                                            <input type="date" v-model="getFilter.from_date" id="fromDate" class="form-control">
                                            <label for="fromDate">From Assign Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="getFilter.to_date" id="toDate" class="form-control">
                                            <label for="toDate">To Assign Date</label>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="getFilter.from_grn_date" id="fromDate" class="form-control">
                                            <label for="fromDate">From GRN Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="getFilter.to_grn_date" id="toDate" class="form-control">
                                            <label for="toDate">To GRN Date</label>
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
                                    <div class="col-md-4 text-right">
                                        <div class="form-group">
                                            <button @click="exportTableToExcel" class="btn btn-primary">Export to Excel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 table-responsive" style="height:70vh;overflow-y:scroll;">
                                <table class="table table-bordered table-sm m-0 p-0" id="product-table">
                                    <thead>
                                        <tr>
                                            <th class="sticky-head bg-primary text-center">SL</th>
                                            <th class="sticky-head bg-primary text-center" style="width:80px;">Unit</th>
                                            <th class="sticky-head bg-primary text-center" style="width:160px;">Reference No</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 250px;">Product</th>
                                            <th class="sticky-head bg-primary text-center" style="width: 250px;">CWIP Head</th>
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
                                                        </td>
                                                        <td>{{ item.cwip_acc }}</td>
                                                        <td style="font-size: 11px;text-align: center;">{{item.qty}} {{ item.uom }}</td>
                                                        <td style="font-size: 11px;text-align: right;">{{item.value}}</td>
                                                        <td class="text-center">{{ item.subject_type }}</td>
                                                        <td class="text-center">
                                                            <template v-if="item.subject_type === 'Department'">
                                                                <div v-for="(depName, i) in departments" :key="i">
                                                                    <span v-if="item.subject_id == depName.id">{{  depName.name }}</span>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="item.subject_type === 'Employee'">
                                                                <div v-for="(empName, i) in employees" :key="i">
                                                                    <span v-if="item.subject_id == empName.id">{{  empName.name }}</span>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="item.subject_type === 'Line'">
                                                                <div v-for="(lineInfo, i) in lines" :key="i">
                                                                    <span v-if="item.subject_id == lineInfo.id">{{  lineInfo.name }}</span>
                                                                </div>
                                                            </template>
                                                        </td>
                                                        <td class="text-center">{{ item.hr_location }}</td>
                                                        <td class="text-center">{{ item.assign_date }}</td>
                                                        <td class="text-center">{{ item.costCenterName }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <tr><td colspan="12"></td></tr>
                                            </template>
                                            <tr v-if="productList.length > 0" class="sticky-footer">
                                                <td colspan="3">
                                                    <b style="text-align: left;">Total Records {{ total_products }}</b>
                                                </td>
                                                <td colspan="3">
                                                    <b style="text-align: left;">Total Value {{ totalValue }}</b>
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
import * as XLSX from 'xlsx';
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
            totalValue: 0,
            getFilter:{
                from_date:null,
                to_date:null,
                project_id:null,
                from_grn_date:null,
                to_grn_date:null,
                unit_id: null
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
            projects:[],
            units: []
        };
    },
    created() {
        this.fetchCostCenters();
        this.fetchDepartments();
        this.fetchEmployees();
        this.fetchLines();
        this.fetchLocations();
        this.fetchProjects();
        this.fetchUnits();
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
        "getFilter.from_grn_date": function () {
            this.fetchProducts();
        },
        "getFilter.to_grn_date": function () {
            this.fetchProducts();
        },
        "getFilter.project_id": function () {
            this.fetchProducts();
        },
        "getFilter.unit_id": function () {
            this.fetchProducts();
        },
    },
    methods: {
        exportTableToExcel() {
            // 1. Example data
            const table = document.getElementById('product-table');
            // 2. Convert JSON to worksheet
            const worksheet = XLSX.utils.table_to_sheet(table);
            // 3. Create a new workbook and append worksheet
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
            // 4. Write workbook to binary buffer
            const excelBuffer = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
            // 5. Create a Blob
            const blob = new Blob([excelBuffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });
            // 6. Trigger download manually
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'cwip-to-asset-report.xlsx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        },
        base64ToBlob(base64, type) {
            const binary = atob(base64)
            const len = binary.length
            const bytes = new Uint8Array(len)
            for (let i = 0; i < len; i++) {
                bytes[i] = binary.charCodeAt(i)
            }
            return new Blob([bytes], { type })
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
        async fetchUnits(){
            this.units = [];
            await axios.get(`/accounting/unit-list`)
            .then((res) => {
                this.units = res.data;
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
            await axios.get(`/accounting/cwip-to-asset-data/report`, {params: Object.assign(this.getFilter)})
                .then((res) => {
                    this.searchBtnLoader  = false;
                    this.product_list = res.data;
/*************  ✨ Windsurf Command 🌟  *************/
                    // Calculate the total value of all products
                    // This is done by summing up the 'value' property of each product
                    // The initial value is set to 0
                    const totalValue2 = this.product_list.reduce((sum, item) => {
                        // Return the sum plus the value of the current item
                        // If the value of the current item is null or undefined, use 0
                        return sum + Number(item.value || 0);
                    }, 0);
/*******  d8c6f3f8-4145-448d-b23b-1ed0bed9a7c8  *******/
                    this.totalValue = totalValue2.toFixed(2);
                })
                .catch((error) => {
                    this.errors = true;
                });
        },
        fetchEmployees() {
            this.employees = [];
            axios .get(`/accounting/employee-list`)
                .then((response) => {
                    this.employees = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {

                });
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

.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: auto !important;
}
.vs__search,
.vs__search:focus {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none;
    border: 1px solid transparent;
    border-left: none;
    box-shadow: none;
    color: var(--vs-search-input-color);
    flex-grow: 1;
    font-size: var(--vs-font-size);
    line-height: var(--vs-line-height);
    margin: 4px 0 0;
    max-width: 100%;
    outline: none;
    padding: 0 7px;
    width: 0;
    z-index: 1;
    height: 20px;
}
.has-search .form-control-feedback {
    position: absolute;
    z-index: 2;
    display: block;
    width: 2.375rem;
    height: 2.375rem;
    line-height: 2.2rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.has-search .form-control-clear {
    position: relative;
    z-index: 2;
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 20px !important;
    padding-left: 30px !important;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
.amount-head{
    position: absolute;
    top: 6px;
    left: 1px !important;
    height: 25px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.bg-aliceblue{
    background: aliceblue;
}
.custom-modal{
    width: 40% !important;
}
@media only screen and (max-width: 768px) {
    .modal-content{
        width: 100% !important;
    }
    .modal{
        width: 95% !important;
    }
    .custom-modal{
        width: 95% !important;
    }
}
</style>