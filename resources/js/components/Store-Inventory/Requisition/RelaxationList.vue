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
    name: "StoreReqRelaxationList",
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
            dataUrl: "/store_inventory/requisition/relaxation-list-data",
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
                    type: "text",
                    key: "requisition_no",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Item",
                    type: "text",
                    key: "item_category",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. Date",
                    type: "text",
                    key: "requisition_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. Qty",
                    type: "text",
                    key: "requisition_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Issue",
                    type: "text",
                    key: "issue_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Status",
                    type: "text",
                    key: "status_stage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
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
                excel: false,
                pdf: "",
                print: false,
            },
            headers: [
                
            ],
            tableData: [],
        };
    },
    props: ["attributes"],
    mounted() {
        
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
