<template>
    <div class="row">
        <div class="col-sm-12">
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
import DataTable from '../DataTable.vue';
export default {
    name: "poList",
    components: {
        DataTable
    },
    props: ['attributes', 'orderPoQty', 'poFiles', 'super_admin', 'view_po_action', 'order_wise_po_list', 'edit_po', 'view_po', 'po_costing', 'po_details_costing', 'po_syn'],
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
                    textAlign: 'center'
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "hr_unit_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "b_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Style Season",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px'
                },
                {
                    title: "PO No",
                    type: "text",
                    key: "po_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Color",
                    type: "text",
                    key: "clr_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px'
                },
                {
                    title: "Country",
                    type: "text",
                    key: "cnt_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Qty",
                    type: "text",
                    key: "po_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Value",
                    type: "text",
                    key: "country_fob",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Price",
                    type: "text",
                    key: "selling_fob",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Ex-fty",
                    type: "date",
                    key: "po_ex_fty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Status",
                    type: "custom-html",
                    key: "po_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus
                },
                {
                    title: "Sent Com..",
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
                            disabled: row => this.super_admin == true ? false : this.order_wise_po_list
                        },
                        {
                            label: "Edit PO",
                            icon: "fa-pencil",
                            url: row => `merch/po/${row.po_id}/edit`,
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
                            disabled: row => this.super_admin == true ? false : this.po_costing
                        },
                        {
                            label: "View PO",
                            icon: "fa-eye",
                            url: row => `merch/po-profile/${row.po_id}`,
                            disabled: row => this.super_admin == true ? false : this.view_po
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
                            disabled: row => this.super_admin == true ? false : this.po_syn
                        },
                    ] : [],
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
        this.columns[2].options = Object.keys(this.attributes).map(key => ({ value: key, label: this.attributes[key] }));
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
                return '<a data-toggle="tooltip" data-placement="top" title="PO Not Entry" data-original-title="PO Not Entry"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
            } else if (totalPoQty !== row.order_qty) {
                return '<a data-toggle="tooltip" data-placement="top" title="Order & PO Qty Mismatched, PO won\'t be transferred to planning!" data-original-title="Order & PO Qty Mismatched, PO won\'t be transferred to planning!"><i class="lar la-times-circle text-red f-25"></i></a>';
            } else {
                return '<a data-toggle="tooltip" data-placement="top" title="PO Completed" data-original-title="PO Completed"><i class="las la-check-circle text-green f-25"></i></a>';
            }
        },
        renderSentCommercial(row) {
            if(row.sent_commercial == 1 && row.po_status == 0) {
                return '<a data-toggle="tooltip" data-placement="top" title="PO Sent Commercial" data-original-title="PO Sent Commercial"><i class="las la-check-circle text-green f-25"></i></a>';
            } else if (row.sent_commercial == 2 && row.po_status == 2) {
                return '<a data-toggle="tooltip" data-placement="top" title="Commercial return for Shipment Issue" data-original-title="Commercial return for Shipment Issue"><i class="lar la-times-circle text-red f-25"></i></a>';
            }else{
                return '<a data-toggle="tooltip" data-placement="top" title="PO Not Sent to Commercial for shipment" data-original-title="PO Not Sent to Commercial for shipment"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
            }
        }
    }
};
</script>