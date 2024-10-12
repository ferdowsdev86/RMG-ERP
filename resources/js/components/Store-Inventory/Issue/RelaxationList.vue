<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    
                    <a :href="url+'/store_inventory/requisition/relaxation'" class="btn btn-sm btn-outline-success top-right-btn"> <i class="fa fa-list"></i> Requisition List</a>
                </div>
                <div class="panel-body approval-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
                
            </div>
            
        </div>
        
    </div>

    <!-- /.page-content -->
</template>

<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "StoreIssueRelaxationList",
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
            dialogApproval: false,
            voicetext: "",
            slipdata: {},
            slipstatus: false,
            disableGetRollBtn: false,
            item: {
                id: "",
            },
            dataUrl: "/store_inventory/requisition/relaxation-issue-list-data",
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
                    title: "Unit",
                    type: "text",
                    key: "unit_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Requisition No",
                    type: "custom-html",
                    key: "requisition_no",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        return '<a class="text-success" target="_blank" href="'+window.location.origin+'/store_inventory/requisition/relaxation/'+row.requisition_id+'?category=requisition">'+row.requisition_no+'</a>';
                    }
                },
                {
                    title: "Issue No",
                    type: "custom-html",
                    key: "issue_no",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        return '<a class="text-success" target="_blank" href="'+window.location.origin+'/store_inventory/requisition/relaxation/'+row.id+'?category=issue">'+row.issue_no+'</a>';
                    }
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
                    type: "daterange",
                    key: "requisition_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. By",
                    type: "text",
                    key: "requisition_by",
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
                    title: "Issue Date",
                    type: "daterange",
                    key: "issue_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Issue By",
                    type: "text",
                    key: "issue_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                }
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
        
    },
    created() {
        // this.fields.unit_id = this.attributes.unit_id;
        // this.fields.requisition_date = this.attributes.current_date;
    },
    methods: {
        renderStatus(row) {
            if(row.status != 1){
                return (
                    `<a data-toggle="tooltip" title="Issue for Action">
                        <i class="las la-plus-square text-yellow f-25"></i>
                    </a>`
                );
            }else{
                return null;
            }
        },
    },
};
</script>

<style scope>
    .fixed_making{
        height: calc(60vh);
        overflow: auto;
    }
    .top-right-btn{
        position: absolute;
        right: 20px;
        top: -55px;
    }
    .top-sec-right-btn{
        position: absolute;
        right: 130px;
        top: -55px;
    }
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
    .filter-modal {
      position: absolute;
      background-color: white;
      border: 1px solid #ccc;
      padding: 20px;
      width: 250px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      z-index: 9999;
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
</style>
