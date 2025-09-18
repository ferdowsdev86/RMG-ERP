<template>
    <div>
        <div class="container-fluid p-0 report-section">
            <div class="col-md-12 p-0">
                <div class="card card-info">
                    <div class="card-header d-flex align-items-center justify-content-between bg-azure py-2">
                        <h3 class="card-title mb-0 font-weight-bold">Cash Budget Transfer</h3>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" @click="addNewTranster"><i class="fa fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="filter.unit_id"
                                        :options="units"
                                        label="hr_unit_short_name"
                                        :reduce="(unit) => unit.hr_unit_id"
                                        @input="getUnitCostCenter(1)"
                                        placeholder="Choose Unit..."
                                    ></v-select>
                                    <label for="unit"> Unit </label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="filter.cost_center_id" placeholder="Choose Unit..."
                                    :options="unit_cost_centers" label="name" :reduce="(cc) => cc.id"></v-select>
                                    <label> Cost Center </label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <input type="month" class="form-control" v-model="filter.budget_month">
                                    <label>For Month</label>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button class="btn btn-primary btn-sm" @click="getData"><i class="fa fa-search"></i></button>
                                <button class="btn btn-danger btn-sm" @click="refreshTable"><i class="fa fa-refresh"></i></button>
                            </div>
                        </div>

                        <template v-if="data_loader">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="panel">
                                        <div class="panel-body pt-5">
                                            <div class="pageload report-section-fixed">
                                                <div class="animationLoading">
                                                    <div id="container-loader">
                                                        <div id="one"></div>
                                                        <div id="two"></div>
                                                        <div id="three"></div>
                                                    </div>
                                                    <div id="four"></div>
                                                    <div id="five"></div>
                                                    <div id="six"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template v-else>
                            <div class="row">
                                <div class="col-lg-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th>Sl</th>
                                                <th>Unit</th>
                                                <th>Cost Center</th>
                                                <th>Month</th>
                                                <th>Created By</th>
                                                <th>Created At</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(dt, i) in budget_data" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ dt.unit?.hr_unit_short_name }}</td>
                                                <td class="text-center">{{ dt.cost_center?.name }}</td>
                                                <td class="text-center">{{ formatMonthYear(dt.month) }}</td>
                                                <td>{{ dt.created_by?.name }} ({{ dt.created_by?.associate_id }})</td>
                                                <td class="text-center">{{ formatDate(dt.created_at) }}</td>
                                                <td class="text-center">
                                                    <button v-if="parseInt(dt.status) === 1" class="btn btn-sm btn-info" @click="getBudgetData(dt)">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button v-else class="btn btn-sm btn-primary" @click="getBudgetData(dt)">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="budgetInputModal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header align-items-center">
                        <h5 class="modal-title capitalize" id="modal-title-right">Cash Budget Transfer</h5>
                        <a @click="budgetInputModal = false">
                            <i class="fa fa-times-circle text-danger fa-2x"></i>
                        </a>                        
                    </div>
                    <div class="modal-body">
                        <div class="row" v-if="master_status == ''">
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.unit_id"
                                        :options="units"
                                        label="hr_unit_short_name"
                                        :reduce="(unit) => unit.hr_unit_id"
                                        @input="getUnitCostCenter(2)"
                                        placeholder="Choose Unit..."
                                    ></v-select>
                                    <label for="unit"> Unit </label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.cost_center_id" placeholder="Choose Unit..."
                                    :options="unit_cost_centers" label="name" :reduce="(cc) => cc.id"></v-select>
                                    <label> Cost Center </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.account_group_id"
                                        :options="account_groups" @input="accountGroupWiseLedgerList"
                                        label="value" id="account_group_id"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please..."
                                    ></v-select>
                                    <label for="account_group_id"> Expense Account Group </label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <input type="month" class="form-control" v-model="fields.budget_month">
                                    <label>For Month</label>
                                </div>
                            </div>
                        </div>
                        <div class="row" v-if="successMsg != '' || errorMsg != ''">
                            <div class="col-lg-12">
                                <div v-if="successMsg != ''" class="alert alert-success py-1" v-html="successMsg"></div>
                                <div v-if="errorMsg != ''" class="alert alert-danger py-1" v-html="errorMsg"></div>
                            </div>
                        </div>

                        <template v-if="modal_data_loader">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="panel">
                                        <div class="panel-body pt-5">
                                            <div class="pageload report-section-fixed">
                                                <div class="animationLoading">
                                                    <div id="container-loader">
                                                        <div id="one"></div>
                                                        <div id="two"></div>
                                                        <div id="three"></div>
                                                    </div>
                                                    <div id="four"></div>
                                                    <div id="five"></div>
                                                    <div id="six"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template v-else-if="parseFloat(ledgers.length) > 0">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div style="height: 700px; overflow-y: scroll">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-center bg-primary">
                                                    <th>Sl</th>
                                                    <th>
                                                        <div v-if="master_status == ''" class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                            <label class="custom-control-label font-weight-bold" for="select_all"></label>
                                                        </div>
                                                    </th>
                                                    <th>Ledger Head</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="(dt, i) in ledgers">
                                                    <tr v-if="master_status == 1 && fields.selected_rows_disabled.includes(dt.id)" :key="i">
                                                        <td class="text-center">{{ i+1 }}</td>
                                                        <td class="text-center"><i class="fa fa-check text-success"></i></td>
                                                        <td>{{ dt.value }}</td>
                                                    </tr>
                                                    <tr v-else-if="master_status == ''" :key="i">
                                                        <td class="text-center">{{ i+1 }}</td>
                                                        <td class="text-center">
                                                            <div class="custom-control custom-checkbox" v-if="dt.selectable">
                                                                <input type="checkbox" class="custom-control-input" :id="`select_all_${dt.id}`" @change="select_single_item()" v-model="fields.selected_rows" :value="dt.id">
                                                                <label class="custom-control-label" :for="`select_all_${dt.id}`"></label>
                                                            </div>
                                                        </td>
                                                        <td>{{ dt.value }}</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>    
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3" v-if="master_status == ''">
                                <div class="col-lg-12">
                                    <button class="btn btn-primary" :disabled="dataSubmitLoader" @click="dataSubmit">
                                        <i class="fa fa-spin fa-spinner" v-if="dataSubmitLoader"></i> Submit
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from 'xlsx';
import moment from 'moment';
export default {
    name:'MonthlyBudgetReport',
    data() {
        return {
            modal_data_loader: false,
            budgetInputModal: false,
            data_loader:false,
            dataSubmitLoader: false,
            errorMsg: '',
            successMsg: '',
            report_data: [],
            unit_cost_centers: [],
            units: [],
            account_groups: [],
            ledgers: [],
            budget_data: [],
            master_status: '',
            selectAll:false,
            fields:{
                master_id: '',
                unit_id: [],
                cost_center_id: '',
                account_group_id: '',
                budget_month:'',
                selected_rows: [],
                selected_rows_disabled: [],
            },
            filter: {
                unit_id: '',
                cost_center_id: '',
                budget_month: ''
            }
        };
    },
    props: ['attrs'],
    created() {
        this.units = this.attrs.units;
        this.units.push({hr_unit_id:-1,hr_unit_name:'All Unit'});
        this.accountGroupList();
        this.getData();
    },
    computed:{
        cost_center_wise_total() {
            const totals = {};
            this.unit_cost_centers.forEach(cc => {
            totals[cc.id] = this.report_data.reduce((sum, row) => {
                return sum + (parseFloat(row[cc.id]) || 0);
            }, 0);
            });
            return totals;
        },

        // Grand total across all rows and all cost centers
        grand_total() {
            return this.report_data.reduce((sum, row) => {
            return sum + (parseFloat(row.total) || 0);
            }, 0).toFixed(2);
        }
    },
    methods: {
        addNewTranster(){
            this.errorMsg = this.successMsg = '';
            this.fields = {
                master_id: '',
                unit_id: '',
                cost_center_id: '',
                account_group_id: '',
                budget_month: '',
                selected_rows: [],
                selected_rows_disabled: []
            },

            this.unit_cost_centers = [];
            this.ledgers = [];
            this.budgetInputModal = true;
            this.modal_data_loader = false;
        },
        getBudgetData(row){
            this.errorMsg = this.successMsg = '';
            this.master_status = row.status == 0 ? '' : row.status;
            console.log(this.master_status);
            const coaIds = row.childs.map(item => parseInt(item.coa_id));
            this.fields = {
                master_id: row.id,
                unit_id: parseInt(row.unit_id),
                cost_center_id: parseInt(row.cost_center_id),
                account_group_id: row.account_group_id,
                budget_month: row.month,
                selected_rows: coaIds,
                selected_rows_disabled: coaIds
            },
            this.getUnitCostCenter();
            this.accountGroupWiseLedgerList();
            this.budgetInputModal = true;
        },
        async getData() {
            this.data_loader = true;
            this.budget_data = [];
            await axios.get('/accounting/budget/transfer-data', {params: this.filter})
            .then((res) => {
                console.log(res);
                this.budget_data = res.data.budget_data;
                this.data_loader = false;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        async dataSubmit(){
            let flag = 1;
            let msg = '';
            if(this.fields.unit_id == ''){
                flag = 0;
                msg = 'Unit is required';
            }
            if(this.fields.cost_center_id == ''){
                flag = 0;
                msg = 'Cost Center is required';
            }
            if(this.fields.budget_month == ''){
                flag = 0;
                msg = 'Month is required';
            }
            if(this.fields.account_group_id == ''){
                flag = 0;
                msg = 'Account Group is required';
            }
            if(flag === 0){
                return this.errorMsg = msg;
            }

            this.errorMsg = this.successMsg = '';
            this.dataSubmitLoader = true;
            await axios
            .post('/accounting/cash-budget/data-transfer', this.fields)
            .then((res) => {
                console.log(res);
                this.dataSubmitLoader = false;
                if(res.data.status == 'error'){
                    this.errorMsg = res.data.message;
                } else {
                    this.fields = {
                        master_id: '',
                        unit_id: [],
                        cost_center_id: '',
                        account_group_id: '',
                        budget_month:'',
                        selected_rows: [],
                        selected_rows_disabled: []
                    };
                    this.getData();
                    this.budgetInputModal = false;
                    this.successMsg = res.data.message;
                }
            })
            .catch((err) => {
                console.log(err);
                this.dataSubmitLoader = false;
            });
        },
        select_all(){
            this.selectAll = !this.selectAll;
            this.fields.selected_rows = [];
            if(this.selectAll && this.ledgers.length > 0){
                this.fields.selected_rows = this.ledgers.map(item => (item.selectable ? item.id : null));
            }
        },
        select_single_item(){
            console.log(this.fields.selected_rows);
            console.log(this.ledgers);
            this.selectAll = this.fields.selected_rows.length === this.ledgers.length ? true : false;
        },
        getUnitCostCenter(type = null){
            this.unit_cost_centers = this.attrs.cost_centers.filter(item => 
                parseInt(item.hr_unit_id) === parseInt(type == 1 ? this.filter.unit_id : this.fields.unit_id)
            );
            // console.log(this.fields.unit_id, this.unit_cost_centers);
        },
        // async getData() {
        //     let flag = false;
        //     this.data_loader = true;
        //     this.report_data = [];
        //     await axios.get('/accounting/cash-budget-data', {params: this.fields})
        //     .then((res) => {
        //         console.log(res);
        //         this.report_data = res.data;
        //         console.log(this.report_data);
        //         this.data_loader = false;
        //     })
        //     .catch((err) => {
        //         console.log(err);
        //     });
        // },
        async accountGroupList(){
            this.account_groups = [];
            await axios
            .get('/accounting/ledger-report-account-group-list')
            .then((res) => {
                let account_groups = res.data;
                account_groups.map((account) => {
                    if(account.code.startsWith("5")) {
                        this.account_groups.push(account);
                    }
                });
            })
            .catch((err) => {
                console.log(err);
            });
        },

        async accountGroupWiseLedgerList(){
            this.ledgers = [];
            this.modal_data_loader = true;
            console.log(this.fields.account_group_id);
            if(this.fields.account_group_id){
                await axios
                .get(`/accounting/ledger-report-account-group-wise-coa-list/${this.fields.account_group_id}`)
                .then((res) => {
                    this.ledgers = res.data;//.filter(item => parseInt(item.account_group_id) === parseInt(this.fields.account_group_id));
                    console.log(this.ledgers);
                    this.modal_data_loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        },

        refreshTable() {
            this.filter = {
                unit_id: '',
                cost_center_id: '',
                budget_month: ''
            };
            this.getData();
        },

        dateFormat(date){
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value){
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport(){
            window.print();
        },
        excelDownload() {
            // Prepare the sheet data (2D array)
            const sheetData = [];

            // Title row
            sheetData.push(['Cash Budget Report']);

            // Empty row
            sheetData.push([]);

            // Header row
            const headerRow = ['SL', 'Head Name', ...this.unit_cost_centers.map(cc => cc.name), 'Total'];
            sheetData.push(headerRow);

            // Data rows
            this.report_data.forEach((row, index) => {
                const rowData = [
                    index + 1,
                    row.coa_name,
                    ...this.unit_cost_centers.map(cc => parseFloat(row[cc.id] || 0).toFixed(2)),
                    parseFloat(row.total || 0).toFixed(2)
                ];
                sheetData.push(rowData);
            });

            // Footer: Cost center-wise totals
            const costCenterTotals = this.unit_cost_centers.map(cc => {
                return parseFloat(this.cost_center_wise_total[cc.id] || 0).toFixed(2);
            });

            const totalFooterRow = [
                '', 'Total',
                ...costCenterTotals,
                this.grand_total
            ];
            sheetData.push(totalFooterRow);

            // Create worksheet
            const worksheet = XLSX.utils.aoa_to_sheet(sheetData);

            // Create workbook and append sheet
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

            // Generate Excel buffer
            const excelBuffer = XLSX.write(workbook, {
                bookType: 'xlsx',
                type: 'array'
            });

            // Create Blob and trigger download
            const blob = new Blob([excelBuffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'cash-budget-report.xlsx';
            document.body.appendChild(link);
            link.click();

            // Clean up
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        },
        getRowTotal(row) {
            // Sum credits from unit_cost_centers that match cost_center_id
            // (assuming one match per row in your current logic)
            return this.unit_cost_centers.reduce((total, ucc) => {
            if (ucc.id == row.cost_center_id) {
                return total + parseFloat(row.credit || 0);
            }
            return total;
            }, 0).toFixed(2);
        },
        formatDate(dateString) {
            const date = new Date(dateString);
            const options = {
                month: 'short',    // "Sep"
                day: 'numeric',    // "17"
                year: 'numeric',   // "2025"
                hour: '2-digit',   // "06"
                minute: '2-digit', // "51"
                hour12: true       // "PM"
            };

            // Format and remove comma between date and time
            return date.toLocaleString('en-US', options).replace(',', '');
        },
        formatMonthYear(ymString) {
            const [year, month] = ymString.split('-');
            const date = new Date(year, parseInt(month) - 1); // month is 0-based
            const options = { month: 'short', year: 'numeric' };
            return date.toLocaleString('en-US', options); // e.g., "November 2025"
        }
    }
}
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.sticky-head2{
    position:sticky;
    bottom:0;
    background: #fff;
}
th, td{
    vertical-align: middle !important;
}
.p-top-30{
    top: 30px !important;
}
.bg-azure{
    background: azure;
}
.double-underline {
  border-bottom: 3px double #000; /* Adjust thickness and color as needed */
}
</style>