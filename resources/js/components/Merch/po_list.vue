<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <template v-if="templateType === 'orders-activity'">
                <button
                    v-if="userHasRole('Developer') || userHasRole('Super Admin')"
                    class="btn btn-sm btn-success text-white"
                    @click="templateType = ''">
                    <i class="las la-list-ol"></i> PO List
                </button>
            </template>
            <template v-else>
                <button
                v-if="userHasRole('Developer') || userHasRole('Super Admin')"
                class="btn btn-sm btn-success text-white"
                @click="templateType = 'orders-activity'">
                <i class="las la-eye"></i> PO Activity
                </button>

            </template>
            <button
                class="btn btn-sm btn-primary text-white"
                @click="navigateTo('merch/po/create')">
                <i class="las la-plus"></i> PO Order
            </button>
            <button
                class="btn btn-sm btn-primary text-white"
                @click="navigateTo('merch/orders')">
                <i class="las la-plus"></i> Order List
            </button>
        </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div class="row" v-if="!pageLoader">
            <template v-if="templateType === 'orders-activity'">
                <div class="col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body po-list">
                            <poActivitys></poActivitys>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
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
            </template>

        </div>
    </div>
</template>
<script>
import DataTable from '../DataTable.vue';
import poActivitys from './po/poActivity.vue';
export default {
    name: "poList",
    components: {
        DataTable,
        poActivitys
    },
    // props: ['unit_list', 'buyer_list', 'buyer_permission', 'countries','ports', 'colors', 'super_admin', 'view_po_action', 'order_wise_po_list', 'edit_po', 'view_po', 'po_costing', 'po_details_costing', 'po_syn'],
    data() {
        return {
            attributes: {},
            pageLoader: false,
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            templateType: '',
            role:'Developer',
            fields: {
                name:""
            },
            dataUrl: "/merch/po-new-data",
            /*columns: [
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
                    render: row => this.attributes.unit_list[row.unit_id]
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
                    render: row => this.attributes.unit_list[row.prod_unit]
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
                    render: row => this.attributes.buyer_list[row.mr_buyer_b_id]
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
                    render: row => this.attributes.colors[row.clr_id]
                },
                {
                    title: "Country",
                    type: "text",
                    key: "po_delivery_country",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.attributes.countries[row.po_delivery_country]
                },
                {
                    title: "Delay Code",
                    type: "text",
                    key: "priority_flag",
                    // isVisible: (typeof this.attributes.buyer_permission !== 'undefined' && Array.isArray(this.attributes.buyer_permission) &&  this.attributes.buyer_permission.includes('68'))?true:false,
                    isVisible: true,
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
                    render: row => row.others || this.attributes.ports[row.port_id]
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
                    actions: this.isViewListEnabled() ? [
                        {
                            label: "Order wise PO List",
                            icon: "fa-list",
                            url: row => `merch/po-order?order_id=${row.order_id}`,
                            disabled: row => this.attributes.order_wise_po_list ? false : true
                        },
                        {
                            label: "Edit PO",
                            icon: "fa-pencil",
                            url: row => `merch/po-modify/${row.po_id}`,
                            disabled: row => {
                                if(row.sent_commercial == 1) {
                                    return true;
                                } else {
                                    if(this.attributes.edit_po){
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
                            disabled: row => this.attributes.po_costing ? false : true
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
                                return row.po_file;
                            },
                            disabled: row => {
                                if (row.po_file != null) {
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
                            disabled: row => this.attributes.po_syn ? false : true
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
                                return row.po_file;
                            },
                            disabled: row => {
                                if (row.po_file != null) {
                                    return false;
                                } else {
                                    return true;
                                }
                            }
                        },
                    ],
                },
            ],*/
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
        this.loadAttributes();
    },
    computed: {
        columns() {
            return [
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
                    width: '68px',
                    stickyLeft: true,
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
                    render: row => this.attributes.unit_list[row.unit_id]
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
                    render: row => this.attributes.unit_list[row.prod_unit]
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
                    render: row => this.attributes.buyer_list[row.mr_buyer_b_id]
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
                    render: row => this.attributes.colors[row.clr_id]
                },
                {
                    title: "Country",
                    type: "text",
                    key: "po_delivery_country",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.attributes.countries[row.po_delivery_country]
                },
                {
                    title: "Delay Code",
                    type: "text",
                    key: "priority_flag",
                    isVisible: (this.attributes.buyer_permission.includes('68'))?true:false,
                    // isVisible: true,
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
                    render: row => row.others || this.attributes.ports[row.port_id]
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
                    actions: this.isViewListEnabled() ? [
                        {
                            label: "Order wise PO List",
                            icon: "fa-list",
                            url: row => `merch/po-order?order_id=${row.order_id}`,
                            disabled: row => this.attributes.order_wise_po_list ? false : true
                        },
                        {
                            label: "Edit PO",
                            icon: "fa-pencil",
                            url: row => `merch/po-modify/${row.po_id}`,
                            disabled: row => {
                                if(row.sent_commercial == 1 || row.cutting_status == 1) {
                                    return true;
                                } else {
                                    if(this.attributes.edit_po){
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
                            disabled: row => this.attributes.po_costing ? false : true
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
                                return row.po_file;
                            },
                            disabled: row => {
                                if (row.po_file != null) {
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
                            disabled: row => this.attributes.po_syn ? false : true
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
                                return row.po_file;
                            },
                            disabled: row => {
                                if (row.po_file != null) {
                                    return false;
                                } else {
                                    return true;
                                }
                            }
                        },
                    ],
                },
            ];
        }
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/po-list-attributes`)
            .then((response) => {
                // console.log(response.data)
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.loadHeaderItem();
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        loadHeaderItem(){
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            if (unitColumn) {
                unitColumn.options = Object.keys(this.attributes.unit_list).map(key => ({ value: key, label: this.attributes.unit_list[key] }));
            }

            const unitOptions = Object.keys(this.attributes.unit_list).map(key => ({ value: key, label: this.attributes.unit_list[key] }));
            const prodUnitColumn = this.columns.find(column => column.key === 'prod_unit');
            if (prodUnitColumn) {
                prodUnitColumn.options = unitOptions;
            }
        },
        isViewListEnabled() {
            // console.log(this.attributes?.view_po_action);
            return this.attributes?.view_po_action ? true : false;
        },
        navigateTo(route) {
             window.location.href = `/${route}`; // Navigates to the specified URL
        },
        userHasRole(role) {
            return this.userRoles = this.role;
        },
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
            const totalPoQty = row.total_po_qty || 0;
            if (totalPoQty === 0) {
                return `<a class="tooltip-container">
                    <i class="las la-exclamation-triangle text-yellow f-25"></i>
                    <span class="tooltip-text">PO Not Entry</span>
                </a>`;
            } else if (row.po_status == 3) {
                return `<a class="tooltip-container">
                    <i class="las la-ban text-red f-25"></i>
                    <span class="tooltip-text">
                        PO Cancel
                    </span>
                </a>`;
            }  else if (totalPoQty !== row.order_qty) {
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
            if(row.sent_commercial == 1) {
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