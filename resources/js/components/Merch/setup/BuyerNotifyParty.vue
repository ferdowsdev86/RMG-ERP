<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addBuyerNotifyParty"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      Buyer Notify Party List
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
                                    <template v-slot:header.BuyerNotifyParty_name="{ header }">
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
                                            label="Enter the BuyerNotifyParty name"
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
                                    <template v-slot:header.BuyerNotifyParty_email="{ header }">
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

                                    <template v-slot:header.BuyerNotifyParty_type="{ header }">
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
                                    <a class='btn btn-xs btn-info text-white' @click="editItem(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a class='btn btn-xs btn-danger text-white' @click="deleteBuyerNotifyParty(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                    </template>
                                     <template v-slot:item.status="{ item }">
                                     <div v-if="item.status==1" style="font-size: 0.875rem; margin: 0px !important;" class="bg-success ">
                                     Created
                                     </div>
                                    <div v-if="item.status==2" style="font-size: 0.875rem; margin: 0px !important;" class="bg-danger text-white">
                                      Close
                                     </div>
                                    </template>

                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                     
                   <!-- Start :: Add Modal -->
    <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">{{modalTitle}}</h4>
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

                                      <div class="form-group has-required has-float-label" style="margin-bottom: 0px">
                                           <v-select v-model="fields.mr_buyer_id" :options="buyersList" label="b_name" :reduce="buyer=>buyer.b_id" id="buyer">
                                                                        </v-select>
                                                                        <label for="country">Buyer</label>
                                                                        <small v-if="errors.mr_buyer_id" class="text-danger">{{ errors.mr_buyer_id[0] }}</small>
                                                                    </div>
                                                </div>   
                                                 <div class="col-6"> 
                                           <div class="form-group has-required has-float-label" style="margin-bottom: 0px">
                                           <v-select v-model="fields.country_id" :options="countryList" label="cnt_name" :reduce="country=>country.cnt_id" id="country">
                                                                        </v-select>
                                                                        <label for="country">Country</label>
                                                                        <small v-if="errors.country_id" class="text-danger">{{ errors.country_id[0] }}</small>
                                                                    </div>
                                                  </div>

                                            <div class="col-6">
                                                <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="party_name" v-model="fields.name"
                                                    placeholder="Party Name" autocomplete="off" />
                                                    <label for="party_name">Party Name</label>
                                                  <small v-if="errors.name" class="text-danger">{{ errors.name[0] }}</small>                  
                                  </div>
                                </div>   
                                       <div class="col-6"> 
                                          <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="contact_no" v-model="fields.contact_no"
                                                    placeholder="Product Contact" autocomplete="off" />
                                                    <label for="product_contact_no">Party Contact No</label>
                                                  <small v-if="errors.contact_no" class="text-danger">{{ errors.contact_no[0] }}</small>                  
                                  </div> 
                                </div>

                                   <div class="col-12">
                                        <div class="form-group has-float-label  has-required"
                                                            style="margin-bottom: 0px">
                                                            <textarea class="form-control" rows="2"
                                                                id="address"
                                                                v-model="fields.address"></textarea>
                                                            <label for="address">Address</label>
                                                            <small v-if="errors.address" class="text-danger">{{ errors.address[0] }}</small>
                                                        </div>
                                                    </div>
                                               </div>
                                           </div>
                                      </div>
                                      <div class="modal-footer">
                                      <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                      </div>
                </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: Add Modal -->

     <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.name}}?</v-card-title>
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
   
    </div>
</template>
<script>
export default {
    name: "mrBuyerNotifyParty",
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
                mr_buyer_id:"",
                country_id:"",
                name: "",
                address: "",
                contact_no:"",
            },
            countryList: [],
            buyersList:[],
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
                    text: "Party Name",
                    value: "name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Party Contact No",
                    value: "contact_no",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Party Address",
                    value: "address",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Country",
                    value: "cnt_name",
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
        this.tableData = this.attributes.mrBuyerNotifyParty;
        this.countryList = this.attributes.countries;
        this.buyersList = this.attributes.buyers;
        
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
            return item.BuyerNotifyParty_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
      
        addBuyerNotifyParty()
        {
            this.fields= {
                mr_buyer_id:"",
                country_id:"",
                name: "",
                address: "",
                contact_no:"",
            };
            this.errors = {
            mr_buyer_id:[],
            country_id:[],
            name:[],
            address:[],
            contact_no:[],
            };
            this.modalType = 'Add';
            this.modalTitle = `Buyer Notify Party`;
            this.dialog = true;
            this.dialog = true;
        },
         deleteBuyerNotifyParty(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.name = data.name;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/merch/setup/buyer_notify_party/'+this.fields.id)

                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                             this.dialogDelete = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
          editItem(data, k){

            this.fields = {
                id: data.id,
                mr_buyer_id: parseInt(data.mr_buyer_id),
                country_id: parseInt(data.country_id),
                name: data.name,
                address: data.address,
                contact_no: data.contact_no,
                index: k,
            };

            this.errors = {
                mr_buyer_id:[],
                country_id:[],
                name:[],
                address:[],
                contact_no:[],
                };

            this.modalType = 'Edit';
            this.modalTitle = 'Edit Buyer Notify Party';
            this.dialog = true;

        },
        update(){
        
            try{
                axios.put('/merch/setup/buyer_notify_party/'+this.fields.id, this.fields)
                     .then(response => {

                        var k = this.fields.index;
                        if(response.data.status === true){
                            console.log(response.data);
                            this.filteredData[k].name = response.data.value.name;
                            this.filteredData[k].address = response.data.value.address;
                            this.filteredData[k].contact_no = response.data.value.contact_no;
                            this.filteredData[k].mr_buyer_id = response.data.value.mr_buyer_id;
                            this.filteredData[k].country_id = response.data.value.country_id;
                            this.filteredData[k].b_name = response.data.value.b_name;
                            this.filteredData[k].cnt_name = response.data.value.cnt_name;
                            
                            this.fields={
                               mr_buyer_id:"",
                               country_id:"",
                               name: "",
                               address: "",
                               contact_no:"",
                                        };
                            this.dialog= false;
                        }
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },
        save()
        {
            this.errors = {
                mr_buyer_id:[],
                country_id:[],
                name:[],
                address:[],
                contact_no:[],
                };

            if(!this.fields.mr_buyer_id && !this.fields.country_id && !this.fields.name && !this.fields.address && !this.fields.contact_no ){
                   this.errors[`mr_buyer_id`] = ["The buyer field is required"];
                   this.errors[`country_id`] = ["The country field is required"];
                   this.errors[`name`] = ["The name field is required"];
                   this.errors[`address`] = ["The address field is required"];
                   this.errors[`contact_no`] = ["The contact no field is required"];
                }
            else{
                  axios.post("/merch/setup/buyer_notify_party",this.fields)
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