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
                                            Store Requisition List
                                            <v-spacer></v-spacer>
                                            <v-text-field class="search-modify"
                                                v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                            ></v-text-field>
                                        </v-card-title>
                                    </div>
                                    
                                    
                                    <div class="panel-body approval-panel-body mobile-view" style="display:none"  >
                                    <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                        <th  style="width: 5%;">SL</th>
                                        <th  style="width: 20%;">Requisition No</th>
                                        <th  style="width: 20%;">Requisition Date</th>
                                        <th  style="width: 20%;">Status</th>
                                        <th  style="width: 35%;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr 
                                        v-for="(data, k) in resultMobileViewData" :key="k"
                                        >
                                        <th >{{k + 1}}</th>
                                        <td>{{data.requisition_no}}</td>
                                        <td>{{data.requisition_date}}</td>
                                        <td>{{data.request_status}}</td>
                                        <td> 
                                            <a type="button" class='btn btn-xs btn-primary text-white article-update' :href="'/store/requisition/'+data.id+'?send=requisition'"><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                             <a  class='btn btn-xs btn-danger text-white' @click="deleteIssue(data, tableData.indexOf(data))" ><i class="fa fa-trash"></i></a>
                                        </td>
                                        </tr>
                                    </tbody>
                                    </table>
                                    <div>
                                        <div class="dataTables_info pl-1">
                                            Showing {{ from }} to {{ to }} of {{ totalDesserts }}
                                            &nbsp; &nbsp;
                                            <button type="button" class="v-btn v-btn--icon v-btn--round v-btn--text theme--light v-size--default" aria-label="Previous page" @click="prevItem"><span class="v-btn__content"><i aria-hidden="true" class="v-icon notranslate mdi mdi-chevron-left theme--light"></i></span></button>
                                            &nbsp; &nbsp;
                                            <button type="button" class="v-btn v-btn--icon v-btn--round v-btn--text theme--light v-size--default" aria-label="Next page" @click="nextItem"><span class="v-btn__content"><i aria-hidden="true" class="v-icon notranslate mdi mdi-chevron-right theme--light"></i></span></button>
                                        </div>
                                    </div>  
                                    </div>
    
                                    <div class="panel-body web-view">
                                        <v-data-table
                                        :headers="headers"
                                        :options.sync="options"
                                        :items="filteredData"
                                        :items-per-page="10"
                                        :search="search"
                                        :server-items-length="totalDesserts"
                                        :loading="loading"
                                        class="elevation-2">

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
                                                <!-- <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="View(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-eye bigger-120"></i></a> -->
                                                <a type="button" class='btn btn-xs btn-primary text-white article-update' :href="'/store/requisition/'+item.id+'?send=requisition'"><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                                <a  class='btn btn-xs btn-danger text-white' @click="deleteIssue(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                        </template>
                                        </v-data-table>
                                        <!-- <v-pagination
                                          v-model="currentPage"
                                          :length="totalPages"
                                        ></v-pagination> -->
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
            <v-dialog v-model="dialogDelete" max-width="500px">
                <v-card>
                    <v-card-title class="font-weight-bold text-center">Are you sure you want to delete this item?</v-card-title>
                    <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                    <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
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
name: "StoreRequisitionList",
data() {
    return {
        url: window.location.origin,
        loading: true,
        totalDesserts: 0,
        to:'',
        from:'',
        page:'',
        prev_page_url:'',
        next_page_url:'',
        currentPage:'',
        totalPages:'',
        options: {},
        filterUnitInput: '',
        filterDepartmentInput: '',
        filterInvoiceInput: '',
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
            { text: 'Requisition No', value: 'requisition_no', align: 'center', width: '10%',filterable: true ,divider: true},
            { text: 'Unit', value: 'unit.hr_unit_name', align: 'center', width: '20%',filterable: true ,divider: true, sortable: false},
            { text: 'Department', value: 'department.hr_department_name', align: 'center', width: '15%',filterable: true ,divider: true, sortable: false},
            
            { text: 'Requisition Date', value: 'requisition_date', align: 'center', width: '10%',divider: true},
            { text: 'Status', value: 'request_status', align: 'center', width: '10%',divider: true, sortable: false},
            { text: 'Delivery Status', value: 'request_delivery_status', align: 'center', width: '10%',divider: true, sortable: false},
            { text: 'Actions', value: 'actions',width: '10%',align: 'center', sortable: false ,divider: true},
            
        ],
        tableData:[]
    };
},
props: ['dbdata'],
mounted() {
    // console.log('hi');
},
// created() {
//     // this.tableData = this.dbdata;
//     // console.log(this.tableData);
//     this.loadData();
// },
watch: {
    options: {
        handler () {
          this.getDataLoad()
        },
        deep: true,
    },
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
    resultMobileViewData: function () {
            let filteredPo = this.tableData;
            if (this.search && this.search.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                  
              return (value.requisition_no
                ?.toLowerCase()
                .includes(this.search.toLowerCase().trim()) 
                );
              
                });
            }
            return filteredPo;
        },
},
methods: {
    getDataLoad(){
        this.loading = true;
        let self = this;
        const { sortBy, sortDesc, page, itemsPerPage } = this.options
        axios.get(this.url+'/store/requisition-list',{
            params: {
                sortBy: sortBy[0],
                sortDesc: sortDesc[0],
                page: page,
                itemsPerPage: itemsPerPage,
            }
        })
        .then(response => {
            // console.log(response.data);
            self.tableData = response.data.data;
            self.totalDesserts = response.data.total;
            self.page = response.data.page;
            self.next_page_url = response.data.next_page_url;
            self.prev_page_url = response.data.prev_page_url;
            self.to = response.data.to;
            self.from = response.data.from;
            self.currentPage = response.data.currentPage;
            self.totalPages = response.data.totalPages;
            self.loading = false
        })
        .catch(error => {
            $('.app-loader').hide();
            $.notify("Something wrong, please try again!", 'error');
            console.log(error)
        })
    },
    filterUnit(item) {
        return item.unit.hr_unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
    },
    filterSupplier(item) {
        return item.department.hr_department_name.toLowerCase().includes(this.filterDepartmentInput.toLowerCase());
    },
    filterInvoice(item) {
        return item.requisition_no.toLowerCase().includes(this.filterInvoiceInput.toLowerCase());
    },
    prevItem(){
        if(this.prev_page_url !== null){
            this.loadManualData(this.prev_page_url);
        }
    },
    nextItem(){
        if(this.next_page_url !== null){
            this.loadManualData(this.next_page_url);
        }
    },
    loadManualData(url){
        $('.app-loader').show();
        let self = this;
        axios.get(url)
        .then(response => {
            // console.log(response.data);
            self.tableData = response.data.data;
            self.totalDesserts = response.data.total;
            self.page = response.data.page;
            self.next_page_url = response.data.next_page_url;
            self.prev_page_url = response.data.prev_page_url;
            self.to = response.data.to;
            self.from = response.data.from;
            self.currentPage = response.data.currentPage;
            self.totalPages = response.data.totalPages;
            $('.app-loader').hide();
        })
        .catch(error => {
            $('.app-loader').hide();
            $.notify("Something wrong, please try again!", 'error');
            console.log(error)
        })
    },
    deleteIssue(data, k){

        this.dialogDelete = true
        this.itemDelete.id = data.id;
        this.itemDelete.index = k;
        console.log(this.itemDelete.id)
    },
    
    deleteConfirm(){
        try{
            axios.delete('/store/requisition/'+this.itemDelete.id)
           
            .then(response => {
                    if(response.data.type === 'success'){
                        var k = this.itemDelete.index;
                        this.filteredData.splice(k, 1);
                         this.dialogDelete = false;
                    }
                    
                    $.notify(response.data.message, response.data.type);
                })
        } catch (e){
            console.log(e)
        }
    }

}
};
</script>