<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    High Seas/Port List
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
                                    :items-per-page="5"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template
                                        v-slot:header.lc_number="{ header }"
                                    >
                                        {{ header.text }}
                                        <v-menu
                                            offset-y
                                            :close-on-content-click="false"
                                        >
                                            <template
                                                v-slot:activator="{ on, attrs }"
                                            >
                                                <v-btn
                                                    icon
                                                    v-bind="attrs"
                                                    v-on="on"
                                                >
                                                    <v-icon
                                                        small
                                                        :color="
                                                            filterIlcNbrInput
                                                                ? '#089bab'
                                                                : ''
                                                        "
                                                    >
                                                        mdi-filter
                                                    </v-icon>
                                                </v-btn>
                                            </template>
                                            <div
                                                style="
                                                    background-color: white;
                                                    width: 280px;
                                                "
                                            >
                                                <v-text-field
                                                    v-model="filterIlcNbrInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterIlcNbrInput = ''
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
                                        <a
                                            type="button"
                                            class="btn btn-xs btn-success text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="Consignment on High Seas"
                                            :href="`/comm/import/import-data-update/consignment/seas/${item.id}`"
                                            ><i
                                                class="ace-icon fa fa-pencil bigger-120"
                                            ></i
                                        ></a>
                                        <a
                                            type="button"
                                            class="btn btn-xs text-white"
                                            :class="
                                                item.vsl_berth
                                                    ? 'btn-primary'
                                                    : 'btn-secondary'
                                            "
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            :title="
                                                item.vsl_berth
                                                    ? 'Consignment on Port'
                                                    : 'Insert vsl berth first'
                                            "
                                            :href="
                                                item.vsl_berth
                                                    ? `/comm/import/import-data-update/consignment/port/${item.id}`
                                                    : '#'
                                            "
                                            ><i
                                                class="ace-icon fa fa-pencil bigger-120"
                                            ></i
                                        ></a>
                                        <a
                                            type="button"
                                            class="btn btn-xs text-white"
                                            :class="'btn-warning'"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            :title="'High Seas/Port View'"
                                            :href="`/comm/import/import-data-update/consignment/view/${item.id}`"
                                            ><i
                                                class="ace-icon fa fa-eye bigger-120"
                                            ></i
                                        ></a>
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
    name: "Consignment_Data_List",
    data() {
        return {
            filterIlcNbrInput: "",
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
                    text: "File",
                    value: "file",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "ILC Nbr",
                    value: "lc_number",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Value",
                    value: "pkg_value",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Pkg",
                    value: "package",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Fab Qty",
                    value: "fab_qty",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Acc Qty",
                    value: "acc_qty",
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
                    text: "Master BL",
                    value: "transp_doc_no1",
                    align: "center",
                    filterable: true,
                    divider: true,
                },

                // {
                //     text: "Country",
                //     value: "cnt_name",
                //     align: "center",
                //     // width: "20%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Port",
                //     value: "port_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Ship Mode",
                //     value: "shipping_mode_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Ship. Co",
                //     value: "shipping_company_name",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Freight",
                //     value: "freight",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Tr. Doc No.",
                //     value: "transp_doc_no1",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Tr. Doc Date",
                //     value: "transp_doc_date",
                //     align: "center",
                //     width: "105px",
                //     filterable: true,
                //     divider: true,
                // },

                {
                    text: "Actions",
                    value: "actions",
                    width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterIlcNbrInput) {
                conditions.push(this.filterIlcNbr);
            }
            if (this.filterItemNameInput) {
                conditions.push(this.filterItemName);
            }
            if (this.filterItemCodeInput) {
                conditions.push(this.filterItemCode);
            }
            if (this.filterDescriptionInput) {
                conditions.push(this.filterDescription);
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
        filterIlcNbr(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterIlcNbrInput.toLowerCase());
        },
    },
};
</script>
<style></style>
