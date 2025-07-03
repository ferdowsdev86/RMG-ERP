<template>
    <div class="row">
        <div class="col-sm-12 store-issue-list">
            <div class="panel panel-info">
                <div class="panel-body">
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
</template>
<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "ErpIssueList",
    components: {
        DataTable
    },
    // props: ["dbdata"],
    data() {
        return {
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                name:""
            },
            dataUrl: "/store_inventory/issue-list",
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
                    title: "Issue No",
                    type: "custom-html",
                    key: "issue_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => `<a class="tooltip-container text-yellow" href="/store_inventory/store-issue/${row.i_id}?send=issue">${row.issue_no}</a>`
                },
                {
                    title: "Requisition No",
                    type: "text",
                    key: "requisition_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Style",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.os_style_no ? row.os_style_no : row.stl_no
                },
                {
                    title: "Color",
                    type: "text",
                    key: "color_names",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Color Name",
                    type: "text",
                    key: "clr_addt_name",
                    isVisible: true,
                    // isFilter: true,
                    // orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Order",
                    type: "text",
                    key: "order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.os_order_no ? row.os_order_no : row.order_code
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Requisition Date",
                    type: "daterange",
                    key: "requisition_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Issue Date",
                    type: "daterange",
                    key: "issue_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Issue Qty",
                    type: "text",
                    key: "issue_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Issued To",
                    type: "text",
                    key: "issued_to",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center'
                },
                {
                    title: "Issued By",
                    type: "text",
                    key: "issued_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center'
                },
                {
                    title: "Approve By",
                    type: "text",
                    key: "approval_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: false,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px'
        };
    },
    created() { },
    computed: { },
    methods: { }
};
</script>
<style>
    .store-issue-list .col-sm-12.col-md-12 {
        padding-top: 0px;
    }
</style>
