<template>
        <div class="row">
            <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Supplier</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_name" placeholder="Enter Supplier Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="supplier_name" > Supplier Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_address" placeholder="Enter Supplier Address" class="form-control" v-model="fields.address" autocomplete="off" required/>
                                  <label for="supplier_address" > Supplier Address </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_phone" placeholder="Enter Phone No" class="form-control" v-model="fields.phone" autocomplete="off" required/>
                                  <label for="supplier_phone" > Supplier Phone </label>
                                </div>
                                <div class="form-group has-float-label">
                                  <input type="text" id="supplier_email" placeholder="Enter Email" class="form-control" v-model="fields.email" autocomplete="off" />
                                  <label for="supplier_email" > Supplier Email </label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.sup_type" :options="types" label="type"  placeholder="Select Type">
                                        <template>
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ types}}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                    <label for="supplierType" >Supplier Type</label>
                                </div>
                                
                              </div>
                              
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-outline-success" @click="save" >
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>                                 
                        
                    </div>
                </div>
            </div>
            <div class="col-sm-7">
                <div class="panel panel-info">
                    <v-app>
                            <v-main>
                                <!-- <v-container> -->
                                        <v-row>
                                            <v-col>
                                                <!-- <v-card> -->
                                                    
                                                    <div class="panel-heading">
                                                        <v-card-title class="custom-header">
                                                            Supplier List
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

                                                        <template v-slot:header.sup_name="{ header }">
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
                                                                label="Enter the search term"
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

                                                        <template v-slot:header.phone="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterPhoneInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterPhoneInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterPhoneInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>
                                                        <template v-slot:header.sup_type="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterTypeInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 200px">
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
                                                                <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editBuyerAddress(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                                <a  class='btn btn-xs btn-danger text-white' @click="deleteBuyerAddress(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>  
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
                <!-- <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.address}}?</v-card-title>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog> -->
                <!-- delete modal -->
                
            </div>
        </div><!-- /.page-content -->
</template>
<script>
export default {
    name: "Supplier",
    data() {
        return {
            filterNameInput: '',
            filterPhoneInput: '',
            filterTypeInput: '',
            dialogDelete: false,
            dialog: false,
            fields:{
                name:"",
                address:"",
                sup_type:"",
                phone:"",
                email:""
            },
            types:['Foreign','Local'],
            fieldsEdit:{
                name:"",
                address:"",
                sup_type:"",
                phone:"",
                email:""
            },
            search:"",
            headers: [
                {
                    text: 'SL',
                    align: 'center',
                    sortable: false,
                    value: 'index',
                    width: '7%',
                    divider: true,
                    class: 'custom-header'

                },
                { text: 'Name', value: 'sup_name', align: 'center', width: '20%',filterable: true ,divider: true},
                { text: 'Address', value: 'sup_address', align: 'center', width: '23%',filterable: true ,divider: true},
                { text: 'Phone', value: 'phone', align: 'center', width: '25%',filterable: true ,divider: true},
                { text: 'Email', value: 'email', align: 'center', width: '25%',filterable: true ,divider: true},
                { text: 'Supplier Type', value: 'sup_type', align: 'center', width: '25%',filterable: true ,divider: true},
                // { text: 'Actions', value: 'actions',width: '25%',align: 'center', sortable: false ,divider: true},
                
                
                
            ],
            tableData:[]
        };
    },
    
    props: ['dbdata'],
    mounted() {
        // console.log('hi');
    },
    created() {
            this.tableData = this.dbdata;
            // console.log(this.tableData);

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
            return item.sup_name.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterPhone(item) {
            return item.phone.toLowerCase().includes(this.filterPhoneInput.toLowerCase());
        },
        filterType(item) {
            return item.sup_type.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
        
        save(){
            
            try{
                axios.post('/store/setup/supplier', this.fields)
               
                .then(response => {
                      //  console.log(response.data);
                        if(response.data.type === 'success'){
                            this.filteredData.unshift(response.data.value)
                            this.fields={
                                name:"",
                                address:"",
                                sup_type:"",
                                phone:"",
                                email:""
                            };
                            
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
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
        // deleteBuyerAddress(data, k){

        //     this.dialogDelete = true
        //     this.fieldsEdit.id = data.id;
        //     this.fieldsEdit.address = data.address;
        //     this.fieldsEdit.index = k;
        // },
        
        
        // deleteConfirm(){
        //     try{
        //         axios.delete('/commercial/setup/buyer_address/'+this.fieldsEdit.id)
               
        //         .then(response => {
        //                 if(response.data.type === 'success'){
        //                     var k = this.fieldsEdit.index;
        //                     this.filteredData.splice(k, 1);
        //                      this.dialogDelete = false;
        //                 }
                        
        //                 $.notify(response.data.message, response.data.type);
        //             })
        //     } catch (e){
        //         console.log(e)
        //     }
        // }
        
    }
};
</script>


<style>


</style>