<template>
  <div>
    <!-- <div class="row">
        <div class="panel">
            <div class="panel-body"> -->
                <DataTable
                    :dataUrl="dataUrl"
                    :columns="columns"
                    ref="inside"
                    :exports="exports"
                />
            <!-- </div>
        </div>
    </div> -->


  </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "poActivityLog",
    components: {
        DataTable,
    },

    data() {
        return {
            base_url: window.location.origin,
            dialogDelete: false,
            remainingFlag: false,
            addingSaveFlag: true,
            remainingLiability: 0,
            adjustLiability: 0,
            liability_flag: 1,
            templateType: '',
            remaining_bucket:[],
            not_in_orders:[],
            set_bucket:{
                type: '',
                order_list: [],
                style_list: [],
                order: {},
                style: {}
            },
            role:'Developer',

            dataUrl: "/merch/po-activity-list",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '20px',
                },
                {
                    title: "Order No",
                    type: "text",
                    key: "order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "PO No",
                    type: "text",
                    key: "po_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Style Name",
                    type: "text",
                    key: "style_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Status",
                    type: "text",
                    key: "status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "PO File",
                    type: "text",
                    key: "po_file",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '100px',
                    render: this.poFileSet,
                },

                {
                    title: "Attribute",
                    type: "custom-html",
                    key: "properties_tabel",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '600px',
                    render: this.propertiesData,
                },
                {
                    title: "User",
                    type: "text",
                    key: "user_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Action Date",
                    type: "text",
                    key: "created_at",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '50px',
                }

            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            order_type: [{key:"Bulk",value:'1'},{key:"Sample",value:'2'},{key:"Combined",value:'3'},{key:"SMS",value:'5'},{key:"2nd Quality",value:'7'},{key:"Liability",value:'8'},{key:"Excess Quantity",value:'9'}],
            lsa_type: ['LSA', 'NON LSA'],
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
        };
    },
    created() {
       //
    },
    computed: {
        //
    },
    methods: {

        userHasRole(role) {
            return this.userRoles = this.role;
        },
        navigateTo(route) {
             window.location.href = `/${route}`; // Navigates to the specified URL
        },

        renderCostingStatus(row) {
            let costingStatus = "";
            let msg = "";
            if (row.bom_status == 1 && row.costing_status == 2) {
                costingStatus = '<i class="las la-recycle text-yellow f-25"></i>';
                msg = "Costing On Process";
            } else if (row.bom_status == 1 && row.costing_status == 1) {
                costingStatus = '<i class="las la-check-circle text-green f-25"></i>';
                msg = "Costing Approved";
            } else if (row.bom_status == 1 && row.costing_status == 3) {
                costingStatus = '<i class="lar la-times-circle text-red f-25"></i>';
                msg = "Costing Rejected";
            } else {
                costingStatus = '<i class="las la-exclamation-triangle text-yellow f-25"></i>';
                msg = "Costing Incomplete";
            }
            return `<a class="tooltip-container" onClick="showApprovalHistory(${row.order_id}, 1)">
                ${costingStatus}
                <span class="tooltip-text">${msg}</span>
            </a>`;
        },
        renderPoStatus(row) {
            if (parseInt(row.po_qty) == 0) {
                return `<a class="tooltip-container">
                    <i class="las la-exclamation-triangle text-yellow f-25"></i>
                    <span class="tooltip-text">PO Not Entry</span>
                </a>`;
            } else if (parseInt(row.po_qty) != parseInt(row.order_qty)) {
                return `<a class="tooltip-container">
                    <i class="lar la-times-circle text-red f-25"></i>
                    <span class="tooltip-text">Order & PO Qty Mismatched, PO won\'t be transferred to planning!</span>
                </a>`;
            } else {
                return `<a class="tooltip-container">
                    <i class="las la-check-circle text-green f-25"></i>
                    <span class="tooltip-text">PO Completed</span>
                </a>`;
            }
        },
        propertiesData(row) {
            return row.properties_tabel;
        },

        poFileSet(row){
            return `<a data-v-72de4ca0="" href="${row['po_file']}" target="_blank" class="btn btn-sm hidden-print"><i data-v-72de4ca0="" class="text-primary ace-icon fa fa-file-text-o"></i> <span data-v-72de4ca0="" class="text-black">PO File</span></a>`;
        },



        renderOrderNo(row) {
            let bgClr = row.master_flag === 1 ? 'text-warning' : '';
            let masterText = row.master_flag === 1 ? `<br> M>${row.master_order}` : '';
            return `<a href="#" class="add-new ${bgClr}" id="order-view-${row.order_id}"
                     data-orderid="${row.order_id}" data-type="Order View"
                     data-toggle="tooltip" data-placement="top" title="Order View">
                         ${row.order_code}${masterText}
                    </a>`;
        },

    }
};
</script>
