<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Shipment Schedule List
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

                                    <template v-slot:item.actions="{ item }">
                                        <button 
                                            type="button"
                                            class="btn btn-xs btn-warning text-white"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title="View Shipment Schedule Report"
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

        <ViewModal v-if="viewModal" :sent_date="sentDate" :sent_by="sentBy" @hideModal="viewModal = false"  />
    </div>
</template>

<script>
import ViewModal from './ViewModal';
export default {
    name: "ShipmentScheduleList",
    components: {
        ViewModal
    },
    data() {
        return {
            filterUnitInput: "",
            filtNoInput: "",
            filterSupplierCodeInput: "",
            viewModal:false,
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
                    text: "Date",
                    value: "sent_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Send By",
                    value: "name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Sender Email",
                    value: "email",
                    align: "left",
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
            tableData: [],
            sentDate:"",
            sentBy:""
        };
    },

    props: ["attributes"],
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
        viewData(item)
        {
            this.sentDate = item.sent_date;
            this.sentBy = item.sent_by;
            this.viewModal = true;
        }

    },
};
</script>
<style></style>
