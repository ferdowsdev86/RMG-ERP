<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel panel-info border-panel">
                <div class="panel-heading" style="">
                    <div class="row">
                        <div class="col-2">
                            <h4><b><i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="top_header_expand = !top_header_expand" :class="top_header_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> &nbsp;  <i class="fa fa-filter"></i> Filter</b></h4>
                        </div>
                        
                    </div>
                </div>
                <div class="panel-body" v-if="top_header_expand">
                    <div class="row">
                        <div class="col-sm-4 pr-0">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label mb-3">
                                        <v-select v-model="fields.unit_ids" :options="attributes.units" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" class="form-v-select" placeholder="Choose units..." id="unit" multiple></v-select>
                                        <label for="unit">Unit</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.bill_category" :options="billCategory" class="form-v-select" placeholder="Choose category..." id="bill-category"></v-select>
                                        <label for="bill-category">Category</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label mb-3">
                                        <v-select v-model="fields.po_ids" :filterable="false" :options="po_list" label="po_no"
                                            :reduce="(po) =>po.id" id="po_id" @search="onPoSearch" @input="setData()" placeholder="Search PO/IJO/Project No. ..." multiple>
                                            <template slot="no-options">
                                                Type to search PO/IJO/Project No. ...
                                            </template>
                                        </v-select>
                                        <label for="po_id">PO/IJO/Project No</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group mb-3">
                                <input class="form-control" id="po_date_from" type="date" v-model="fields.po_date_from" />
                                <label for="po_date_from">PO Date From</label>
                            </div>
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="po_date_to" type="date" v-model="fields.po_date_to" />
                                <label for="po_date_to">PO Date To</label>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group mb-3">
                                <input class="form-control" id="grn_date_from" type="date" v-model="fields.grn_date_from" />
                                <label for="grn_date_from">GRN Date From</label>
                            </div>
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="grn_date_to" type="date" v-model="fields.grn_date_to" />
                                <label for="grn_date_to">GRN Date To</label>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group mb-3">
                                <input class="form-control" id="bill_date_from" type="date" v-model="fields.bill_date_from" />
                                <label for="bill_date_from">Bill Date From</label>
                            </div>
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="bill_date_to" type="date" v-model="fields.bill_date_to" />
                                <label for="bill_date_to">Bill Date To</label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group has-float-label mb-3">
                                <v-select v-model="fields.sup_ids" :filterable="false" :options="supplier_list" label="name"
                                    :reduce="(supplier) =>supplier.id" id="supplier_id" @search="onSupplierSearch" placeholder="Search Supplier No. ..." multiple>
                                    <template slot="no-options">
                                        Type to search Supplier No. ...
                                    </template>
                                </v-select>
                                <label for="supplier_id">Supplier No</label>
                            </div>
                            <button type="button" class="btn btn-outline-success btn-sm pull-right" @click="getReports" :disabled="disableFilterBtn"><i class="fa fa-search"></i> Generate </button>
                        </div>
                        
                    </div>
                    
                </div>
            </div>
            <div v-if="resultFlag">
                <div v-if="itemListFlag">
                    <div class="panel">
                        <div class="panel-body">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="panel panel-info border-panel" id="exportArea">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-2">
                                Details
                            </div>
                            
                            <div class="col-6 pl-0 pr-0 text-center">
                                <b class="">Total PO: {{ result.po_summary.total_po }}, Total Amount: {{ result.po_summary.total_po_amount }}</b>
                            </div>
                            <div class="col-4 p-0">
                               <a v-if="parseInt(result.po_summary.total_po) > 0" @click="excelDownload"
                                    class="btn btn-xs btn-info hidden-print pull-right mr-5"
                                    id="excel"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Excel Download">
                                    <i class="fa fa-file-excel-o"></i >
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body pa-5"> 
                        <div class="table-container" style="position: relative;">
                            <div class="fixed_making">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList" border="1">
                                    <thead class="top_fixed_area">
                                        <tr class="text-center active">
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.sup_name != null && search.sup_name.length > 0?'text-success':'text-default'">
                                                    Supplier
                                                    <i @click="toggleFilterModal('sup_name', result.supplierList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.po_no != null && search.po_no.length > 0?'text-success':'text-default'">
                                                    PO/IJO NO
                                                    <i @click="toggleFilterModal('po_no', result.poNoList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                PO Date
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                PO Amount
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.po_type != null && search.po_type.length > 0?'text-success':'text-default'">
                                                   PO Category
                                                    <i @click="toggleFilterModal('po_type', result.poTypeList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.grn_status != null && search.grn_status.length > 0?'text-success':'text-default'">
                                                    GRN Status
                                                    <i @click="toggleFilterModal('grn_status', result.grnStatusList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                GRN Date
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                GRN No
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                GRN Amount
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.grn_journal_status != null && search.grn_journal_status.length > 0?'text-success':'text-default'">
                                                    GRN Journal Status
                                                    <i @click="toggleFilterModal('grn_journal_status', result.grnJournalStatusList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="110">
                                                <b :class="search.grn_journal_code != null && search.grn_journal_code.length > 0?'text-success':'text-default'">
                                                    GRN Journal
                                                    <i @click="toggleFilterModal('grn_journal_code', result.grnJournalList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                GRN Jouranl Amount
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.expense_status != null && search.expense_status.length > 0?'text-success':'text-default'">
                                                    Expense Status
                                                    <i @click="toggleFilterModal('expense_status', result.expenseStatusList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="110">
                                                <b :class="search.expense_journal_code != null && search.expense_journal_code.length > 0?'text-success':'text-default'">
                                                    Expense Journal
                                                    <i @click="toggleFilterModal('expense_journal_code', result.expenseJournalList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                Expense Jouranl Amount
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.bill_journal_status != null && search.bill_journal_status.length > 0?'text-success':'text-default'">
                                                    Bill Journal Status
                                                    <i @click="toggleFilterModal('bill_journal_status', result.billJournalStatusList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="110">
                                                <b :class="search.bill_journal_code != null && search.bill_journal_code.length > 0?'text-success':'text-default'">
                                                    Bill Journal
                                                    <i @click="toggleFilterModal('bill_journal_code', result.billJournalList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                Bill Jouranl Amount
                                            </th>
                                            <th nowrap class="vertical-align" width="110">
                                                <b :class="search.bill_journal_code != null && search.bill_journal_code.length > 0?'text-success':'text-default'">
                                                    Payment Status
                                                    <i @click="toggleFilterModal('bill_payment_status', result.billPaymentStatusList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                Bill No
                                            </th>
                                        </tr>
                                        
                                    </thead>
                                    <tbody class="xyz-body">
                                        <template v-if="result.poList && result.poList.length > 0" v-for="(po, r) in result.poList">
                                            <tr>
                                                <td nowrap class="text-left">{{ po.sup_name }}</td>
                                                <td nowrap class="text-left">{{ po.po_no }}</td>
                                                <td nowrap class="text-center">{{ po.po_date }}</td>
                                                <td class="text-center">{{ po.po_price }}</td>
                                                <td class="text-center">{{ po.po_type }}</td>
                                                <td class="text-center">{{ po.grn_status }}</td>
                                                <td class="text-center">
                                                    <!-- {{ renderData(po.grn_date) }} -->
                                                    <p nowrap class="nowrap" v-for="grn_date in po.grn_date_data">
                                                        {{ grn_date }}
                                                    </p>
                                                </td>
                                                <td class="text-left">
                                                    <p nowrap class="nowrap" v-for="grn_ref in po.grn_data">
                                                        {{ grn_ref }}
                                                    </p>
                                                </td>
                                                <td class="text-center">{{ po.grn_price }}</td>
                                                <td class="text-center">{{ po.grn_journal_status }}</td>
                                                <td class="text-left">
                                                    <p nowrap class="nowrap" v-for="(grn_journal,gkey) in po.grn_journal_data">
                                                        <a target="_blank" :href="url+'/accounting/entries/'+gkey+'/edit?type=manual'">
                                                            {{ grn_journal }}
                                                        </a>
                                                    </p>
                                                </td>
                                                <td class="text-center">{{ po.grn_journal_amount }}</td>
                                                <td class="text-center">{{ po.expense_status }}</td>
                                                <td class="text-left">
                                                    <p nowrap class="nowrap" v-for="(expense_journal,gkey) in po.expense_journal_data">
                                                        <a target="_blank" :href="url+'/accounting/entries/'+gkey+'/edit?type=manual'">
                                                            {{ expense_journal }}
                                                        </a>
                                                    </p>
                                                </td>
                                                <td class="text-center">{{ po.expense_journal_amount }}</td>
                                                <td class="text-center">{{ po.bill_journal_status }}</td>
                                                <td class="text-left">
                                                    <p nowrap class="nowrap" v-for="bill_journal in po.bill_journal_data">
                                                        {{ bill_journal }}
                                                    </p>
                                                    <p nowrap class="nowrap" v-for="(bill_journal,gkey) in po.bill_journal_data">
                                                        <a target="_blank" :href="url+'/accounting/entries/'+gkey+'/edit?type=manual'">
                                                            {{ bill_journal }}
                                                        </a>
                                                    </p>
                                                </td>
                                                <td class="text-center">{{ po.bill_journal_amount }}</td>
                                                <td class="text-left">{{ po.bill_payment_status }}</td>
                                                <td class="text-left">{{ po.bill_no }}</td>
                                                
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="12" class="text-center">No data found!</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>
            </div>
            
            <!-- Filter Modal -->
            <div v-if="showFilterModal" class="filter-modal" :style="{ top: modalPosition.top + 'px', left: modalPosition.left + 'px' }">
                <div v-if="filter_modal.loader">
                    Loading ...
                </div>
                <div v-else class="filter-modal-content">
                    <b class="text-center text-capitalize"> {{ filter_modal.column == 'widths'?'Actual Width':filter_modal.column }} </b>

                    <!-- Search Bar -->
                    <div class="search-container">
                      <input
                        type="text"
                        v-model="filter_modal.search"
                        placeholder="Search"
                        class="search-input"
                      />
                    </div>

                    <!-- Select All Option -->
                    <div class="custom-control custom-checkbox filter-option select-all">
                        <input type="checkbox" class="custom-control-input" id="filterCheckAll" v-model="filter_modal.select_all" @change="toggleSelectAll($event, 'all')">
                        <label class="custom-control-label" for="filterCheckAll">Select All</label>
                    </div>

                    <!-- Filter Options -->
                    <div class="filter-options" style="height: 170px; overflow: auto;">
                        <div v-for="(option, index) in filteredOptions" :key="index" class="custom-control custom-checkbox filter-option">
                            <input type="checkbox" class="custom-control-input" :id="'filterCheck'+index" v-model="option.checked" :value="option" @change="toggleSelectAll($event, 'single', option.item)">
                            <label class="custom-control-label" :for="'filterCheck'+index">{{ option.item }}</label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="filter-action-buttons">
                      <button class="btn btn-sm btn-outline-success ok-btn" @click="applyFilter">&nbsp;<i class="fa fa-check" aria-hidden="true"></i> OK &nbsp;</button>
                      <button class="btn btn-sm btn-outline-danger cancel-btn" @click="toggleFilterModal"><i class="fa fa-times" aria-hidden="true"></i> Cancel</button>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
</template>

<script>
    import { http } from '@/http';

    export default {
        name: "PoSupport",
        components: { 
            
        },
        data() {
            return {
                pageLoader: false,
                filter_modal:{
                    loader: false,
                    column: '',
                    search: '',
                    select_all: false,
                    items: [],
                    selected: [],
                },
                modalPosition: { top: 0, left: 0 }, // Modal position
                showFilterModal: false, // Show/Hide Filter Modal
                po_ijo_list: [],
                url: window.location.origin,
                disableFilterBtn: false,
                top_header_expand: true,
                itemListFlag: false,
                resultFlag: false,
                fields: {
                    unit_ids:[],
                    po_ids:[],
                    sup_ids:[],
                    po_date_from:null,
                    po_date_to:null,
                    grn_date_from:null,
                    grn_date_to:null,
                    bill_date_from:null,
                    bill_date_to:null,
                },
                search: {
                    sup_name: [],
                    po_no: [],
                    grn_status: [],
                    po_type: [],
                    grn_journal_status: [],
                    grn_journal_code: [],
                    expense_status: [],
                    expense_journal_code: [],
                    bill_journal_status: [],
                    bill_journal_code: [],
                    bill_payment_status: [],
                },
                po_list: [],
                supplier_list: [],
                billCategory:[
                    'PO', 'IJO', 'Project'
                ],
                base_result:[],
                result:[],
            };
        },
        props:['attributes'],
        mounted() {
            //
        },

        created() {
            // 
        },
        computed: {
            filteredOptions() {
              let options = [];
              const searchQuery = this.filter_modal.search.toLowerCase();
              return this.filter_modal.items.filter(option => option.item.toString().toLowerCase().includes(searchQuery));
            },
        },
        methods: {
            renderData(datesData) {
                if (!datesData || typeof datesData !== 'string') {
                    return ''; 
                }
                const dates = datesData.split(',');

                // Initialize an array to store the grouped dates
                let groupedDates = [];
                let currentGroup = [];
                let currentMonthYear = ''; // To store the current year-month (YYYY-MM)

                // Loop through each date and group consecutive dates
                for (let i = 0; i < dates.length; i++) {
                    const currentDate = dates[i];
                    const currentMonth = currentDate.slice(0, 7); // Extract YYYY-MM part
                    const currentDay = currentDate.slice(-2); // Extract day part (DD)

                    // If the currentMonth is the same as the last one, group the days
                    if (currentMonth === currentMonthYear) {
                      currentGroup.push(currentDay); // Add day to the current group
                    } else {
                      // If the month is different, push the previous group with its month and reset the group
                      if (currentGroup.length > 0) {
                        groupedDates.push(`${currentMonthYear}-${currentGroup.join(',')}`);
                      }
                      currentMonthYear = currentMonth; // Update currentMonthYear to the new month
                      currentGroup = [currentDay]; // Start a new group with the current day
                    }

                    // If it's the last date, add the current group
                    if (i === dates.length - 1) {
                      groupedDates.push(`${currentMonthYear}-${currentGroup.join(',')}`);
                    }
                }

                // Join the grouped dates with commas and return the final formatted string
                return groupedDates.join(',');
            },
            onSupplierSearch(search, loading) {
                if (search.length && search.length > 2) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.supplier_list = [];
                        axios.get(`/accounting/supports/supplier-seach?search_text=${search}`)
                            .then((response) => {
                                this.supplier_list = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            onPoSearch(search, loading) {
                if (search.length && search.length > 2) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.po_list = [];
                        axios.get(`/accounting/supports/po-seach?search_text=${search}&unit_ids=${this.fields.unit_ids}`)
                            .then((response) => {
                                this.po_list = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            setData()
            {
                // 
            },
            async getReports() {
                let flag = 0;
                if(this.fields.unit_ids.length > 0){
                    flag = 1;
                }
                if(this.fields.po_ids.length > 0){
                    flag = 1;
                }
                if(this.fields.sup_ids.length > 0){
                    flag = 1;
                }
                if(this.fields.po_date_from != null && this.fields.po_date_to != null){
                    flag = 1;
                }

                if(this.fields.grn_date_from != null && this.fields.grn_date_to != null){
                    flag = 1;
                }

                if(this.fields.bill_date_from != null && this.fields.bill_date_to != null){
                    flag = 1;
                }

                if(this.fields.bill_category != null && this.fields.bill_category != ''){
                    flag = 1;
                }

                if(flag == 0){
                    $.notify('Please Select At Least One Option')
                    return ;
                }

                this.resultFlag = true;
                this.itemListFlag = true;
                this.disableFilterBtn = true;
                this.base_result = [];
                this.result = [];
                await axios.get(this.url+'/accounting/supports/po_ijo_check_report', {
                    params: this.fields
                })
                .then(response => {
                    if(response.data.type === 'success'){
                        this.disableFilterBtn = false;
                        this.itemListFlag = false;
                        this.base_result = response.data.values;
                        this.result = JSON.parse(JSON.stringify(this.base_result));
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    this.disableFilterBtn = false;
                    $('.app-loader').hide();
                })
            },
            async onChangeSearch(){
                let flag = 1;
                
                if (flag === 1) {
                    $('.app-loader').show();
                    let data = {
                        search: this.search,
                        po_list: this.base_result.poList,
                    };
                    await axios.post(this.url+'/accounting/supports/po_ijo_check_report_filter', data)
                    .then(response => {
                        // console.log(this.search)
                        if(response.data.type === 'success'){
                            this.result.poList = response.data.values.poList;
                            this.result.po_summary = response.data.values.po_summary;
                            if(this.search.sup_name == null || this.search.sup_name.length == 0){
                                this.result.supplierList = response.data.values.supplierList
                            }
                            if(this.search.po_no == null || this.search.po_no.length == 0){
                                this.result.poNoList = response.data.values.poNoList
                            }
                            if(this.search.grn_status == null || this.search.grn_status.length == 0){
                                this.result.grnStatusList = response.data.values.grnStatusList
                            }
                            if(this.search.grn_journal_status == null || this.search.grn_journal_status.length == 0){
                                this.result.grnJournalStatusList = response.data.values.grnJournalStatusList
                            }
                            if(this.search.grn_journal_code == null || this.search.grn_journal_code.length == 0){
                                this.result.grnJournalList = response.data.values.grnJournalList
                            }
                            if(this.search.expense_status == null || this.search.expense_status.length == 0){
                                this.result.expenseStatusList = response.data.values.expenseStatusList
                            }
                            if(this.search.expense_journal_code == null || this.search.expense_journal_code.length == 0){
                                this.result.expenseJournalList = response.data.values.expenseJournalList
                            }
                            if(this.search.po_type == null || this.search.po_type.length == 0){
                                this.result.poTypeList = response.data.values.poTypeList
                            }
                            if(this.search.bill_journal_status == null || this.search.bill_journal_status.length == 0){
                                this.result.billJournalStatusList = response.data.values.billJournalStatusList
                            }
                            if(this.search.bill_journal_code == null || this.search.bill_journal_code.length == 0){
                                this.result.billJournalList = response.data.values.billJournalList
                            }
                            if(this.search.bill_payment_status == null || this.search.bill_payment_status.length == 0){
                                this.result.billPaymentStatusList = response.data.values.billPaymentStatusList
                            }
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                        $('.app-loader').hide();
                    })
                    .finally(error => {
                        $('.app-loader').hide();
                        // this.disableFilterBtn = false;
                    })
                }
                
            },
            
            toggleFilterModal(column = "", itemData = [], event = null) {
                this.showFilterModal = !this.showFilterModal;

                if (this.showFilterModal) {
                    // Prepare filter modal and set initial loader state
                    this.filter_modal = {
                        ...this.filter_modal,
                        loader: true,
                        column: column,
                    };

                    // Default to empty array if the column is not found in search
                    const search_column = Array.isArray(this.search[column]) ? this.search[column] : [];

                    // Check if itemData is a valid array, map values accordingly
                    const itemList = Array.isArray(itemData) 
                        ? itemData.map(val => ({
                            item: val,
                            checked: search_column.includes(val),
                        }))
                        : [];

                    // Set selected items and items list in the modal
                    this.filter_modal = {
                        ...this.filter_modal,
                        selected: search_column,
                        items: itemList,
                    };

                    // Adjust modal position based on the filter icon's position if event is passed
                    if (event) {
                        const rect = event.target.getBoundingClientRect();
                        const modalOffsetX = 10; // Adjust horizontal position
                        const modalOffsetY = 20; // Adjust vertical position
                        const modalWidth = 250;
                        // let left = rect.left + window.scrollX;
                        // left = left - 170;
                        let left = rect.left + window.scrollX;
                        
                        if ((rect.left + modalWidth + modalOffsetX) > window.innerWidth) {
                            left = left - modalWidth - modalOffsetX - 30; // Align modal to the right edge
                        }else{
                            left = left - 170;
                        }
                        if (left < 0) {
                            left = modalOffsetX; // Push modal away from the left edge
                        }
                        
                        this.modalPosition = {
                            top: rect.bottom + modalOffsetY + window.scrollY - 10,  // Accurate Y position
                            // left: rect.left + modalOffsetX + window.scrollX - 180,  // Accurate X position
                            left: left,  // Accurate X position
                        };
                    }
                } else {
                    // Reset modal state when closing
                    this.resetFilterModal();
                }

                // Ensure loader is turned off after the modal has loaded
                this.filter_modal.loader = false;
            },

            toggleSelectAll(event, category, value = null) {
                if(category == 'single'){
                    if (event.target.checked) {
                        this.filter_modal.selected.push(value);
                    }else{
                        const index = this.filter_modal.selected.indexOf(value);
                        if (index !== -1) {
                            this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.po_no
                        }
                    }
                }else{
                    if (event.target.checked) {
                        // User is checking all items
                        this.filter_modal.select_all = true;
                        this.filteredOptions.forEach((item) => {
                            if (!item.checked) {
                                item.checked = true;
                                if (!this.filter_modal.selected.includes(item.item)) {
                                    this.filter_modal.selected.push(item.item);
                                }
                            }
                        });
                    } else {
                        // User is unchecking all items
                        this.filter_modal.select_all = false;
                        this.filteredOptions.forEach((item) => {
                            if (item.checked) {
                                item.checked = false;
                                const index = this.filter_modal.selected.indexOf(item.item);
                                if (index !== -1) {
                                    this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.po_no
                                }
                            }
                        });
                    }
                }
            },
            applyFilter() {
                let selectedItem = Array.isArray(this.filter_modal.selected) ? this.filter_modal.selected : [];
                let column = this.filter_modal.column;
                this.search[column] = selectedItem;
                this.onChangeSearch();
                this.showFilterModal = false;
                this.resetFilterModal();
            },
            resetFilterModal(){
                this.filter_modal = {
                    loader: false,
                    column: '',
                    search: '',
                    select_all: false,
                    items: [],
                    selected: [],
                };
            },
            excelDownload() {
                var excelTemplate = '<html> ' +
                    '<head> ' +
                    '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                    '</head> ' +
                    '<body> ' +
                    document.getElementById("exportArea").innerHTML +
                    '</body> ' +
                    '</html>';

                // Create a Blob with the HTML content
                var blob = new Blob([excelTemplate], { type: 'application/vnd.ms-excel' });

                // Create a download link
                var link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'po-list.xls';

                // Trigger download
                link.click();

                return false;
            },
        },
    };
</script>
<style scoped>
    .form-v-select>div{
        height: 37px;
        border-radius: 10px;
    }
    .panel{
        margin-bottom: 5px;
        margin-top: 5px;
    }
    .fixed_making{
        height: calc(60vh);
        overflow: auto;
    }
    .form-group {
        margin-bottom: 5px;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .pa-5{
        padding: 5px !important;
    }
    .pa-7{
        padding: 7px !important;
    }
    .v-select-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .v-select-list {
        z-index: 9999;
    }

    /* General modal styling */
    .filter-modal {
      position: absolute;
      background-color: white;
      border: 1px solid #ccc;
      padding: 20px;
      width: 250px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      border-radius: 4px;
    }

    .filter-modal-content {
      display: flex;
      flex-direction: column;
    }

    .search-container {
      margin-bottom: 10px;
    }

    .search-input {
      width: 100%;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .filter-option {
      margin-bottom: 10px;
      display: flex;
      align-items: center;
    }

    .filter-option input {
      margin-right: 10px;
    }

    .select-all {
      margin-bottom: 10px;
    }

    .filter-action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .filter-option label{
        margin-bottom: 0px;
    }
    .color-success{
        background:#c7eed8;
        color: #fff;
        border-color: #98dfb6;
    }
    .color-warning{
        background:#ffed4a;
        color: #fff;
        border-color: #ffed4a;
    }
    .nowrap {
        white-space: nowrap;
    }
</style>
