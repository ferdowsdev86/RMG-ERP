<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                        <v-col>
                            <!-- <v-card> -->

                            <div class="panel-heading">
                            <v-card-title class="custom-header">
                                Bank Acceptance Entry List
                                <v-spacer></v-spacer>
                                <v-text-field
                                class="search-modify"
                                v-model="search"
                                append-icon="mdi-magnify"
                                label="Search"
                                single-line
                                hide-details
                                ></v-text-field>
                            </v-card-title>
                            </div>

                            <div class="panel-body" id="printArea">
                                <div class="col-md-12 report-header">
                                    <div style="text-align:center;width:100%;"><h5 style="margin:0;font-size:16px;"><b>Bank Acceptance Entry List</b></h5></div>
                                </div>
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" :class="tableClass ? 'v-data-table' : ''" class="elevation-2 table table-bordered masterTable">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }" class="hidden-print">
                                        <div class="btn-group">
                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                                                <i class="las la-cog action-icon-group"></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="editItem(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                </a>
                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="viewItem(item)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                </a>
                                                <a class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="deleteItem(item, tableData.indexOf(item))"><i class="fa fa-trash text-danger"></i> <span class="text-black">Delete</span>
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                </v-data-table>
                            </div>

                            <!-- </v-card> -->
                        </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div id="right_modal_item" v-if="bankAcceptanceModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="bankAcceptanceModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="form-group col-md-4 col-sm-4 has-required has-float-label">
                                            <v-select v-model="fields.bank_id" :filterable="false" @input="resetForm" :options="bankList" label="bank_name" :reduce="bank=>bank.id" @search="onSearchBank" id="bank_id" placeholder="type to search bank ...">
                                            </v-select>
                                            <label for="bank_id" >Bank</label>
                                            <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-4 col-sm-4 has-required has-float-label">
                                            <v-select v-model="fields.lc_number" :filterable="false" @input="getBillEntryList" :options="lcList" label="lc_number" :reduce="lc=>lc.lc_number" @search="onSearchLC" id="lc_number" placeholder="type to search lc number ...">
                                            </v-select>
                                            <label for="bank_id" >ILC Number</label>
                                            <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-fluid mt-3">
                                    <div class="row mx-1" style="overflow-y:scroll;">
                                        <table class="table table-bordered table-sm">
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th class="text-center">File NO.</th>
                                                    <th class="text-center">Supplier</th>
                                                    <th class="text-center">B/L Number</th>
                                                    <th class="text-center">B/L Date</th>
                                                    <th class="text-center">Value</th>
                                                    <th class="text-center">Check</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="billEntryList.length > 0">
                                                    <tr v-for="(bill,i) in billEntryList" :key="i">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            <input type="checkbox" name="" id="">
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr><td colspan="6" class="text-center">No Records</td></tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="container-fluid mt-3">
                                    <div class="row py-3">
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="lc_open_charge" >Bill Ex. Rec. Date</label>
                                            <input type="text" id="lc_open_charge" class="form-control text-right" v-model="fields.lc_open_charge" autocomplete="off" />
                                            <small v-if="errors.lc_open_charge" class="text-danger">{{ errors.lc_open_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="stamp_charge" >Discre. Date</label>
                                            <input type="text" id="stamp_charge" class="form-control text-right" v-model="fields.stamp_charge" autocomplete="off" />
                                            <small v-if="errors.stamp_charge" class="text-danger">{{ errors.stamp_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="credit_report_charge" >Discre. Acpt. Date</label>
                                            <input type="text" id="credit_report_charge" class="form-control text-right" v-model="fields.credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.credit_report_charge" class="text-danger">{{ errors.credit_report_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Acceptance Date</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="lc_open_charge" >Negotitation Date</label>
                                            <input type="text" id="lc_open_charge" class="form-control text-right" v-model="fields.lc_open_charge" autocomplete="off" />
                                            <small v-if="errors.lc_open_charge" class="text-danger">{{ errors.lc_open_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="stamp_charge" >Days</label>
                                            <input type="text" id="stamp_charge" class="form-control text-right" v-model="fields.stamp_charge" autocomplete="off" />
                                            <small v-if="errors.stamp_charge" class="text-danger">{{ errors.stamp_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="credit_report_charge" >Due Date</label>
                                            <input type="text" id="credit_report_charge" class="form-control text-right" v-model="fields.credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.credit_report_charge" class="text-danger">{{ errors.credit_report_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Exchange Rate</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Bank Bill</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Supplier Due Date</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Acceptance Comm</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <v-select v-model="fields.credit_report" :options="yes_no">

                                            </v-select>
                                            <label for="vat_on_credit_report_charge" >Bank FRD Receive</label>
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <v-select v-model="fields.credit_report" :options="yes_no">

                                            </v-select>
                                            <label for="vat_on_credit_report_charge" >Libor Rate Present</label>
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                    
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Libor Rate</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-4 col-sm-3 has-float-label">
                                            <v-select v-model="fields.credit_report" :options="yes_no">

                                            </v-select>
                                            <label for="vat_on_credit_report_charge" >Due Date Provided By Bank/Calculate</label>
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Mix Period</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-2 col-sm-3 has-float-label">
                                            <label for="vat_on_credit_report_charge" >Bill Ex Drawn By</label>
                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="bankAcceptanceModal = false"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"><i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"><h6 class="delete_title">Are you sure you want to delete <br> {{ fields.lc_number }}?</h6></v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <button text @click="dialogDelete = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                <button text @click="deleteConfirm" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
       
    </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "BankAcceptanceEntry",
    components: {
        
    },
    data() {
        return {
            filterLCNumberInput: "",
            dialogDelete: false,
            dialog: false,
            bankAcceptanceModal: false,
            modalType:'Add',
            modalTitle:'',
            viewModal:false,
            editModal:false,
            fields:{

            },
            yes_no:['Yes','No'],
            bankList:[],
            lcList:[],
            billEntryList:[],
            errors:{}
        };
    },
    props: ['attributes'],

    created() {

        
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
            }

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                return conditions.every((condition) => {
                    return condition(data);
                });
                });
            }

            return this.tableData;
        },
    },

    methods: {

        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        addItem(){
            this.modalType='Add',
            this.modalTitle='Bank Acceptance Entry Form',
            this.bankAcceptanceModal = true;
        },

        

        save(){
            axios.post('btb/store',this.fields)
            .then(res => {
                if(res.data.status === true)
                {
                    this.filteredData.unshift(res.data.value);
                    $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    this.dialog=false;
                }else{
                    this.errors = res.data.errors;
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },
        editItem(data, k)
        {
            try{
                axios.get('btb/edit/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.editData = response.data.data;
                            this.editIndex = k;
                            this.editModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },
        update(data)
        {   
            // axios.post('btb/update',data)
            // .then(res => {
            //     if(res.data.status === true)
            //     {
                    var k = this.editIndex;
                    this.filteredData[k].lc_date = data.value.lc_date;
                    this.filteredData[k].lc_status = data.value.lc_status;
                    this.filteredData[k].lc_currency = data.value.lc_currency;
                    this.filteredData[k].lc_period = data.value.lc_period;
                    this.filteredData[k].from_date_name = data.value.from_date_name;
                    this.filteredData[k].interest = data.value.interest;
                    this.filteredData[k].lc_type_name = data.value.lc_type_name;
                    this.filteredData[k].supplier_period = data.value.supplier_period;
                    this.filteredData[k].bbk_reference_no = data.value.bbk_reference_no;
                    this.filteredData[k].close_date = data.value.close_date;
                    this.editModal=false;
                    // $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    
                // }else{
                //     this.errors = res.data.errors;
                // }
            // })
            // .catch(err=>{
            //     console.log(err);
            // });
        },
        viewItem(data)
        {
            this.viewData = [];
            try{
                axios.get('btb/show/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.viewData = response.data.data;
                            this.viewModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },

        deleteItem(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.lc_number = data.lc_number;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('btb/delete/'+this.fields.id)
                .then(response => {
                        if(response.data.status === true){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                console.log(e)
            }
        },
        resetForm()
        {

        },
        onSearchBank(search, loading){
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
        onSearchLC(search, loading){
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
        getBillEntryList()
        {
     
            axios.get(`/commercial/import/btb/file_information/${this.fields.file_id}`)
                .then(response => {
                    if(response.data.bank_id)
                    {
                        this.selectdFileData = response.data;
                        this.fields.bank_id = response.data.bank_id;
                        this.fields.bank = response.data.bank_name;
                        this.suppliers = response.data.supplier_list;
                        this.supplier_dialog = true;
                    }else{
                        $.notify('No Data Found','error');
                    }
                    
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },
    }
};
</script>

<style scoped>
.report-header{display: none;}
.wd100{width: 100px !important;}
.form-control{
    height: 35px !important;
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
.font12{
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td{
    font-size: 12px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after
{
    display: none !important;
}
.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}
.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}
.bordered {
    border: 1px #ccc solid;
}
.floating-title {
  position: absolute;
  top: -13px;
  left: 15px;
  background: white;
  padding: 0px 5px 5px 5px;
  font-weight: 500;
}
.form-group{
    margin-bottom: 0px !important;
}
</style>
