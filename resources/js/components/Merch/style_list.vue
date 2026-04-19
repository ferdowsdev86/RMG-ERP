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
                <div class="panel-body">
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
        </div>
    </div>
</template>
<script>
import DataTable from '../DataTable.vue';
export default {
    name: "styleList",
    components: {
        DataTable
    },
    // props: [
    //     'product_list',
    //     'season_list',
    //     'buyer_list',
    //     'brand_list',
    //     'style_fob',
    //     'agents',
    //     'edit_style',
    //     'place_to_order',
    //     'style_costing',
    //     'bom_generate',
    //     'style_view',
    //     'style_unlock',
    //     'style_copy',
    //     'style_bom_view',
    //     'style_profile',
    //     'order_list'
    // ],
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
            dataUrl: "/merch/style/style_list_data_new",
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
                    title: "Image",
                    type: "image",
                    key: "stl_img_link",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '42px',
                },
                {
                    title: "Product",
                    type: "text",
                    key: "prd_type_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '70px',
                    render: row => this.attributes.product_list[row.prd_type_id]
                },
                {
                    title: "Style Ref 1",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Season",
                    type: "text",
                    key: "mr_season_se_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '70px',
                    render: row => this.attributes.season_list[row.mr_season_se_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                    render: row => this.attributes.buyer_list[row.mr_buyer_b_id]
                },
                {
                    title: "Brand",
                    type: "text",
                    key: "mr_brand_br_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                    render: row => this.attributes.brand_list[row.mr_brand_br_id]
                },
                {
                    title: "Style Ref 2",
                    type: "text",
                    key: "stl_product_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "SMV",
                    type: "text",
                    key: "stl_smv",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "FOB",
                    type: "text",
                    key: "stl_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.attributes.style_fob[row.stl_id]
                },
                {
                    title: "Agent",
                    type: "text",
                    key: "local_agent",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: "70px",
                    render: row => this.attributes.agents[row.local_agent]
                },
                {
                    title: "CAD Consumption",
                    type: "select",
                    options: [],
                    key: "costing_consumption",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: "100px"
                },
                {
                    title: "Style Status",
                    type: "select",
                    options: [],
                    key: "costing_status",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '170px',
                    render: this.renderStyleStatus
                },
                {
                    title: "Thread Library Status",
                    type: "select",
                    options: [],
                    key: "thread_library_status",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '170px',
                    render: this.renderThreadLibraryStatus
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
                            label: "Style Edit",
                            icon: "fa-edit",
                            url: row => `merch/style/edit/${row.stl_id}`,
                            disabled: row => !this.attributes.edit_style
                        },
                        {
                            label: "Style Copy",
                            icon: "fa-copy",
                            url: row => `merch/style/style_copy_search?style_no=${row.stl_id}`,
                            disabled: row => !this.attributes.style_copy
                        },
                        {
                            label: "Place To Order",
                            icon: "fa-cart-plus",
                            url: row => `merch/orders/create?stl_id=${row.stl_id}`,
                            disabled: row => !this.attributes.place_to_order
                        },
                        {
                            label: "Style Costing",
                            icon: "fa-dollar",
                            url: row => `merch/style-costing/${row.stl_id}`,
                            disabled: row => !this.attributes.style_costing
                        },
                        {
                            label: "Style BOM View",
                            icon: "fa-file",
                            url: row => `merch/style/bom-single-view/${row.stl_id}`,
                            disabled: row => !this.attributes.style_bom_view
                        },
                        {
                            label: "Style Profile",
                            icon: "fa-eye",
                            url: row => `merch/style/style_profile/${row.stl_id}`,
                            disabled: row => !this.attributes.style_profile
                        },
                        {
                            label: "Order List",
                            icon: "fa-list",
                            action: this.orderList,
                            disabled: row => !this.attributes.order_list
                        },
                        {
                            label: "Style Unlock",
                            icon: "fa-lock",
                            action: this.showUnlockStyleModal,
                            disabled: row => !this.attributes.style_unlock
                        },
                        {
                            label: "Techpack File",
                            icon: "fa-file-text-o",
                            target: "_blank",
                            url: row => {
                                return row.techpack;
                            },
                            disabled: row => {
                                if (row.techpack != null && this.attributes.style_profile) {
                                    return false;
                                } else {
                                    return true;
                                }
                            }
                        },
                        {
                            label: "Send to IE for Thread Library Update",
                            icon: "fa-lock",
                            action: this.resendToIEToUpdateThreadLibrary,
                            disabled: row => [1,3].includes(parseInt(row.thread_library_status))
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
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/style/style_list_attributes`)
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
            const costingStatusColumn = this.columns.find(column => column.key === 'costing_status');
            if (costingStatusColumn) {
                costingStatusColumn.options = [
                    {"value" : "Pending", "label" : "Pending"},
                    {"value" : "IE Incomplete", "label" : "IE Incomplete"},
                    {"value" : "Approval Process", "label" : "Approval Process"},
                    {"value" : "Costing Approved", "label" : "Costing Approved"},
                    {"value" : "Costing Rejected", "label" : "Costing Rejected"},
                    {"value" : "Incomplete", "label" : "Incomplete"},
                ];
            }
            const cadConsumptionColumn = this.columns.find(column => column.key === 'costing_consumption');
            if (cadConsumptionColumn) {
                cadConsumptionColumn.options = [
                    {"value" : "incomplete", "label" : "Incomplete"},
                    {"value" : "complete", "label" : "Complete"},
                ];
            }
            const threadLibraryStatusColumn = this.columns.find(column => column.key === 'thread_library_status');
            if (threadLibraryStatusColumn) {
                threadLibraryStatusColumn.options = [
                    {"value" : "Pending", "label" : "Pending"},
                    {"value" : "Sent", "label" : "Sent"},
                    {"value" : "Complete", "label" : "Complete"},
                    {"value" : "Resent", "label" : "Resent"},
                ];
            }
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
        renderThreadLibraryStatus(row) {
            let styleStatus = null;
            let backgroundColor = null;
            if(parseInt(row.thread_library_status) === 1)
            {
                styleStatus = 'Sent';
                backgroundColor = 'btn-warning';
            }else if(parseInt(row.thread_library_status) === 2)
            {
                styleStatus = 'Complete';
                backgroundColor = 'btn-success';
            }else if(parseInt(row.thread_library_status) === 3)
            {
                styleStatus = 'Resent';
                backgroundColor = 'btn-warning';
            }else{
                styleStatus = 'Pending';
                backgroundColor = 'btn-danger';
            }


            return `<button class="btn btn-xs p-2 ${backgroundColor}">
                        ${styleStatus}
                    </button>`;
        },
        showUnlockStyleModal(data, k) {
            $('#styleID').text(data.stl_id);
            $('#unlock_style_id').val(data.stl_id);
            $('.unlock-modal').modal({
                keyboard: false,
                    backdrop: 'static',
            });
        },

        resendToIEToUpdateThreadLibrary(data)
        {
            if(confirm("Are you sure to send this style to IE for thread library update?"))
            {
                axios.get(`/merch/style/send-ie-to-thread-library-update/${data.stl_id}`)
                .then((response) => {
                    $.notify(response.data.message, response.data.status);
                    if(response.data.status == 'success'){
                        this.$refs.inside.getListData();
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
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
