<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right py-0">
                <a class="btn btn-primary btn-sm" @click="create">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Direct Gate In List
                                    <v-spacer></v-spacer>
                                    <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                        label="Search" single-line hide-details></v-text-field>
                                </v-card-title>
                            </div>

                            <div class="panel-body">
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="10" :search="search"
                                    class="elevation-2">
                                    <template v-slot:header.sales_contract_no="{
                                        header,
                                    }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="
                                                        filterSalesContractNo
                                                            ? '#089bab'
                                                            : ''
                                                    ">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style="
                                                            background-color: white;
                                                            width: 280px;
                                                        ">
                                                <v-text-field v-model="
                                                    filterSalesContractNo
                                                " autofocus class="pa-4" type="text"
                                                    label="Enter the search term"></v-text-field>
                                                <v-btn @click="
                                                    filterSalesContractNo =
                                                    ''
                                                " small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                            </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.pi_no="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="
                                                        filterPiNo
                                                            ? '#089bab'
                                                            : ''
                                                    ">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style="
                                                            background-color: white;
                                                            width: 280px;
                                                        ">
                                                <v-text-field v-model="filterPiNo" autofocus class="pa-4" type="text"
                                                    label="Enter the search term"></v-text-field>
                                                <v-btn @click="filterPiNo = ''" small text color="primary"
                                                    class="ml-2 mb-2">Clean</v-btn>
                                            </div>
                                        </v-menu>
                                    </template>

                                    <template v-slot:header.supplier="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="
                                                        filterSupplier
                                                            ? '#089bab'
                                                            : ''
                                                    ">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style="
                                                            background-color: white;
                                                            width: 200px;
                                                        ">
                                                <v-text-field v-model="filterSupplier" autofocus class="pa-4" type="text"
                                                    label="Enter the search term"></v-text-field>
                                                <v-btn @click="filterSupplier = ''" small text color="primary"
                                                    class="ml-2 mb-2">Clean</v-btn>
                                            </div>
                                        </v-menu>
                                    </template>

                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template #item.pi_no="{ item }">
                                        <td class="text-center v-data-table__divider" :class="
                                            item.status == 4
                                                ? 'bg-warning'
                                                : ''
                                        ">
                                            {{ item.pi_no }}
                                        </td>
                                    </template>
                                    <template #item.btb_status="{ item }">
                                        <td class="text-center v-data-table__divider text-white" :class="
                                            item.btb_status == true
                                                ? 'table-success'
                                                : 'table-danger'
                                        ">
                                            {{
                                                item.btb_status
                                                ? "Done"
                                                : "Not Done"
                                            }}
                                        </td>
                                    </template>
                                    <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false" title="Action">
                                                <i class="las la-cog action-icon-group"></i>
                                            </a>
                                            <!-- <div class="dropdown-menu"> -->
                                                <!-- <a :href="`pi/view/${item.id}?view_type=store_view`" type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                        class="ace-icon fa fa-eye bigger-120"></i>
                                                    <span class="text-black">View</span>
                                                </a>
                                                <a :href="
                                                    item.file_exists
                                                        ? '/commercial/import/pi/pi_download/' +
                                                        item.id
                                                        : '#'
                                                " class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                        class="fa fa-download" :class="
                                                            item.file_exists
                                                                ? 'text-success'
                                                                : 'text-muted'
                                                        "></i>
                                                    <span class="text-black">Download</span>
                                                </a> -->

                                                <!-- <a @click="
                                                    returnModal(
                                                        item.id,
                                                        tableData.indexOf(
                                                            item
                                                        )
                                                    )
                                                " :disabled="
    item.status == 4
        ? true
        : false
" class="dropdown-item btn btn-sm btn-secondary hidden-print"><i class="fa fa-arrow-circle-left" :class="
    item.status == 4
        ? 'text-muted'
        : ''
"></i>
                                                    <span class="text-black">Return To
                                                        Merchandiser</span>
                                                </a>
                                                <a @click="
                                                    sentToCommercial(
                                                        item.id,
                                                        tableData.indexOf(
                                                            item
                                                        )
                                                    )
                                                " :disabled="
    item.status == 4
        ? true
        : false
" class="dropdown-item btn btn-sm btn-secondary hidden-print"><i class="fa fa-arrow-circle-right" :class="
    item.status == 4
        ? 'text-muted'
        : ''
"></i>
                                                    <span class="text-black">Send To
                                                        Commercial</span>
                                                </a> -->
                                            <!-- </div> -->
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>

                            <!-- </v-card> -->
                        </v-col>
                    </v-row>
                </v-main>
            </v-app>
        </div>
        <CreateModal v-if="createModal" @hideModal="createModal = false" @tableReset="tableValue" />
    </div>
    <!-- /.page-content -->
</template>

<script>
import CreateModal from "./Create";
export default {
    name: "direct_gate_in",
    components: {
        CreateModal,
    },
    data() {
        return {
            createModal: false,
            url: window.location.origin,
            filterSalesContractNo: "",
            filterPiNo: "",
            filterSupplier: "",
            dialogDelete: false,
            dialog: false,
            selectedIndex: "",
            inputField: {
                comment: "",
                selected_pi_id: null,
            },
            fields: {
                name: "",
                symbol: "",
            },
            fieldsEdit: {
                name: "",
                symbol: "",
                id: "",
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Challan No.",
                    value: "challan_no",
                    align: "left",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Gate In No.",
                    value: "gate_in_code",
                    align: "left",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "unit_name",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "buyer_name",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Item",
                    value: "item_name",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Receive Date",
                    value: "receive_date",
                    align: "center",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",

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
            tableData: [],
        };
    },

    props: ["dbdata"],

    mounted() { },
    created() {
        this.tableData = this.dbdata;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterSalesContractNo) {
                conditions.push(this.filterSalesContractNoData);
            }
            if (this.filterPiNo) {
                conditions.push(this.filterPiNoData);
            }
            if (this.filterSupplier) {
                conditions.push(this.filterSupplierData);
            }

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
        filterSalesContractNoData(item) {
            return item.sales_contract_no
                .toLowerCase()
                .includes(this.filterSalesContractNo.toLowerCase());
        },
        filterPiNoData(item) {
            return item.pi_no
                .toLowerCase()
                .includes(this.filterPiNo.toLowerCase());
        },
        filterSupplierData(item) {
            return item.supplier
                .toLowerCase()
                .includes(this.filterSupplier.toLowerCase());
        },

        create() {
            this.createModal = true;
        },
        tableValue(value) {
            this.tableData.unshift(value);
        },
    },
};
</script>
