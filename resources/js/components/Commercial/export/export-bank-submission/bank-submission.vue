<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <!-- <button class="btn btn-primary btn-sm" @click="addFile"><i class="las la-plus-circle"></i> Add New</button> -->
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      Bank Submission List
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
                                    <template v-slot:header.File_name="{ header }">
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
                                            label="Enter the File name"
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
                                   
                                    <template v-slot:header.File_email="{ header }">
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

                                    <template v-slot:header.File_type="{ header }">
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
                                    <a class='btn btn-xs btn-info text-white' @click="update(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                   
                                    </template>
                                  

                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                     
                   <!-- Start :: Edit Modal -->
    <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">Bank Submission</h4>
                    <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-danger btn-sm"
                    @click="dialog = false"
                    ><i class="fa fa-window-close text-white"></i
                    ></a>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-6">

                                    <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="date" class="form-control"
                                                    id="bank_sub_date" v-model="fields.bank_sub_date"
                                                    placeholder="B.S. Date" autocomplete="off" />
                                                    <label for="bank_sub_date">Bank Submission Date</label>
                                                  <small v-if="errors.bank_sub_date" class="text-danger">{{ errors.bank_sub_date[0] }}</small>                  
                                                                    </div>
                                                </div>   
                                                 <div class="col-6"> 
                                                              <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="bank_bill_no" v-model="fields.bank_bill_no"
                                                    placeholder="Bill" autocomplete="off" />
                                                    <label for="bank_bill_no">Bank Bill No</label>
                                                  <small v-if="errors.bank_bill_no" class="text-danger">{{ errors.bank_bill_no[0] }}</small>                  
                                                                    </div> 
                                                  </div>

                                                         <div class="col-6"> 
                                                              <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="date" class="form-control"
                                                    id="negotiation_date" v-model="fields.negotiation_date"
                                                    placeholder="Negotiation Date" autocomplete="off" />
                                                    <label for="negotiation_date">Negotiation Date</label>
                                                  <small v-if="errors.negotiation_date" class="text-danger">{{ errors.negotiation_date[0] }}</small>                  
                                                                    </div> 
                                                  </div>

                                                         <div class="col-6"> 
                                                              <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="DHL" v-model="fields.dHL"
                                                    placeholder="DHL" autocomplete="off" />
                                                    <label for="dHL">DHL</label>
                                                  <small v-if="errors.dHL" class="text-danger">{{ errors.dHL[0] }}</small>                  
                                                                    </div> 
                                                  </div>

                                                         <div class="col-6"> 
                                                              <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="swift_code" v-model="fields.product_code"
                                                    placeholder="" autocomplete="off" />
                                                    <label for="product_code"></label>
                                                  <small v-if="errors.product_code" class="text-danger">{{ errors.product_code[0] }}</small>                  
                                                                    </div> 
                                                  </div>
                                                         <div class="col-6"> 
                                                              <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="statement_dt" v-model="fields.statement"
                                                    placeholder="Statement. Dt." autocomplete="off" />
                                                    <label for="statement_dt">Statement. Dt.</label>
                                                  <small v-if="errors.statement_dt" class="text-danger">{{ errors.statement_dt[0] }}</small>                  
                                                                    </div> 
                                                  </div>
                                                     <div class="col-6"> 
                                                              <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="discrption_dt" v-model="fields.discrption_dt"
                                                    placeholder="Discrption. Dt." autocomplete="off" />
                                                    <label for="discrption_dt">Discrption. Dt.</label>
                                                  <small v-if="errors.discrption_dt" class="text-danger">{{ errors.discrption_dt[0] }}</small>                  
                                                                    </div> 
                                                  </div>
                                               </div>
                                           </div>
                                      </div>
                                      <div class="modal-footer">
                                      <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="save()">Update</button>
                                      </div>
                </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: Edit Modal -->
                </v-app>
            </div>
        </div>
   
    </div>
</template>
<script>
export default {
    name: "exportMaster",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            dialogDelete: false,
            dialog: false,
            dialogEdit: false,
            modalType:'Add',
            modalTitle:'',
            message:'',
            units:'',
            fields: {
               bs_code:"",
               bill:"",
               nego_dt:"",
               dHL:"",
               statement_dt:"",
               discrption_dt:""
            },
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
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Invoice Date",
                    value: "invoice_date",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Exp. No.",
                    value: "exp_no",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "Exp. Date",
                    value: "exp_date",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "ELC No.",
                    value: "elc_no",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "ELC Date",
                    value: "elc_date",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                 {
                    text: "ELC Bank",
                    value: "elc_bank",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                   {
                    text: "Buyer",
                    value: "buyer",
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
    props: ["attributes"],
    created() {
         this.tableData = this.attributes.exportMaster;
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
        filterName(item) {
            return item.File_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
      
        addFile()
        {
            this.fields= {
               fields: {
               bs_code:"",
               bill:"",
               nego_dt:"",
               dHL:"",
               statement_dt:"",
               discrption_dt:""
            },
                
            };
            this.dialog = true;
            
        },
          editFile(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.hs_code = data.hs_code;
            this.fieldsEdit.product_code = data.product_code;
            this.fieldsEdit.index = k;
            this.dialogEdit = true;
        },
        update(){
             this.fields= {
               fields: {
               bs_code:"",
               bill:"",
               nego_dt:"",
               dHL:"",
               statement_dt:"",
               discrption_dt:""
            },
                
            };
        this.dialog = true;
        },
        save()
        {
            this.errors = {
                    hs_code:[],
                    product_code:[],
                };

            if(!this.fields.hs_code && !this.fields.short_code ){
                   this.errors[`hs_code`] = ["The hs code field is required"];
                   this.errors[`product_code`] = ["The product code field is required"];
                }
            else{
                  axios.post("/commercial/setup/garment_hs_code",this.fields)
                   .then((response) => {
                    console.log(this.filteredData);
                        if(response.data.status === true)
                        {
                            console.log(response.data.value);
                            this.filteredData.unshift(response.data.value);
                            this.dialog = false;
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