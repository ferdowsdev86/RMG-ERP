<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addUnitSetup"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Unit Wise Setup List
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
                                    <a  class='btn btn-xs btn-info text-white' @click="editUnitSetup(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a  class='btn btn-xs btn-danger text-white' @click="deleteUnitSetup(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                 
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
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.epb_regn}}?</v-card-title>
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

            <!-- Start :: Add Edit Modal -->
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
								      <div class="row" v-if="modalType == 'Add'" >
                                        <div class="col-12" >
                                                    <div class="form-group has-float-label has-required"
                                                        style="margin-bottom: 0px">
                                                            <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id" id="unit">
                                                        </v-select>
                                                        <label for="unit">Unit</label>
                                                    </div>
                                        </div>
                                        <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="epb_regn" v-model="fields.epb_regn"
                                                    placeholder="EPB REGN" autocomplete="off" />
                                                    <label for="epb_regn">EPB REGN</label>
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="bgmea_reg_no" v-model="fields.bgmea_reg_no"
                                                    placeholder="BGMEA REG No" autocomplete="off" />
                                                    <label for="bgmea_reg_no">BGMEA REG No</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="bin_no" v-model="fields.bin_no"
                                                    placeholder="Bin No" autocomplete="off" />
                                                    <label for="bin_no">Bin No</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="rex_no" v-model="fields.rex_no"
                                                    placeholder="Rex No" autocomplete="off" />
                                                    <label for="rex_no">Rex No</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label "
                                                style="margin-bottom: 0px">
                                                <input type="date" class="form-control"
                                                    id="rex_date" v-model="fields.rex_date"
                                                    placeholder="Rex Date" autocomplete="off" />
                                                    <label for="rex_date">Rex Date</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label "
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="irc_no" v-model="fields.irc_no"
                                                    placeholder="IRC No" autocomplete="off" />
                                                    <label for="irc_no">IRC No</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label "
                                                style="margin-bottom: 0px">
                                                <input type="date" class="form-control"
                                                    id="irc_date" v-model="fields.irc_date"
                                                    placeholder="IRC Date" autocomplete="off" />
                                                    <label for="irc_date">IRC Date</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label "
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="IRC Renewal" v-model="fields.lrc_renewal"
                                                    placeholder="IRC Renewal" autocomplete="off" />
                                                    <label for="lrc_renewal">IRC Renewal</label>
                                               
                                         </div> 
                                    </div>
                                </div>
                                        <div class="row" v-if="modalType == 'Update'">
                                            
                                                <div class="col-6" >
                                                    <div class="form-group has-float-label has-required"
                                                        style="margin-bottom: 0px">
                                                            <v-select v-model="fieldsEdit.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id" id="unit">
                                                        </v-select>
                                                        <label for="unit">Unit</label>
                                                    </div>
                                        </div>
                                        <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="epb_regn" v-model="fieldsEdit.epb_regn"
                                                    placeholder="EPB REGN" autocomplete="off" />
                                                    <label for="epb_regn">EPB REGN</label>

                                                    
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="bgmea_reg_no" v-model="fieldsEdit.bgmea_reg_no"
                                                    placeholder="BGMEA REG No" autocomplete="off" />
                                                    <label for="bgmea_reg_no">BGMEA REG No</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="bin_no" v-model="fieldsEdit.bin_no"
                                                    placeholder="Bin No" autocomplete="off" />
                                                    <label for="bin_no">Bin No</label>
                                               
                                         </div> 
                                    </div>

                                    <div class="col-6" >
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="rex_no" v-model="fieldsEdit.rex_no"
                                                    placeholder="Rex No" autocomplete="off" />
                                                    <label for="rex_no">Rex No</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label"
                                                style="margin-bottom: 0px">
                                                <input type="date" class="form-control"
                                                    id="rex_date" v-model="fieldsEdit.rex_date"
                                                    placeholder="Rex Date" autocomplete="off" />
                                                    <label for="rex_date">Rex Date</label>
                                               
                                         </div> 
                                    </div>

                                    <div class="col-6" >
                                            <div class="form-group has-float-label "
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="irc_no" v-model="fieldsEdit.irc_no"
                                                    placeholder="IRC No" autocomplete="off" />
                                                    <label for="irc_no">IRC No</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label "
                                                style="margin-bottom: 0px">
                                                <input type="date" class="form-control"
                                                    id="irc_date" v-model="fieldsEdit.irc_date"
                                                    placeholder="IRC Date" autocomplete="off" />
                                                    <label for="irc_date">IRC Date</label>
                                               
                                         </div> 
                                    </div>
                                    <div class="col-6" >
                                            <div class="form-group has-float-label "
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="IRC Renewal" v-model="fieldsEdit.lrc_renewal"
                                                    placeholder="IRC Renewal" autocomplete="off" />
                                                    <label for="lrc_renewal">IRC Renewal</label>
                                               
                                         </div> 
                                    </div>

                                            </div>
                                        
                                    </div>
                                </div>
                                <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()"> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                </div>
                                       </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: Add Edit Modal -->
        </div>
   
    </div>
</template>
<script>
export default {
    name: "shippingDocument",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            bankModal: false,
            tags:[],
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields: {
                unit_id:'',
                epb_regn:'',
                bgmea_reg_no:'',
                bin_no:'',
                rex_no:'',
                rex_date:'',
                irc_no :'',
                irc_date:'',
                lrc_renewal:''
            },
             fieldsEdit:{
                unit_id:'',
                epb_regn:'',
                bgmea_reg_no:'',
                bin_no:'',
                rex_no:'',
                rex_date:'',
                irc_no :'',
                irc_date:'',
                lrc_renewal:''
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
                    text: "Unit",
                    value: "unit.hr_unit_short_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "EPB REGN",
                    value: "epb_regn",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "BGMEA REG NO",
                    value: "bgmea_reg_no",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Bin NO",
                    value: "bin_no",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Rex NO",
                    value: "rex_no",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Rex Date",
                    value: "rex_date",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "IRC NO",
                    value: "irc_no",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "IRC Date",
                    value: "irc_date",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "IRC renewal",
                    value: "lrc_renewal",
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
            unitList: [],
            errors:{}
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.unitSetup;
        this.unitList = this.attributes.unit;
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
            return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
        addUnitSetup()
        {
            this. fields={
                unit_id:'',
                epb_regn:'',
                bgmea_reg_no:'',
                bin_no:'',
                rex_no:'',
                rex_date:'',
                irc_no :'',
                irc_date:'',
                lrc_renewal:''
            },
          
            this.modalType = 'Add';
            this.modalTitle = `Add Unit Wise Setup`;
            this.dialog = true;
        },
        deleteUnitSetup(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.epb_regn = data.epb_regn;
            this.fieldsEdit.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/commercial/setup/unit_setup/'+this.fieldsEdit.id)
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

        addShippingDocumentRow()
        {
            this.fields.document.push({documents_address:''});
        },
        removeShippingDocumentRow(index)
        {
            if (this.fields.document.length !== 1) {
                this.fields.document.splice(index, 1);
            }
        },

      

          editUnitSetup(data, k){
            this.fieldsEdit.id = data.id;
           
            this.fieldsEdit.unit_id = parseInt(data.unit_id);
            this.fieldsEdit.epb_regn = data.epb_regn;
            this.fieldsEdit.bgmea_reg_no = data.bgmea_reg_no;
            this.fieldsEdit.bin_no = data.bin_no;
            this.fieldsEdit.rex_no = data.rex_no;
            this.fieldsEdit.rex_date = data.rex_date;
            this.fieldsEdit.irc_no = data.irc_no;
            this.fieldsEdit.irc_date = data.irc_date;
            this.fieldsEdit.lrc_renewal = data.lrc_renewal;
            this.fieldsEdit.index = k;
            this.modalType = 'Update';
            this.modalTitle = `Edit Unit Wise Setup`;
            this.dialog = true;
        },


        update(){
            console.log(this.fieldsEdit);
            try{
                axios.patch('/commercial/setup/unit_setup/'+this.fieldsEdit.id, this.fieldsEdit)
                     .then(response => {
                          if(response.data.status === true)
                          {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].unit_id = response.data.value.unit_id;
                            this.filteredData[k].epb_regn = response.data.value.epb_regn;
                            this.filteredData[k].bgmea_reg_no  = response.data.value.bgmea_reg_no;
                            this.filteredData[k].bin_no  = response.data.value.bin_no ;
                            this.filteredData[k].rex_no  = response.data.value.rex_no;
                            this.filteredData[k].rex_date  = response.data.value.rex_date ;
                            this.filteredData[k].irc_no  = response.data.value.irc_no ;
                            this.filteredData[k].irc_date  = response.data.value.irc_date;
                            this.filteredData[k].lrc_renewal  = response.data.value.lrc_renewal;
                          
                            this.fieldsEdit={
                                unit_id: '',
                                epb_regn:'',
                                bgmea_reg_no:'',
                                bin_no:'',
                                rex_no:'',
                                rex_date:'',
                                irc_no :'',
                                irc_date:'',
                                lrc_renewal:''
                            };
                          }
                       this.dialog= false;
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },

     
        
        save()
        {
            axios.post("/commercial/setup/unit_setup",this.fields)
                   .then((response) => {
                        if(response.data.status === true)
                        {
                          
                              this.filteredData.unshift(response.data.value);
                          
                            this.fields= {
                                unit_id:'',
                                epb_regn:'',
                                bgmea_reg_no:'',
                                bin_no:'',
                                rex_no:'',
                                rex_date:'',
                                irc_no :'',
                                irc_date:'',
                                lrc_renewal:''
                                        };
                         
                            this.dialog = false; 
                        }
                        
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');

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