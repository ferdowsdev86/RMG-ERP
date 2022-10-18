<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right"></div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Indent List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2">
                                        <template v-slot:item.indent_no="{ item }">
                                            <a class="btn btn-xs btn-link" @click="itemListViewMethod(item, tableData.indexOf(item))">{{item.indent_no}}</a>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}

                                        </template>

                                        <template #item.priority="{ item }">

                                            <p v-if="" ></p>

                                           
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- edit modal -->
                        <v-row justify="center">
                            <v-dialog v-model="itemListView" persistent max-width="600px">
                                <v-card>
                                    <v-card-title class="modal-card-title">
                                        <h6 class="font-weight-bold modal-h4 text-center">Indent Item List</h6>
                                    </v-card-title>

                                    <v-card-text class="card-padding">
                                        <v-container>
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row" id="address">
                                                        <div class="col-sm-12">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <table class="table table-bordered table-sm text-center">
                                                                        <thead>
                                                                            <tr>
                                                                                <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Item</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Cash</th>
                                                                                <th scope="col" style="background-color: #e5faff;">PO</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr v-for="(item,i) in itemList" :key="i">
                                                                                <td>{{i=i+1}}</td>
                                                                                <td>{{item.item_name !=null ? item.item_name:''}}</td>

                                                                                <td>
                                                                                    <input type="checkbox" id="passCheckbox" />
                                                                                </td>
                                                                                <td>
                                                                                    <input type="checkbox" id="passCheckbox" />
                                                                                </td>
                                                                            </tr>
                                                                            <tr v-if="itemList.length == 0">
                                                                            <td colspan="4" >No Record Found</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </v-container>
                                    </v-card-text>
                                    <v-card-actions>
                                        <v-spacer></v-spacer>
                                        <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn>
                                        <v-btn color="blue darken-1" text @click="closeAction()">
                                            Close
                                        </v-btn>
                                    </v-card-actions>
                                </v-card>
                            </v-dialog>
                        </v-row>
                        <!-- Edit modal -->
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "indent",
        data() {
            return {
                url: window.location.origin,
                dialogDelete: false,
                itemListView: false,
                search: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        //   width: "7%",
                        divider: true,
                        class: "custom-header",
                    },
                    {
                        text: "Unit",
                        value: "unit",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Indent No",
                        value: "indent_no",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Priority",
                        value: "priority",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Status",
                        value: "indent_status",
                        align: "center",
                        //   width: "25%",
                        filterable: true,
                        divider: true,
                    },
                ],
                statusList: [
                    { key: 1, value: "PO" },
                    { key: 2, value: "Cash" },
                ],

                tableData: [],
              
                itemList: [],
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.indent;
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
            itemListViewMethod(data, k) {
                console.log(data.indent_no);

                this.itemList = [];
                axios
                    .get(this.url +"/indent_tracking/indent/indent_no", {
                        params: {
                            indentNo: data.indent_no,
                        },
                    })
                    .then((response) => {
                        console.log(response.data.indent_item_list);
                        this.itemList = response.data.indent_item_list;
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
                this.itemListView = true;
            },
            closeAction(){
                this.itemListView = false;
            }
        },
    };
</script>
<style>
    .vs__search,
    .vs__search:focus {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: none;
        border: 1px solid transparent;
        border-left: none;
        box-shadow: none;
        color: var(--vs-search-input-color);
        flex-grow: 1;
        font-size: var(--vs-font-size);
        line-height: var(--vs-line-height);
        margin: 4px 0 0;
        max-width: 100%;
        outline: none;
        padding: 0 7px;
        width: 0;
        z-index: 1;
        height: 20px;
    }
</style>
