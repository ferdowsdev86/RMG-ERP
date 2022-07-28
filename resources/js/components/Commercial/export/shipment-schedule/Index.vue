<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Bill Of Entry List
                                    <v-spacer></v-spacer>
                                    <v-text-field
                                        class="search-modify"
                                        v-model="search"
                                        append-icon="mdi-magnify"
                                        label="Search"
                                        single-line
                                        hide-details
                                    ></v-text-field>
                                </v-card-title>
                            </div>

                            <div class="panel-body">
                                <v-data-table
                                    :headers="headers"
                                    :items="filteredData"
                                    :items-per-page="15"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:header.file_no="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color=" filteFileNoInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style=" background-color: white;width: 280px;">
                                                <v-text-field
                                                    v-model="filteFileNoInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filteFileNoInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.lc_number="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color=" filterLCNumberInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style=" background-color: white;width: 280px;">
                                                <v-text-field
                                                    v-model="filterLCNumberInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterLCNumberInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.sup_code="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color=" filterSupplierCodeInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div style=" background-color: white;width: 280px;">
                                                <v-text-field
                                                    v-model="filterSupplierCodeInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterSupplierCodeInput = ''
                                                    "
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn
                                                >
                                            </div>
                                        </v-menu>
                                    </template>

                                    <template v-slot:item.actions="{ item }">
                                        <button
                                            type="button"
                                            class="btn btn-xs btn-primary text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Consignment Edit"
                                            @click="formData(item,tableData.indexOf(item))"
                                            ><i
                                                class="ace-icon fa fa-pencil bigger-120"
                                            ></i
                                        ></button>
                                        <button v-if="item.bill_id"
                                            type="button"
                                            class="btn btn-xs btn-warning text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Consignment Edit"
                                            @click="viewData(item)"
                                            ><i
                                                class="ace-icon fa fa-eye bigger-120"
                                            ></i
                                        ></button>
                                        <!-- <a
                                            type="button"
                                            class="btn btn-xs btn-info text-white"
                                            :href="`view/${item.id}`"
                                            ><i
                                                class="ace-icon fa fa-eye bigger-120"
                                            ></i
                                        ></a> -->
                                    </template>
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>
            </v-app>
        </div>
    </div>
</template>

<script>
export default {
    name: "ShipmentScheduleList",
    data() {
        return {
            filterUnitInput: "",
            filtNoInput: "",
            filterSupplierCodeInput: "",

            search: "",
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
                    text: "Unit",
                    value: "unit",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Order No.",
                    value: "order_no",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "buyer",
                    align: "right",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer Style",
                    value: "buyer_style",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Brand",
                    value: "brand",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PO No.",
                    value: "po_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Country",
                    value: "country",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PO Qty",
                    value: "po_qty",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Color",
                    value: "color_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Color Qty",
                    value: "color_qty",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Final Inspection Date",
                    value: "final_inspection_date",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "TOD",
                    value: "tod",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PO Ex. Fty",
                    value: "po_ex_fty",
                    align: "center",
                    // width: "25%",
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

    props: ["attributes"],

    mounted() {},
    created() {
        this.tableData = this.attributes.shipping_schedule;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
            }
            if (this.filteFileNoInput) {
                conditions.push(this.filterFileNo);
            }
            if (this.filterSupplierCodeInput) {
                conditions.push(this.filterSupplierCode);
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
        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },
        filterFileNo(item) {
            return item.file_no
                ?.toLowerCase()
                .includes(this.filteFileNoInput.toLowerCase());
        },
        filterSupplierCode(item) {
            return item.sup_code
                ?.toLowerCase()
                .includes(this.filterSupplierCodeInput.toLowerCase());
        },

    },
};
</script>
<style></style>
