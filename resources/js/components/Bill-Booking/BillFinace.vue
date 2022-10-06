<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row p-2">
                    <div class="col-md-6">
                    </div>
                    <div class="col-md-4 text-right">
               
            </div>
                <!-- <div class="col-md-2 text-right">
                    <button class="btn btn-primary btn-sm" @click="addTrackingBooking"><i class="las la-plus-circle"></i> Add New</button>
                </div> -->
                </div>
             
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                    Finance Bill List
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
                                    :options.sync="options" 
                                    :items-per-page="10" 
                                    :search="search" 
                                    :server-items-length="totalDesserts" 
                                    :loading="loading"
                                    class="elevation-2"
                                    >

                                    <template v-slot:header.bank_name="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterNameInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterNameInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the bill Recieve name"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterNameInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>

             
                                    <template v-slot:header.mobile="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterShortCodeInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 200px">
                                            <v-text-field
                                            v-model="filterShortCodeInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the short code"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterShortCodeInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.bank_email="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterEmailInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterEmailInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the type"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterEmailInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>

                                    <template v-slot:header.bank_type="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterTypeInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterTypeInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the search term"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterTypeInput = ''"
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

                                    <template #item.status="{ item }">
                                      <a v-if="item.status == 3"
                                      class='btn btn-xs btn-primary text-white' @click="confirmBillRecieve(item, tableData.indexOf(item))" ><i class="fa fa-paper-plane-o bigger-120"></i></a>
                                      <a v-else-if="item.status == 4"
                                      data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Recieve Unfinished" @click="statusChange(item, tableData.indexOf(item))"><i class="lar la-times-circle text-red f-25"></i></a>
                                      <a v-else-if="item.status == 1"
                                       data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Recieve Completed"  @click="statusChange(item, tableData.indexOf(item))"><i class="las la-check-circle text-green f-25"></i></a>
                                    </template>

                                    <template v-slot:item.actions="{ item }">  
                                        <a 
                                        @click="viewBillRecieve(item, tableData.indexOf(item))"
                                        class="btn btn-xs text-white article-update btn-info "
                                        ><i class="ace-icon fa fa-eye bigger-120"></i
                                        ></a>
                                        <a v-if="item.file_path"
                                            type="button"
                                            class="btn btn-xs text-white article-update btn-success hidden-print"
                                            :href="
                                            item.file_path
                                            "
                                            download
                                            ><i class="ace-icon fa fa-download bigger-120"></i
                                        ></a>
                                        <a v-else
                                            type="button"
                                            class="btn btn-xs text-white article-update btn-secondary hidden-print"
                                            disabled><i class="ace-icon fa fa-download bigger-120"></i
                                        ></a>

                                </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                     <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.invoice}}?</v-card-title>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- delete modal -->
                </v-app>
            </div>
        </div>
 

         

            

            <!-- Start :: confirm Dialog Modal -->
    <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">Finance Bill Recieve</h4>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-3 text-right">
                               <b>Finance Bill &nbsp;&nbsp;:  </b>
                                </div>
                                
                                <div class="col-1 text-right mr-0 pr-1">
                                    <b class="text-success" >Paid</b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                  
                                    <input
                                    type="checkbox"
                                    id="passCheckbox"
                                    @input="selectBillStatus(1,$event)"
                                />
                                    </div>

                           <div class="col-1 text-right mr-0 pr-1">
                            <b class="text-danger">Fail</b>
                             </div>

                            <div class="col-1 mt-1 ml-0 pl-0">
                            
                            <input
                                 id="failCheckbox"
                                type="checkbox"
                                @input="selectBillStatus(2,$event)"
                               
                            />
                            
                            </div>
                                    <div class="col-5">
                                    </div>

                                    <div class="col-12" v-if="commentBox"  >
                                        <div class="form-group has-float-label"
                                            style="margin-bottom: 0px">
                                            <textarea class="form-control" rows="2" v-model="fieldsConfirm.comment"
                                                id="comment"
                                                ></textarea>
                                            <label for="comment">Comment</label>
                                            
                                        </div>
                                    </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer text-right">
                                   
                    <a v-if="confirmButton"
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-success btn-sm"
                    @click="statusChange"
                    >Confirm</a>
                    <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-danger btn-sm"
                    @click="closeButton"
                    >Close</a>
                                </div>
                                       </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: confirm Dialog Modal -->

    
            <!-- Start :: View Dialog Modal -->
            <div id="splTrack-modal" v-if="viewDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">Bill Recieve Audit</h4>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">

                            <table class="table table-bordered table-sm text-center">
                            <thead>
                                <tr>
                                    <th scope="col">Bill Type</th>
                                    <th scope="col">Invoice</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col" v-if="fieldsEdit.bill_receive_type == 'Truck Invoice'" >Truck No</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr >
                                <td>{{ fieldsEdit.bill_receive_type }}</td>
                                <td>{{ fieldsEdit.invoice }}</td>
                                <td>{{ fieldsEdit.amount }}</td>
                                <td v-if="fieldsEdit.bill_receive_type == 'Truck Invoice'" >{{ fieldsEdit.truck_no }}</td>
                                </tr>
                            </tbody>
                        </table>  

                        <table class="table table-bordered table-sm ">
                           
                            <tbody>
                                <tr >
                                <td colspan="3"> <b>Remarks :  </b>      {{ fieldsEdit.remarks }}</td>
                                
                                </tr>
                            </tbody>
                        </table>  
                     
                           </div>
                           </div>
                        <div class="modal-footer text-right">
                        
                        <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-link btn-sm"
                    @click="viewDialog=false"
                    >Close</a>
                                </div>
                                       </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: Add  View Dialog Modal -->


      
    </div>
</template>
<script>
export default {
    
    name: "billFinance",
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            billRecieveDialog: false,
            confirmDialog: false,
            dialogDelete: false,
            viewDialog: false,
            dialogView: true,
            dialog: false,
           
            confirmButton:false,
            commentBox:false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                invoice:'',
                bill_receive_type:'',
                amount:'',
                remarks:'',
                truck_no:[],
                truck:''
            },
             fieldsEdit:{
                invoice:'',
                bill_receive_type:'',
                amount:'',
                remarks:'',
                truck_no:'',
                truck:''
            },

            fieldsConfirm:{
                id:'',
                status:''
            },

            search_params:{
            unit:[],
            items:[]
            },
            bill_type:[{'key':1,'value':'Doc Collection'},{'key':2,'value':'Custom'},{'key':3,'value':'Transport'},{'key':4,'value':'Courier'}],
            bill_recieve:[{'key':1,'value':'Ship bill'},{'key':2,'value':'Comercial Invoice'},{'key':3,'value':'Air Way Bill'},{'key':4,'value':'Truck Invoice'}],
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Bill Date",
                    value: "bill_of_date",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Invoice",
                    value: "invoice",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "Details",
                    value: "bill.bill_type",
                    align: "center",
                    filterable: true,
                    divider: true,
                    sortable: false
                },
                {
                    text: "Amount",
                    value: "amount",
                    align: "center",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Remarks",
                    value: "remarks",
                    align: "center",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Status",
                    value: "status",
                    align: "center",
                    filterable: true,
                    divider: true,
                },
               
                {
                    text: "Actions",
                    value: "actions",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            unitList: [],
            errors:{}
        };
    },
    props: ["attributes"],
    created() {
        // this.tableData = this.attributes.billReceive;
    },
    watch: {
        options: {
            handler() {
                this.getDataLoad();
            },
            deep: true,
        },
        search() {
            this.getDataLoad();
        },
    },
    computed: {
        filteredData() {

            let conditions = [];

            if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterPhoneInput) {
                conditions.push(this.filterPhone);
            }
            if (this.filterShortCodeInput) {
                conditions.push(this.filterShortCode);
            }
            if (this.filterEmailInput) {
                conditions.push(this.filterEmail);
            }
            if (this.filterTypeInput) {
                conditions.push(this.filterType);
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
        getDataLoad() {
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios
                .get(this.url + "/bill-receive-list", {
                    params: {
                        search: self.search,
                        columns: self.headers,
                        status: [1,3],
                        sortBy: sortBy[0],
                        sortDesc: sortDesc[0],
                        page: page,
                        itemsPerPage: itemsPerPage,
                    },
                })
                .then((response) => {
                    // console.log(response.data);
                    self.tableData = response.data.data;
                    self.totalDesserts = response.data.total;
                    self.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        uploadFile(e) {
            this.file1 = e.target.files[0];
            console.log(this.file1);
        },
        filterName(item) {
            return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
     
        closeButton(){
            this.commentBox=false;
            this.confirmButton=false;
            this.confirmDialog=false;
        },
        selectBillStatus(status,element) {
           
            if (element.target.checked && status==2) 
            {
            this.commentBox=true;
            this.confirmButton=true;
            document.getElementById("passCheckbox").checked = false;

            this.fieldsConfirm.status=5;
           
            }
            else if(element.target.checked && status==1){
                this.confirmButton=true;
                this.commentBox=false;
            document.getElementById("failCheckbox").checked = false;
            this.fieldsConfirm.status=1;
          
            }
            else {
                this.commentBox=false;
                this.confirmButton=false;
             }
        },
   

        viewBillRecieve(data, k){

            const edit_truck_no=[];
            for (let i = 0; i < Object.values(data.truck_no).length; i++) 
                {
                    edit_truck_no.push(data.truck_no[i].truck_no);
                   
                }
           
            this.fieldsEdit.invoice = data.invoice;
            this.fieldsEdit.bill_receive_type = data.bill_receive_type;
            this.fieldsEdit.amount = data.amount;
            this.fieldsEdit.truck_no = edit_truck_no.toString();
            this.fieldsEdit.remarks = data.remarks;
            this.viewDialog= true;
        },
        editbillRecieve(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.invoice = data.invoice;
            this.fieldsEdit.bill_receive_type = data.bill_receive_type;
            this.fieldsEdit.amount = data.amount;
            this.fieldsEdit.truck_no = data.truck_no;
            this.fieldsEdit.remarks = data.remarks;
        
            this.fieldsEdit.index = k;
            this.billRecieveDialog = true;

            this.modalType = 'Update';
            this.modalTitle = `Edit Tracking Booking`;
           
        },

        confirmBillRecieve(data, k)
        {
            this.confirmDialog=true;
            this.fieldsConfirm.id = data.id;
            this.fieldsConfirm.index = k;
        },
       
        statusChange(){
            this.confirmDialog=false;
            axios.patch('/bill-finace/statusChange/'+this.fieldsConfirm.id, this.fieldsConfirm)
                    .then(response => {
                    console.log(this.filteredData[this.fieldsConfirm.id]);
                
                    
                  if(response.data.value.status==5)
                  {
                    this.filteredData.splice(this.fieldsConfirm.index, 1);
                    $.notify("Bill Recieve Fail", 'error');
                  }
                  else{
                    this.filteredData[this.fieldsConfirm.index].status = response.data.value.status;
                    $.notify("Bill Pass Successfully", 'success');
                  }
                   

                    this.commentBox=false;
                    this.confirmButton=false;
                    this.confirmDialog=false;

                    this.fieldsConfirm= {
                        id:'',
                        status:'',
                        comment:'',
                        index:''
                        };
                   
                })
        },
       
    }

};
</script>
<style>

.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: auto !important;
}
.vs__search,
.vs__search:focus {
 -webkit-appearance:none;
 -moz-appearance:none;
 appearance:none;
 background:none;
 border:1px solid transparent;
 border-left:none;
 box-shadow:none;
 color:var(--vs-search-input-color);
 flex-grow:1;
 font-size:var(--vs-font-size);
 line-height:var(--vs-line-height);
 margin:4px 0 0;
 max-width:100%;
 outline:none;
 padding:0 7px;
 width:0;
 z-index:1;
 height: 20px;
}
</style>