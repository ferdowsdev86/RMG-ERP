<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body po-list">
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
    name: "poList",
    components: {
        DataTable
    },
    props: ['attributes', 'buyer_list', 'buyer_permission', 'countries','ports', 'colors', 'orderPoQty', 'poFiles', 'super_admin', 'view_po_action', 'order_wise_po_list', 'edit_po', 'view_po', 'po_costing', 'po_details_costing', 'po_syn'],
    data() {
        return {
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                name:""
            },
            dataUrl: "/store_inventory/inspection/shrinkage-group-data",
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
                    title: "Buyer",
                    type: "text",
                    key: "buyer_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.buyer_id == '68' ? 'Levis' : 'All'
                },
                {
                    title: "Group",
                    type: "text",
                    key: "group",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Min Length Percentage",
                    type: "text",
                    key: "min_length_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Adjust Length Percentage",
                    type: "text",
                    key: "adjust_length_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Max Length Percentage",
                    type: "text",
                    key: "max_length_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Min Width Percentage",
                    type: "text",
                    key: "min_width_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Adjust Width Percentage",
                    type: "text",
                    key: "adjust_width_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "MAx Width Percentage",
                    type: "text",
                    key: "max_width_percentage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Stage",
                    type: "text",
                    key: "stage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
            ],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px'
        };
    },
    created() {
    },
    computed: { },
    methods: {
        poSyncAction(data, k){
            const url = "/merch/po-data-syn";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content'); 
            axios.post(url, { po_id: data.po_id, buyer_id: data.b_id }, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => {
                $.notify(response.data.message, response.data.type);
            })
            .catch(error => {
                console.error(error);
            });
        },
        renderStatus(row) {
            const totalPoQty = this.orderPoQty[row.order_id] || 0;
            if (totalPoQty === 0) {
                return `<a class="tooltip-container">
                    <i class="las la-exclamation-triangle text-yellow f-25"></i>
                    <span class="tooltip-text">PO Not Entry</span>
                </a>`;
            } else if (totalPoQty !== row.order_qty) {
                return `<a class="tooltip-container">
                    <i class="lar la-times-circle text-red f-25"></i>
                    <span class="tooltip-text">
                        Order & PO Qty Mismatched, PO<br /> won't be transferred to planning!
                    </span>
                </a>`;
            } else {
                return `<a class="tooltip-container">
                    <i class="las la-check-circle text-green f-25"></i>
                    <span class="tooltip-text">PO Completed</span>
                </a>`;
            }
        },
        renderSentCommercial(row) {
            if(row.sent_commercial == 1 && row.po_status == 0) {
                return `<a class="tooltip-container">
                    <i class="las la-check-circle text-green f-25"></i>
                    <span class="tooltip-text">PO Sent Commercial</span>
                </a>`;
            } else if (row.sent_commercial == 2 && row.po_status == 2) {
                return `<a class="tooltip-container">
                    <i class="lar la-times-circle text-red f-25"></i>
                    <span class="tooltip-text">Commercial return for Shipment Issue</span>
                </a>`;
            }else{
                return `<a class="tooltip-container">
                    <i class="las la-exclamation-triangle text-yellow f-25"></i>
                    <span class="tooltip-text">PO Not Sent to Commercial for<br /> shipment</span>
                </a>`;
            }
        },
        renderPo(row) {
            if(row.ref_po_no != null) {
                return `<a class="tooltip-container text-yellow">
                    ${ row.po_no }
                    <span class="tooltip-text">Reference PO: ${row.ref_po_no}</span>
                    </a>`;
            }else{
                return row.po_no;
            }
        }
    }
};
</script>