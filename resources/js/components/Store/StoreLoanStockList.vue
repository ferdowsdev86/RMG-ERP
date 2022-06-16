<template>
        <div class="row">

            <div class="col-sm-12">
                <div class="panel panel-info">
                    <v-app>
                            <v-main>
                                <!-- <v-container> -->
                                        <v-row>
                                            <v-col>
                                                <!-- <v-card> -->

                                                    <div class="panel-heading">
                                                        <v-card-title class="custom-header">
                                                            Store Loan Issue List
                                                            <v-spacer></v-spacer>
                                                            <v-text-field class="search-modify"
                                                                v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                            ></v-text-field>
                                                        </v-card-title>
                                                    </div>

                                                    <div class="panel-body ">

                                                        <v-data-table
                                                        :headers="headers"
                                                        :items="filteredData"
                                                        :items-per-page="5"
                                                        :search="search"
                                                        class="elevation-2"
                                                        >

                                                        
                                                        <template v-slot:header.issue_no="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterIssueInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 200px">
                                                                <v-text-field
                                                                v-model="filterIssueInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterIssueInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>
                                                        <template #item.index="{ item }">
                                                            {{ tableData.indexOf(item) +1 }}
                                                        </template>
                                                        
                                                        </v-data-table>
                                                    </div>

                                                <!-- </v-card> -->
                                            </v-col>

                                        </v-row>
                                        


                                <!-- </v-container> -->
                            </v-main>
                            <!-- export button -->
                                <div class="table-footer-prepend d-flex pl-2 align-center">
                                    
                                </div>
                                <!-- export button -->
                        </v-app>


                </div>

            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "StoreIssueList",
    data() {
        return {
            filterUnitInput: '',
            filterDepartmentInput: '',
            filterIssueInput: '',
            dialogDelete: false,
            // dialog: false,
            itemDelete:{
                id:""
            },
            search:"",
            headers: [
                {
                    text: 'SL',
                    align: 'center',
                    sortable: false,
                    value: 'index',
                    width: '3%',
                    divider: true,
                    class: 'custom-header'

                },
                { text: 'Company Name', value: 'company.name', align: 'center', width: '15%',filterable: true ,divider: true},
                { text: 'Item', value: 'item.item_name', align: 'center', width: '15%',filterable: true ,divider: true},
                { text: 'Advance Qty', value: 'advance_qty', align: 'center', width: '10%',filterable: true ,divider: true},
                { text: 'Due Qty', value: 'due_qty', align: 'center', width: '10%',filterable: true ,divider: true},
                { text: 'Loan Qty', value: 'loan_qty', align: 'center', width: '10%',filterable: true ,divider: true},



            ],
            tableData:[]
        };
    },
    props: ['dbdata'],
    mounted() {
        
    },
    created() {
            this.tableData = this.dbdata;
        },
    computed: {
        filteredData() {
            let conditions = [];

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    })
                })
            }

            return this.tableData;
        }
    },
    methods: {
        
        filterIssue(item) {
            return item.issue_no.toLowerCase().includes(this.filterIssueInput.toLowerCase());
        },

    }
};
</script>
