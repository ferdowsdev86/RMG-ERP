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
                                                        Store Stock List
                                                        <v-spacer></v-spacer>
                                                        <v-text-field class="search-modify mr-2"
                                                            v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                        ></v-text-field>
                                                        <v-spacer></v-spacer>
                                                        <v-btn class="mb-2 btn btn-succes mr-3 web-view" @click="printReport" >
                                                        Print
                                                        </v-btn>
                                                        <v-btn
                                                        color="stockType? 'active' : 'active_primary'"
                                                        class="mb-2 btn-warning text-white web-view"
                                                        @click="()=>stockType?regularStock():lowStock()"
                                                        v-bind:class="{ stock_regular: stockType }"
                                                        >
                                                        {{stockType?'Regular Stock':'Low stock'}}
                                                        </v-btn>
                                                    </v-card-title>
                                                </div>
                                                
                                                <div class="panel-body approval-panel-body mobile-view" style="display:none ;"   id="printArea">
                                                    <div class="col-md-4">
                                                    </div>
                                                    <div class="col-md-4 text-center">
                                                        <div style="text-align:center;width:100%;" class="report-header"><h5 style="margin:0;"><b>Store Stock Report</b></h5><b>Date:{{ currentDate() }}</b></div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        
                                                    </div>
                                                     <div class="col-md-12">
                                                     <table class="table table-bordered text-center">
                                                        <thead>
                                                    
                                                            <tr>
                                                            <th scope="col" >SL</th>
                                                            <th scope="col" >Item</th>
                                                            <th scope="col" >Rack</th>
                                                            <th scope="col">Uom</th>
                                                            <th scope="col" >Total Qty</th>
                                                            <th scope="col" >Loan Qty</th>
                                                            <th scope="col">Unit Price</th>
                                                            <th scope="col" >Stock Value</th>
                                                            <th scope="col" >Loan Value</th>
                                                            <th scope="col" >Total Value</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr 
                                                            v-for="(data, k) in resultMobileViewData" :key="k"
                                                            > 
                                                            <td>{{k+1}}</td>    
                                                            <td>{{data.item.item_name}}</td>
                                                            <td>{{data.rack !=null?data.rack.rack_name:'' }}</td>
                                                            <td>{{data.uom_name}}</td>
                                                            <td> <div class="w-100 p-0 m-0 h-100 d-flex justify-content-center stock_qty" style="align-items: center;" :class="data.total_qty < 10 ? 'bg-danger' : ''">{{data.total_qty}}</div></td>
                                                            <td>{{data.loan_qty}}</td>
                                                            <td>{{data.price}}</td>
                                                            <td>{{ (data.total_qty * data.price).toFixed(2) }}</td>
                                                            <td>{{ data.loan_qty * data.price}}</td>
                                                            <td>{{((data.total_qty * data.price) + (data.loan_qty * data.price)).toFixed(2)}}</td>
                                                            </tr>
                                                          
                                                         
                                                        </tbody>
                                                     </table>
                                                    </div>
                                               
                                                 </div>
                                                
                                            
                
                                                <div class="panel-body web-view"  id="printArea">
                                                    <div class="col-md-12">
                                                        <div style="text-align:center;width:100%;" class="report-header"><h5 style="margin:0;"><b>Store Stock Report</b></h5><b>Date:{{ currentDate() }}</b></div>
                                                    </div>
                                                    <v-data-table
                                                    :headers="headers"
                                                    :items="filteredData"
                                                    :items-per-page="5"
                                                    :search="search"
                                                    class="elevation-2 table table-bordered table-hover table-head" id="printTable"
                                                    style="width:100%;border:1px solid #ccc !important;margin-bottom:0;font-size:14px;text-align:left"
                                                    >

                                                    <template v-slot:item.total_qty="{ item }">
                                                        <div class="w-100 p-0 m-0 h-100 d-flex justify-content-center stock_qty" style="align-items: center;" :class="item.total_qty < 10 ? 'bg-danger' : ''">{{item.total_qty}}</div>
                                                    </template>
                                                    <template v-slot:item.stock_value="{ item }">
                                                        {{ (item.total_qty * item.price).toFixed(2) }}

                                                    </template>
                                                    <template v-slot:item.loan_value="{ item }">
                                                        {{ item.loan_qty * item.price}}
                                                    </template>

                                                    <template v-slot:item.total_value="{ item }">
                                                        {{ ((item.total_qty * item.price) + (item.loan_qty * item.price)).toFixed(2) }}
                                                    </template>

                                                    <template v-slot:header.item.item_name="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterItemInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterItemInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterItemInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>

                                                    <template v-slot:header.rack.rack_name="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterRackInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterRackInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterRackInput = ''"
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
                                                            <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="View(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                                            <a  class='btn btn-xs btn-danger text-white' @click="deleteIssue(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>  
                                                    </template>
                                                    </v-data-table>
                                                </div>
                                                
                                            <!-- </v-card> -->
                                        </v-col>
                                        
                                    </v-row>
                                    <!-- edit-modal -->
                                    <!-- <v-row justify="center">
                                        <v-dialog
                                        v-model="dialog"
                                        persistent
                                        max-width="500px"
                                        >
                                        
                                        <v-card>
                                            
                                            <v-card-title class="modal-card-title">
                                            <h6 class="font-weight-bold modal-h4 text-center">Edit Buyer Address</h6>
                                            </v-card-title>
                                           
                                            <v-card-text class="card-padding">
                                            <v-container>
                                                <v-row>
                                                    <v-col cols="12">
                                                        <v-select v-model="fieldsEdit.buyer" :options="buyer" label="b_name" :reduce="b_name=>b_name.b_id" placeholder="Select Buyer">
                                                            <template slot="option.b_id" slot-scope="option">
                                                            <div style="display: flex; align-items: baseline">
                                                                <p>{{ option.b_name }}</p>
                                                            </div>
                                                            </template>
                                                        </v-select>
                                                    </v-col>
                                                    <v-col cols="12">
                                                        <v-select v-model="fieldsEdit.country" :options="country" label="cnt_name" :reduce="cnt_name=>cnt_name.cnt_id" placeholder="Select Country">
                                                            <template slot="option.cnt_id" slot-scope="option">
                                                            <div style="display: flex; align-items: baseline">
                                                                <p>{{ option.cnt_name }}</p>
                                                            </div>
                                                            </template>
                                                        </v-select>
                                                    </v-col>
                                                    <v-col
                                                        cols="12"
                                                        sm="12"
                                                        md="12"
                                                    >
                                                        <v-text-field
                                                        v-model="fieldsEdit.address"
                                                        placeholder="Enter Page No"
                                                        label="Page No"
                                                        class="v-text-custom-font"
                                                        
                                                        ></v-text-field>
                                                    </v-col>
                                                    
                                                    
                                                </v-row>
                                            </v-container>
                                            <small class="required-indicator-color">*indicates required field</small>
                                            </v-card-text>
                                            <v-card-actions>
                                            <v-spacer></v-spacer>
                                            <v-btn
                                                color="blue darken-1"
                                                text
                                                @click="dialog = false"
                                            >
                                                Close
                                            </v-btn>
                                            <v-btn
                                                color="blue darken-1"
                                                text
                                                @click="update()"
                                            >
                                                Update
                                            </v-btn>
                                            </v-card-actions>
                                        </v-card>
                                        </v-dialog>
                                    </v-row> -->
                                    <!-- edit-modal -->
                                    
                                    
                            <!-- </v-container> -->
                        </v-main>
                        <!-- export button -->
                            <div class="table-footer-prepend d-flex pl-2 align-center">
                                <!-- <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">
                                    
                                    <v-btn small
                                            class="ma-1"
                                            color="#089bab"
                                            v-on="on"
                                            
                                        >
                                            
                                        <i class="las la-print"></i>
                                    </v-btn>
                                    </template>
                                    <span>Print</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">
                                    
                                    <v-btn small
                                            class="ma-1"
                                            color="red"
                                            v-on="on"
                                            
                                        >
                                            
                                        <i class="fa fa-file-excel-o"></i>
                                    </v-btn>
                                    </template>
                                    <span>Excell</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">
                                    
                                    <v-btn small
                                            class="ma-1"
                                            color="green"
                                            v-on="on"
                                            
                                        >
                                            
                                        
                                        <i class="las la-file-csv"></i>
                                    </v-btn>
                                    </template>
                                    <span>CSV</span>
                                </v-tooltip> -->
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
name: "StoreStockList",
data() {
    return {
        filterItemInput: '',
        filterRackInput: '',
        dialogDelete: false,
        stockType:false,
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
                width: '5%',
                divider: true,
                class: 'custom-header'

            },
            { text: 'Item', value: 'item.item_name', align: 'center', width: '15%',filterable: true ,divider: true},
            { text: 'Rack', value: 'rack.rack_name', align: 'center', width: '10%',filterable: true ,divider: true},
            { text: 'Uom', value: 'uom_name', align: 'center', width: '10%',filterable: true ,divider: true},
            { text: 'Total Qty', value: 'total_qty', align: 'center', width: '10%',filterable: true ,divider: true},
            { text: 'Loan Qty', value: 'loan_qty', align: 'center', width: '10%',filterable: true ,divider: true},
            { text: 'Unit Price', value: 'price', align: 'center', width: '10%',divider: true},
            { text: 'Stock Value', value: 'stock_value', align: 'center', width: '10%' ,divider: true},
            { text: 'Loan Value', value: 'loan_value', align: 'center', width: '10%' ,divider: true},
            { text: 'Total Value', value: 'total_value', align: 'center', width: '10%' ,divider: true},
            // { text: 'Actions', value: 'actions',width: '5%',align: 'center', sortable: false ,divider: true},
            
            
            
        ],
        tableData:[]
    };
},
props: ['dbdata'],
mounted() {
    // console.log(this.dbdata);
},
created() {
        this.tableData = this.dbdata.regular;
        // console.log(this.tableData);
    },
computed: {
    filteredData() {

        let conditions = [];
        
        
        if (this.filterItemInput) {
            conditions.push(this.filterItem);
        }
        if (this.filterRackInput) {
            conditions.push(this.filterRack);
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
                  
              return (value.item.item_name
                ?.toLowerCase()
                .includes(this.search.toLowerCase().trim()) 
                );
              
                });
            }
            return filteredPo;
        },
},
methods: {
    filterItem(item) {
        return item.item.item_name.toLowerCase().includes(this.filterItemInput.toLowerCase());
    },
    filterRack(item) {
        return item.rack.rack_name.toLowerCase().includes(this.filterRackInput.toLowerCase());
    },
    lowStock(){
        this.tableData = this.dbdata.low;
        this.stockType = true;
        this.color = 'warning';
    },
    regularStock(){
        this.tableData = this.dbdata.regular;
        this.stockType = false;
        this.color = 'success';
    },
   
    // editBuyerAddress(data, k){
    //     // console.log(data);
    //     this.fieldsEdit.buyer = data.buyer.b_id
    //     this.fieldsEdit.country = data.country.cnt_id;
    //     this.fieldsEdit.address = data.address;
    //     this.fieldsEdit.id = data.id;
    //     this.fieldsEdit.index = k;
    //     // $("#editModal").modal('show');
    //     this.dialog = true;
    // },
    // update(){
        
    //     try{
    //         axios.patch('/commercial/setup/buyer_address/'+this.fieldsEdit.id, this.fieldsEdit)
           
    //         .then(response => {
    //                 // console.log(response.data);
    //                 if(response.data.type === 'success'){
    //                     var k = this.fieldsEdit.index;
    //                     // console.log(this.filteredData[k]);
    //                     this.filteredData[k].buyer.b_id = response.data.value[0].buyer.b_id;
    //                     this.filteredData[k].buyer.b_name = response.data.value[0].buyer.b_name;
    //                     this.filteredData[k].country.cnt_id = response.data.value[0].country.cnt_id;
    //                     this.filteredData[k].country.cnt_name = response.data.value[0].country.cnt_name;
    //                     this.filteredData[k].address = response.data.value[0].address;
    //                     this.fieldsEdit={
    //                         buyer:'',
    //                         country:'',
    //                         address:'',
    //                         id:""
    //                     };
    //                     this.dialog = false;
    //                 }
                    
    //                 $.notify(response.data.message, response.data.type);
    //             })
    //     } catch (e){
    //         console.log(e)
    //     }
    // },
    deleteIssue(data, k){

        this.dialogDelete = true
        this.itemDelete.id = data.id;
        this.itemDelete.index = k;
        // console.log(this.itemDelete.id)
    },
    
    
    deleteConfirm(){
        try{
            axios.delete('/store/issue/'+this.itemDelete.id)
           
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
    },
     currentDate() {
    const current = new Date();
    const date = `${current.getDate()}-${current.getMonth()+1}-${current.getFullYear()}`;      return date;
    },
    printReport()
    {
        var base_url = window.location.origin;
        // console.log(base_url + "/assets/css/your.css");
        var print = new SimplePrint({
            styles: [
                base_url + "/assets/css/bootstrap-5-2-0.css",
                base_url + "/assets/css/print/store/stock.css",
            ],
        });
        print.render(document.getElementById("printArea"));
    }

}
};
</script>

<style>
.stock_regular {
color:white !important;
background:#0692a2 !important;
}
.text-white{
color:white !important;
}
.elevation-2 td:nth-child(5)
{
padding: 0 !important;
}
</style>