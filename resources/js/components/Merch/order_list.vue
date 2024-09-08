<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pi-list"> 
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
        <!-- order edit modal -->
        <div class="modal right fade" id="order-edit-modal" tabindex="-1" role="dialog"
            aria-labelledby="order-edit-modal" aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                            title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right">Order Edit - {{ order_edit.order_info.order_code }} </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-if="order_edit.loader" class="animationLoading">
                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div><div id="seven"></div>
                        </div>
                        <div v-else class="modal-content-result" id="content-result">
                            <div class="row">
                                <div class="offset-1 col-10">
                                    <div class="row">
                                        
                                        <div class="col-sm-4 pr-0">
                                            <div class="form-group has-required has-float-label select-search-group">
                                                <v-select v-model="order_edit.order_info.unit_id" :options="unit_select_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="order-unit" @change="onChangeReservation"></v-select>
                                                <label for="order-unit" > Order Unit Name </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 pr-0">
                                            <div class="form-group has-required has-float-label select-search-group">
                                                <v-select v-model="order_edit.order_info.prod_unit" :options="prod_unit_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id"placeholder="Choose production unit..." id="prod-unit"></v-select>
                                                <label for="prod-unit"> Production Unit </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 pr-0">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="stl-number" placeholder="Style No" v-model="order_edit.order_info.stl_no" autocomplete="off" readonly />
                                                <label for="stl-number" > Style No </label>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="byr_name" placeholder="Buyer Name" :value="buyer_list[order_edit.order_info.mr_buyer_b_id]" readonly />
                                                <label for="byr_name" >Buyer Name </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="erp-order" placeholder="Internal Order No" v-model="order_edit.order_info.order_code"autocomplete="off" readonly />
                                                <label for="erp-order" > ERP Order No </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group  has-float-label">
                                                <input type="text" class="form-control" id="reference-no" placeholder="Reference No" v-model="order_edit.order_info.order_ref_no"autocomplete="off" />
                                                <label for="reference-no" > Reference No </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="seanson-name" placeholder="Season Name" :value="season_list[order_edit.order_info.mr_season_se_id]+'-'+order_edit.order_info.order_year" autocomplete="off" readonly />
                                                <label for="seanson-name" > Season </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="month" class="form-control" id="year-month" v-model="order_edit.order_info.yr_mon" placeholder=" Month-Year"required="required" autocomplete="off" readonly />
                                                <label for="year-month" > Production Month </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="date" class="form-control" id="delivery-date" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="order_edit.order_info.order_delivery_date" autocomplete="off" />
                                                <label for="delivery-date" > Order Ex-factory </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="date" id="pcd" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="order_edit.order_info.pcd" required />
                                                <label for="pcd" > PCD </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="number" id="order_quantity" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="order_edit.order_info.order_qty" onClick="this.select()" required />
                                                <label for="order_quantity" > Quantity </label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <v-select v-model="order_edit.order_info.order_type" :options="order_type" label="key" :reduce="(type) => type.value" placeholder="Choose production type..." id="order-type"></v-select>
                                                <label for="order-type" > Order Type </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="product-number" v-model="order_edit.order_info.product_no" placeholder="Product No" autocomplete="off" />
                                                <label for="product-number" > Product No </label>
                                            </div>
                                        </div>
                                        
                                        <div v-if="order_edit.order_info.mr_buyer_b_id == '68'" class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <v-select v-model="order_edit.order_info.lsa_status" :options="lsa_type" placeholder="Choose LSA status..." id="lsa-status"></v-select>
                                                
                                                <label for="lsa-status">LSA Status</label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-3 pr-0">
                                            <div v-if="order_edit.order_info.unit_change_status != 1" class="form-group">
                                                <button @click="updateOrder" class="btn btn-outline-success pull-right" type="button">
                                                    <i class="fa fa-save"></i> Update
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h5 id="pcd-nb" class="text-primary text-center"></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import DataTable from '../DataTable.vue';
export default {
    name: "orderList",
    components: {
        DataTable
    },
    props: {
        unit_select_list: Array,
        unit_list: Object,
        prod_unit_list: Array,
        buyer_list: Object,
        brand_list: Object,
        season_list: Object,
        product_list: Object,
        order_fob: Object,
        order_po_qty: Object,
        booking: Object,
        edit_order: Boolean,
        order_to_po: Boolean,
        bom_generate: Boolean,
        order_view: Boolean,
        costing_view: Boolean,
        order_copy: Boolean,
        unlock_order: Boolean,
        order_quick_view: Boolean,
        order_costing: Boolean,
        place_to_po: Boolean,
        order_bom_view: Boolean,
        po_list: Boolean,
        booking_report: Boolean,
        buyer_permission: Array,
        lc_contract_no: Object,
    },
    data() {
        return {
            base_url: window.location.origin,
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            selectedOrderID:'',
            fields: {
                name:""
            },
            order_edit:{
                loader: false,
                order_info: {},
                other_info:{}
            },
            dataUrl: "/merch/orders-list-data-new",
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
                    type: "custom-html",
                    key: "order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderOrderNo,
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
                    width: '100px',
                    render: row => this.unit_list[row.unit_id]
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
                    render: row => this.unit_list[row.prod_unit]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                    render: row => this.buyer_list[row.mr_buyer_b_id]
                },
                {
                    title: "Brand",
                    type: "text",
                    key: "mr_brand_br_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                    render: row => this.brand_list[row.mr_brand_br_id]
                },
                {
                    title: "Season",
                    type: "text",
                    key: "mr_season_se_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                    render: row => this.season_list[row.mr_season_se_id]
                },
                {
                    title: "Product",
                    type: "text",
                    key: "prd_type_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                    render: row => this.product_list[row.prd_type_id]
                },
                {
                    title: "Style",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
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
                    title: "Sales Contract No",
                    type: "text",
                    key: "sales_contract_id",
                    isVisible: this.buyer_permission.includes('68'),
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.lc_contract_no[row.sales_contract_id]
                },
                {
                    title: "Month Year",
                    type: "text",
                    key: "order_month",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderMonthYear,
                },
                {
                    title: "ODD",
                    type: "text",
                    key: "order_delivery_date",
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
                {
                    title: "FOB",
                    type: "text",
                    key: "order_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '42px',
                    render: row => this.order_fob[row.order_id]
                },
                {
                    title: "Type",
                    type: "custom-html",
                    key: "order_type",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderOrderType,
                    width: '60px',
                },
                {
                    title: "Affiliate",
                    type: "text",
                    key: "lsa_status",
                    isVisible: this.buyer_permission.includes('68'),
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "Cost",
                    type: "custom-html",
                    key: "costing_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderCostingStatus
                },
                {
                    title: "PO",
                    type: "custom-html",
                    key: "status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderPoStatus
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
                            disabled: row => !this.order_quick_view
                        },
                        {
                            label: "Order Edit",
                            icon: "fa-edit",
                            action: this.orderEdit,
                            disabled: row => !this.edit_order
                        },
                        { 
                            label: "Order Costing",
                            icon: "fa-dollar",
                            url: row => `merch/order-costing/${row.order_id}`,
                            disabled: row => !this.order_costing
                        },
                        { 
                            label: "Place To PO",
                            icon: "fa-cart-plus",
                            url: row => `merch/po-order?order_id=${row.order_id}`,
                            disabled: row => !this.place_to_po
                        },
                        { 
                            label: "Order BOM View",
                            icon: "fa-file",
                            url: row => `merch/po-order?order_id=${row.order_id}`,
                            disabled: row => !this.order_bom_view
                        },
                        { 
                            label: "Order View",
                            icon: "fa-eye",
                            url: row => `merch/orders/${row.order_id}?view_type=view`,
                            disabled: row => !this.order_view
                        },
                        { 
                            label: "Order Costing View",
                            icon: "fa-eye",
                            url: row => `merch/orders/costingView/${row.order_id}/view`,
                            disabled: row => !this.costing_view
                        },
                        { 
                            label: "BOM Generate",
                            icon: "fa-file",
                            url: row => `merch/order/orderSingleview/${row.order_id}`,
                            disabled: row => !this.bom_generate
                        },
                        {
                            label: "PO List",
                            icon: "fa-list",
                            action: this.poList,
                            disabled: row => {
                                let totalPoQty = this.order_po_qty[row.order_id] && parseInt(this.order_po_qty[row.order_id]) > 0 ? this.order_po_qty[row.order_id] : 0;
                                if (totalPoQty == 0){
                                    return true;
                                }else{
                                    return false;
                                }
                            }
                        },
                        {
                            label: "Booking Report",
                            icon: "fa-file",
                            action: this.bookingReport,
                            disabled: row => !this.booking_report
                        },
                        {
                            label: "Order Unlock", 
                            icon: "fa-lock",
                            action: this.showUnlockOrderModal,
                            disabled: row => {
                                let book = parseInt(this.order_po_qty[row.order_id], 10);
                                if (book > 0 && row.costing_status == '1') {
                                    return true;
                                } else {
                                    return false;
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
            left: '0px',
            order_type: [{key:"Bulk",value:'1'},{key:"Sample",value:'2'},{key:"Combined",value:'3'},{key:"SMS",value:'5'}],
            lsa_type: ['LSA', 'NON LSA'],
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
        };
    },
    created() {
        const unitOptions = Object.keys(this.unit_list).map(key => ({ value: key, label: this.unit_list[key] }));
        const unitColumn = this.columns.find(column => column.key === 'unit_id');
        const prodUnitColumn = this.columns.find(column => column.key === 'prod_unit');
        if (unitColumn) {
            unitColumn.options = unitOptions;
        }
        if (prodUnitColumn) {
            prodUnitColumn.options = unitOptions;
        }
    },
    computed: { },
    methods: {
        showUnlockOrderModal(data, k)
        {   
            this.selectedOrderID = data.order_id;
            $('#orderID').text(data.order_id);
            $('#unlock_order_id').val(data.order_id);
            $('.unlock-modal').modal({
                keyboard: false,
                    backdrop: 'static',
            });
        },
        unlockOrder()
        {
            if($('#unlock_order_id').val())
            {
                $.ajax({
                    url: "{{ url('merch/orders/unlock-order') }}/"+$('#unlock_order_id').val(),
                    type: "GET",
                    success: function(response){
                        if(response.status == 'success')
                        {   
                            this.selectedOrderID = "";
                            $('#orderID').text('');
                            $('#unlock_order_id').val('');
                            $('.unlock-modal').modal('hide');
                            dt.ajax.reload(null, false);
                        }
                        $.notify(response.message,response.status);
                    }
                });
            }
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
            let totalPoQty = this.order_po_qty[row.order_id] && parseInt(this.order_po_qty[row.order_id]) > 0 ? this.order_po_qty[row.order_id] : 0;
            if (totalPoQty == 0) {
                return `<a class="tooltip-container">
                    <i class="las la-exclamation-triangle text-yellow f-25"></i>
                    <span class="tooltip-text">PO Not Entry</span>
                </a>`;
            } else if (totalPoQty != row.order_qty) {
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
        renderMonthYear(row) {
            const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const monthName = months[row.order_month - 1];
            const year = row.order_year.toString().slice(-2);
            return monthName + ' ' + year;
        }, 
        renderOrderType(row) {
            const orderTypeMap = {
                "1": "Bulk",
                "2": "Sample",
                "3": "Combine",
                "4": "Chemical",
                "5": "SMS"
            };
            return orderTypeMap[row.order_type] || 'Unknown';
        },
        renderOrderNo(row) {
            return `<a href="#" @click.prevent="addNew('Order View', ${row.order_id}, '${row.order_code}', 'Order View')" class="add-new" id="order-view-${row.order_id}" data-orderid="${row.order_id}" data-type="Order View" data-toggle="tooltip" data-placement="top" title="Order View">
                        ${row.order_code}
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
        orderEdit(row) {
            this.showModal("Order Edit");
            const url = `/merch/orders/${row.order_id}/edit?view_type=Order%Edit`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        
        onChangeReservation(){

        },
        poList(row) {
            this.showModal("PO List");
            const url = `/merch/orders/order-wise-po-info/${row.order_id}`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        bookingReport(row) {
            this.showModal("Booking Report");
            const url = `/merch/orders/order-wise-booking-list/${row.order_id}`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        orderQuickView(row) {
            this.showModal("Order View");
            const url = `/merch/orders/${row.order_id}?view_type=Order%20View`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        updateOrder(){
            $('#order-edit-modal').modal('hide');
            this.$refs.inside.reset();
        },
        addNew(type, id, orderCode, header) {
            let url = '';
            switch (type) {
                case 'Order Edit':
                    url = `/merch/orders/${id}/edit`;
                    break;
                case 'Order View':
                    url = `/merch/orders/${id}`;
                    break;
                case 'PO List':
                    url = `/merch/orders/order-wise-po-info/${id}`;
                    break;
                case 'Booking Report':
                    url = `/merch/orders/order-wise-booking-list/${id}`;
                    break;
                default:
                    console.error("Invalid type");
                    return;
            }

            if (url) {
                this.showModal(this, header);
                this.fetchDataAndShowModal(url, (data) => {
                    $('#right_modal_item #content-result').html(data);
                    $('.filter').select2({
                        dropdownParent: $('#right_modal_item')
                    });

                    if (type === 'Order Edit' && $('#ord-type').val() == '2') {
                        $("#size_section").show();
                        setTimeout(setPCDDate, 1000);
                    } else {
                        $("#size_section").hide();
                    }
                }, this.showErrorModalContent);
            }
        }
    }
};
</script>
<style scoped>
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
</style>