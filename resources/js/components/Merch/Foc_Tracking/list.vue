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
    name: "focList",
    components: {
        DataTable
    },
    props: [],
    data() {
        return {
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                name:""
            },
            dataUrl: "/merch/foc-tracking-data-list",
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
                    title: "FOC No",
                    type: "text",
                    key: "foc_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '68px'
                },
                {
                    title: "Courier No / BL / AWB",
                    type: "text",
                    key: "courier_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.attributes[row.unit_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '45px',
                    render: row => this.buyer_list[row.buyer_id]
                },
                {
                    title: "M.Delivery Unit",
                    type: "text",
                    key: "unit_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    width: '70px',
                    textAlign: 'center',
                    render: row => this.buyer_list[row.unit_id]
                },
                {
                    title: "Supplier",
                    type: "custom-html",
                    key: "supplier_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: this.renderPo
                },
                {
                    title: "Booking No",
                    type: "text",
                    key: "booking_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Order No",
                    type: "text",
                    key: "order_code",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Style No",
                    type: "text",
                    key: "stl_no",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Contract No",
                    type: "text",
                    key: "lc_contract_no",
                    isVisible: false,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "File No",
                    type: "text",
                    key: "file_no",
                    isVisible: false,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Created DT",
                    type: "text",
                    key: "created_at",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "Status",
                    type: "text",
                    key: "status",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Challan No",
                    type: "text",
                    key: "challan_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "C.Delivery Unit",
                    type: "text",
                    key: "delivery_unit",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Delivery Date",
                    type: "text",
                    key: "delivery_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "AP.Delivery Date",
                    type: "text",
                    key: "approximate_delivery_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    actions: this.super_admin || this.view_po_action ? [
                        {
                            label: "Edit PO",
                            icon: "fa-pencil",
                            url: row => `merch/po-modify/${row.po_id}`,
                            disabled: row => {
                                if(row.sent_commercial == 1) {
                                    return true;
                                } else {
                                    if(this.super_admin || this.edit_po){
                                        return false;
                                    } else {
                                        return true;
                                    }
                                }
                            }
                        },
                        { 
                            label: "PO Costing",
                            icon: "fa-dollar",
                            url: row => `merch/purchase-order-costing/${row.po_id}`,
                            disabled: row => this.super_admin || this.po_costing ? false : true
                        },
                        {
                            label: "View PO",
                            icon: "fa-eye",
                            url: row => `merch/po-profile/${row.po_id}`,
                            disabled: row => false
                        },
                        {
                            label: "PO File",
                            icon: "fa-file-text-o",
                            target: "_blank",
                            url: row => {
                                const poFiles = this.poFiles;
                                const poId = row.po_id;

                                if (poFiles && poFiles[poId] && poFiles[poId]['file']) {
                                    return poFiles[poId]['file'];
                                } else {
                                    return '';
                                }
                            },
                            disabled: row => {
                                const poFiles = this.poFiles;
                                const poId = row.po_id;

                                if (poFiles && poFiles[poId] && poFiles[poId]['file'] && poFiles[poId]['file'].length > 0) {
                                    return false;
                                } else {
                                    return true;
                                }
                            }
                        },
                        {
                            label: "PO Sync",
                            icon: "fa-refresh",
                            action: this.poSyncAction,
                            disabled: row => this.super_admin || this.po_syn ? false : true
                        },
                    ] : [
                        {
                            label: "View PO",
                            icon: "fa-eye",
                            url: row => `merch/po-profile/${row.po_id}`,
                            disabled: row => false
                        },
                        {
                            label: "PO File",
                            icon: "fa-file-text-o",
                            target: "_blank",
                            url: row => {
                                const poFiles = this.poFiles;
                                const poId = row.po_id;

                                if (poFiles && poFiles[poId] && poFiles[poId]['file']) {
                                    return poFiles[poId]['file'];
                                } else {
                                    return '';
                                }
                            },
                            disabled: row => {
                                const poFiles = this.poFiles;
                                const poId = row.po_id;

                                if (poFiles && poFiles[poId] && poFiles[poId]['file'] && poFiles[poId]['file'].length > 0) {
                                    return false;
                                } else {
                                    return true;
                                }
                            }
                        },
                    ],
                },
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
            left: '0px'
        };
    },
    created() {
        const unitColumn = this.columns.find(column => column.key === 'unit_id');
        if (unitColumn) {
            unitColumn.options = Object.keys(this.attributes).map(key => ({ value: key, label: this.attributes[key] }));
        }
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