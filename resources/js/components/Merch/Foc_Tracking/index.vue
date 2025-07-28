<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right">
                <a class="btn btn-primary btn-sm" @click="createModal = true">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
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

        </div>
        <CreateModal v-if="createModal" @hideModal="createModal = false" />
        <EditModal v-if="editModal" :data="editData" @hideModal="editModal = false" />
    </div>
</template>

<script>
import CreateModal from "./create";
import EditModal from "./edit";
import DataTable from '@/components/DataTable.vue';

export default {
    name: "Foc_Tracking_List",
    components: {
        CreateModal,
        EditModal,
        DataTable
    },
    data() {
        return {
            createModal: false,
            editModal: false,
            editData: null,
            search: null,
            dataUrl: "/merch/foc-tracking-data-lists",
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            columns:[
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left'
                },
                {
                    title: "FOC No",
                    type: "text",
                    key: "foc_no",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Courier No / BL / AWB",
                    type: "text",
                    key: "courier_no",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "M. Delivery Unit",
                    type: "text",
                    key: "unit_name",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Supplier",
                    type: "text",
                    key: "supplier_name",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Booking No",
                    type: "text",
                    key: "booking_no",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Order Code",
                    type: "text",
                    key: "order_no",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Contract No",
                    type: "text",
                    key: "lc_contract_no",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "File No",
                    type: "text",
                    key: "file_no",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Create Date",
                    type: "text",
                    key: "created_at",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Status",
                    type: "text",
                    key: "status",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Challan No",
                    type: "text",
                    key: "challan_no",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "C. Delivery Unit",
                    type: "text",
                    key: "delivery_unit",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Delivery Date",
                    type: "text",
                    key: "delivery_date",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "AP. Delivery DT",
                    type: "text",
                    key: "approximate_delivery_date",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        isFilter: false,
                        orderable: false,
                        textAlign: 'center',
                        render: row => '<button type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action"><i class="las la-cog action-icon-group"></i></button>',
                        icon: row => 'ace-icon fa fa-pencil bigger-120',
                        actions: [

                                // {
                                //     label: "View",
                                //     icon: "fa-eye",
                                //     action: this.view,
                                //     disabled: row => !this.views
                                // },
                                {
                                    label: "Edit",
                                    icon: "fa-edit",
                                    action: this.edit,
                                    disabled: row => this.edits
                                },
                            ],
                    },

                // {
                //     title: "Action",
                //     type: "action",
                //     key: "actions",
                //     isVisible: true,
                //     orderable: false,
                //     componentName: "action-button",
                //     textAlign: 'center',
                //     actions: [
                //         {
                //             label: "Edit",
                //             icon: "fa-edit",
                //             url: row => `/merch/foc-tracking/${row.id}/edit`,
                //             disabled: row => !this.bom_generate
                //         },


                //     ],
                // },

            ],

        };
    },

    props: ["data"],

    mounted() { },
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }

            return this.tableData;
        },
    },
    methods: {
        edit(item) {
            if (!item.status) {
                $.notify("Already Foc Created on the commercial end!", "error");
            } else if (item.tt_approval_status == '1') {
                $.notify("Already Management Approved!", "error");
            } else {
                this.editModal = true;
                this.editData = item;
                // let index = this.tableData.indexOf(item);
            }
        }
    },
};
</script>
<style >
    .autosuggest__results {
    width: 150% !important;
}
</style>
