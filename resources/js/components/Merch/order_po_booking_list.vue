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
            <div class="panel">
                <div class="panel-headline">
                    <router-link :to="{ name: 'bookingCreate' }" style="position: absolute; right: 30px; top: 78px;">
                        <a type="button" class="btn btn-primary las la-plus" data-toggle="tooltip" data-placement="bottom" title="Create Booking" style="font-size: 17px;"></a>
                    </router-link>
                    
                </div>
                <div class="panel-body pi-list"> 
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
            </div>
            <div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
                <div class="modal-dialog modal-lg navbar-modal" role="document" >
                    <div class="modal-content">
                        <div class="modal-header fixed-head">
                            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
                        </div>
                        <div class="modal-body">
                            <div class="modal-content-result row px-2" id="content-result"></div>
                        </div>
                    </div>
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
            <div class="modal fade apps-modal delete-booking-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height: auto; width: 45%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)" accept-charset="utf-8" enctype="multipart/form-data">
                                <div class="col-md-12 text-center">
                                    <h5 class="font-weight-bold">Are you sure you to delete contract <span id="booking_ref_no"></span>?</h5>
                                    <input type="hidden" id="delete_booking_id" name="mr_booking_id" />
                                </div>
                                <hr />
                                <div class="submit-invoice invoice-save-btn text-center">
                                    <button type="button" onclick="$('.delete-booking-modal').modal('hide');" class="btn btn-outline-danger mr-3"><i class="lar la-times-circle"></i> Cancel</button>
                                    <button type="button" @click="deleteBooking()" class="btn btn-outline-success"><i class="las la-check-circle"></i> Yes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment';
import DataTable from '../DataTable.vue';
export default {
    name: "BookingList",
    components: {
        DataTable
    },
    // props: [ 'attributes' ],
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
            dataUrl: "/merch/order_po_booking/getPoOrderListDataNew",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '12px',
                },
                {
                    title: "Category",
                    type: "text",
                    key: "category",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '70px',
                },
                {
                    title: "Booking Reference",
                    type: "text",
                    key: "mr_booking_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '130px',
                    render: this.renderReference
                },
                {
                    title: "Style",
                    type: "text",
                    key: "style_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Order",
                    type: "custom-html",
                    key: "order_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '140px',
                    render: row => row.order_no,
                },
                {
                    title: "Items",
                    type: "custom-html",
                    key: "item_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.item_name,
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Supplier",
                    type: "text",
                    key: "supplier",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '130px',
                },
                {
                    title: "Booking Qty",
                    type: "text",
                    key: "total_booking_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Garment Qty",
                    type: "text",
                    key: "garment_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Assort date",
                    type: "text",
                    key: "refDate",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.dateFormat(row.refDate),
                    width: '100px',
                },
                {
                    title: "Delivery Date",
                    type: "text",
                    key: "delivery_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Status",
                    type: "select",
                    options: [],
                    key: "status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus,
                    width: '117px',
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    width: '42px',
                    actions: [
                        { 
                            label: "New Booking",
                            icon: "fa-plus",
                            url: row => `merch/order-booking/create`,
                            disabled: row => !this.attributes.new_booking_po
                        },
                        // { 
                        //     label: "Booking View",
                        //     icon: "fa-eye",
                        //     url: row => `merch/order_po_booking/booking_report${row.is_new ? '_new': ''}/${row.is_new ? row.master_id : row.mr_booking_id}`,
                        //     disabled: row => !this.attributes.view_booking
                        // },
                        {
                            label: "Booking View",
                            icon: "fa-eye",
                            url: row => {
                                if (row.booking_supplier_id == 787) {
                                    return `merch/order_po_booking/booking_report/${row.mr_booking_id}`;
                                }

                                return `merch/order_po_booking/booking_report${row.is_new ? '_new' : ''}/${row.is_new ? row.master_id : row.mr_booking_id}`;
                            },
                            disabled: row => !this.attributes.view_booking
                        },
                        { 
                            label: "Booking Edit",
                            icon: "fa-edit",
                            url: row => Number(row.new_booking) === 1 ? `merch/new-booking/${row.id}/edit` : `merch/order-booking/${row.mr_booking_id}/edit`,
                            disabled: row => {
                                if(row.status == '0'){
                                    if(this.attributes.edit_booking){
                                        return false;
                                    }
                                    if(this.attributes.user_id == row.created_by){
                                        return false;
                                    }
                                    return true;
                                }else{
                                    return true;
                                }
                            }
                        },
                        { 
                            label: "Sent to Store",
                            icon: "las la-arrow-right",
                            action: this.sentToStore,
                            disabled: row => {
                                if (row.sent_status == 1) {
                                    return true;
                                } else {
                                    return false;
                                }
                            }
                        },
                        { 
                            label: "Download File",
                            icon: "fa-file-archive-o",
                            url: row => `merch/order_po_booking/download-files/${row.master_id}`,
                            target: '_new',
                            disabled: row => !row.has_files
                        },
                        {
                            label: "Create PI",
                            icon: "fa-plus",
                            url: row => Number(row.new_booking) === 1 ? `merch/new-pi/create?booking_no=${row.mr_booking_id}` : `merch/pi/create?booking_no=${row.mr_booking_id}`,
                            disabled: row => {
                                if(row.status == '0' && row.category != "Greige"){
                                    if(this.attributes.create_pi){
                                        return false;
                                    }else{
                                        return true;
                                    }
                                }else{
                                    return true;
                                }
                            }
                        },
                        { 
                            label: "Booking Delete",
                            icon: "fa-trash",
                            action: this.rollBackBooking,
                            disabled: row => {
                                if(row.status == '0'){
                                    if(this.attributes.delete_booking){
                                        return false;
                                    }
                                    if(this.attributes.user_id == row.created_by){
                                        return false;
                                    }
                                    return true;
                                }else{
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
            left: '0px',
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
        };
    },
    created() {
        this.loadAttributes();
    },
    computed: { },
    methods: {
        // renderStatus(row) {
        //     let renderable = false;
        //     if (row.is_store_sent == '1') {
        //         let fontColor = 'green';
        //         let font = 'la-arrow-right';
        //         let tooltipMsg = row.sent_by;
        //         renderable = true;
        //     }

        //     if (row.is_store_sent == '0') {
        //         let fontColor = 'red';
        //         let font = 'la-arrow-left';
        //         let tooltipMsg = row.return_by;
        //         renderable = true;
        //     }

        //     if (renderable) {
        //         return `<a class="tooltip-container">
        //                 <i style="color: ${fontColor}" class="las ${font} f-25"></i>
        //                 <span class="tooltip-text">${tooltipMsg}</span>
        //             </a>`;
        //     } else {
        //         return 'N/a';
        //     }
        // },

        async sentToStore(row) {
            if (confirm ("Are you sure you want to sent it to store?")) {
                await axios.patch(`/merch/order_po_booking_new/${row.id}/sent-to-store`)
                            .then(res => {
                                $.notify( res.data.message,  res.data.status);
                            })
                            .catch(err => {
                                if (err && err.response && err.response.status == 400) {
                                    $.notify( err.response.data.message,  err.response.data.status);
                                }
                            })
            }
        },

        renderStatus(row) {
            const sent = row.sent_status === '1';
            const returned = row.sent_status === '0' && row.return_by != null;

            if (!sent && !returned) {
                return 'N/A';
            }

            let config;

            if (sent) {
                config = {
                    color: 'green',
                    icon: 'la-arrow-right',
                    tooltip: row.sent_by?.trim() || 'Sent to store'
                };
            } else if (returned) {
                config = {
                    color: 'red',
                    icon: 'la-arrow-left',
                    tooltip: row.return_by?.trim() || 'Returned from store'
                };
            }

            if (!config?.tooltip) {
                return 'N/A';
            }

            // Escape double quotes & other dangerous chars
            const safeTooltip = config.tooltip
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');

            return `
                <div class="tooltip-container" style="display: inline-block; cursor: help;">
                    <i class="las ${config.icon} f-25" style="color: ${config.color};"></i>
                    <span class="tooltip-text">${safeTooltip}</span>
                </div>
            `;
        },

        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/order-po-booking-list-attributes`)
            .then((response) => {
                // console.log(response.data)
                if(response.data.type == 'success'){
                    this.pageLoader = false;
                    this.attributes = response.data.values;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        async deleteBooking()
        {   
            const delete_booking_id = $('#delete_booking_id').val();
            if (delete_booking_id) {
                try {
                    const response = await fetch(`/merch/order_po_booking/delete/${delete_booking_id}`);
                    const responseData = await response.json();
                    if (responseData.status == 'success') {
                        $('#booking_ref_no').text('');
                        $('#delete_booking_id').val('');
                        $('.delete-booking-modal').modal('hide');
                    }
                    $.notify(responseData.message, responseData.status);
                    this.$refs.inside.refreshTable();
                } catch (error) {
                    console.error('Error deleting PI:', error);
                }
            }
        },
        rollBackBooking(data, k)
        {
            $('#booking_ref_no').text(data.mr_booking_id);
            $('#delete_booking_id').val(data.mr_booking_id);

            $('.delete-booking-modal').modal({
                keyboard: false,
                    backdrop: 'static',
            });

        },
        // renderReference(row) {
        //     return `<a href="order_po_booking/booking_report${row.is_new ? '_new' : ''}/${row.is_new ? row.master_id : row.mr_booking_id}">${row.mr_booking_id}</a>`;
        // },
        renderReference(row) {
            if (row.booking_supplier_id == 787) {
                return `<a href="order_po_booking/booking_report/${row.mr_booking_id}">
                            ${row.mr_booking_id}
                        </a>`;
            }

            return `<a href="order_po_booking/booking_report${row.is_new ? '_new' : ''}/${row.is_new ? row.master_id : row.mr_booking_id}">
                        ${row.mr_booking_id}
                    </a>`;
        },
        dateFormat(date)
        {
            return moment(date).format('YYYY-MM-DD');
        },
        async orderList(row) {
            const url = `/merch/style/style-wise-order-list/${row.stl_id}`;
            if(url !== ''){
                $('#right_modal_item').modal('show');
                $('#modal-title-right').html("Order List");
                $("#right_modal_item #content-result").html(loaderContent);
                $.ajax({
                    type: "GET",
                    data: { view_type: "Order List" },
                    url: url,
                    success: function(response)
                    {
                        if(response !== 'error'){
                        $('#right_modal_item #content-result').html(response);
                        $('.filter').select2({
                            dropdownParent: $('#right_modal_item')
                        });
                        }else{
                        $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
                        }
                    },
                    error: function (reject) {
                        console.log(reject);
                    }
                });
            }
        },
        renderStyleStatus(row) {
            let styleStatus = "pending";
            let backgroundColor = "";
            if (row.stl_smv == "0") {
                backgroundColor = "bg-primary";
                return `<a style="border-radius: 5px;display: block;color:white !important" class="p-2 ${backgroundColor}"> IE Incomplete</a>`;
            }
            if (row.bom_status == "1" && row.costing_status == "2") {
                styleStatus = "Approval Process";
                backgroundColor = "bg-warning";
            } else if (row.bom_status == "1" && row.costing_status == "1") {
                styleStatus = "Costing Approved";
                backgroundColor = "bg-success";
            } else if (row.bom_status == "1" && row.costing_status == "3") {
                styleStatus = "Costing Rejected";
                backgroundColor = "bg-danger";
            } else {
                styleStatus = "Incomplete";
                backgroundColor = "bg-primary";
            }
            return `<a href="javascript:void(0);" style="border-radius: 5px;display: block;color:white !important" class="p-2 ${backgroundColor}" onClick="showCostingApprovalHistory(${row.stl_id})">
                        ${styleStatus}
                    </a>`;
        },
        showUnlockStyleModal(data, k) {
            $('#styleID').text(data.stl_id);
            $('#unlock_style_id').val(data.stl_id);
            $('.unlock-modal').modal({
                keyboard: false,
                    backdrop: 'static',
            });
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