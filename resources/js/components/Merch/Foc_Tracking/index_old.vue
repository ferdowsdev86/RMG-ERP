<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right">
                <a class="btn btn-primary btn-sm" @click="createModal = true">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Foc Tracking List
                                    <v-spacer></v-spacer>
                                    <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                        label="Search" single-line hide-details></v-text-field>
                                </v-card-title>
                            </div>
                            <div class="panel-body">
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search"
                                    class="elevation-2">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template #item.status="{ item }">
                                        <td :class="item.status ? 'bg-success' : 'bg-danger'" style="white-space: nowrap;">
                                            {{ item.status ? 'Complete' : 'Incomplete' }}
                                        </td>
                                    </template>


                                    <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false" title="Action">
                                                <i class="las la-cog action-icon-group"></i>
                                            </a>
                                            <div class="dropdown-menu"
                                                style=" position: absolute;  will-change: transform; top: -15px; left: 0px; transform: translate3d( -150px, -52px, 0px  ); ">
                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    :style="item.status ? 'color: gray;' : 'color: green;'"
                                                    data-toggle="tooltip" data-placement="top" title="Consignment Edit"
                                                    @click="
                                                        edit(
                                                            item, tableData.indexOf(
                                                                item
                                                            )
                                                        )
                                                        "><i class="ace-icon fa fa-pencil bigger-120"></i>
                                                    <span class="text-black"
                                                        :style="item.status ? 'color: gray;' : 'color: green;'">Edit</span>
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
            </v-app>
        </div>
        <CreateModal v-if="createModal" @hideModal="createModal = false" />
        <EditModal v-if="editModal" :data="editData" @hideModal="editModal = false" />
    </div>
</template>

<script>
import CreateModal from "./create";
import EditModal from "./edit";


export default {
    name: "Foc_Tracking_List",
    components: {
        CreateModal,
        EditModal
    },
    data() {
        return {
            createModal: false,
            editModal: false,
            editData: null,
            search: null,
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "FOC No",
                    value: "foc_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Courier No / BL / AWB",
                    value: "courier_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "buyer_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "M. Delivery Unit",
                    value: "unit_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "supplier_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                // {
                //     text: "Style No",
                //     value: "stl_no",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Order No",
                //     value: "order_code",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Booking No",
                    value: "booking_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contract No",
                    value: "lc_contract_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "File No",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Create Date",
                    value: "created_at",
                    align: "center",
                    width: "100px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Status",
                    value: "status",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Challan No",
                    value: "challan_no",
                    align: "center",
                    // width: "20%",
                    cellClass: 'text-success',
                    filterable: true,
                    divider: true,
                },
                {
                    text: "C. Delivery Unit",
                    value: "delivery_unit",
                    align: "center",
                    // width: "20%",
                    cellClass: 'text-success',
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Delivery Date",
                    value: "delivery_date",
                    align: "center",
                    width: "100px",
                    cellClass: 'text-success',
                    filterable: true,
                    divider: true,
                },
                {
                    text: "AP. Delivery DT",
                    value: "approximate_delivery_date",
                    align: "center",
                    width: "100px",
                    cellClass: 'text-success',
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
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

            // if (this.filterIlcNbrInput) {
            //     conditions.push(this.filterIlcNbr);
            // }
            // if (this.filterItemNameInput) {
            //     conditions.push(this.filterItemName);
            // }
            // if (this.filterItemCodeInput) {
            //     conditions.push(this.filterItemCode);
            // }
            // if (this.filterDescriptionInput) {
            //     conditions.push(this.filterDescription);
            // }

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
            if (item.status) {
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
<style ></style>
