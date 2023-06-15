<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header">
                                    Style List
                                    <v-spacer></v-spacer>
                                    <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                        label="Search" single-line hide-details></v-text-field>
                                </v-card-title>
                            </div>
                            <div class="panel-body">
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search"
                                    class="elevation-2" :item-class="rowClass">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template #item.stl_img_link="{ item }">
                                        <img :src="item.stl_img_link" onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'" alt="" width="30" height="40">
                                    </template>
                                    <template #item.styleStatus="{ item }">
                                        <td :class="item.backgroundColor">{{ item.styleStatus }}</td>
                                    </template>
                                    <template #item.stl_smv="{ item }">
                                        <td style="border: thin solid rgba(0,0,0,.12); text-align: center;"
                                            @click="get_operation_wise_smv(item)"><a href="#">{{
                                                item.stl_smv == null ? 0 : item.stl_smv
                                            }}</a></td>
                                    </template>
                                    <template #item.smv_status="{ item }">
                                        <td style="border: thin solid rgba(0,0,0,.12); text-align: center; white-space: nowrap;"
                                            :class="(item.stl_smv == 0 || item.stl_smv == null) ? 'bg-danger' : 'bg-success'">
                                            {{ (item.stl_smv == 0 || item.stl_smv == null) ? 'Incomplete' : 'Complete' }}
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
                                                <a :href="'/industrial_engineering/style/style_profile/' + item.stl_id + '?view_type=ie_view'"
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                        class="ace-icon fa fa-eye bigger-120"></i>
                                                    <span class="text-black">View</span>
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
        <v-dialog v-model="dialog" persistent max-width="500px">
            <v-card>
                <v-card-title class="modal-card-title">
                    <h6 class="font-weight-bold modal-h4 text-center">
                        {{ dialog_title }}
                    </h6>
                </v-card-title>

                <v-card-text class="card-padding">
                    <v-container>
                        <div class="row" v-if="loader" style="height: 341px;">
                            <div class="col">
                                <div class="panel">
                                    <div class="panel-body pt-5">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else>
                            <table class="table table-bordered table-sm">
                                <tr v-for="( opr, opr_i ) in Object.values(operation)" :key="opr_i">
                                    <th scope="col" class="w-50">
                                        {{ opr.opr_name }}
                                    </th>
                                    <th scope="col" class="w-50">
                                        <input type="number" v-model="opr.opr_smv" @input="calculate_total_smv"
                                            class="form-control" id="opr" :placeholder="opr.opr_name + ' SMV'"
                                            :readonly="selectedOrderId != null ? true : false" />
                                    </th>

                                </tr>
                            </table>
                            <div class="row" style="justify-content: space-around;">
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="total_smv" class="form-control text-center"
                                            id="total_smv" readonly />
                                        <label for="total_smv">Total SMV</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="justify-content: space-around;">
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="production_smv" class="form-control text-center"
                                            id="production_smv" />
                                        <label for="production_smv">Production SMV</label>
                                    </div>
                                </div>
                            </div>
                            <div v-if="selectedOrderId != null"
                                style="padding: 4px;background-color: #ffffcc; border-left: 6px solid #ffeb3b;">
                                <p><strong>Note:</strong> Already Order Placed!.Only Production Smv Update</p>
                            </div>
                        </div>
                    </v-container>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="dialog = false">
                        Close
                    </v-btn>
                    <v-btn color="blue darken-1" @click="store_operation_cost()">
                        Save
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>


export default {
    name: "IE_Style_List",

    data() {
        return {
            dialog: false,
            dialog_title: null,
            operation: null,
            selected_style_id: null,
            selectedIndex: null,
            selectedOrderId: null,
            total_smv: null,
            production_smv: null,
            loader: true,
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
                    text: "Image",
                    value: "stl_img_link",
                    align: "center",
                    // width: "20%",
                    divider: true,
                },
                {
                    text: "Product Type",
                    value: "prd_type_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Style Reference 1",
                    value: "stl_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Season",
                    value: "se_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Brand",
                    value: "br_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Style Reference 2",
                    value: "stl_product_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "SMV",
                    value: "stl_smv",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "FOB",
                    value: "agent_fob",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Local Agent",
                    value: "agent_name",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Created By",
                    value: "created_by",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "SMV Status",
                    value: "smv_status",
                    align: "center",
                    // width: "105px",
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
        rowClass(cellData) {
            if (cellData.stl_smv == 0 || cellData.stl_smv == null) {
                return 'industrial-engineering-style-smv';
            }

        },
        get_operation_wise_smv(item) {
            // if (item.order_id != null) {
            //     $.notify("Already Order Placed!", "error");
            // } else {
            this.dialog = true;
            this.dialog_title = item.stl_no;
            this.operation = null;
            this.loader = true;
            this.selected_style_id = item.stl_id;
            this.selectedIndex = this.tableData.indexOf(item);
            this.total_smv = item.stl_smv;
            this.production_smv = item.production_smv;
            this.selectedOrderId = item.order_id;
            axios
                .get(
                    "/industrial_engineering/style/get_operation_wise_smv",
                    {
                        params: {
                            style_id: item.stl_id,
                        },
                    }
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.operation = response.data.value;
                        this.loader = false;
                    }
                });
            // }


        },
        calculate_total_smv() {
            let total_smv = 0;
            Object.values(this.operation).forEach((val) => {
                total_smv += val.opr_smv ? parseFloat(val.opr_smv) : 0;
            });
            this.total_smv = total_smv;
        },
        store_operation_cost() {
            if (this.operation != null) {
                let self = this;
                axios
                    .post(
                        "/industrial_engineering/style/store_operation_cost/" +
                        this.selected_style_id,
                        { operation: this.operation, production_smv: this.production_smv }
                    )
                    .then(function (response) {
                        if (response.data.type === "success") {
                            self.tableData[self.selectedIndex].stl_smv = response.data.stl_smv;
                            self.tableData[self.selectedIndex].production_smv = response.data.production_smv;
                            self.dialog = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            }

        }
    },
};
</script>
<style >
.industrial-engineering-style-smv {
    background-color: #ceebee;
}
</style>
