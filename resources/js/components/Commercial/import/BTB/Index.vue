<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addBTB"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>

                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
            <div class="modal-dialog modal-lg right-modal-width" role="document" > 
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 20px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-6 pt-4">
                                            <div class="row">
                                               
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.file_id" :filterable="false" @input="getFileData" :options="files" label="file_no" :reduce="file=>file.id" @search="onSearch" id="file_no" placeholder="type to search file ...">
                                                    </v-select>
                                                    <label for="file_no" >File No.</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.lc_status" :options="lcStatus" label="value" :reduce="status=>status.key" placeholder="Select L/C Status">

                                                    </v-select>
                                                    <label for="file_no" >L/C Status</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <input type="text" id="bank" class="form-control" v-model="fields.bank" autocomplete="off" />
                                                    <label for="bank">Bank</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.item" :options="items" label="item_name" :reduce="item=>item.item_id" @input="getItemData()" placeholder="Select Item">

                                                    </v-select>
                                                    <label for="file_no" >Item</label>
                                                </div>
                                                
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.mr_supplier_id" @input="setSupllierData()" :options="suppliers" label="supplier_name" :reduce="supplier=>supplier.supplier_id" placeholder="Select Item">

                                                    </v-select>
                                                    <label for="mr_supplier_id" >Supplier</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <input type="text" id="lc_number" class="form-control" v-model="fields.lc_number" autocomplete="off" />
                                                    <label for="lc_number" >L/C number</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <input type="text" id="lc_date" class="form-control" v-model="fields.lc_date" autocomplete="off" />
                                                    <label for="lc_date" >L/C Date</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.lc_currency" :options="lc_currencies" id="lc_currency">
                                                    </v-select>
                                                    <label for="file_no" >Payment By</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <input type="text" id="lc_period" class="form-control" v-model="fields.lc_period" autocomplete="off" />
                                                    <label for="lc_period" >Period</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.from_date_id" :options="attributes.btb_from_dates" label="name" :reduce="from_date=>from_date.id">

                                                    </v-select>
                                                    <label for="from_date_id" >From th date of</label>
                                                </div>
                                                 <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.interest_type" :options="lc_interest" label="value" :reduce="interest=>interest.key" id="interest_type">
                                                    </v-select>
                                                    <label for="interest_type" >Interest</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <v-select v-model="fields.lc_type_id" :options="attributes.lc_types" label="lc_type_name" :reduce="lc_type=>lc_type.id">

                                                    </v-select>
                                                    <label for="lc_type_id" >L/C Type</label>
                                                </div>
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <input type="text" id="supplier_period" class="form-control" v-model="fields.supplier_period" autocomplete="off" />
                                                    <label for="supplier_period" >Supplier Period</label>
                                                </div>
                                                
                                                <div class="form-group col-md-6 has-float-label">
                                                    <input type="text" id="bbk_referense_no" class="form-control" v-model="fields.bbk_referense_no" autocomplete="off" />
                                                    <label for="bbk_referense_no" >BBK Ref. No.</label>
                                                </div>
                                                <div class="form-group col-md-12 has-float-label">
                                                    <input type="text" id="remarks" class="form-control" v-model="fields.remarks" autocomplete="off" />
                                                    <label for="remarks" >Remarks</label>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6 has-float-label">
                                                    <input type="text" id="cancel_amount"  class="form-control" v-model="fields.cancel_amount" autocomplete="off" />
                                                    <label for="cancel_amount" >Cancel Amount</label>
                                                </div>
                                                <div class="form-group col-md-6 has-float-label">
                                                    <input type="date" id="cancel_date"  class="form-control" v-model="fields.cancel_date" autocomplete="off" />
                                                    <label for="cancel_date" >Cancel Date</label>
                                                </div>
                                                <div class="form-group col-md-6 has-float-label">
                                                    <input type="date" id="close_date"  class="form-control" v-model="fields.close_date" autocomplete="off" />
                                                    <label for="close_date" >File Close Date</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 pt-4">
                                            <div class="row">
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <label for="lc_open_charge" >LC Open Charge USD</label>
                                                    <input type="text" id="lc_open_charge" class="form-control text-right" v-model="fields.lc_open_charge" autocomplete="off" />
                                                </div>
                                            
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <label for="stamp_charge" >Stamp Charge BDT</label>
                                                    <input type="text" id="stamp_charge" class="form-control text-right" v-model="fields.stamp_charge" autocomplete="off" />
                                                </div>
                                            
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <label for="credit_report_charge" >Credit Report Charge USD</label>
                                                    <input type="text" id="credit_report_charge" class="form-control text-right" v-model="fields.credit_report_charge" autocomplete="off" />
                                                </div>
                                            
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <label for="vat_on_credit_report_charge" >Vat on Credit Charge BDT</label>
                                                    <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                                </div>
                                            
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <label for="lc_clause_charge" >LC Clause Charge BDT</label>
                                                    <input type="text" id="lc_clause_charge" class="form-control text-right" v-model="fields.lc_clause_charge" autocomplete="off" />
                                                </div>
                                            
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <label for="dc_amendment_charge" >DC Amendment Charge</label>
                                                    <input type="text" id="dc_amendment_charge" class="form-control text-right" v-model="fields.dc_amendment_charge" autocomplete="off" />
                                                </div>
                                        
                                                <div class="form-group col-md-6 has-required has-float-label">
                                                    <label for="minimum_charge" >Minimum Charge</label>
                                                    <input type="text" id="minimum_charge" class="form-control text-right" v-model="fields.minimum_charge" autocomplete="off" />
                                                </div>
                                            </div>


                                            <div class="row px-3 table-responsive" style="padding-bottom:50px;">
                                                <table class="table table-hover table-sm table-bordered" id="amendment_section">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">
                                                                <button type="button"
                                                                class="btn btn-xs btn-outline-success"
                                                                @click="addMoreChild"
                                                                data-toggle="tooltip"
                                                                data-placement="top"
                                                                title=""
                                                                data-original-title="Add More"
                                                                >
                                                                <i class="ace-icon fa fa-plus"></i>
                                                                </button>
                                                            </th>
                                                            <th class="text-center">Amendment No</th>
                                                            <th class="text-center">Amendment Date</th>
                                                            <th class="text-center">TOT L/C Amount</th>
                                                            <th class="text-center">Increase/Decrease</th>
                                                            <th class="text-center">{{ fields.btb_child[0].amend_reason }} Amount</th>
                                                            <th class="text-center">Exchange Rate</th>
                                                            <th class="text-center">Credit Report</th>
                                                            <th class="text-center">Currency</th>
                                                            <th class="text-center">Marine Cover No.</th>
                                                            <th class="text-center">Marine Cover Date</th>
                                                            <th class="text-center">LCA No.</th>
                                                            <th class="text-center">Last Shipment Date</th>
                                                            <th class="text-center">Expiry Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr  v-for="(btb_child,i) in fields.btb_child" :key="i">
                                                            <td>
                                                                <button type="button" v-if="i !== 0"  data-toggle="tooltip"
                                                                data-placement="top"
                                                                title=""
                                                                data-original-title="Remove" class="btn btn-xs btn-outline-danger" @click="removeChild(i)">
                                                                <i class="ace-icon fa fa-trash"> </i>
                                                                </button>
                                                            </td>
                                                            <td>
                                                                <input type="hidden" v-model="btb_child.id" class="form-control" />
                                                                <input type="hidden" v-model="btb_child.btb_master_id" class="form-control" />
                                                                <input type="text" v-model="btb_child.amend_no" class="form-control wd100" />
                                                            </td>
                                                            <td>
                                                                <input type="date" v-model="btb_child.amend_date" class="form-control" />
                                                            </td>
                                                            <td>
                                                                <input type="text" v-model="btb_child.amend_value" @focus="showPIList(i)" ref="amend_value" class="form-control wd100 text-right" />
                                                            </td>
                                                            <td>
                                                                <v-select v-model="btb_child.amend_reason" :options="amend_reason" style="width:130px;">

                                                                </v-select>
                                                            </td>
                                                            <td>
                                                                <input type="text" v-model="btb_child.value" @keyup="calculateTotalValue()" class="form-control wd100 text-right" />
                                                            </td>
                                                            <td>
                                                                <input type="text" v-model="btb_child.exchange_rate" class="form-control wd100" />
                                                            </td>
                                                            <td>
                                                                <v-select v-model="btb_child.credit_report" :options="credit_report" class="wd100">

                                                                </v-select>
                                                            </td>
                                                            <td>
                                                                <v-select v-model="btb_child.currency_id" :options="amend_currencies"  label="currency_name" :reduce="currency=>currency.id" placeholder="Select Currency" class="wd100">

                                                                </v-select>
                                                            </td>
                                                            <td>
                                                                <input type="text" v-model="btb_child.marine_cover_no" class="form-control wd100" />
                                                            </td>
                                                            <td>
                                                                <input type="date" v-model="btb_child.marine_cover_date" class="form-control" />
                                                            </td>
                                                            <td>
                                                                <input type="text" v-model="btb_child.lca_no" class="form-control wd100" />
                                                            </td>
                                                            <td>
                                                                <input type="date" v-model="btb_child.last_ship_date" class="form-control" />
                                                            </td>
                                                            <td>
                                                                <input type="date" v-model="btb_child.expiry_date" class="form-control" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="5"></td>
                                                            <td><input type="text" v-model="fields.total" class="form-control wd100 text-right" readonly /></td>
                                                            <td colspan="8"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button> 
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"><i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <div id="splTrack-modal" v-if="pi_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title text-white">PI List</h4>
                        <a data-toggle="tooltip"
                            data-dismiss="modal"
                            data-placement="top"
                            title=""
                            data-original-title="Back"
                            class="btn btn-danger btn-sm"
                            @click="pi_dialog = false"><i class="fa fa-window-close"></i></a>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <template  v-if="fields.mr_supplier_id">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th class="text-center">PI No.</th>
                                            <th class="text-center">PI Value</th>
                                            <th class="text-center">PI Qty</th>
                                            <th class="text-center">PI Date</th>
                                            <th class="text-center">PI Expiry Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="pi_list.length === 0">
                                            <tr colspan="6" class="text-center text-danger">No PI Data Found</tr>
                                        </template>
                                        <template v-else>
                                            <tr v-for="(pi,index) in pi_list" :key="index">
                                                <td class="text-center cursor-pointer" @click="selectPI(pi,index)">{{ index+1 }}</td>
                                                <td class="text-center cursor-pointer" @click="selectPI(pi,index)">{{ pi.pi_no }}</td>
                                                <td class="text-center cursor-pointer" @click="selectPI(pi,index)">{{ pi.pi_value }}</td>
                                                <td class="text-center cursor-pointer" @click="selectPI(pi,index)">{{ pi.pi_qty }}</td>
                                                <td class="text-center cursor-pointer" @click="selectPI(pi,index)">{{ pi.pi_date }}</td>
                                                <td class="text-center cursor-pointer" @click="selectPI(pi,index)">{{ pi.pi_expiry_date }}</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center">Are you sure you want to delete?</v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
    </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "BTB",
    data() {
        return {
            dialogDelete: false,
            dialog: false,
            pi_dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields:{
                id:"",
                file_id:"",
                lc_status:"Foreign",
                bank:"",
                bank_id:"",
                lc_number:"",
                lc_date:"",
                item:"",
                mr_supplier_id:"",
                lc_currency:'USD',
                lc_period:"",
                from_date_id:"",
                interest_type:2,
                lc_type_id:"",
                supplier_period:"",
                remarks:"",
                bbk_referense_no:"",
                cancel_amount:"",
                cancel_date:"",
                close_date:"",
                btb_child:[{
                    id:'',btb_master_id:'',pi_id:'',amend_no:'',amend_date:'',amend_value:'',amend_reason:'',
                    value:"",exchange_rate:"",credit_report:"",currency_id:"",marine_cover_no:"",
                    marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:""
                    }],
                total:"",
                lc_open_charge:"",
                stamp_charge:"",
                credit_report_charge:"",
                vat_on_credit_report_charge:"",
                lc_clause_charge:"",
                dc_amendment_charge:"",
                minimum_charge:""
            },
            files:[],
            lc_currencies:['USD','BDT'],
            lc_interest:[{'key':1,'value':'With Interest'},{'key':2,'value':'Without Interest'}],
            lcStatus:[{'key':'Local','value':'Local L/C'},{'key':'Foreign','value':'Foreign L/C'}],
            selectdFileData:[],
            amend_reason:['New','Increase','Decrease','Others'],
            credit_report:['Yes','No'],
            items:[],
            suppliers:[],
            pi_list:[],
            amend_currencies:[],
            amend_index:0,
            errors:{}
        };
    },
    props: ['attributes'],
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();
        // this.fields.lc_currency = "USD";
        
    },
    created() {
        //this.tableData = this.teams;
        this.amend_currencies = this.attributes.currencies;
    },
    computed: {

    },

    methods: {

        addBTB(){
            
            this.fields = {
                id:"",
                file_id:"",
                lc_status:"Foreign",
                bank:"",
                bank_id:"",
                lc_number:"",
                lc_date:"",
                item:"",
                mr_supplier_id:"",
                lc_currency:'USD',
                lc_period:"",
                from_date_id:"",
                interest_type:2,
                lc_type_id:"",
                supplier_period:"",
                remarks:"",
                bbk_referense_no:"",
                cancel_amount:"",
                cancel_date:"",
                close_date:"",
                btb_child:[{
                    id:'',btb_master_id:'',pi_id:'',amend_no:'',amend_date:'',amend_value:'',amend_reason:'',
                    value:"",exchange_rate:"",credit_report:"",currency_id:"",marine_cover_no:"",
                    marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:""
                    }],
                total:"",
                lc_open_charge:"",
                stamp_charge:"",
                credit_report_charge:"",
                vat_on_credit_report_charge:"",
                lc_clause_charge:"",
                dc_amendment_charge:"",
                minimum_charge:""
                
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `BTB ENTRY`;
            if(this.attributes.btb_from_dates.length > 0) {
                this.fields.from_date_id = this.attributes.btb_from_dates[0].id;
            }
            if(this.attributes.lc_types.length > 0) {
                this.fields.lc_type_id = this.attributes.lc_types[0].id;
            }
            this.amend_index = 0;
        },


        addMoreChild()
        {
            this.fields.btb_child.push({id:'',btb_master_id:'',pi_id:'',amend_no:'',amend_date:'',amend_value:'',amend_reason:'',
                    value:"",exchange_rate:"",credit_report:"",currency_id:"",marine_cover_no:"",
                    marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:""});
        },
        removeChild(index)
        {
            if (this.fields.btb_child.length !== 1) {
                this.fields.btb_child.splice(index, 1);
            }
        },

        deleteConfirm(){
            try{
                // axios.delete('/merch/setup/team/'+this.fields.id)
                // .then(response => {
                //         if(response.data.status === 'success'){
                //             var k = this.fields.index;
                //             this.filteredData.splice(k, 1);
                //             this.dialogDelete = false;
                //         }
                //         $.notify(response.data.msg, response.data.status);
                //     })
            } catch (e){
                console.log(e)
            }
        },
        calculateTotalValue()
        {
            let sum_value = 0;
            Object.values(this.fields.btb_child).forEach((item) => {
                sum_value += item.value ? parseFloat(item.value) : 0;
            });
            this.fields.total = sum_value;
        },
        onSearch(search, loading){
            if(search.length) {
                loading(true);
                axios.get(`/commercial/import/btb/file_list/${search}`)
                .then(response => {
                    this.files = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        getFileData()
        {
     
            this.fields.lc_status= "Foreign";
            this.fields.bank="";
            this.fields.bank_id="";
            this.fields.lc_number="";
            this.fields.lc_date="";
            this.fields.item="";
            this.fields.mr_supplier_id="";
            this.fields.lc_currency='USD',
            this.fields.lc_period="";
            this.fields.from_date_id="";
            this.fields.interest_type=2,
            this.fields.lc_type_id="";
            this.fields.supplier_period="";
            this.fields.remarks="";
            this.fields.bbk_referense_no="";
            this.fields.cancel_amount="";
            this.fields.cancel_date="";
            this.fields.close_date="";
            this.fields.btb_child=[{
                id:'',btb_master_id:'',pi_id:'',amend_no:'',amend_date:'',amend_value:'',amend_reason:'',
                value:"",exchange_rate:"",credit_report:"",currency_id:"",marine_cover_no:"",
                marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:""
                }];
            this.fields.total="";
            this.fields.lc_open_charge="";
            this.fields.stamp_charge="";
            this.fields.credit_report_charge="";
            this.fields.vat_on_credit_report_charge="";
            this.fields.lc_clause_charge="";
            this.fields.dc_amendment_charge="";
            this.fields.minimum_charge="";
            if(this.attributes.btb_from_dates.length > 0) {
                this.fields.from_date_id = this.attributes.btb_from_dates[0].id;
            }
            if(this.attributes.lc_types.length > 0) {
                this.fields.lc_type_id = this.attributes.lc_types[0].id;
            }
            
            this.items = [];
            this.suppliers = [];
            this.pi_list = [];
            this.amend_index = 0;

            axios.get(`/commercial/import/btb/file_information/${this.fields.file_id}`)
                .then(response => {
                    this.selectdFileData = response.data;
                    this.fields.bank_id = response.data.bank_id;
                    this.fields.bank = response.data.bank_name;
                    this.items = response.data.item_list;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },
        getItemData(){
            this.suppliers = this.items.filter((item) => {
                return parseInt(item.item_id) == parseInt(this.fields.item)
            })[0].supplier_list;
            console.log(this.suppliers);
        },
        setSupllierData()
        {
            let supplier = this.suppliers.filter((supplier) => {
                return parseInt(supplier.supplier_id) == parseInt(this.fields.mr_supplier_id)
            })[0];
            this.fields.lc_number = supplier.lc_no;
            this.fields.lc_date = supplier.lc_date;
            this.fields.lc_period  = supplier.tenor_day;
            this.pi_list = supplier.pi_list;
            
        },
        showPIList(index)
        {
            if(this.fields.mr_supplier_id)
            {
                if(this.fields.btb_child[index].amend_value == '')
                {
                    this.pi_dialog = true;
                    this.amend_index = index;
                }
            }else{
                $.notify('Please select supplier','error');
            }
        },
        selectPI(pi,index)
        {
            this.fields.btb_child[this.amend_index].pi_id = pi.pi_id;
            this.fields.btb_child[this.amend_index].amend_value = pi.pi_value;
            this.fields.btb_child[this.amend_index].last_ship_date = pi.pi_date;
            this.fields.btb_child[this.amend_index].expiry_date = pi.pi_expiry_date;
            this.pi_dialog = false;
        },
        save(){
            axios.post('btb/store',this.fields)
            .then(res => {
                if(res.data.status === true)
                {
                    
                }else{
                    this.errors = res.data.errors;
                }
            })
            .catch(err=>{
                console.log(err);
            });
        }
    }
};
</script>

<style scoped>
.wd100{width: 100px !important;}
.form-control{
    height: 40px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
    height: 20px !important;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
}
.modal-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
}
#amendment_section td{
    vertical-align: middle !important;
}
#amendment_section th,#charge_section td{
    vertical-align: baseline !important;
}
.cancel_section{border: 1px solid #eee;}
.cursor-pointer{
    cursor: pointer;
}
</style>