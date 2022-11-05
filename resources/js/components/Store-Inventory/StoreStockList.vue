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
                                                       <!-- <v-btn class="mb-2 btn btn-succes mr-3 web-view" @click="printReport" >
                                                        Print
                                                        </v-btn> -->
                                                        <!-- <v-btn
                                                        color="stockType? 'active' : 'active_primary'"
                                                        class="mb-2 btn-warning text-white web-view"
                                                        @click="()=>stockType?regularStock():lowStock()"
                                                        v-bind:class="{ stock_regular: stockType }"
                                                        >
                                                        {{stockType?'Regular Stock':'Low stock'}}
                                                        </v-btn> -->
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
                                                            <td>{{data.item_name}}</td>
                                                            <td>{{data.rack_name }}</td>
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

                                                    <template v-slot:header.rack_name="{ header }">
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
                                                    <!-- <template #item.qty="{ item }">
                                                       
                                                    </template> -->
                                        <template v-slot:item.qty="{ item }">
                                            <a class="btn btn-xs btn-link" @click="itemListViewMethod(item, tableData.indexOf(item))">{{item.qty}}</a>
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
              <!-- edit modal -->
              <v-row justify="center">
                            <v-dialog v-model="itemListView" persistent max-width="600px">
                                <v-card>
                                    <v-card-title class="modal-card-title">
                                        <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                                    </v-card-title>

                                    <v-card-text class="card-padding">
                                        <v-container>
                                          
                                            <div  class="row">
                                                <div class="col">
                                                    <div class="row" id="address">
                                                        <div class="col-sm-12">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <table class="table table-bordered table-sm text-center">
                                                                        <thead>
                                                                            <tr>
                                                                                <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                                <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                                               
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr v-for="(item,i) in binList" :key="i">
                                                                                <td>{{i=i+1}}</td>
                                                                                <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                                <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                                               
                                                                            </tr>
                                                                            <tr v-if="binList != 0">
                                                                                <td colspan="2" ><b>Total</b></td>
                                                                                <td>{{total !=null ? total:''}}</td>
                                                                               
                                                                            </tr>
                                                                            <tr v-if="binList == 0">
                                                                                <td colspan="3">No Record Found</td>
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
                                        <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                                        <v-btn color="blue darken-1" text @click="closeAction()">
                                            Close
                                        </v-btn>
                                    </v-card-actions>
                                </v-card>
                            </v-dialog>
                        </v-row>
                        <!-- Edit modal -->
        
            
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
        itemListView: false,
        stockType:false,
        total:'',
        binList:'',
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
            { text: 'Buyer', value: 'b_name', align: 'center', width: '15%',filterable: true ,divider: true},
            
            { text: 'Style', value: 'stl_no', align: 'center', width: '10%',filterable: true ,divider: true},
            
            { text: 'Order', value: 'order_code', align: 'center', width: '10%',filterable: true ,divider: true},
            
            { text: 'Item', value: 'item_name', align: 'center', width: '10%',filterable: true ,divider: true},
            
            { text: 'Qty', value: 'qty', align: 'center', width: '10%',filterable: true ,divider: true},
            
         
            
        ],
        tableData:[]
    };
},
props: ['dbdata'],
mounted() {
    console.log(this.dbdata);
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
              return (value.item_name
                ?.toLowerCase()
                .includes(this.search.toLowerCase().trim()) 
                );
                });
            }
            return filteredPo;
        },
},
methods: {
    itemListViewMethod(item,index)
    {
        axios.get("/store_inventory/stock_qty_list", {
                        params: {
                            order_id: item.order_id,
                            item_id: item.item_id
                        },
                    })
                    .then((response) => {
                        this.total=response.data.sum;
                        this.binList=response.data.value;
                        this.itemListView = true;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
    },
    
  
    closeAction() {
                this.itemListView = false;
                this.binList = [];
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