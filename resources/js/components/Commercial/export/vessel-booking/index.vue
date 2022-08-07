<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addbank"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      Vessel Booking List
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
                                    :items-per-page="15"
                                    :search="search"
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
                                            label="Enter the bank name"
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
                                    <template v-slot:item.actions="{ item }">  
                                    <a  class='btn btn-xs btn-info text-white' @click="editBank(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a v-if="permission" class='btn btn-xs btn-danger text-white' @click="deleteBank(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                    <a  class='btn btn-xs btn-success text-white' @click="bankBranch(item, tableData.indexOf(item))" ><i class="fa fa-university"></i></a>
                                    </template>
                                    <template v-slot:item.type="{ item }">
                                     <p v-if="item.type==1">Local</p>
                                     <p v-if="item.type==2">Foreign</p>
                                    </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                <!--Add model-->
                <v-row justify="center">
                    <v-dialog
                    v-model="dialogBranch"
                    persistent
                    max-width="700px"
                    >

                    <v-card>

                        <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">Branch Information</h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                        <v-container>

                                   <div class="row">
                                    <div class="col">
                                             <div class="row setup-content" id="address" >
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">
                                                                         <div class="row">
                                                                <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Bank Account:
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4 text-center p-0 m-0">
                                                                 <p class="m-0"><b>Bank Name :</b> {{fieldsEdit.bank_name}}</p>
                                                                </div>

                                                                 <div class="col-4 text-center p-0 m-0">
                                                                     <p class="m-0"><b>Short Code :</b> {{fieldsEdit.short_code}}</p>
                                                                 </div>

                                                                <div class="col-4 text-center p-0 m-0">
                                                                    <p class=" m-0" v-if="fieldsEdit.type==2"><b>Type :</b> Foreign</p>
                                                                    <p class=" m-0" v-if="fieldsEdit.type==1"><b>Type :</b> Local</p>
                                                                    <p class=" m-0" v-if="fieldsEdit.type==null"><b>Type :</b> </p>
                                                                </div>
                                                            </div>
															<div class="row">
                                                                 <div class="col-12">
                                                                    <h3 class="border-left-heading">
                                                                        Branch:
                                                                    </h3>
                                                                 </div>
                                                            </div>
															<div class="row">
                                                                <div class="col">
                                                            <table class="table table-bordered table-sm text-center">
                                                                 <thead>
                                                                       <tr>
                                                                          <th scope="col">Branch Name</th>
                                                                          <th scope="col">Branch Code</th>
                                                                          <th scope="col">Routing No</th>
                                                                          <th scope="col">Swift Code</th>
                                                                          <th scope="col">Address</th>
                                                                      </tr>
                                                                  </thead>
                                                                 <tbody>
                                                                        <tr v-for="(branch,i) in fieldsEdit.branch_informtion" :key="i">
                                                                        <td>{{ branch.branch_name }}</td>
                                                                        <td>{{ branch.branch_code }}</td>
                                                                        <td>{{ branch.routing_no }}</td>
                                                                        <td>{{ branch.swift_code }}</td>
                                                                        <td>{{ branch.address }}</td>
                                                                        </tr>
                                                                 </tbody>
                                                             </table>                        
                                                                    </div>
                                                                 </div>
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
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialogBranch= false">
                            Close
                        </v-btn>
                     
                        </v-card-actions>
                    </v-card>
                    </v-dialog>
                </v-row>

                     <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.bank_name}}?</v-card-title>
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
         <!-- Add modal -->
        <div id="right_modal_item" v-if="bankModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="bankModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close"  @click="bankModal=false" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col">
                                        <form  enctype="multipart/form-data">

                                                      <div class="row ml-3">
                    <div class="col-3">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                id="unit"
                                class="select-data"
                                v-model="inputField.unit"
                                :options="Object.values(resultData.unit)"
                                label="hr_unit_short_name"
                                :reduce="
                                    (hr_unit_short_name) =>
                                        hr_unit_short_name.hr_unit_id
                                "
                                placeholder="Select Unit..."
                                
                            ></v-select>
                            <label for="unit">Unit</label>
                        </div>
						 </div>
						  <div class="col-4">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                id="buyer"
                                class="select-data"
                                v-model="inputField.buyer"
                                :options="Object.values(resultData.buyer)"
                                label="b_name"
                                :reduce="(b_name) => b_name.b_id"
                                placeholder="Select Buyer..."
                            ></v-select>
                            <label for="buyer">Buyer</label>
                        </div>
						 </div>
                           <div class="col-2 text-center">
                            <div
                                class="custom-control custom-radio custom-control-inline"
                            >
                                <input
                                    type="radio"
                                    id="form-week"
                                    class="date_type custom-control-input"
                                    v-model="inputField.date_type"
                                    value="week"
                                    checked
                                />
                                <label
                                    class="custom-control-label cursor-pointer"
                                    for="form-week"
                                >
                                    Week
                                </label>
                            </div>

                            <div
                                class="custom-control custom-radio custom-control-inline"
                            >
                                <input
                                    type="radio"
                                    id="form-range"
                                    class="date_type custom-control-input"
                                    v-model="inputField.date_type"
                                    value="range"
                                />
                                <label
                                    class="custom-control-label cursor-pointer"
                                    for="form-range"
                                >
                                    Range
                                </label>
                            </div>
                        
						 </div> 
						  <div class="col-3">
          
                        <div
                            class="form-group has-required has-float-label"
                            v-if="inputField.date_type === 'week'"
                        >
                            <input
                                type="week"
                                id="week"
                                v-model="inputField.week"
                                placeholder="Enter week"
                                required="required"
                                autocomplete="off"
                                class="form-control"
                            />
                            <label for="week">Week</label>
                        </div>
                        <div
                            id="range-form"
                            v-if="inputField.date_type === 'range'"
                        >
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="date"
                                    v-model="inputField.from_date"
                                    @change="setFromDate"
                                    class="report_date datepicker form-control"
                                    id="from_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="from_date">From Date</label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="date"
                                    v-model="inputField.to_date"
                                    @change="setToDate"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="to_date">To Date</label>
                            </div>
                        </div>
						
						 </div>
                        <div class="row mr-3">
                            <div class="col-12">
                                <div class="form-group text-center pull-right ">
                                    <button
                                        type="button"
                                        class="btn btn-success btn-sm"
                                        @click="generate"
                                    >
                                        <i class="fa fa-search"></i> Generate
                                    </button>
                                </div>
                            </div>
                            
                        </div>
                   
                 
                </div>
                </form>
                		<div class="row" v-if="po_data.length != 0">
		<div class="col-12">
        <div class="panel panel-info" >
        <div class="panel-heading ">
                       
                        </div>
                        <div class="panel-body ">
                            <div class="row">
<div class="col-6">
    <div class="table-responsive" style="height: 360px">
                                <table
                                    class="table table-sm table-bordered table-hover text-center"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 5% !important; background-color: #e5faff;">Po NO</th>
                                            
                                            <th scope="col" style="width: 5% !important; background-color: #e5faff;">Po Qty</th>
                                          <th scope="col" style="width: 5% !important; background-color: #e5faff;"></th>
                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(
                                                po, index
                                            ) in filteredPoData"
                                            :key="index"
                                        >
                                            <td>{{ po.po_no }}</td>
                                          
                                            <td>{{ po.po_qty }}</td>
                                           
                                         
                                            <td>
                                                <input
                                                    type="checkbox"
                                                    @input="
                                                        selectedPo(
                                                            po.po_id,
                                                            po,
                                                            $event
                                                        )
                                                    "
                                                    name="po_checkbox[]"
                                                />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
</div>
<div class="col-6 text-center">

                                            <form  enctype="multipart/form-data">

                                                      <div class="row">
                    <div class="col-12">
                      
                         <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="port_name" v-model="fields.port_name"
                                                    placeholder="Booking NO" autocomplete="off" />
                                                    <label for="port_name">Booking NO</label>
                                                  <small v-if="errors.port_name" class="text-danger">{{ errors.port_name[0] }}</small>                  
                                                                    </div>
                    
						 </div>
						  <div class="col-12">
                     <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="date" class="form-control"
                                                    id="port_name" v-model="fields.port_name"
                                                    placeholder="Booking Date" autocomplete="off" />
                                                    <label for="port_name">Booking Date</label>
                                                  <small v-if="errors.port_name" class="text-danger">{{ errors.port_name[0] }}</small>                  
                                                                    </div>
						 </div>
                           <div class="col-12 text-center">
                         <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="port_name" v-model="fields.port_name"
                                                    placeholder="port_name" autocomplete="off" />
                                                    <label for="port_name">Good Handover Date</label>
                                                  <small v-if="errors.port_name" class="text-danger">{{ errors.port_name[0] }}</small>                  
                                                                    </div>
                        
						 </div> 
						  <div class="col-12">
          
                       <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="port_name" v-model="fields.port_name"
                                                    placeholder="port_name" autocomplete="off" />
                                                    <label for="port_name">Shipping Name</label>
                                                  <small v-if="errors.port_name" class="text-danger">{{ errors.port_name[0] }}</small>                  
                                                                    </div>
						 </div>
                         	  <div class="col-12">
          
                       <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="port_name" v-model="fields.port_name"
                                                    placeholder="port_name" autocomplete="off" />
                                                    <label for="port_name">Shipping Line</label>
                                                  <small v-if="errors.port_name" class="text-danger">{{ errors.port_name[0] }}</small>                  
                                                                    </div>
						 </div>
                           <div class="col-12">
          
                       <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="port_name" v-model="fields.port_name"
                                                    placeholder="port_name" autocomplete="off" />
                                                    <label for="port_name">Booking Qty</label>
                                                  <small v-if="errors.port_name" class="text-danger">{{ errors.port_name[0] }}</small>                  
                                                                    </div>
						 </div>
                        <div class="row mr-3">
                            <div class="col-12">
                                <div class="form-group text-center pull-right ">
                                    <button
                                        type="button"
                                        class="btn btn-success btn-sm"
                                        @click="generate"
                                    >
                                        <i class="fa fa-search"></i> Save
                                    </button>
                                </div>
                            </div>
                            
                        </div>
                   
                 
                </div>
                </form>











</div>

                            </div>
                            
                         
                        </div>
                         
        </div>
       
		</div>

    
		</div>

                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- start add modal -->
    </div>
</template>
<script>
export default {
    name: "Vessel_booking",
    data() {
        return {
            resultData: null,
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            bankModal: false,
            dialogDelete: false,
            dialog: false,
            dialogBranch:false,
            permission:false,
            modalType:'Add',
            modalTitle:'',
             po_data: [],
            previewList:[],
            fields: {
                bank_name: "",
                short_code: "",
                type: "",
                branch_informtion: [
                    {id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                ]
            },
             fieldsEdit:{
                bank_name: "",
                short_code: "",
                type: "",
                branch_informtion: [
                        {id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                ]
            },
                        info:{
                po_id:"",
                po_no:"",
                order_code:"",
                po_delivery_date:"",
                po_qty:"",
                qty:"",
            },
            inputField: {
                unit: null,
                buyer: null,
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
                input_po: [],
            },
            types:[{'key':1,'value':'Local'},{'key':2,'value':'Foreign'}],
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
                    text: "Booking NO.",
                    value: "booking_no",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "Booking Date",
                    value: "booking_date",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Good Handover Date",
                    value: "good_handover_date",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Shipping Name",
                    value: "type",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Shipping Line",
                    value: "type",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            errors:{}
        };
    },
    props: ["data"],
    created() {
       this.resultData = this.data;
    },
    computed: {
            filteredPoData: function () {
            let filteredPo = this.po_data;
            if (this.filter_po_no && this.filter_po_no.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                    return value.po_no.search(this.filter_po_no) != -1;
                });
            }

            return filteredPo;
        },
        filteredData() {

            let conditions = [];

             if (this.filterShortCodeInput) {
           if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterPhoneInput) {
                conditions.push(this.filterPhone);
            }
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
        filterName(item) {
            return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
        addbank()
        {
            this.fields= {
                bank_name: "",
                short_code: "",
                type: "",
                branch_informtion: [
                    {id:"",branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                                  ]
            };
            this.bankModal = true;
            this.modalType = 'Add';
            this.modalTitle = `Vessel Booking`;
        },
        deleteBank(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.bank_name = data.bank_name;
            this.fieldsEdit.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/bank_account/'+this.fieldsEdit.id)

                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            this.filteredData.splice(k, 1);
                             this.dialogDelete = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },

          editBank(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.bank_name = data.bank_name;
            this.fieldsEdit.short_code = data.short_code;
            this.fieldsEdit.type = parseInt(data.type);
            this.fieldsEdit.branch_informtion = data.branch;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },


        addBankRow()
        {
            this.fields.branch_informtion.push({id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''});
        },
        removeBankRow(index)
        {
            if (this.fields.branch_informtion.length !== 1) {
                this.fields.branch_informtion.splice(index, 1);
            }
        },
        update(){
            console.log(this.fieldsEdit);
            try{
                axios.patch('/bank_account/'+this.fieldsEdit.id, this.fieldsEdit)
                     .then(response => {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].bank_name = response.data.value.bank_name;
                            this.filteredData[k].short_code = response.data.value.short_code;
                            this.filteredData[k].type = response.data.value.type;
                            this.filteredData[k].branch_informtion  = response.data.value.branch;

                            this.fieldsEdit={
                                id:"",
                                bank_name: "",
                                short_code: "",
                                type: "",
                                branch_informtion: [
                              {id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''}
                                        ]  };

                       this.dialog= false;
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },

        addEditBankRow()
        {
            this.fieldsEdit.branch_informtion.push({id:'',branch_name:'',branch_code:'',routing_no:'',swift_code:'',address:''});
        },
        removeEditBankRow(index)
        {
            if (this.fieldsEdit.branch_informtion.length !== 1) {
                this.fieldsEdit.branch_informtion.splice(index, 1);
            }
        },
        bankBranch(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.bank_name = data.bank_name;
            this.fieldsEdit.short_code = data.short_code;
            this.fieldsEdit.type = data.type;
            this.fieldsEdit.branch_informtion = data.branch;
            this.fieldsEdit.index = k;
            this.dialogBranch= true;
        },
         setFromDate() {
            if (this.inputField.from_date) {
                this.inputField.to_date = this.inputField.from_date;
            }
        },
        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (
                    Date.parse(this.inputField.to_date) <
                    Date.parse(this.inputField.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
         generate() {
            if (!this.inputField.unit) {
                $.notify("Unit is required", "error");
            } else if (!this.inputField.buyer) {
                $.notify("Buyer is required", "error");
            } else if (
                this.inputField.date_type == "week" &&
                this.inputField.week == ""
            ) {
                $.notify("Week is required", "error");
            } else if (
                this.inputField.date_type == "range" &&
                (this.inputField.from_date == "" ||
                    this.inputField.to_date == "")
            ) {
                if (this.inputField.from_date == "") {
                    $.notify("From Date is required", "error");
                } else if (this.inputField.to_date == "") {
                    $.notify("To Date is required", "error");
                }
            } else {
                axios
                    .get("/commercial/export/vessel_booking/getPackingPoData", {
                        params: {
                            unit: this.inputField.unit,
                            buyer: this.inputField.buyer,
                            date_type: this.inputField.date_type,
                            week: this.inputField.week,
                            from_date: this.inputField.from_date,
                            to_date: this.inputField.to_date,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.po_data = response.data.value;
                        } else {
                            this.po_data = [];
                        }
                    });
            }
        },
        
        save()
        {

            this.errors = {
                    bank_name:[],
                    short_code:[],
                    type:[],
                    [`branch_informtion.0.branch_name`]:[],
                    [`branch_informtion.0.branch_code`]:[],
                    [`branch_informtion.0.routing_no`]:[],
                    [`branch_informtion.0.swift_code`]:[],
                    [`branch_informtion.0.address`]:[]
                };

            if(!this.fields.bank_name && !this.fields.short_code && !this.fields.type && !this.fields.branch_informtion[0].branch_name && 
            !this.fields.branch_informtion[0].branch_code && !this.fields.branch_informtion[0].routing_no && !this.fields.branch_informtion[0].swift_code && 
            !this.fields.branch_informtion[0].address){
                   this.errors[`bank_name`] = ["The bank name field is required"];
                   this.errors[`type`] = ["The type field is required"];
                   this.errors[`short_code`] = ["The short  code field is required"];
                   this.errors[`branch_informtion.0.branch_name`] = ["The branch name field is required"];
                   this.errors[`branch_informtion.0.branch_code`] = ["The branch code field is required"];
                   this.errors[`branch_informtion.0.routing_no`] = ["The routing no field is required"];
                   this.errors[`branch_informtion.0.swift_code`] = ["The swift code field is required"];
                   this.errors[`branch_informtion.0.address`] = ["The address field is required"];
                }
                else{
                  axios.post("/bank_account",this.fields)
                   .then((response) => {
                    console.log(this.filteredData);
                        if(response.data.status === true)
                        {
                            this.filteredData.unshift(response.data.value);
                            this.bankModal = false;
                        }
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                   })
                }
                  
        },
       
    }

};
</script>
<style>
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