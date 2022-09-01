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
                                                        <div v-if="approvedlist">
                                                            Requisition Approved List
                                                        </div>
                                                        <div v-else>
                                                            Requisition Approval List
                                                        </div>
                                                        <v-spacer></v-spacer>
                                                        <v-text-field class="search-modify"
                                                            v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                        ></v-text-field>
                                                    </v-card-title>
                                                </div>
                                                
                                                  <div class="panel-body approval-panel-body mobile-view" style="display:none ;" >

                                                    <v-data-table
                                                    :headers="headers2"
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
                                                            <a type="button" class='btn btn-xs btn-primary text-white article-update' :href="'/store/requisition/'+item.id+'?send=approval'"><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                                         
                                                                <a v-if="!approvedlist" class='btn btn-xs btn-success text-white' @click="approvalStatus(item, tableData.indexOf(item))" ><i class="fa fa-check"></i></a>
                                                           
                                                    </template>
                                                    </v-data-table>
                                                </div>

                                                <div class="panel-body approval-panel-body web-view">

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
                                                            <a type="button" class='btn btn-xs btn-primary text-white article-update' :href="'/store/requisition/'+item.id+'?send=approval'"><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                                         
                                                                <a v-if="!approvedlist" class='btn btn-xs btn-success text-white' @click="approvalStatus(item, tableData.indexOf(item))" ><i class="fa fa-check"></i></a>
                                                           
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
name: "RequisitionApprovalList",
data() {
    return {
        filterUnitInput: '',
        filterDepartmentInput: '',
        filterInvoiceInput: '',
        dialogApproval: false,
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
            { text: 'Unit', id:'unitRequisitionApproved', value: 'unit.hr_unit_name', align: 'center', width: '20%',filterable: true ,divider: true},
            { text: 'Department', id:'departmentRequisitionApproved', value: 'department.hr_department_name', align: 'center', width: '15%',filterable: true ,divider: true},

            { text: 'Requisition Date', value: 'requisition_date', align: 'center', width: '30%',divider: true},
            { text: 'Status', value: 'request_status', align: 'center', width: '10%',divider: true},
            { text: 'Actions', value: 'actions',width: '10%',align: 'center', sortable: false ,divider: true},


        ],
        
           headers2: [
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
            { text: 'Requisition Date', value: 'requisition_date', align: 'center', width: '30%',divider: true},
            { text: 'Status', value: 'request_status', align: 'center', width: '10%',divider: true},
            { text: 'Actions', value: 'actions',width: '10%',align: 'center', sortable: false ,divider: true},


        ],
        tableData:[]
    };
},
props: ['dbdata','approvedlist'],
mounted() {
    // console.log('hi');
        // console.log(this.approvedlist);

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
    }

}
};
</script>
