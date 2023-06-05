<template>
    <div class="panel panel-info">
        <div class="panel-body">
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
                                    @dblclick:row="rowClick" class="elevation-2">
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
                                                <a type="button" @click="add_foc(item)"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    :style="item.status ? 'color: gray;' : 'color: green;'"><i
                                                        class="ace-icon fa fa-plus bigger-120"></i>
                                                    <span class="text-black"
                                                        :style="item.status ? 'color: gray;' : 'color: green;'">Add</span>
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
        <FocAddModal v-if="FocAddModal" :foc_item_data="focData" @hideModal="FocAddModal = false" />
    </div>
</template>

<script>
import FocAddModal from "./foc_add";


export default {
    name: "Foc_Entry_List",
    components: {
    },
    data() {
        return {
            FocAddModal: false,
            focData: null,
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
                    text: "Unit",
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
                    text: "Status",
                    value: "status",
                    align: "center",
                    // width: "20%",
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
    components: {
        FocAddModal,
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
        rowClick(cellData, item) {
            this.add_foc(item.item);
        },
        add_foc(item) {
            if (item.status) {
                $.notify("Already Foc Created!", "error");
            } else {
                this.FocAddModal = true;
                this.focData = item;
            }
        }
    },
};
</script>
<style >
/* .v-data-table__wrapper {
    overflow-x: auto;
    white-space: nowrap;
}

.v-data-table>.v-data-table__wrapper>table td:last-child,
.v-data-table>.v-data-table__wrapper>table th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
} */

/* .v-data-table>.v-data-table__wrapper>table td,
.v-data-table>.v-data-table__wrapper>table th {
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.v-data-table>.v-data-table__wrapper>table td:hover,
.v-data-table>.v-data-table__wrapper>table th:hover {
    overflow: visible;
    white-space: pre-line;
} */
</style>
