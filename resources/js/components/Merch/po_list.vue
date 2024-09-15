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
import DataTable from '../DataTable.vue';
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
            dataUrl: "/merch/po-new-data",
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
                    title: "Order No",
                    type: "text",
                    key: "order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '68px'
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '97px',
                    render: row => this.attributes[row.unit_id]
                },
                {
                    title: "Prod Unit",
                    type: "select",
                    options: [],
                    key: "prod_unit",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.attributes[row.prod_unit]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '45px',
                    render: row => this.buyer_list[row.mr_buyer_b_id]
                },
                {
                    title: "Style Season",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "PO No",
                    type: "custom-html",
                    key: "po_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderPo
                },
                {
                    title: "Color",
                    type: "text",
                    key: "clr_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.colors[row.clr_id]
                },
                {
                    title: "Country",
                    type: "text",
                    key: "po_delivery_country",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.countries[row.po_delivery_country]
                },
                {
                    title: "Delay Code",
                    type: "text",
                    key: "priority_flag",
                    isVisible: this.buyer_permission.includes('68')?true:false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.priority_flag == '1' ? 'D8' : 'Blank'
                },
                {
                    title: "Port/Plant",
                    type: "text",
                    key: "others",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.others || this.ports[row.port_id]
                },
                {
                    title: "Rf Id",
                    type: "text",
                    key: "rfid",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.rfid_requirement == '1' ? 'Yes' : 'No'
                },
                {
                    title: "Hanger Status",
                    type: "text",
                    key: "hanger_status",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.hanger_status == '1' ? 'Yes' : 'No'
                },
                {
                    title: "Vendor Code",
                    type: "text",
                    key: "vendor_code",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Qty",
                    type: "text",
                    key: "po_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Value",
                    type: "text",
                    key: "country_fob",
                    isVisible: false,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Price",
                    type: "text",
                    key: "selling_fob",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Ex-fty",
                    type: "daterange",
                    key: "po_ex_fty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: "105px",
                },
                {
                    title: "PO",
                    type: "custom-html",
                    key: "po_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus
                },
                {
                    title: "Ship",
                    type: "custom-html",
                    key: "sent_commercial",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderSentCommercial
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
                            label: "Order wise PO List",
                            icon: "fa-list",
                            url: row => `merch/po-order?order_id=${row.order_id}`,
                            disabled: row => this.super_admin || this.order_wise_po_list ? false : true
                        },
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
                            label: "LSA PO File",
                            icon: "fa-file-text-o",
                            target: "_blank",
                            url: row => `merch/po-sheet/${row.po_id}`,
                            disabled: row => {
                                if (row.lsa_status == 'LSA') {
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

        const unitOptions = Object.keys(this.attributes).map(key => ({ value: key, label: this.attributes[key] }));
        const prodUnitColumn = this.columns.find(column => column.key === 'prod_unit');
        if (prodUnitColumn) {
            prodUnitColumn.options = unitOptions;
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