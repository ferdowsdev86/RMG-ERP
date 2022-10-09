<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="row py-0">
                <div class="col-md-3">
                    <div class="form-group has-required has-float-label">
                        <input type="text" class="form-control" v-model="fields.file_no" id="file_no" readonly>
                        <label for="file_no" >File No.</label>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <label>Incentive Percent</label>
                    <div class="form-group" :class="i == 0 ? 'mx-3' : ''"  v-for="(inc,i) in incentive_types" :key="i">
                        <input type="radio"  :checked="fields.incentive_type == inc ? true : false" :disabled="fields.incentive_type == inc ? false : true" :id="`incentive_type_${inc}`"  /> {{ inc }}%
                    </div>
                </div>
            </div>

            <div class="row py-0">
                <div class="col-md-2">
                    <div class="form-group has-required has-float-label">
                        <input type="text" id="code" v-model="fields.code" class="form-control" readonly />
                        <label for="code">Code</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group has-required has-float-label">
                        <input type="text" id="code" v-model="fields.unit_name" class="form-control" readonly />
                        <label for="code">Unit</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group has-required has-float-label">
                        <input type="text" id="code" v-model="fields.rcv_amount_bdt" class="form-control" />
                        <label for="code">Receive Amount BDT</label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group has-float-label">
                        <input type="date" id="bank_submit_date" v-model="fields.bs_dt" class="form-control" />
                        <label for="bank_submit_date">Bank Submit Date</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group has-float-label">
                        <input type="date" id="bank_certificate_rcv_date" v-model="fields.bcr_dt" class="form-control" />
                        <label for="bank_certificate_rcv_date">Bank Certi. Rcv. Date</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group has-float-label">
                        <input type="date" id="bgmea_certificate_rcv_date" v-model="fields.bgcr_dt" class="form-control" />
                        <label for="bgmea_certificate_rcv_date">Bgmea Certi. Rcv. Date</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group has-float-label">
                        <input type="date" id="audit_party_certificate_date" v-model="fields.apc_dt" class="form-control" />
                        <label for="audit_party_certificate_date">Audit Party Certi. Date</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group has-float-label">
                        <input type="date" id="audit_credit_date" v-model="fields.ac_dt" class="form-control" />
                        <label for="audit_credit_date">Audit Credit Date</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group has-float-label">
                        <input type="text" id="responsible_person" v-model="fields.res_person" class="form-control" />
                        <label for="responsible_person">Responsible Person</label>
                    </div>
                </div>
                

            </div>

            <div class="card" style="margin-top:30px;">
                 <div class="card-body bordered">
                    <h5 class="floating-title">
                        Incentive Child
                    </h5>
                    <div class="row py-0">
                        
                        <div class="col-md-12 py-0" style="height: 200px;overflow: scroll;">
                            <table class="table table-bordered">
                                <tbody>
                                   <tr>
                                        <td class="text-center sticky-head">SL</td>
                                        <td class="text-center sticky-head">Invoice No.</td>
                                        <td class="text-center sticky-head">Buyer</td>
                                        <td class="text-center sticky-head">Bank</td>
                                        <td class="text-center sticky-head">Country</td>
                                        <td class="text-center sticky-head">Port</td>
                                        <td class="text-center sticky-head" style="width:150px;">Rim Value</td>
                                        <!-- <td class="text-center sticky-head">Incentive Value</td> -->
                                        <td class="text-center sticky-head">
                                            <i class="ace-icon fa fa-trash text-white"></i>
                                        </td>
                                    </tr>
                                    <tr v-show="!fields.invoices.length">
                                        <td colspan="8" class="text-center text-danger" style="height:30px;">
                                            
                                        </td>
                                    </tr>
                                    <tr v-show="fields.invoices.length" v-for="(invoice, i) in fields.invoices" :key="i">
                                        <td class="text-center">
                                            {{ i+1 }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.invoice_no }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.buyer_name }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.bank_name }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.cnt_name }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.port_name }}
                                        </td>
                                        <td class="text-right table-warning">
                                            <input type="text" style="width:150px;" class="form-control text-right bg-white" :id="`rim_value_${i}`" v-model="invoice.rim_value" @keyup="calculate_incentive_value()">
                                        </td>
                                        
                                        <td class="text-center">
                                             <button type="button" data-toggle="tooltip"
                                                        data-placement="top" title="Remove"
                                                        data-original-title="Remove"
                                                        class="btn btn-xs btn-danger" @click="
                                                            removeInvoice(
                                                                i
                                                            )
                                                        ">
                                                        <i class="ace-icon fa fa-trash">
                                                        </i>
                                                    </button>
                                        </td>
                                    </tr>
                                    <tr v-show="invoiceList.length > 0">
                                        <td colspan="5" rowspan="2">
                                            <button  type="button"
                                                class="btn btn-sm btn-success"
                                                title="Show Invoice List" @click="invoiceListDataModal = true">
                                                <i class="fa fa-list"></i>
                                            </button>
                                        </td>
                                        <td class="text-right font-weight-bold">Total Rim Value</td>
                                        <td class="text-right font-weight-bold">{{ fields.total_rim_value > 0 ? fields.total_rim_value : '' }}</td>
                                        <td></td>
                                    </tr>
                                    <tr  v-show="invoiceList.length > 0">
                                        <td class="text-right font-weight-bold">Total Incentive Value</td>
                                        <td class="text-right font-weight-bold">{{ fields.total_incentive_value > 0 ? fields.total_incentive_value : '' }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 text-right">
                <button v-if="fields.invoices.length" type="button" class="btn btn-primary btn-md text-white"
                    @click="update()">
                    Update
                </button>
            </div>
        </div>

        <!-- Start :: Invoice Modal -->
        <div v-if="invoiceListDataModal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="invoiceListDataModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Invoice List
                        </h5>
                        <button type="button" class="close" @click="invoiceListDataModal=false" data-dismiss="modal" aria-label="Close">
                        <!-- <span aria-hidden="true">&times;</span> -->
                        </button>
                        <div class="icon-input col-md-4 p-0">
                            <input class="form-control float-right" style="width: 250px" type="text"
                                v-model="invoiceSearchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>
                        
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 10px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row" v-if="loader">
                                    <div class="col">
                                        <div class="panel">
                                            <div class="panel-body pt-5">
                                                <div class="pageload report-section-fixed">
                                                    <div class="animationLoading">
                                                        <div id="container-loader">
                                                            <div id="one"></div>
                                                            <div id="two"></div>
                                                            <div id="three"></div>
                                                        </div>
                                                        <div id="four"></div>
                                                        <div id="five"></div>
                                                        <div id="six"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" v-else>
                                    <div class="col-md-12 py-0" v-if="parseInt(fields.incentive_type) == 4">
                                        <div style="width:80px;height:25px;background:#ef605e;float: right;text-align: center;color: white;display: flex;align-items: center;justify-content:center;">Not Eligible</div>
                                    </div>
                       
                                    <div class="col-md-12">
                                        <table class="table table-bordered m-0 invoice_list">
                                            <tbody>
                                                <tr>
                                                    <td class="text-center sticky-head">Invoice No.</td>
                                                    <td class="text-center sticky-head">Invoice Date</td>
                                                    <td class="text-center sticky-head">ELC No.</td>
                                                    <td class="text-center sticky-head">Buyer</td>
                                                    <td class="text-center sticky-head">Bank</td>
                                                    <td class="text-center sticky-head">BL No.</td>
                                                    <td class="text-center sticky-head">BL Date</td>
                                                    <td class="text-center sticky-head">Value</td>
                                                    <td class="text-center sticky-head">Realise Amount</td>
                                                    <td class="text-center sticky-head">Realise Date</td>
                                                    <td class="text-center sticky-head">Tenor</td>
                                                    <td class="text-center sticky-head">Ex Fty Date</td>
                                                    <td class="text-center sticky-head">Country</td>
                                                    <td class="text-center sticky-head">Port</td>
                                                    <td class="text-center sticky-head">
                                                        <input type="checkbox" v-model="isCheckAll" @click='checkAll()'>
                                                    </td>
                                                </tr>
                                                <tr v-show="!invoice_list.length">
                                                    <td colspan="15" class="text-center text-danger">
                                                        No Records Found
                                                    </td>
                                                </tr>
                                                <tr v-show="invoice_list.length" v-for="(invoice, i) in invoice_list" :key="i" :class="parseInt(fields.incentive_type) === 4 && parseInt(invoice.incentive_status) == 0 ? 'bg-danger text-white' : ''">
                                                    <td class="text-center">
                                                        {{ invoice.invoice_no }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.invoice_date }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.lc_contract_no }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.buyer_name }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.bank_name }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.bank_bill_no }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.bank_sub_date }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ parseFloat(invoice.invoice_value).toFixed(2) }}
                                                    </td>
                                                    
                                                    <td class="text-right">
                                                        {{ parseFloat(invoice.rim_value).toFixed(2) }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ invoice.realise_date }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.tenor_days }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.ex_factory_date }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.cnt_name }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.port_name }}
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" v-model="checkedInvoice" :value="invoice.invoice_id"
                                                        name="invoice_no" :id="`invoice_no_${invoice.invoice_id}`" @change="updateCheckAll()" :disabled="parseInt(fields.incentive_type) === 4 && parseInt(invoice.incentive_status) == 0 ? true : false" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="invoiceListDataModal=false"><i class="las la-times"></i> Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="confirmSelectedInvoice()"><i class="las la-check"></i> Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- End :: Invoice Modal -->
    </div>
</template>

<script>
export default {
    name: "CashIncentiveEdit",
    data() {
        return {
            invoiceListDataModal:false,
            incentive_types:[1,4],
            fields:{
                id:'',
                code:'',
                incentive_type:'',
                file_id:'',
                file_no:'',
                unit_id:'',
                unit_name:'',
                rcv_amount_bdt:'',
                bs_dt:'',//Bank Submit Date
                bcr_dt:'',//Bank Certificate Receive Date
                bgcr_dt:'',//Bgmea Certificate Receive Date
                apc_dt:'',//Audit Party Certificate Date
                ac_dt:'',//Audit Credit Date
                res_person:'',//Responsible Person
                total_rim_value:0,
                total_incentive_value:0,
                invoices:[]
            },
            invoiceList:[],
            checkedInvoice:[],
            isCheckAll:false,
            files:[],
            fileSearchValue:"",
            invoiceSearchValue:"",
            loader:false,
            errors:{},
        };
    },

    props: ["attributes"],
    created() {
        this.fields.id = this.attributes.incentive_master.id;
        this.fields.incentive_type = this.attributes.incentive_master.incentive_type;
        this.fields.code = this.attributes.incentive_master.code;
        this.fields.file_id = this.attributes.incentive_master.file_id;
        this.fields.file_no = this.attributes.incentive_master.file_no;
        this.fields.unit_id = this.attributes.incentive_master.unit_id;
        this.fields.unit_name = this.attributes.incentive_master.unit_name;
        this.fields.rcv_amount_bdt = this.attributes.incentive_master.rcv_amount_bdt;
        this.fields.bs_dt = this.attributes.incentive_master.bs_dt;//Bank Submit Date
        this.fields.bcr_dt = this.attributes.incentive_master.bcr_dt;//Bank Certificate Receive Date
        this.fields.bgcr_dt = this.attributes.incentive_master.bgcr_dt;//Bgmea Certificate Receive Date
        this.fields.apc_dt = this.attributes.incentive_master.apc_dt;//Audit Party Certificate Date
        this.fields.ac_dt = this.attributes.incentive_master.ac_dt;//Audit Credit Date
        this.fields.res_person = this.attributes.incentive_master.res_person;//Responsible Person
        this.fields.total_rim_value = parseFloat(this.attributes.incentive_master.total_rim_value).toFixed(2);
        this.fields.total_incentive_value = parseFloat(this.attributes.incentive_master.total_incentive_value).toFixed(2);
        this.invoiceList = this.attributes.invoices;
        this.checkedInvoice = this.attributes.invoice_id;
        this.confirmSelectedInvoice();
        this. updateCheckAll();
    },
    computed: {
        invoice_list()
        {
            let resultArray = this.invoiceList;
            if (this.invoiceSearchValue != "" && this.invoiceSearchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.invoice_no
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.bank_name
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim()) ||
                        item.buyer_name
                            ?.toLowerCase()
                            .includes(this.invoiceSearchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        }
    },
    methods: {
        // setType(type)
        // {
        //     this.fields.incentive_type=type;
        // },
        // onSearch(search, loading){
        //     if(search.length) {
        //         loading(true);
        //         axios.get(`/commercial/import/foc/file-list/${search}`)
        //         .then(response => {
        //             this.files = response.data;
        //         })
        //         .catch(error => {
        //             console.log(error)
        //             this.errors = true
        //         })
        //         .finally(() => {
        //             loading(false);
        //         })
        //     }
        // },
        
        // getFileInvoiceList()
        // {
        //     if(!this.fields.file_id)
        //     {
        //         $.notify('Please select file!','error');
        //     }else{
        //         this.loader = true;
        //         this.invoiceList = [];
        //         this.fields.invoices = [];
        //         this.checkedInvoice = [];
        //         this.isCheckAll = false;
        //         this.fields.file_no = '';
        //         this.fields.unit_id = '';
        //         this.fields.unit_name = '';
        //         this.fields.rcv_amount_bdt = '';
        //         this.fields.bs_dt = '';//Bank Submit Date
        //         this.fields.bcr_dt = '';//Bank Certificate Receive Date
        //         this.fields.bgcr_dt = '';//Bgmea Certificate Receive Date
        //         this.fields.apc_dt = '';//Audit Party Certificate Date
        //         this.fields.ac_dt = '';//Audit Credit Date
        //         this.fields.res_person = '';//Responsible Person
        //         this.invoiceListDataModal = true;
        //         this.fields.total_rim_value = 0;
        //         this.fields.total_incentive_value = 0;
        //         try {
        //             axios
        //                 .get(`/commercial/cash-incentive/invoice-list/${this.fields.file_id}/${this.fields.incentive_type}`)
        //                 .then((response) => {

        //                     if(response.data.invoices.length && response.data.type == 'success')
        //                     {
        //                         this.invoiceList = response.data.invoices;
        //                         setTimeout(() => {
        //                             this.loader = false;
        //                         }, 500);
        //                     }else{
        //                         $.notify(response.data.message,response.data.type);
        //                         this.invoiceListDataModal = false;
        //                         this.loader = false;
        //                     }
                            
        //                 });
        //         } catch (e) {
        //             console.log(e);
        //         }
        //     }
            
        // },
        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedInvoice = [];
            if(this.isCheckAll && this.invoiceList.length > 0){ // Check all
                Object.values(this.invoiceList).forEach((item) => {
                    if(parseInt(this.fields.incentive_type) !== 4)
                    {
                        this.checkedInvoice.push(item.invoice_id);
                    }else{
                        if(parseInt(item.incentive_status) !== 0)
                        {
                            this.checkedInvoice.push(item.invoice_id);
                        }
                    }
                    
                });
            }
        },
        updateCheckAll(){
            if(this.checkedInvoice.length == this.invoiceList.length){
                
                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
        },
        confirmSelectedInvoice() {
            if (this.checkedInvoice.length > 0) {
                this.fields.invoices = [];
                Object.values(this.checkedInvoice).forEach((item) => {
                    let invoice_data = this.invoiceList.filter((invoice) => {
                        return parseInt(invoice.invoice_id) == parseInt(item);
                    })[0];
                    this.fields.invoices.push(invoice_data);
                });
                this.invoiceListDataModal = false;
                this.calculate_incentive_value();
            } else {
                this.fields.invoices = [];
                $.notify("Please checked at least one invoice!", "error");
            }
            
        },
        removeInvoice(index) {
            const checked_invoice_array_index = this.checkedInvoice.indexOf(
                this.fields.invoices[index].invoice_id
            );
            if (checked_invoice_array_index > -1) {
                // only splice array when item is found
                this.checkedInvoice.splice(checked_invoice_array_index, 1); // 2nd parameter means remove one item only
                this.fields.invoices.splice(index, 1);
                this.updateCheckAll();
                this.calculate_incentive_value();
            }
        },
        calculate_incentive_value()
        {
            let total_rim_value = 0;
            Object.values(this.fields.invoices).forEach((item) => {
                total_rim_value += parseFloat(item.rim_value);
            });
            this.fields.total_rim_value = parseFloat(total_rim_value).toFixed(2);
            this.fields.total_incentive_value = parseFloat((total_rim_value) * (parseInt(this.fields.incentive_type)/100)).toFixed(2);
        },
        update()
        {
            if(!this.fields.invoices.length)
            {
                $.notify('Please select invoice','error');
            }else{
                 try {
                    axios
                        .post(`/commercial/cash-incentive/update`,this.fields)
                        .then((response) => {
                            $.notify(response.data.message,response.data.type);
                            if(response.data.type == 'success')
                            {
                                window.location.replace(window.location.origin + '/commercial/cash-incentive/percentage-list');
                            }
                            
                        });
                } catch (e) {
                    console.log(e);
                }
            }
           
        }
    },
};
</script>
<style scoped>
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
.invoice_list td{
    font-size: 11px;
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
  z-index: 99999;
}
</style>
