<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right">
                <a class="btn btn-primary btn-sm" :href="`entry`">
                    <i class="las la-plus-circle"></i> Add New
                </a>
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Packing List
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
                                    <template v-slot:header.po_no="{ header }">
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
                                                            filterPoNOInput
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
                                                    v-model="filterPoNOInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                ></v-text-field>
                                                <v-btn
                                                    @click="
                                                        filterPoNOInput = ''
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
                                            class="btn btn-xs btn-danger text-white"
                                            @click="
                                                deletePackingInfo(
                                                    item.po_id,
                                                    tableData.indexOf(item)
                                                )
                                            "
                                        >
                                            <i
                                                class="ace-icon fa fa-trash bigger-120"
                                            ></i>
                                            <!-- <i
                                                class="ace-icon fa fa-pencil bigger-120"
                                            ></i
                                        > -->
                                        </button>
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
    name: "Packing_List",
    data() {
        return {
            filterPoNOInput: "",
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
                    text: "Po NO",
                    value: "po_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Order Code",
                    value: "order_code",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Style No",
                    value: "stl_no",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Country",
                    value: "po_delivery_country_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Color",
                    value: "color",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Po Delivery Date",
                    value: "po_ex_fty",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Po Qty",
                    value: "po_qty",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Packing Qty",
                    value: "total_packing_qty",
                    align: "center",
                    width: "105px",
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

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterPoNOInput) {
                conditions.push(this.filterPoNO);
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
        filterPoNO(item) {
            return item.po_no
                ?.toLowerCase()
                .includes(this.filterPoNOInput.toLowerCase());
        },
        deletePackingInfo(po_id, index) {
            if (confirm("are you sure?"))
                axios
                    .delete("/production/packing/entry/" + po_id)
                    .then((resp) => {
                        $.notify("SuccessFully Packing Info delete", "success");
                        this.tableData.splice(index, 1);
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },
    },
};
</script>
<style></style>
