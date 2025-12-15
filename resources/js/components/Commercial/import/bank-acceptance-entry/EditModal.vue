<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Bank Acceptance Edit Form
                    </h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 40px;">
                    <form id="sampleModal">
                        <div class="container-fluid">
                            <div class="row py-3">
                                 <table class="table table-bordered table-sm">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th class="text-center">File NO.</th>
                                            <th class="text-center">ILC No.</th>
                                            <th class="text-center">Bank</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">From The Date Of</th>
                                            <th class="text-center">Supplier</th>
                                            <th class="text-center">B/L Number</th>
                                            <th class="text-center">B/L Date</th>
                                            <th class="text-center">Delivery Date</th>
                                            <th class="text-center">Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(imp,i) in item.imports" :key="i">
                                            <td class="text-center">{{ item.file_no }}</td>
                                            <td class="text-center">{{ item.lc_number }}</td>
                                            <td class="text-center">{{ item.bank_name }}</td>
                                            <td class="text-center">{{ item.lc_type_name }}</td>
                                            <td class="text-center">{{ item.from_date }}</td>
                                            <td class="text-center">{{ item.sup_name }}</td>
                                            <td class="text-center">{{ imp.bl_no }}</td>
                                            <td class="text-center">{{ imp.bl_date }}</td>
                                            <td class="text-center">{{ imp.delivery }}</td>
                                            <td class="text-right">{{ imp.value }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right" colspan="9"><b>Total</b></td>
                                            <td class="text-right"><b>{{ item.value }}</b></td>
                                        </tr>
                                    </tbody>
                                 </table>
                            </div>
                            <div class="row py-3">
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="bill_ex_rec_date" >Bill Ex. Rec. Date</label>
                                        <input type="date" id="bill_ex_rec_date" class="form-control"  :disabled="Number(fields.from_date_id) !== 9"  @change="dueDate" v-model="fields.bill_ex_rec_date" autocomplete="off" />
                                        <small v-if="errors.bill_ex_rec_date" class="text-danger">{{ errors.bill_ex_rec_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="discre_date" >Discre. Date</label>
                                        <input type="date" id="discre_date" class="form-control" v-model="fields.discre_date" autocomplete="off" />
                                        <small v-if="errors.discre_date" class="text-danger">{{ errors.discre_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="discre_acp_date" >Discre. Acpt. Date</label>
                                        <input type="date" id="discre_acp_date" class="form-control" v-model="fields.discre_acp_date" autocomplete="off" />
                                        <small v-if="errors.discre_acp_date" class="text-danger">{{ errors.discre_acp_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="acceptance_date" >Acceptance Date</label>
                                        <input type="date" id="acceptance_date" class="form-control" @change="dueDate" v-model="fields.acceptance_date" autocomplete="off" />
                                        <small v-if="errors.acceptance_date" class="text-danger">{{ errors.acceptance_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="negotiation_date" >Negotitation Date</label>
                                        <input type="date" :disabled="Number(fields.from_date_id) !== 8" id="negotiation_date" class="form-control"  @change="dueDate" v-model="fields.negotiation_date" autocomplete="off" />
                                        <small v-if="errors.negotiation_date" class="text-danger">{{ errors.negotiation_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label">
                                        <label for="bl_date">B/L Date</label>
                                        <input type="date" id="bl_date"  disabled @change="dueDate" class="form-control" v-model="
                                                fields.bl_date
                                            " autocomplete="off" />
                                        <small v-if="
                                                errors.bl_date
                                            " class="text-danger">{{
                                                errors
                                                    .bl_date[0]
                                            }}</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label">
                                        <label for="delivery_date">Delivery Date</label>
                                        <input type="date" id="delivery_date"  disabled @change="dueDate"  class="form-control" v-model="
                                                fields.delivery_date
                                            " autocomplete="off" />
                                        <small v-if="
                                                errors.delivery_date
                                            " class="text-danger">{{
                                                errors
                                                    .delivery_date[0]
                                            }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="days" >Days</label>
                                        <input type="text" id="days" class="form-control  text-right" v-model="fields.days" autocomplete="off" readonly />
                                        <small v-if="errors.days" class="text-danger">{{ errors.days[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="mix_period" >Supplier Period</label>
                                        <input type="text" id="mix_period" class="form-control text-right" v-model="fields.mix_period" autocomplete="off" readonly />
                                        <small v-if="errors.mix_period" class="text-danger">{{ errors.mix_period[0] }}</small>
                                    </div>
                                </div>
                                 <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label has-required">
                                                <label for="actual_due_date">Actual Due Date</label>
                                                <input type="date" id="actual_due_date" class="form-control"
                                                    v-model="fields.actual_due_date" disabled autocomplete="off" />
                                                <small v-if="errors.actual_due_date" class="text-danger">{{
                                                        errors.actual_due_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label has-required">
                                                <label for="actual_supplier_due_date">Actual Supplier Due Date</label>
                                                <input type="date" id="actual_supplier_due_date" disabled class="form-control" v-model="
                                                        fields.actual_supplier_due_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.actual_supplier_due_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .actual_supplier_due_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="due_date" >Due Date</label>
                                        <input type="date" id="due_date" class="form-control" v-model="fields.due_date" autocomplete="off" />
                                        <small v-if="errors.due_date" class="text-danger">{{ errors.due_date[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="supplier_due_date" >Supplier Due Date</label>
                                        <input type="date" id="supplier_due_date" class="form-control" v-model="fields.supplier_due_date" autocomplete="off" />
                                        <small v-if="errors.supplier_due_date" class="text-danger">{{ errors.supplier_due_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="exchange_rate" >Exchange Rate</label>
                                        <input type="text" id="exchange_rate" class="form-control text-right" v-model="fields.exchange_rate" autocomplete="off" />
                                        <small v-if="errors.exchange_rate" class="text-danger">{{ errors.exchange_rate[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="bank_bill_no" >Bank Bill</label>
                                        <input type="text" id="bank_bill_no" class="form-control text-right" v-model="fields.bank_bill_no" autocomplete="off" />
                                        <small v-if="errors.bank_bill_no" class="text-danger">{{ errors.bank_bill_no[0] }}</small>
                                    </div>
                                </div>

                                <!-- <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="acceptance_comm" >Acpt Commission</label>
                                        <input type="text" id="acceptance_comm" class="form-control" v-model="fields.acceptance_comm" @input="RemoveComma" autocomplete="off" />
                                        <small v-if="errors.acceptance_comm" class="text-danger">{{ errors.acceptance_comm[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="acceptance_comm_date">Acpt
                                                    Commission Date</label>
                                                <input type="date" id="acceptance_comm_date" class="form-control" v-model="
                                                        fields.acceptance_comm_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.acceptance_comm_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .acceptance_comm_date[0]
                                                    }}</small>
                                            </div>
                                        </div> -->
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <v-select v-model="fields.bank_frd_receive" :options="yes_no">

                                        </v-select>
                                        <label for="bank_frd_receive" >Bank FRD Receive</label>
                                        <small v-if="errors.bank_frd_receive" class="text-danger">{{ errors.bank_frd_receive[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <v-select v-model="fields.libor_rate_present" :options="yes_no">

                                        </v-select>
                                        <label for="libor_rate_present" >Libor Rate Present</label>
                                        <small v-if="errors.libor_rate_present" class="text-danger">{{ errors.libor_rate_present[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="libor_rate" >Libor Rate</label>
                                        <input type="text" id="libor_rate" class="form-control text-right" v-model="fields.libor_rate" autocomplete="off" />
                                        <small v-if="errors.libor_rate" class="text-danger">{{ errors.libor_rate[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <v-select v-model="fields.due_provided_by" :options="bank_calculate">

                                        </v-select>
                                        <label for="due_provided_by" >Due Date Provided By Bank/Calculate</label>
                                        <small v-if="errors.due_provided_by" class="text-danger">{{ errors.due_provided_by[0] }}</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-2 col-sm-3">
                                    <div class="form-group mb-0 has-float-label ">
                                        <label for="bill_ex_drawn_by" >Bill Ex Drawn By</label>
                                        <input type="text" id="bill_ex_drawn_by" class="form-control" v-model="fields.bill_ex_drawn_by" autocomplete="off" />
                                        <small v-if="errors.bill_ex_drawn_by" class="text-danger">{{ errors.bill_ex_drawn_by[0] }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <h4 class="font-weight-bold">Acceptance Commission</h4>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered table-sm" style="width: auto;margin: 0 auto;">
                                        <thead>
                                            <th class="text-center">Account</th>
                                            <th class="text-center">Amount (BDT)</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Action</th>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(acc,i) in fields.acceptance_commission_accounts" :key="i">
                                                <td>
                                                    <v-select style="width: 200px;"
                                                        v-model="acc.coa_id"
                                                        :options="cdBankAccounts" @input="acc.type = cdBankAccounts.find(item => parseInt(item.coa_id) == parseInt(acc.coa_id)).bat_id"
                                                        label="account_number"
                                                        :reduce="(coa) => coa.coa_id"
                                                        placeholder="Choose Account..."
                                                    ></v-select>
                                                </td>
                                                <td><input type="text" v-model="acc.acceptance_comm" @input="removeCdAmountComma(acc)" class="form-control text-right" :id="`acceptance_comm${i}`" /></td>
                                                <td><input type="date" :max="$parent.currentDate" v-model="acc.acceptance_comm_date" class="form-control text-right" :id="`acceptance_comm_date${i}`" /></td>
                                                <td class="text-center"><button v-if="i !== 0" type="button" class="btn btn-sm btn-danger" @click="fields.acceptance_commission_accounts.splice(i,1)"><i class="fa fa-trash"></i></button></td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="text-right"><b>Total</b></td>
                                                <td class="text-right"><b>{{ fields.acceptance_comm }}</b></td>
                                                <td></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-success" @click="addNewAcc()"><i class="fa fa-plus-square"></i></button></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="$emit('hideModal')"><i class="las la-times"></i> Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" :disabled="btnDisable" @click="update()">
                                <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i>
                                <i class="las la-check" v-else></i>Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name:"EditModal",
    props:['item','errors'],
    data(){
        return {
            yes_no:['Yes','No'],
            bank_calculate:['Bank','Calculate'],
            btnDisable:false,
            btnLoader:false,
            fields:{},
        }
    },
    created(){

        this.fields = {...this.item,acceptance_commission_accounts: []};
        if(parseFloat(this.item.acceptance_comm) > 0 && this.item.acceptance_commission_accounts === null)
        {
            this.fields.acceptance_commission_accounts = [{id:1,coa_id:null,acceptance_comm:this.item.acceptance_comm,acceptance_comm_date:this.item.acceptance_comm_date,type:null,status:'old'}];
        }else{
            this.fields = {...this.item,acceptance_commission_accounts: this.item.acceptance_commission_accounts ? JSON.parse(this.item.acceptance_commission_accounts) : [{id:1,coa_id:null,acceptance_comm:null,acceptance_comm_date:false,type:null,status:'new'}]};
        }
    },
    mounted() {
        if(this.cdBankAccounts.length === 1 && this.fields.acceptance_commission_accounts.length === 1)
        {
            this.fields.acceptance_commission_accounts[0].coa_id = this.cdBankAccounts[0].coa_id;
            this.fields.acceptance_commission_accounts[0].type = this.cdBankAccounts[0].bat_id;
        }

    },
    computed:{
        cdBankAccounts()
        {
            const key = this.item.bank_id+'_'+this.item.hr_unit;
            return this.$parent.attributes.bank_accounts[key].filter(item => parseInt(item.bat_id) === 1);
        }
    },
    methods:{
        removeCdAmountComma(acc)
        {
            acc.acceptance_comm = acc.acceptance_comm.replace(/,/g,"");
            this.fields.acceptance_comm = this.fields.acceptance_commission_accounts.reduce((total,{acceptance_comm}) => parseFloat(total) + parseFloat(acceptance_comm||0),0);
        },
        addNewAcc()
        {
            const coa_id = this.cdBankAccounts.length === 1 ? this.cdBankAccounts[0].coa_id : null;
            const type = this.cdBankAccounts.length === 1 ? this.cdBankAccounts[0].bat_id : null;
            this.fields.acceptance_commission_accounts.push({id:this.fields.acceptance_commission_accounts.length + 1,coa_id:coa_id,acceptance_comm:null,acceptance_comm_date:false,type:type,status:'new'});
        },
        RemoveComma()
        {
            this.fields.acceptance_comm = this.fields.acceptance_comm.replace(/,/g,"");
        },
        update(){
            if(this.btnDisable)
            {
                return;
            }
            let error = 0;
            if(this.fields.acceptance_commission_accounts.length > 0)
            {
                this.fields.acceptance_commission_accounts.forEach(item => {
                    if(parseFloat(item.acceptance_comm) > 0 && !item.acceptance_comm_date)
                    {
                        $.notify("Please select acceptance commission date", "error");
                        error++;
                    }
                });
            }
            if(error > 0)
            {
                return;
            }
            this.btnDisable = this.btnLoader = true;
            axios.put('/commercial/import/bank-acceptance-entry/'+this.fields.id,this.fields)
            .then(res => {
                this.btnDisable = this.btnLoader = false;
                $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                if(res.data.status === true)
                {
                    this.$emit('update',res.data);
                }else{
                    this.errors = res.data.errors;
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },
        dueDate()
        {
            this.fields.due_date ='';
            this.fields.supplier_due_date ='';
            this.fields.actual_due_date = '';
            this.fields.actual_supplier_due_date = '';
            let from_date = null;
            if(Number(this.fields.from_date_id) == 3)//Delivery Date
            {
                from_date = this.fields.delivery_date;
                this.fields.actual_due_date = moment(this.fields.delivery_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.delivery_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else if(Number(this.fields.from_date_id) == 9)//At Sight
            {
                from_date = this.fields.bill_ex_rec_date;
                this.fields.actual_due_date = moment(this.fields.bill_ex_rec_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.bill_ex_rec_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else if([2,6,7,10].includes(Number(this.fields.from_date_id)))
            {
                from_date = this.fields.bl_date;
                this.fields.actual_due_date = moment(this.fields.bl_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.bl_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else if(Number(this.fields.from_date_id) == 8)//Negotiation Date
            {
                from_date = this.fields.negotiation_date;
                this.fields.actual_due_date = moment(this.fields.negotiation_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.negotiation_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else{
                from_date = this.fields.acceptance_date;
                this.fields.actual_due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }

            if(this.fields.due_date)
            {
                this.fields.actual_supplier_due_date = moment(from_date).add(parseInt(this.fields.from_date_id ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
                this.fields.supplier_due_date = moment(from_date).add(parseInt(this.fields.from_date_id ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
            }
        },
        // supplierDueDate()
        // {
        //     if(this.fields.due_date)
        //     {
        //         this.fields.supplier_due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.mix_period ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
        //         // this.fields.supplier_due_date = moment(this.fields.due_date).subtract(parseInt(this.fields.mix_period ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
        //     }
        // },
    }

}
</script>

<style scoped>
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
.form-control{
    height: 35px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
    height: 20px !important;
}
</style>
