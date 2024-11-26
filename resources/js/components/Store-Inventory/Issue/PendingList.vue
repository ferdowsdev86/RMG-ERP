<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body approval-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <!-- <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Issue Pending List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            autofocus
                                            @input="onSearchInput()"
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">
                                    <v-data-table
                                        :headers="headers"
                                        :options.sync="options"
                                        :items="filteredData"
                                        :items-per-page="10"
                                        :search="search"
                                        :server-items-length="totalDesserts"
                                        :loading="loading"
                                        class="elevation-2"
                                    >
                                        
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-slot:item.requisition_no="{ item }">
                                            
                                            <a class="" :href="url+'/store_inventory/requisition/requisition-operation/' +
                                                    item.id +
                                                    '?send=issue'
                                                "
                                                >
                                                    {{ item.requisition_no }}
                                                </a>
                                        </template>
                                        <template #item.actions="{ item }">
                                            <a v-if="item.status == 1" :href="url+'/store_inventory/raw-material/issue-pending/'+item.id" data-toggle="tooltip" data-placement="top" title="" data-original-title="Issue for Action">
                                                <i class="las la-plus-square text-yellow f-25"></i>
                                            </a>
                                        </template>
                                    </v-data-table>
                                </div> -->

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- edit-modal -->

                        <!-- </v-container> -->
                    </v-main>
                    <!-- export button -->
                    <!-- <div
                        class="table-footer-prepend d-flex pl-2 align-center"
                    ></div> -->
                    <!-- export button -->
                </v-app>
            </div>
            
        </div>
        
    </div>

    <!-- /.page-content -->
</template>

<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "StoreIssuePendingList",
    components: {
        DataTable
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            to:'',
            from:'',
            page:'',
            prev_page_url:'',
            next_page_url:'',
            currentPage:'',
            totalPages:'',
            options: {},
            filterUnitInput: "",
            filterDepartmentInput: "",
            filterInvoiceInput: "",
            dialogApproval: false,
            voicetext: "",
            slipdata: {},
            slipstatus: false,
            // dialog: false,
            item: {
                id: "",
            },
            search: "",
            dataUrl: "/store_inventory/store-issue-pending-list-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Req. No",
                    type: "custom-html",
                    key: "requisition_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        return '<a class="text-success" target="_blank" href="'+window.location.origin+'/store_inventory/requisition/requisition-operation/'+row.id+'?send=requisition">'+row.requisition_no+'</a>';
                    }
                },
                {
                    title: "Item",
                    type: "select",
                    options: [
                        { value: 1, label: 'Fabric' },
                        { value: 2, label: 'Acc' },
                    ],
                    // type: "text",
                    key: "item_category",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                },
                {
                    title: "Style",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Order",
                    type: "text",
                    key: "order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Group Qty",
                    type: "text",
                    key: "order_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '45px'
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px'
                },
                {
                    title: "Req. Date",
                    type: "daterange",
                    key: "requisition_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Review By",
                    type: "text",
                    key: "approval_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        if(row.status != '1'){
                            return '<span class="badge badge-warning">Pending</span>';
                        }else{
                            return row.approval_name;
                        }
                    }
                },
                {
                    title: "Category",
                    type: "select",
                    options: [
                        { value: 4, label: 'FTL' },
                        { value: 3, label: 'Size Side' },
                        { value: 0, label: 'Bulk' },
                    ],
                    key: "requisition_category",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderCategory,
                    width: '60px'
                },
                {
                    title: "Req. Qty",
                    type: "text",
                    key: "requisition_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Issue",
                    type: "text",
                    key: "issue_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Status",
                    type: "select",
                    options: [
                        { value: 2, label: 'Pending' },
                        { value: 1, label: 'Partial' },
                    ],
                    key: "delivery_status",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                    render: row => {
                        if(row.delivery_status == 0){
                            return '<span class="badge badge-warning">Pending</span>';
                        }else{
                            return '<span class="badge badge-primary">Partial</span>';
                        }
                    }
                },
                {
                    title: "Action",
                    type: "custom-html",
                    key: "req_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: false,
            },
            headers: [
                
            ],
            tableData: [],
        };
    },
    // props: ["dbdata"],
    mounted() {
        // this.$nextTick(() => {
        //     setTimeout(() => {
        //             this.$refs.focusSearch.$refs.input.focus()
        //         })
        //     })
    },
    // created() {
    //     this.tableData = this.dbdata;
    // },
    watch: {
        options: {
            handler () {
              this.getDataLoad()
            },
            deep: true,
        },
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterUnitInput) {
                conditions.push(this.filterUnit);
            }
            if (this.filterDepartmentInput) {
                conditions.push(this.filterSupplier);
            }
            if (this.filterInvoiceInput) {
                conditions.push(this.filterInvoice);
            }

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }

            return this.tableData;
        },
        searchModify() {},
    },
    methods: {
        renderStatus(row) {
            if(row.status == '1'){
                return `
                <a href="${this.url}/store_inventory/raw-material/issue-pending/${row.id}" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Issue for Action">
                    <i class="las la-plus-square text-yellow f-25"></i>
                </a>`;
            }
            
        },
        renderCategory(row) {
            if (row.requisition_type == 4) {
                return `<span class="badge badge-success">FTL</span>`;
            }else if (row.requisition_type == 3) {
                return `<span class="badge badge-warning">Size Side</span>`;
            } else {
                return `<span class="badge badge-primary">Bulk</span>`;
            }
        },
        getDataLoad(){
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios.get(this.url+'/store_inventory/store-issue-pending-list',{
                params: {
                    sortBy: sortBy[0],
                    sortDesc: sortDesc[0],
                    page: page,
                    itemsPerPage: itemsPerPage,
                }
            })
            .then(response => {
                // console.log(response.data);
                self.tableData = response.data.data;
                self.totalDesserts = response.data.total;
                self.page = response.data.page;
                self.next_page_url = response.data.next_page_url;
                self.prev_page_url = response.data.prev_page_url;
                self.to = response.data.to;
                self.from = response.data.from;
                self.currentPage = response.data.currentPage;
                self.totalPages = response.data.totalPages;
                self.loading = false
            })
            .catch(error => {
                $('.app-loader').hide();
                $.notify("Something wrong, please try again!", 'error');
                console.log(error)
            })
        },
        filterUnit(item) {
            return item.unit.hr_unit_name
                .toLowerCase()
                .includes(this.filterUnitInput.toLowerCase());
        },
        filterSupplier(item) {
            return item.department.hr_department_name
                .toLowerCase()
                .includes(this.filterDepartmentInput.toLowerCase());
        },
        filterInvoice(item) {
            return item.requisition_no
                .toLowerCase()
                .includes(this.filterInvoiceInput.toLowerCase());
        },

        approvalStatus(data, k) {
            this.dialogApproval = true;
            this.item.id = data.id;
            this.item.index = k;
            // console.log(this.item.id);
        },

        approvalConfirm() {
            try {
                axios
                    .get("/store/requisition-approval/" + this.item.id)

                    .then((response) => {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            location.reload();
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        onSearchInput() {
            let req_no = this.search;
            if (req_no.length === 10 && req_no !== " ") {
                axios
                    .get(this.url + "/store/requisition-auto-redirect", {
                        params: { req_no: req_no },
                    })
                    .then((response) => {

                        // $.notify(response.data.message, response.data.type);
                        if (typeof response.data.voicetext !== 'undefined') {
                            var SpeechRecognition =
                                window.SpeechRecognition ||
                                window.webkitSpeechRecognition;
                            var recognition = new SpeechRecognition();
                            recognition.continuous = true;
                            recognition.start();

                            $("#player").html(response.data.voicetext);
                        }

                        if (response.data.type === "success") {
                            // $.notify(response.data.message, response.data.type);
                            let req_id = response.data.value.id;
                            let req_url =
                                this.url + "/store/issue-pending/" + req_id;
                                setTimeout(()=> {
                                    window.location.href = req_url;
                                },1000);
                        } else {
                            $.notify(response.data.message, response.data.type);
                            this.search = "";
                        }
                    });
            } else {
                console.log("Something wrong!!");
            }
        },
        // ,
        // onItemCodeChange(item, k){
        //     let item_length = item.item_code.length;
        //     if(item_length === 10 && item.item_code !== ' '){
        //         console.log(item,k);
        //         axios.get(this.url+'/store/item-code-autocomplete', {
        //             params: {item_code: item.item_code}
        //         })
        //         .then(response => {
        //             // console.log(response.data)
        //             if(response.data.type === 'success'){
        //                 let resultArray = $.map(response.data.value, function(value, index) { return [value]; });
        //                 this.getItems = resultArray;
        //             }else{
        //                 $.notify(response.data.message, response.data.type);
        //                 this.getItems = [];
        //             }
        //         })
        //     }else{
        //         this.getItems = [];
        //     }
        // }
        printFunction(item) {
            // console.log(item.delivery_status);
            if(parseInt(item.delivery_status) === 0)
            {
                axios.get(this.url + '/store/update-delivery-status', {
                    params: {
                        requisition_id: item.id,
                        delivery_status: 2
                    }
                })
                .then(response => {
                    console.log(response.data);
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
            }
            this.slipstatus = false;
            axios
                .get(this.url + "/store/requisition-isseue-slip", {
                    params: { req_id: item.id },
                })
                .then((response) => {
                    console.log(response);
                    this.slipdata = response.data;
                    this.slipstatus = true;
                });
            
        },
    },
};
</script>

<style>
.approval-list .row.mt-2 {
    margin-top: 0px !important;
}
.isseueslip {
    size: 78mm;
    width: 295px;
}
@media print {
    .isseueslip {
        size: 78mm;
        width: 295px;
        margin: 0;
    }
}
</style>
