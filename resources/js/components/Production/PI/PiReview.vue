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
        
        <!-- Right View Modal -->
        <div class="modal fade apps-modal" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="appsbomModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 70%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-left">
                            PI - {{ pi_comment.pi_name }}
                        </h4>
                    </div>
                    <div class="modal-body-content" id="printId">
                        <div class="row1">
                            <div class="col pt-0">
                                <div v-if="commentFlag">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                                <div v-else class="panel panel-info">
                                    <div class="panel-body p-0 table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th class="sticky-head-no-bg" scope="col">#</th>
                                                    <th class="sticky-head-no-bg" scope="col">Style No</th>
                                                    <th class="sticky-head-no-bg" scope="col">Order Code</th>
                                                    <th class="sticky-head-no-bg" scope="col">Item Name</th>
                                                    <th class="sticky-head-no-bg" scope="col">PI Consumption</th>
                                                    <th class="sticky-head-no-bg" scope="col">Width</th>
                                                    <th class="sticky-head-no-bg" scope="col">Comment</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, i) in pi_comment.data">
                                                    <td>{{ ++i }}</td>
                                                    <td>{{ item.stl_no }}</td>
                                                    <td>{{ item.order_code }}</td>
                                                    <td>{{ item.item_name }}</td>
                                                    <td>{{ item.consumption }}</td>
                                                    <td>{{ item.size }}</td>
                                                    <td>
                                                        <input type="text" v-model="item.comment" class="form-control">
                                                    </td>
                                                </tr>
                                            </tbody>
                                       </table>
                                    </div>
                                    <div class="panel-footer">
                                        <div class="btn-section">
                                            <div class="submit-invoice invoice-save-btn pull-left p-2">
                                                <button type="button" class="btn btn-outline-danger" @click="onClickClose"> <i class="fa fa-times"></i> Close &nbsp; </button>
                                            </div>
                                            <div class="submit-invoice invoice-save-btn pull-right p-2">
                                                <button type="button" class="btn btn-outline-success" @click="updateComment"> <i class="fa fa-save"></i> Update &nbsp; </button>
                                            </div>
                                        </div>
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
import DataTable from '../../DataTable.vue';
export default {
    name: "poListReview",
    components: {
        DataTable
    },
    props: ['shipmode', 'suppliers', 'unit_list', 'buyer_list', 'suppliers', 'import_child_info','send_to_commercial_or_store', 'new_pi', 'edit_pi', 'view_sales_contract','view_booking', 'order_list','delete_pi','super_admin','edit_block_pi','users', 'user_id'],
    data() {
        return {
            url: window.location.origin,
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                name:""
            },
            dataUrl: "/merch/proforma_invoice/pi-review-data",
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
                    title: "Unit",
                    type: "text",
                    key: "unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '42px',
                    render: row => this.unit_list[row.unit_id]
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
                    render: row => this.buyer_list[row.mr_buyer_b_id]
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
                    // render: row => {
                    //     const pi_no = row.pi_no.length > 20 ? row.pi_no.substring(0, 20) + '...' : row.pi_no;
                    //     return `<a target="_blank" href="/merch/proforma_invoice/pi_report/${row.id}">${pi_no}</a>`;
                    // }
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
                    render: row => `<a target="_blank" href="/merch/order_po_booking/booking_report/${row.booking_no}">${row.booking_no}</a>`
                },
                // {
                //     title: "Sales Contract No",
                //     type: "text",
                //     key: "lc_contract_no",
                //     isVisible: true,
                //     isFilter: true,
                //     orderable: true,
                //     textAlign: 'center',
                //     width: '130px'
                // },
                {
                    title: "Supplier",
                    type: "text",
                    key: "mr_supplier_sup_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        const supplierName = this.suppliers[row.mr_supplier_sup_id] || '';
                        const supName = supplierName.length > 20 ? supplierName.substring(0, 20) + '...' : supplierName;
                        return `<a class="tooltip-container text-black">
                            ${supName}
                            <span class="tooltip-text">${supplierName}</span>
                        </a>`;
                    },
                    limit: 16
                },
                {
                    title: "Pi Qty",
                    type: "text",
                    key: "total_pi_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px'
                },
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
                    title: "Comment",
                    type: "text",
                    key: "comments",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px'
                },
                {
                    title: "Category",
                    type: "text",
                    key: "pi_category",
                    isVisible: false,
                    isFilter: false,
                    orderable: false,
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
                    render: row => this.shipmode[row.ship_mode]
                },
                {
                    title: "PI Date",
                    type: "text",
                    key: "pi_date",
                    isVisible: false,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: "70px"
                },
                {
                    title: "PI Sent Date",
                    type: "text",
                    key: "sent_date",
                    isVisible: false,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: "80px"
                },
                {
                    title: "Created Date",
                    type: "text",
                    key: "created_date",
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
                    isVisible: false,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderBTBStatus
                },
                {
                    title: "Cons.",
                    type: "custom-html",
                    key: "consignment_status",
                    isVisible: false,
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
                    isVisible: false,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderPIType,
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
                    render: row => this.users[row.created_by] || ''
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
                        // {
                        //     label: "View PI",
                        //     icon: "fa-eye",
                        //     url: row => `merch/proforma_invoice/pi_report/${row.id}`,
                        //     disabled: row => false,
                        //     target: '_blank',
                        // },
                        {
                            label: "View Booking",
                            icon: "fa-eye",
                            url: row => `merch/order_po_booking/booking_report/${row.booking_no}`,
                            disabled: row => row.booking_no == null ? true : false,
                            target: '_blank',
                        },
                        {
                            label: "PI Review",
                            icon: "fa-edit",
                            action: this.setComment,
                            disabled: row => false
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
            commentFlag: false,
            pi_comment: {
                pi_name:'',
                data:[]
            },
        };
    },
    created() { 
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
    computed: { },
    methods: {
        setComment(data, k){
            $("#pi-info").html(data.pi_no+' - PI Files');
            $("#right_modal_item").modal('show');
            this.commentFlag = true;
            this.pi_comment = {
                pi_name: data.pi_no,
                data:[]
            };
            axios.get(this.url+'/merch/pi-wise-order-consumption/'+data.id)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.pi_comment.data = response.data.value;
                    this.commentFlag = false;
                }else{
                    $.notify(response.data.messages, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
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
                let consignment = this.import_child_info[row.id] || false;
                msg = consignment ? 'Consignment Done' : 'Consignment Pending';
                icon = consignment ? 'la-check-circle text-green' : 'la-exclamation-triangle text-yellow';
            }
            return `<a class="tooltip-container">
                    <i class="las ${icon} f-25"></i>
                    <span class="tooltip-text">${msg}</span>
                </a>`;
        },
        renderStatus(row) {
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
                    } else if (row.tt_approval_status == '2') {
                        msg = 'Approval Rejected';
                        icon = 'la-times-circle text-red';
                    }
                }
                
                if (row.c_n_b_approval == '0') {
                    msg = 'C&B Pending';
                    icon = 'la-hourglass-half text-yellow';
                }
            } else if (row.status == '2') {
                if (row.c_n_b_approval == '2') {
                    msg = 'Back C&B';
                    icon = 'la-arrow-circle-left text-blue';
                } else {
                    msg = 'Back Commercial';
                    icon = 'la-arrow-circle-left text-red';
                }
            } else if (row.status == '3') {
                msg = 'Sent Store';
                icon = 'la-truck text-blue';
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

            return `<a class="tooltip-container">
                        <i class="las ${icon} f-25"></i>
                        <span class="tooltip-text">${msg}</span>
                    </a>`;
        },
        onClickClose(){
            $('.close').click();
        },
        updateComment(){
            $('.app-loader').show();
            let self = this;
            axios.post(this.url+'/merch/pi-wise-order-consumption-update', self.pi_comment.data)
            .then((response) => {
                // console.log(response.data)
                if (response.data.type === "success") {
                    $('#id_'+response.data.pi_id+' .comments').html(response.data.comments);
                    this.onClickClose();
                }
                $('.app-loader').hide();
                $.notify(response.data.message, response.data.type);
            })
            .catch((error) => {
                console.log(error);
            });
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: white;
    }
    .sticky-head-no-bg {
        position: sticky;
        top: 0;
        background: black;
        z-index:5;
    }
</style>