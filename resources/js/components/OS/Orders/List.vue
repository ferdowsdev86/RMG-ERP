<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <router-link :to="{ name: 'os-transfer-order' }" tag="a" class="btn btn-sm btn-primary text-white"><i class="las la-plus"></i> Transfer Order </router-link>
            <router-link :to="{ name: 'os-order-color' }" tag="a" class="btn btn-sm btn-success text-white"><i class="las la-list-ol"></i> Order Color List </router-link>
        </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel">
                <div class="panel-body">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
            </div>


            <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog"
                aria-labelledby="right_modal_item">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center" id="modal-title-right">{{ modalTitle }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-content-result" id="content-result"></div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</template>
<script>
import moment from 'moment'
import DataTable from '../../DataTable.vue';
export default {
    name: "OsOrderList",
    components: {
        DataTable,
    },
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            pageLoader: false,
            dialogDelete: false,
            remainingFlag: false,
            remainingLiability: 0,
            adjustLiability: 0,
            liability_flag: 1,
            remaining_bucket:[],
            not_in_orders:[],
            set_bucket:{
                type: '',
                order_list: [],
                style_list: [],
                order: {},
                style: {}
            },
            order_type: [{key:"Bulk",value:'1'},{key:"Sample",value:'2'},{key:"Combined",value:'3'},{key:"SMS",value:'5'},{key:"2nd Quality",value:'7'},{key:"Liability",value:'8'},{key:"Excess Quantity",value:'9'}],
            updateBtn: true,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            selectedOrderID:'',
            set_position: '',
            order_po_list:[],
            role:'Developer',
            fields: {
                name:""
            },
            order_edit:{
                loader: false,
                order_info: {},
                other_info:{}
            },
            order_po_data:{
                category:'1',
                title:'',
                value:'',
                po_ids:[],
                key:''
            },
            dataUrl: "/os-orders-list",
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
                    key: "ref_order_no",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "OS Order No",
                    type: "text",
                    key: "os_order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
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
                    width: '60px',
                    render: row => this.attributes.unit_list[row.os_unit_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                    render: row => this.attributes.buyer_list[row.buyer_id]
                },
                {
                    title: "Original Style",
                    type: "text",
                    key: "mr_style",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Plan Style",
                    type: "text",
                    key: "modify_style",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "GSL Style",
                    type: "text",
                    key: "style",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Season",
                    type: "text",
                    key: "season",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Product",
                    type: "text",
                    key: "product_type",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Qty",
                    type: "text",
                    key: "order_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                },
                {
                    title: "CM",
                    type: "text",
                    key: "cm",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '42px',
                },
                {
                    title: "Status",
                    type: "custom-html",
                    key: "order_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus
                },
                // {
                //     title: "FOB",
                //     type: "text",
                //     key: "order_fob",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'center',
                //     width: '42px',
                // },
                {
                    title: "Month Year",
                    type: "text",
                    key: "month_year",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "ODD",
                    type: "text",
                    key: "odd",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                {
                    title: "PCD",
                    type: "text",
                    key: "pcd",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                // {
                //     title: "Type",
                //     type: "custom-html",
                //     key: "order_type",
                //     isVisible: true,
                //     isFilter: true,
                //     orderable: false,
                //     textAlign: 'center',
                //     render: this.renderOrderType,
                //     width: '60px',
                // },
                {
                    title: "Type",
                    type: "text",
                    key: "type",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    actions: [
                        {
                            label: "Order Quick View",
                            icon: "fa-eye",
                            action: this.orderQuickView,
                            disabled: () => true
                        },
                        {
                            label: "Order Edit",
                            icon: "fa-edit",
                            action: this.orderEdit,
                            disabled: () => true
                        },
                        {
                            label: "PO List",
                            icon: "fa-list",
                            action: this.poList,
                            disabled: () => false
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
            left: '0px',
            lsa_type: ['LSA', 'NON LSA'],
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
        };
    },
    created() {
        this.loadAttributes();
    },
    computed: {
        orderTypeMap() {
            console.log(this.order_type);
            return this.order_type.reduce((map, item) => {
                map[item.value] = item.key;
                return map;
            }, {});
        }
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/os-orders-list-attributes`)
            .then((response) => {
                console.log(response.data)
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
        renderStatus(row) {
            let costingStatus = "";
            if (row.order_status == 'Approval Pending') {
                costingStatus = '<i class="las la-recycle text-yellow f-25"></i>';
            } else{
                costingStatus = '<i class="las la-check-circle text-green f-25"></i>';
            }
            return `<a class="tooltip-container" onClick="showApprovalHistory(${row.order_id}, 1)">
                ${costingStatus}
                <span class="tooltip-text">${row.order_status}</span>
            </a>`;
        },
        loadHeaderItem(){
            const unitOptions = Object.keys(this.attributes.unit_list).map(key => ({ value: key, label: this.attributes.unit_list[key] }));
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            if (unitColumn) {
                unitColumn.options = unitOptions;
            }
            
        },
        
        renderOrderType(row) {
            // const orderTypeMap = {
            //     "1": "Bulk",
            //     "2": "Sample",
            //     "3": "Combine",
            //     "4": "Chemical",
            //     "5": "SMS",
            //     "7": "2nd Quality"
            // };
            // return orderTypeMap[row.order_type] || 'Unknown';
            return this.orderTypeMap[row.order_type] || 'Unknown';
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
        showModal(title) {
            this.modalTitle = title;
            $('#modal-title-right').html(this.modalTitle);
            $("#content-result").empty().html(this.loaderContent);
            $('#right_modal_item').modal('show');
        },
        fetchDataAndShowModal(url, successCallback, errorCallback) {
            axios.get(url)
                .then(response => {
                    if (response.data !== 'error') {
                        successCallback(response.data);
                    } else {
                        errorCallback();
                    }
                })
                .catch(error => {
                    console.log(error);
                    errorCallback();
                });
        },
        updateModalContent(data) {
            $("#content-result").html(data);
        },
        showErrorModalContent() {
            $("#content-result").html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
        },
        
        
        poList(row) {
            console.log(row)
            this.showModal("PO List");
            const url = `/merch/orders/order-wise-po-info/${row.mr_order_id}`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        
        orderQuickView(row) {
            this.showModal("Order View");
            const url = `/merch/orders/${row.order_id}?view_type=Order%20View`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        async orderEdit(row) {
            $('#order-edit-modal').modal('show');
            this.remainingFlag = false;
            this.remainingLiability = 0;
            this.adjustLiability = 0;
            this.remaining_bucket = [];
            this.order_edit.loader = true;
            this.order_edit.order_info = JSON.parse(JSON.stringify(row));
            this.order_edit.order_info.pcd_msg = '';
            this.order_edit.order_info.pcd_max = '';
            this.order_edit.order_info.pcd_min = '';
            this.order_edit.order_info.yr_mon_min = '';
            this.order_edit.order_info.yr_mon_max = '';
            this.order_edit.order_info.error_msg = '';
            this.order_edit.order_info.previous_prod_unit = this.order_edit.order_info.prod_unit;
            
            this.not_in_orders = [this.order_edit.order_info.order_id];
            await axios.get(this.base_url+'/merch/orders-modify-info', {
                params: {
                    order_id: row.order_id,
                    res_id: row.res_id,
                    order_qty: row.order_qty,
                }
            })
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    this.order_edit.other_info = response.data.values;
                    this.order_po_list = response.data.values.po_list;
                    this.order_edit.order_info.po_ids = response.data.values.po_ids;
                    this.order_edit.loader = false;

                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                this.order_edit.loader = false;
            })
        },
        
    }
};
</script>
<style scoped>
    .has-float-text p {
        top: -5px;
    }
    .info-box1 {
        margin-top: 0;
    }
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
    .text-warning {
        color: #c49090 !important;
    }
    .action-button{
        position: relative;
        top: -63px;
        left: 1.8%;
        background: #00000000;
        /* zoom: 89%; */
    }
    @media (max-width: 479px) {
        div#breadcrumbs {
            margin-top: -20px !important;
        }
        .column-hide-show {
            display: none;
        }
    }
</style>
