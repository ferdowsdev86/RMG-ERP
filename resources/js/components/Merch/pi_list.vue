<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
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
            <!-- send to Commercial or store Modal -->
            <div class="modal fade apps-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:auto;width: 45%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-5">
                            <h4 class="font-weight-bold text-center" id="pi-info"> PI Files </h4>
                            <hr>
                            <div class="item_section">
                                <div id="content-result"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- send to Commercial or store Modal -->
            <div class="modal fade" id="piSendModal" tabindex="-1" role="dialog" aria-labelledby="piSendModalTitle"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">PI Send</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body " style="height:200px;padding-left:50px; padding-right:50px">
                            <input type="hidden" value="" id="send_pi_id">
                            <div class="d-flex justify-content-between" style="height: 100%; align-items: center;">
                                <div><button type="button" class="btn btn-outline-primary" id="pi_sent_store_btn" @click="sendPI(3)"><i class="ace-icon fa fa-share-square-o"></i> &nbsp; &nbsp; Store  &nbsp; &nbsp;</button></div>
                                <div><button type="button" class="btn btn-outline-success" id="pi_sent_com_btn" @click="sendPI(1)"><i class="ace-icon fa fa-share-square-o"></i> Commercial</button></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right View Modal -->
            <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
                <div class="modal-dialog modal-lg right-modal-width" role="document" >
                    <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                        <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp; </h5>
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
            <!-- PI Delete Modal -->
            <div class="modal fade apps-modal delete-pi-modal" id="piDeleteModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabelpi" aria-hidden="true" data-backdrop="false">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height: auto; width: 45%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-5">
                            <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)" accept-charset="utf-8" enctype="multipart/form-data">
                                <div class="col-md-12 text-center">
                                    <h5 class="font-weight-bold">Are you sure you to delete PI <span id="pi_no"></span>?</h5>
                                    <input type="hidden" id="pi_id" name="pi_id" />
                                </div>
                                <hr />
                                <div class="submit-invoice invoice-save-btn text-center">
                                    <button type="button" onclick="$('.delete-pi-modal').modal('hide');" class="btn btn-outline-danger mr-3"><i class="lar la-times-circle"></i> Cancel</button>
                                    <button type="button" @click="deletePi()" class="btn btn-outline-success"><i class="las la-check-circle"></i> Yes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showCancelModal" class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <h4 class="font-weight-bold">
                            Are you sure you want to cancel this PI?
                        </h4>
                        <h4 class="font-weight-bold text-primary">
                            {{ cancelData?.pi_no }}
                        </h4>
                    </div>

                    <div class="modal-footer justify-content-center">
                        <button
                            class="btn btn-danger btn-sm"
                            @click="closeCancelModal"
                            :disabled="cancelLoading"
                        >
                           <i class="fa fa-times" aria-hidden="true"></i> Cancel
                        </button>

                        <button
                            class="btn btn-primary btn-sm ml-5"
                            @click="proceedCancelPI"
                            :disabled="cancelLoading"
                        >
                            <i v-if="cancelLoading" class="fa fa-spinner fa-spin mr-1"></i>
                            <i v-else class="fa fa-check"></i>
                            Proceed
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showCancelModal" class="modal-backdrop fade show"></div>
    </div>
</template>
<script>
import DataTable from '../DataTable.vue';
export default {
    name: "ProformaInvoiceList",
    components: {
        DataTable
    },
    // props: ['shipmode', 'suppliers', 'buyer_list', 'suppliers','send_to_commercial_or_store', 'new_pi', 'edit_pi', 'view_sales_contract','view_booking', 'order_list','delete_pi','super_admin','edit_block_pi','users', 'user_id', 'tt_approval'],
    data() {
        return {
            attributes:[],
            pageLoader: false,
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                name:""
            },
            dataUrl: "/merch/proforma_invoice/getPIListDataNew",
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
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '42px',
                    render: row => this.attributes.buyer_list[row.mr_buyer_b_id]
                },
                {
                    title: "PI No",
                    type: "text",
                    key: "pi_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => {
                        const pi_no = row.pi_no.length > 20 ? row.pi_no.substring(0, 20) + '...' : row.pi_no;
                        return `<a href="/merch/proforma_invoice/pi_report/${row.id}">${pi_no}</a>`;
                    }
                },
                {
                    title: "Booking No",
                    type: "text",
                    key: "booking_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '85px',
                    render: row => {
                            if (Number(row.new_pi) === 1) {
                                return row.booking_no
                                    .split(',')
                                    .map(no => 
                                        `<a href="/merch/order_po_booking/booking_report/${no.trim()}" target="_blank">${no.trim()}</a>`
                                    )
                                    .join('<br>'); // each on new line
                            }

                            return `<a href="/merch/order_po_booking/booking_report/${row.booking_no}">
                                        ${row.booking_no}
                                    </a>`;
                        }
                },
                {
                    title: "Sales Contract No",
                    type: "text",
                    key: "lc_contract_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '130px'
                },
                {
                    title: "Supplier",
                    type: "text",
                    key: "mr_supplier_sup_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        const supplierName = this.attributes.suppliers[row.mr_supplier_sup_id] || '';
                        const supName = supplierName.length > 20 ? supplierName.substring(0, 20) + '...' : supplierName;
                        return `<a class="tooltip-container text-black">
                            ${supName}
                            <span class="tooltip-text">${supplierName}</span>
                        </a>`;
                    },
                    limit: 16
                },
                // {
                //     title: "Order",
                //     type: "custom-html",
                //     key: "order_code",
                //     isVisible: true,
                //     isFilter: true,
                //     orderable: true,
                //     textAlign: 'center',
                //     width: '120px',
                //     render: row => {
                //         const orderCode = row.order_code.length > 30 ? row.order_code.substring(0, 30) + '...' : row.order_code;
                //         return `<a class="tooltip-container text-black">
                //             ${orderCode}
                //             <span class="tooltip-text">${row.order_code}</span>
                //         </a>`;
                //     },
                //     limit: 16
                // },
                // {
                //     title: "Item",
                //     type: "custom-html",
                //     key: "item_name",
                //     isVisible: true,
                //     isFilter: true,
                //     orderable: true,
                //     textAlign: 'center',
                //     width: '120px',
                //     render: row => {
                //         const itemName = row.item_name.length > 30 ? row.item_name.substring(0, 30) + '...' : row.item_name;
                //         return `<a class="tooltip-container text-black">
                //             ${itemName}
                //             <span class="tooltip-text">${row.item_name}</span>
                //         </a>`;
                //     },
                //     limit: 16
                // },
                {
                    title: "PI Value",
                    type: "text",
                    key: "total_pi_value",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '55px'
                },
                {
                    title: "Category",
                    type: "text",
                    key: "pi_category",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Ship Mode",
                    type: "text",
                    key: "ship_mode",
                    isVisible: false,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.attributes.shipmode[row.ship_mode]
                },
                {
                    title: "PI Date",
                    type: "text",
                    key: "pi_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: "70px"
                },
                {
                    title: "PI Sent Date",
                    type: "text",
                    key: "sent_date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: "80px"
                },
                {
                    title: "BTB",
                    type: "custom-html",
                    key: "btb_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderBTBStatus
                },
                {
                    title: "Cons.",
                    type: "custom-html",
                    key: "consignment_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderConsignmentStatus
                },
                {
                    title: "Status",
                    type: "select",
                    options: [],
                    key: "status",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus,
                    width: '117px',
                },
                {
                    title: "PI Type",
                    type: "select",
                    options: [],
                    key: "block_status",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderPIType,
                    width: '135px',
                },
                {
                    title: "Created At",
                    type: "text",
                    key: "created_at",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'left',
                    width: '135px',
                },
                {
                    title: "Creator",
                    type: "text",
                    key: "creator",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    render: row => this.attributes.users[row.created_by] || ''
                },
                {
                    title: "Audited By",
                    type: "text",
                    key: "audited_by",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.attributes.users[row.audited_by] || ''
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
                            label: "New PI",
                            icon: "fa-eye",
                            url: row => `merch/pi/create`,
                            disabled: row => this.attributes.new_pi == true ? false : true
                        },
                        {
                            label: "View PI",
                            icon: "fa-eye",
                            url: row => `merch/proforma_invoice/pi_report${row.new_pi == 1 ? '_new': ''}/${row.id}`,
                            disabled: row => false
                        },
                        {
                            label: "View Sales Contract",
                            icon: "fa-eye",
                            url: row => `merch/sales_contract/sales_contract_view/${row.lc_contract_no}`,
                            disabled: row => {
                                if (this.attributes.view_sales_contract == true) {
                                    return row.lc_contract_no == null ? true : false;
                                } else {
                                    return true;
                                }
                            }
                        },
                        {
                            label: "View Booking",
                            icon: "fa-eye",
                            url: row => `merch/order_po_booking/booking_report/${row.booking_no}`,
                            disabled: row => row.booking_no == null ? true : false
                        },
                        {
                            label: "PI Edit",
                            icon: "fa-edit",
                            url: row => Number(row.new_pi) === 1 ? `merch/new-pi/${row.id}/edit` : `merch/pi-edit/${row.id}`,
                            disabled: row => {
                                if (!['1', '3'].includes(row.status) || (row.status == '3' && row.create_status == '2')) {
                                    return this.attributes.edit_pi == true ? false : true;
                                }else{
                                    return true;
                                }
                            },
                        },
                        {
                            label: "Edit Block PI",
                            icon: "fa-edit",
                            url: row => `merch.block_pi/${row.id}/edit`,
                            visible:  row => {
                                if(this.attributes.edit_block_pi && row.block_status == 1 && (row.approval == 2 || row.status == 2)){
                                    return true;
                                }else{
                                    return false;
                                }
                            },
                            disabled: row => (this.attributes.edit_block_pi == true && row.block_status == 1 && (row.approval == 2 || row.status == 2)) ? false : true
                        },
                        {
                            label: "PI Revise",
                            icon: "fa-copy",
                            url: row =>  Number(row.new_pi) === 1 ? `merch/new-pi/revise/${row.id}` : `merch/pi-revise/${row.id}`,
                            disabled: row => row.status == 1 ? false : true
                        },
                        {
                            label: "PI Cancel",
                            icon: "fa-ban",
                            action: this.confirmCancelPI,
                            // url: row => `merch/new-pi/cancel/${row.id}`,
                            disabled: row => row.status == 1 ? false : true
                        },
                        {
                            label: "Edit Files",
                            icon: "fa-upload",
                            action: this.editFiles,
                            disabled: row => this.attributes.edit_pi == true ? false : true
                        },
                        {
                            label: "Order List",
                            icon: "fa-list",
                            action: this.showOrderList,
                            disabled: row => this.attributes.order_list == true ? false : true
                        },
                        {
                            label: "Send to Commercial or Store",
                            icon: "fa-share-square-o",
                            action: this.sendToCommercialOrStore,
                            disabled: row => {
                                if (row.status == '1' || row.status == '6'){
                                    return true;
                                }
                                if (this.attributes.send_to_commercial_or_store == true){
                                    return false;
                                }
                                return true;
                            }
                        },
                        {
                            label: "Back to Merchendiser",
                            icon: "fa-solid fa-angle-left",
                            action: this.backToMerchendiser,
                            disabled: row => {
                                if (row.status == '3' && this.canAny(['PI Back to Merchendiser'])){
                                    return false;
                                }
                                
                                return true;
                            }
                        },
                        {
                            label: "PI Delete",
                            icon: "fa-trash-o",
                            action: this.rollBackPI,
                            disabled: row => {
                                if ((this.attributes.delete_pi == true || this.attributes.superAdmin == true || (this.attributes.user_id == row.created_by)) && row.tt_foc_type != '1' && (row.status != '1' && row.btb_status != '1' && row.status != '3')) {
                                    return false;
                                }else{
                                    return true;
                                }
                            }
                        }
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
            showCancelModal: false,
            cancelData: null,
            cancelLoading: false
        };
    },
    created() {
        this.loadAttributes();
     },
    computed: { },
    methods: {
        confirmCancelPI(data,k) {
            this.cancelData = data;
            this.showCancelModal = true;
        },
        closeCancelModal() {
            if (this.cancelLoading) return;
            this.showCancelModal = false;
            this.cancelData = null;
        },

        proceedCancelPI() {
            if (!this.cancelData) return;

            this.cancelLoading = true;

            axios.get(`/merch/new-pi/cancel/${this.cancelData.id}`)
                .then(res => {
                    this.cancelLoading = false;
                    $.notify(res.data.message, res.data.status);

                    if (res.data.status === 'success') {
                        this.closeCancelModal(); 
                        this.$refs.inside.getListData(); 
                    }
                })
                .catch(() => {
                    $.notify('Something went wrong', 'error');
                })
                .finally(() => {
                    this.cancelLoading = false;
                });
        },
        backToMerchendiser(data, k)
        {
            if (confirm(`Are you sure you want to return PI "${data.pi_no}" to Merchendiser?`)) {
                axios.patch(`/store_inventory/pi_forwarding_list/back-to-merchendiser/${data.id}`)
                    .then(res => {
                        if (res.status == 204) {
                            $.notify("PI has been back to Merchendiser.", "success");
                            this.$refs.inside.getListData();
                        }
                    })
                    .catch(err => {
                        console.log(err)
                    })
            }
            // if(data.status>=5 || data.block_status==1){
            //     $("#pi_sent_store_btn").prop("disabled",true);
            // }else{
            //     $("#pi_sent_store_btn").prop("disabled",false);
            // }

            // $('#pi_send_select').select2({
            //     dropdownParent: $('#piSendModal')
            // });
            // $('#send_pi_id').val(data.id);
            // $('#piSendModal').modal("show");
        },
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/proforma_invoice-attributes`)
            .then((response) => {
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
            const piTypeColumn = this.columns.find(column => column.key === 'block_status');
            if (piTypeColumn) {
                piTypeColumn.options = [
                    {
                        label: "Block PI",
                        value: "Block PI"
                    },
                    {
                        label: "Regular PI",
                        value: "Regular PI"
                    },
                    {
                        label: "RTGS PI",
                        value: "RTGS PI"
                    },
                    {
                        label: "TT PI",
                        value: "TT PI"
                    },
                    {
                        label: "TT FOC PI",
                        value: "TT FOC PI"
                    },
                    {
                        label: "Chemical PI",
                        value: "Chemical PI"
                    },
                    {
                        label: "Machinery PI",
                        value: "Machinery PI"
                    },
                    {
                        label: "Direct PI",
                        value: "Direct PI"
                    }
                ];
            }
            const statusColumn = this.columns.find(column => column.key === 'status');
            if (statusColumn) {
                statusColumn.options = [
                    {
                        label: "Pending",
                        value: "Pending"
                    },
                    {
                        label: "Approval Pending",
                        value: "Approval Pending"
                    },
                    {
                        label: "Pending for Approval",
                        value: "Pending for Approval"
                    },
                    {
                        label: "Approval Rejected",
                        value: "Approval Rejected"
                    },
                    {
                        label: "Sent Commercial",
                        value: "Sent Commercial"
                    },
                    {
                        label: "Audit Pending",
                        value: "Audit Pending"
                    },
                    {
                        label: "Audit Rejected",
                        value: "Audit Rejected"
                    },
                    {
                        label: "C&B Pending",
                        value: "C&B Pending"
                    },
                    {
                        label: "Back C&B",
                        value: "Back C&B"
                    },
                    {
                        label: "Back Commercial",
                        value: "Back Commercial"
                    },
                    {
                        label: "Sent Store",
                        value: "Sent Store"
                    },
                    {
                        label: "Back Store",
                        value: "Back Store"
                    },
                    {
                        label: "Store Received Goods",
                        value: "Store Received Goods"
                    },
                ];
            }
        },
        async sendPI(pi_send){
            if (confirm("Are you sure?")) {
                const id = $('#send_pi_id').val();
                if (id) {
                    try {
                        const response = await fetch(`/merch/proforma_invoice/transfer-to-commercial-or-store/${id}/${pi_send}`);
                        const responseData = await response.json();
                        if (responseData.type === 'success') {
                            $.notify(responseData.message, responseData.type);
                            $('#piSendModal').modal("hide");
                            this.$refs.inside.getListData();
                            // this.$refs.inside.refreshTable();
                            // this.$refs.inside.filter();

                        }
                    } catch (error) {
                        $.notify('Something Error! Please try again');
                        console.error(error);
                    }
                }
            }

        },
        async deletePi() {
            const piId = $('#pi_id').val();
            if (piId) {
                try {
                    const response = await fetch(`/merch/pi-delete/${piId}`);
                    const responseData = await response.json();
                    if (responseData.type === 'success') {
                        $('#pi_no').text('');
                        $('#pi_id').val('');
                        $('.delete-pi-modal').modal('hide');
                    }
                    $.notify(responseData.message, responseData.type);
                    // this.$refs.inside.refreshTable();
                    this.$refs.inside.getListData();
                } catch (error) {
                    console.error('Error deleting PI:', error);
                }
            }
        },
        rollBackPI(data, k) {
            $('#pi_no').text(data.pi_no);
            $('#pi_id').val(data.id);
            $('.delete-pi-modal').modal({
                keyboard: false,
                    backdrop: 'static',
            });
        },
        async showOrderList(row, k) {
            try {
                const response = await fetch(`/merch/proforma_invoice/show-order-list/${row.id}`);
                const data = await response.json();
                let html = `
                    <table class="table table-bordered table-sm">
                        <thead>
                            <th class="bg-primary text-center">SL</th>
                            <th class="bg-primary text-center">Order No.</th>
                            <th class="bg-primary text-center">Unit</th>
                            <th class="bg-primary text-center">Buyer</th>
                            <th class="bg-primary text-center">Brand</th>
                            <th class="bg-primary text-center">Season</th>
                            <th class="bg-primary text-center">Style No.</th>
                            <th class="bg-primary text-center">Quantity</th>
                            <th class="bg-primary text-center">Delivery Date</th>
                            <th class="bg-primary text-center">FOB</th>
                        </thead>
                        <tbody>`;

                data.orders.forEach((value, index) => {
                    html += `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td><a onclick="showPOList(${value.order_id})">${value.order_code}</a></td>
                            <td class="text-center">${value.buyer_name}</td>
                            <td class="text-center">${value.unit_name}</td>
                            <td class="text-center">${value.brand}</td>
                            <td class="text-center">${value.season_name}</td>
                            <td class="text-center">${value.stl_no}</td>
                            <td class="text-center">${value.order_qty}</td>
                            <td class="text-center">${value.delivery_date}</td>
                            <td class="text-center">${value.agent_fob}</td>
                        </tr>`;
                });

                html += `</tbody></table>`;
                $('#right_modal_item #content-result').empty().html(html);
                $('#modal-title-right').text(`${data.pi_no} PI Order List`);
                $('#right_modal_item').modal({
                    keyboard: false,
                    backdrop: 'static',
                });
            } catch (error) {
                console.error('Error fetching order list:', error);
            }
        },
        sendToCommercialOrStore(data, k)
        {
            if(data.status>=5 || data.block_status==1){
                $("#pi_sent_store_btn").prop("disabled",true);
            }else{
                $("#pi_sent_store_btn").prop("disabled",false);
            }

            $('#pi_send_select').select2({
                dropdownParent: $('#piSendModal')
            });
            $('#send_pi_id').val(data.id);
            $('#piSendModal').modal("show");
        },
        editFiles(data, k){
            $("#pi-info").html(data.pi_no+' - PI Files');
            $("#operationModal").modal('show');
            this.loadFile(data.id);
        },
        loadFile(id) {
            $("#content-result").html('<div class="animationLoading m-0 pt-0" style="height: 180px;"><div id="four"></div><div id="five"></div><div id="six"></div></div>');
            $.ajax({
                type: "GET",
                url: '/merch/pi-wise-files/'+id,
                success: function(response)
                {
                    if(response !== 'error'){
                        $("#content-result").html(response)
                    }
                },
                error: function (reject) {

                }
            });
        },
        renderBTBStatus(row) {
            if (row.btb_status == 1) {
                return `<a class="tooltip-container">
                    <i class="las la-check-circle text-green f-25"></i>
                    <span class="tooltip-text">BTB Done</span>
                </a>`;
            } else {
                return `<a class="tooltip-container">
                    <i class="las la-exclamation-triangle text-yellow f-25"></i>
                    <span class="tooltip-text">BTB Pending</span>
                </a>`;
            }
        },
        renderConsignmentStatus(row) {
            let msg = 'Consignment Pending';
            let icon = 'la-exclamation-triangle text-yellow';
            if (row.btb_status == 1) {
                let consignment = row.consignment;
                msg = consignment ? 'Consignment Done' : 'Consignment Pending';
                icon = consignment ? 'la-check-circle text-green' : 'la-exclamation-triangle text-yellow';
            }
            return `<a class="tooltip-container">
                    <i class="las ${icon} f-25"></i>
                    <span class="tooltip-text">${msg}</span>
                </a>`;
        },
        renderStatus(row) {
            console.log(row.management_approval_status);
            let msg = 'Pending';
            let icon = 'la-exclamation-triangle text-yellow';

            if (row.block_status == '1') {
                if (row.approval == '0') {
                    msg = 'Pending for Approval';
                    icon = 'la-hourglass-half text-yellow';
                } else if (row.approval == '2') {
                    msg = 'Rejected';
                    icon = 'la-times-circle text-red';
                }
            }

            if (row.status == '1') {
                msg = 'Sent Commercial';
                icon = 'la-check-circle text-green';
                if (['1', '3'].includes(row.tt_foc_type)) {
                    if (row.tt_approval_status == '0') {
                        msg = 'Approval Pending';
                        icon = 'la-hourglass-half text-yellow';
                    } else if (row.tt_approval_status == '1') {
                        msg = 'Already Approved';
                        icon = 'la-check-circle text-green';
                    } else if (row.tt_approval_status == '2') {
                        msg = 'Approval Rejected';
                        icon = 'la-times-circle text-red';
                    }
                }

                if (row.c_n_b_approval == '0') {
                    msg = 'C&B Pending';
                    icon = 'la-hourglass-half text-yellow';
                } else if (row.audit_status == '0') {
                    msg = 'Audit Approval Pending';
                    icon = 'la-hourglass-half text-yellow';
                }

                if(row.management_approval_status == '0'){
                    msg = 'Management Approval Pending';
                }
            } else if (row.status == '2') {
                if (row.c_n_b_approval == '2') {
                    msg = 'Back C&B';
                    icon = 'la-arrow-circle-left text-blue';
                } else {
                    msg = `Back Commercial (${row.remarks})`;
                    icon = 'la-arrow-circle-left text-red';
                }
            } else if (row.status == '3') {
                msg = 'Sent Store';
                icon = 'la-truck text-blue';
                if (row.tt_approval_status == '0') {
                    msg = 'Approval Pending';
                    icon = 'la-hourglass-half text-yellow';
                }
                if (row.tt_approval_status == '1') {
                    msg = 'Already Approved';
                    icon = 'la-check-circle text-green';
                }
                if (row.c_n_b_approval == '0') {
                    msg = 'C&B Pending';
                    icon = 'la-hourglass-half text-yellow';
                }
            } else if (row.status == '4') {
                msg = 'Back Store';
                icon = 'la-arrow-circle-left text-blue';
            } else if (row.status == '5') {
                msg = 'Store Received Goods';
                icon = 'la-box-open text-green';
            } else if (row.status == '6') {
                msg = 'Sent Commercial';
                icon = 'la-check-circle text-green';
                if (['1', '3'].includes(row.tt_foc_type)) {
                    if (row.tt_approval_status == '0') {
                        msg = 'Approval Pending';
                        icon = 'la-hourglass-half text-yellow';
                    } else if (row.tt_approval_status == '2') {
                        msg = 'Approval Rejected';
                        icon = 'la-times-circle text-red';
                    }
                }
            } else if (row.status == '7') {
                msg = 'Back Commercial';
                icon = 'la-arrow-circle-left text-red';
            }
            let ttApprovalData = row.tt_approval;
            let ttSendStatus = '';
            if(row.status == '0'){
                ttSendStatus = 'Not Send';
            }else if(row.status == '1' || row.status == '6'){
                ttSendStatus = 'Merch Sent to commercial';
                // if(['1', '2', '3', '4', '5'].includes(row.mr_cat_item_mcat_id)){
                //     if(row.audit_status == '1'){
                //         ttSendStatus = 'Already Audit Approved';
                //     } else if (row.audit_status == '2'){
                //         // msg = 'Audit Approval Rejected';
                //         msg = `Audit Approval Rejected (${row.audit_remarks})`;

                //         icon = 'la-times-circle text-red';
                //     } else {
                //         msg = 'Audit Approval Pending';
                //         icon = 'la-hourglass-half text-yellow';
                //     }
                // }else{
                //     ttSendStatus = 'Already Approved';
                //     // ttSendStatus = 'Merch Sent to commercial';
                // }
            }else if(row.status == '2'){
                ttSendStatus = 'Commercial return to merch';
            }else if(row.status == '3'){
                ttSendStatus = 'Merch sent to store';
            }else if(row.status == '4'){
                ttSendStatus = 'Store return to merch';
            }else if(row.status == '5'){
                ttSendStatus = 'Store Received Goods';
            }else if(row.status == '7'){
                ttSendStatus = 'Commercial Return to Merch';
            }else if(row.status == '8'){
                ttSendStatus = 'Merch Sent to commercial';
                if(['1', '2', '3', '4', '5', '6'].includes(row.mr_cat_item_mcat_id)){
                    if(row.audit_status == '1'){
                        ttSendStatus = 'Already Audit Approved';
                    } else if (row.audit_status == '2'){
                        // msg = 'Audit Approval Rejected';
                        msg = `Audit Approval Rejected (${row.audit_remarks})`;

                        icon = 'la-times-circle text-red';
                    } else {
                        msg = 'Audit Approval Pending';
                        icon = 'la-hourglass-half text-yellow';
                    }
                }else{
                    ttSendStatus = 'Already Approved';
                    // ttSendStatus = 'Merch Sent to commercial';
                }
            }
            return `<a class="tooltip-container">
                        <i class="las ${icon} f-25"></i>
                        <span class="tooltip-text">${ttSendStatus} - ${msg} - ${msg != 'Already Approved' ? ttApprovalData : ''}</span>
                    </a>`;
        },
        renderPIType(row) {
            let blockStatusName;
            switch (row.tt_foc_type) {
                case "1":
                    blockStatusName = 'TT PI';
                    break;
                case "2":
                    blockStatusName = 'TT FOC PI';
                    break;
                case "3":
                    blockStatusName = 'RTGS PI';
                    break;
                default:
                    if (row.block_status == "1") {
                        blockStatusName = 'Block PI';
                    } else {
                        switch (row.pi_type) {
                            case "2":
                                blockStatusName = 'Chemical PI';
                                break;
                            case "3":
                                blockStatusName = 'Machinery PI';
                                break;
                            case "4":
                                blockStatusName = 'Others PI';
                                break;
                            case "1":
                                blockStatusName = 'Direct PI';
                                break;
                            default:
                                blockStatusName = 'Regular PI';
                        }
                    }
            }
            row.block_status_name = blockStatusName;
            return blockStatusName;
        }
    }
};
</script>
<style scoped>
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
