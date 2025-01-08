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
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.unit_ids" :options="attributes.units" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" class="form-v-select" placeholder="Choose units..." id="unit" multiple></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label mb-3">
                                <v-select v-model="fields.bill_type_id" :options="attributes.billType" label="bill_type" :reduce="(bill) => bill.id" class="form-v-select" placeholder="Choose bill type..." id="bill-type"></v-select>
                                <label for="bill-type">Bill Type</label>
                            </div>
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.bill_category" :options="billCategory" class="form-v-select" placeholder="Choose bill category..." id="bill-category"></v-select>
                                <label for="bill-category">Bill Category</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.invoice_ids" :filterable="false" :options="invoice_list" label="invoice_no"
                                    :reduce="(invoice) =>invoice.id" id="invoice_id" @search="onInvoiceSearch" @input="setData()" placeholder="Search invoice No. ..." multiple>
                                    <template slot="no-options">
                                        Type to search Invoice No. ...
                                    </template>
                                </v-select>
                                <label for="invoice">Invoice</label>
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
                        <div class="col-md-2 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group mb-3">
                                <input class="form-control" id="bill_entry_date_from" type="date" v-model="fields.bill_entry_date_from" />
                                <label for="bill_entry_date_from">Bill Entry Date From</label>
                            </div>
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="bill_entry_date_to" type="date" v-model="fields.bill_entry_date_to" />
                                <label for="bill_entry_date_to">Bill Entry Date To</label>
                            </div>
                        </div>
                        
                        <div class="col-2">
                            <button type="button" class="btn btn-outline-success btn-sm" @click="getReports" :disabled="disableFilterBtn"><i class="fa fa-search"></i></button>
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
                            <div class="col-3">
                                <p v-if="fields.bill_type_id == 1 || base_result.ac_head_info.length > 1">Details</p>
                                <p v-else>
                                   A/C Head: {{ base_result.ac_head_info[0].code }} - {{ base_result.ac_head_info[0].name }} 
                                </p>
                            </div>
                            
                            <div class="col-3 pl-0 pr-0 text-center">
                                <b class="">Total Bill: {{ result.bill_summary.total_bill }}, Total Amount: {{ result.bill_summary.total_bill_amount }}</b>
                            </div>
                            <div class="col-4 p-0">
                               <a v-if="parseInt(result.bill_summary.total_bill) > 0" @click="excelDownload"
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
                                                <b :class="search.unit_name != null && search.unit_name.length > 0?'text-success':'text-default'">
                                                    Unit
                                                    <i @click="toggleFilterModal('unit_name', result.unitList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th class="vertical-align" v-if="fields.bill_type_id == null || fields.bill_type_id == '1'">
                                                Bill Type
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.invoice_no != null && search.invoice_no.length > 0?'text-success':'text-default'">
                                                    Invoice No
                                                    <i @click="toggleFilterModal('invoice_no', result.invNoList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.code != null && search.code.length > 0?'text-success':'text-default'">
                                                    Reference
                                                    <i @click="toggleFilterModal('code', result.codeList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                Bill Date
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                Entry Date
                                            </th>
                                            <th nowrap class="vertical-align" width="80">
                                                Bill Amount
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.bill_category != null && search.bill_category.length > 0?'text-success':'text-default'">
                                                    Bill Category
                                                    <i @click="toggleFilterModal('bill_category', result.billCategoryList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.sup_name != null && search.sup_name.length > 0?'text-success':'text-default'">
                                                    Supplier
                                                    <i @click="toggleFilterModal('sup_name', result.supList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th v-if="fields.bill_type_id == 1 || base_result.ac_head_info.length > 1" nowrap class="vertical-align" width="120">
                                                <b :class="search.ac_head != null && search.ac_head.length > 0?'text-success':'text-default'">
                                                    A/C Head
                                                    <i @click="toggleFilterModal('ac_head', result.acHeadList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.payable_issue != null && search.payable_issue.length > 0?'text-success':'text-default'">
                                                    Payable Status
                                                    <i @click="toggleFilterModal('payable_issue', result.payableIssueList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.payable_journal != null && search.payable_journal.length > 0?'text-success':'text-default'">
                                                    Payable Journal
                                                    <i @click="toggleFilterModal('payable_journal', result.payableJournalList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.payment_issue != null && search.payment_issue.length > 0?'text-success':'text-default'">
                                                    Payment Status
                                                    <i @click="toggleFilterModal('payment_issue', result.paymentIssueList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            <th nowrap class="vertical-align" width="120">
                                                <b :class="search.payment_journal != null && search.payment_journal.length > 0?'text-success':'text-default'">
                                                    Payment Journal
                                                    <i @click="toggleFilterModal('payment_journal', result.paymentJournalList, $event)" class="las la-filter f-16"></i>
                                                </b>
                                            </th>
                                            
                                        </tr>
                                        
                                    </thead>
                                    <tbody class="xyz-body">
                                        <template v-if="result.billList && result.billList.length > 0" v-for="(bill, r) in result.billList">
                                            <tr>
                                                <td nowrap class="text-left">{{ bill.unit_name }}</td>
                                                <td class="text-left" v-if="fields.bill_type_id == null || fields.bill_type_id == '1'">{{ bill.bill_name }}</td>
                                                <td nowrap class="text-center">{{ bill.invoice_no }}</td>
                                                <td class="text-center">{{ bill.code }}</td>
                                                <td nowrap class="text-center">{{ bill.bill_of_date }}</td>
                                                <td class="text-center">{{ (bill.created_at) }}</td>
                                                <td class="text-center">{{ bill.amount }}</td>
                                                <td class="text-center">{{ bill.bill_category }}</td>
                                                <td class="text-center">{{ bill.sup_name }}</td>
                                                <td v-if="fields.bill_type_id == 1 || base_result.ac_head_info.length > 1" class="text-left">{{ bill.ac_head }}</td>
                                                <td class="text-center">{{ bill.payable_issue }}</td>
                                                <td class="text-center">
                                                    <template v-if="bill.payable_journal && bill.payable_journal.code !== undefined">
                                                        <a target="_blank" :href="url+'/accounting/entries/'+bill.payable_journal.id+'/edit?type=manual'" v-if="bill.payable_edit_status == 1">
                                                            {{ bill.payable_journal.code }} [{{ bill.payable_journal.amount }} {{ bill.payable_journal.exchange_info }}]
                                                        </a>
                                                        <b v-else class="d-block">{{ bill.payable_journal.code }} [{{ bill.payable_journal.amount }} {{ bill.payable_journal.exchange_info }}]</b>
                                                        <p v-for="(items, key) in bill.payable_journal.items" class="nowrap">
                                                            [{{key}}]
                                                            <template v-for="item in items">
                                                                <span>{{item.code }}-{{item.name}}</span>
                                                            </template>
                                                        </p>
                                                    </template>
                                                    <p v-else></p>
                                                </td>
                                                <td class="text-center">{{ bill.payment_issue }}</td>
                                                <td class="text-center">
                                                    <template v-if="bill.payment_journal && bill.payment_journal.code !== undefined">
                                                        <a target="_blank" :href="url+'/accounting/entries/'+bill.payment_journal.id+'/edit?type=manual'" v-if="bill.payment_edit_status == 1">
                                                            {{ bill.payment_journal.code }} [{{ bill.payment_journal.amount }} {{ bill.payment_journal.exchange_info }}]
                                                        </a>
                                                        <b v-else class="d-block">
                                                            {{ bill.payment_journal.code }} [{{ bill.payment_journal.amount }} {{ bill.payment_journal.exchange_info }}]
                                                        </b>
                                                        <p v-for="(items, key) in bill.payment_journal.items" class="nowrap">
                                                            [{{key}}]
                                                            <template v-for="item in items">
                                                                <span>{{item.code }}-{{item.name}}</span>
                                                            </template>
                                                        </p>
                                                    </template>
                                                    <p v-else></p>
                                                </td>
                                                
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
        name: "BillMonitoringSupport",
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
                url: window.location.origin,
                disableFilterBtn: false,
                top_header_expand: true,
                itemListFlag: false,
                resultFlag: false,
                invoice_list: [],
                fields: {
                    unit_ids:[],
                    invoice_ids:[],
                    bill_date_from:null,
                    bill_date_to:null,
                    bill_entry_date_from:null,
                    bill_entry_date_to:null,
                    bill_type_id: null,
                    bill_category: null
                },
                search: {
                    unit_name: [],
                    invoice_no: [],
                    code: [],
                    bill_category: [],
                    ac_head: [],
                    sup_name: [],
                    payable_issue: [],
                    payable_journal: [],
                    payment_issue: [],
                    payment_journal: [],
                },
                billCategory:[
                    'Supplier Bill', 'Without Supplier Bill'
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
            onInvoiceSearch(search, loading) {
                if (search.length && search.length > 2) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.invoice_list = [];
                        axios.get(`/accounting/supports/invoice-seach?search_text=${search}&unit_ids=${this.fields.unit_ids}&bill_type_id=${this.fields.bill_type_id}`)
                            .then((response) => {
                                this.invoice_list = response.data;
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
                // if((this.fields.bill_type_id == null || this.fields.bill_type_id == '') && (this.fields.invoice_ids == null || this.fields.invoice_ids.length == 0) && (this.fields.bill_category == null || this.fields.bill_category == '')){
                //     $.notify('Please Select Bill type')
                //     return ;
                // }
                
                if(this.fields.invoice_ids != null && this.fields.invoice_ids.length  > 0){
                    flag = 1;
                }

                if(this.fields.bill_category != null && this.fields.bill_category != ''){
                    flag = 1;
                }

                if(this.fields.bill_date_from != null && this.fields.bill_date_to != null){
                    flag = 1;
                }

                if(this.fields.bill_entry_date_from != null && this.fields.bill_entry_date_to != null){
                    flag = 1;
                }

                if(flag == 0){
                    $.notify('Please Select Date/Entry Date Option')
                    return ;
                }
                this.top_header_expand = false;
                this.resetFilterModal();
                this.resetSearch();
                this.resultFlag = true;
                this.itemListFlag = true;
                this.disableFilterBtn = true;
                this.base_result = [];
                this.result = [];
                await axios.get(this.url+'/accounting/supports/bill-monitoring-report', {
                    params: this.fields
                })
                .then(response => {
                    console.log(response.data);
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
                        bill_list: this.base_result.billList,
                    };
                    await axios.post(this.url+'/accounting/supports/bill-monitoring-report-filter', data)
                    .then(response => {
                        // console.log(this.search)
                        if(response.data.type === 'success'){
                            this.result.billList = response.data.values.billList;
                            this.result.bill_summary = response.data.values.bill_summary;
                            
                            if(this.search.unit_name == null || this.search.unit_name.length == 0){
                                this.result.unitList = response.data.values.unitList
                            }
                            if(this.search.invoice_no == null || this.search.invoice_no.length == 0){
                                this.result.invNoList = response.data.values.invNoList
                            }
                            if(this.search.code == null || this.search.code.length == 0){
                                this.result.codeList = response.data.values.codeList
                            }
                            if(this.search.bill_category == null || this.search.bill_category.length == 0){
                                this.result.billCategoryList = response.data.values.billCategoryList
                            }
                            if(this.search.ac_head == null || this.search.ac_head.length == 0){
                                this.result.acHeadList = response.data.values.acHeadList
                            }
                            if(this.search.sup_name == null || this.search.sup_name.length == 0){
                                this.result.supList = response.data.values.supList
                            }
                            if(this.search.payable_issue == null || this.search.payable_issue.length == 0){
                                this.result.payableIssueList = response.data.values.payableIssueList
                            }
                            if(this.search.payable_journal == null || this.search.payable_journal.length == 0){
                                this.result.payableJournalList = response.data.values.payableJournalList
                            }
                            if(this.search.payment_issue == null || this.search.payment_issue.length == 0){
                                this.result.paymentIssueList = response.data.values.paymentIssueList
                            }
                            if(this.search.payment_journal == null || this.search.payment_journal.length == 0){
                                this.result.paymentJournalList = response.data.values.paymentJournalList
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
            resetSearch() {
                Object.keys(this.search).forEach(key => {
                    this.search[key] = [];
                });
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
                link.download = 'bill-list.xls';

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
