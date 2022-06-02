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
                                                            Issue Pending List
                                                            <v-spacer></v-spacer>
                                                            <v-text-field class="search-modify" autofocus @input="onSearchInput()"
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

                                                        <template v-slot:header.unit.hr_unit_name="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterUnitInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterUnitInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterUnitInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>

                                                        <template v-slot:header.supplier.sup_name="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterDepartmentInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterDepartmentInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterDepartmentInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>
                                                        <template v-slot:header.requisition_no="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterInvoiceInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 200px">
                                                                <v-text-field
                                                                v-model="filterInvoiceInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterInvoiceInput = ''"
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
                                                        <template v-slot:item.actions="{ item }">
                                                                
                                                            <a :href="url+'/store/issue-pending/'+item.id" class='btn btn-xs btn-success text-white' ><i class="fa fa-edit"></i></a>  
                                                        </template>
                                                        </v-data-table>
                                                    </div>
                                                    
                                                <!-- </v-card> -->
                                            </v-col>
                                            
                                        </v-row>
                                        <!-- edit-modal -->
                                        
                                <!-- </v-container> -->
                            </v-main>
                            <!-- export button -->
                                <div class="table-footer-prepend d-flex pl-2 align-center">
                                    
                                </div>
                                <!-- export button -->
                        </v-app>
                    
                    
                </div>
                <!-- delete modal -->
                <v-dialog v-model="dialogApproval" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">You want to approve this requisition?</v-card-title>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialogApproval = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" text @click="approvalConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- delete modal -->
                
            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "StoreIssueList",
    data() {
        return {
            url: window.location.origin,
            filterUnitInput: '',
            filterDepartmentInput: '',
            filterInvoiceInput: '',
            dialogApproval: false,
            voicetext: '',
            // dialog: false,
            item:{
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
                { text: 'Requisition No', value: 'requisition_no', align: 'center', width: '10%',filterable: true ,divider: true},
                { text: 'Unit', value: 'unit.hr_unit_name', align: 'center', width: '20%',filterable: true ,divider: true},
                { text: 'Department', value: 'department.hr_department_name', align: 'center', width: '15%',filterable: true ,divider: true},
                
                { text: 'Requisition Date', value: 'requisition_date', align: 'center', width: '10%',divider: true},
                { text: 'Approve By', value: 'approve.name', align: 'center', width: '10%',divider: true},
                { text: 'Actions', value: 'actions',width: '5%',align: 'center', sortable: false ,divider: true},
                
                
                
            ],
            tableData:[]
        };
    },
    props: ['dbdata'],
    mounted() {
        // this.$nextTick(() => {
        //     setTimeout(() => {
        //             this.$refs.focusSearch.$refs.input.focus()
        //         })
        //     })            
        },
    created() {
            this.tableData = this.dbdata;

        },
    computed: {
        filteredData() {
            let conditions = [];
            
            if (this.filterUnitInput) {
                conditions.push(this.filterUnit);
            }
            if (this.filterDepartmentInput) {
                conditions.push(this.filterSupplier);
            }
            if (this.filterInvoiceInput) {
                conditions.push(this.filterInvoice);
            }
            
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    })
                })
            } 

            return this.tableData;
        },
        searchModify(){

        }
    },
    methods: {
        filterUnit(item) {
            return item.unit.hr_unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
        },
        filterSupplier(item) {
            return item.department.hr_department_name.toLowerCase().includes(this.filterDepartmentInput.toLowerCase());
        },
        filterInvoice(item) {
            return item.requisition_no.toLowerCase().includes(this.filterInvoiceInput.toLowerCase());
        },
       
        
        approvalStatus(data, k){

            this.dialogApproval = true
            this.item.id = data.id;
            this.item.index = k;
            console.log(this.item.id)
        },
        
        
        approvalConfirm(){
            try{
                axios.get('/store/requisition-approval/'+this.item.id)
               
                .then(response => {
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type === 'success'){
                           location.reload()
                        }
                        
                    })
            } catch (e){
                console.log(e)
            }
        },
        onSearchInput(){
            let req_no = this.search;
            if(req_no.length === 10 && req_no !== ' '){
                axios.get(this.url+'/store/requisition-auto-redirect', {
                    params: {req_no: req_no}
                })
                .then(response => {

                    if (response.data.type === 'success') {
                        let req_id = response.data.value.id;
                        let req_url = this.url+'/store/issue-pending/'+req_id;
                        window.location.href = req_url;
                    }else{
                        this.search = '';
                        var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                        var recognition = new SpeechRecognition();
                        recognition.continuous = true;
                        recognition.start();
                        $("#player").html(response.data.voicetext);
                    }
                })
            }else{
                console.log('Something wrong!!')
            }
        }
        // ,
        // onItemCodeChange(item, k){
        //     let item_length = item.item_code.length;
        //     if(item_length === 10 && item.item_code !== ' '){
        //         console.log(item,k);
        //         axios.get(this.url+'/store/item-code-autocomplete', {
        //             params: {item_code: item.item_code}
        //         })
        //         .then(response => {
        //             // console.log(response.data)
        //             if(response.data.type === 'success'){
        //                 let resultArray = $.map(response.data.value, function(value, index) { return [value]; });
        //                 this.getItems = resultArray;
        //             }else{
        //                 $.notify(response.data.message, response.data.type);
        //                 this.getItems = [];
        //             }
        //         })
        //     }else{
        //         this.getItems = [];
        //     }
        // }

    }
};
</script>