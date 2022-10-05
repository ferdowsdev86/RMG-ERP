<template>
    <div class="panel panel-info">
        <div class="panel-body">
            
            <div class="card" style="z-index: 9 !important">
                <div class="card-body bordered">
                    <h5 class="floating-title">
                        Incentive Master
                    </h5>
                    <div class="row py-0">
                       
                        <div class="col-md-3">
                            <div class="form-group has-float-label">
                                <input type="text" id="code" v-model="fields.code" class="form-control" readonly />
                                <label for="code">Code</label>
                            </div>
                        </div>
                         <div class="col-md-4 d-flex">
                            <label>Incentive Percent</label>
                            <div class="form-group" :class="i == 0 ? 'mx-3' : ''"  v-for="(inc,i) in incentive_types" :key="i">
                                <input type="radio"  :checked="fields.incentive_type == inc ? true : false" :id="`incentive_type_${inc}`" @change="setType(inc)" /> {{ inc }}%
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="icon-input col-md-4 p-0 m-0">
                                <input class="form-control float-right" style="width: 250px" type="text"
                                    v-model="fileSearchValue" placeholder="Search..." />
                                <i class="fa fa-search"></i>
                            </div>
                        </div>
                        <div class="col-md-12 py-0" style="height: 200px;overflow: scroll;">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr class="bg-primary">
                                        <td class="text-center sticky-head">File No.</td>
                                        <td class="text-center sticky-head">Unit</td>
                                        <td class="text-right sticky-head">Receive Amount</td>
                                        <td class="text-center sticky-head">Action</td>
                                    </tr>

                                    <tr v-show="file_list.length" v-for="(file,i) in file_list" :key="i">
                                        <td class="text-center">{{ file.file_no }}</td>
                                        <td class="text-center">{{ file.unit_name }}</td>
                                        <td class="text-right">{{ file.received_amount }}</td>
                                        <td class="text-center">
                                            <input type="radio" v-model="fields.file_id" :value="file.file_id" @click="showInvoiceList(file)" :id="`file_id_${file.file_id}`">
                                        </td>
                                    </tr>
                                    <tr v-show="!file_list.length"><td colspan="4">No Data Found</td></tr>
                                </tbody>
                            </table>
                        </div>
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
                                        <td class="text-center sticky-head">Invoice No.</td>
                                        <td class="text-center sticky-head">Bank</td>
                                        <td class="text-center sticky-head">Bank Submit Date</td>
                                        <td class="text-center sticky-head">Buyer</td>
                                        <td class="text-center sticky-head">Country</td>
                                        <td class="text-center sticky-head">Rim Value</td>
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
                                            {{ invoice.invoice_no }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.bank_name }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.bank_sub_date }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.buyer_name }}
                                        </td>
                                        <td class="text-center">
                                            {{ invoice.cnt_name }}
                                        </td>
                                        <td class="text-right">
                                            {{ parseFloat(invoice.rim_value).toFixed(2) }}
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
                                        <td colspan="4" rowspan="2">
                                            <button  type="button"
                                                class="btn btn-sm btn-success"
                                                title="Show Invoice List" @click="invoiceListDataModal = true">
                                                <i class="fa fa-list"></i>
                                            </button>
                                        </td>
                                        <td class="text-right font-weight-bold">Total Rim Value</td>
                                        <td class="text-right font-weight-bold">{{ fields.total_rim_value > 0 ? fields.total_rim_value : '' }}</td>
                                        <!-- <td class="text-right font-weight-bold">{{ fields.total_incentive_value > 0 ? fields.total_incentive_value : '' }}</td> -->
                                        <td rowspan="2"></td>
                                    </tr>
                                    <tr  v-show="invoiceList.length > 0">
                                        <td class="text-right font-weight-bold">Total Incentive Value</td>
                                        <td class="text-right font-weight-bold">{{ fields.total_incentive_value > 0 ? fields.total_incentive_value : '' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 text-right">
                <button v-if="fields.invoices.length" type="button" class="btn btn-primary btn-md text-white"
                                @click="applyInvoice()">
                                Apply
                            </button>
            </div>
        </div>

        <!-- PO List Modal -->
        <div id="splTrack-modal" v-if="invoiceListDataModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0">
                        <div class="col-md-12 px-0">
                            <h4 class="modal-title text-primary">
                                Invoice List
                            </h4>
                        </div>
                        
                        <div class="col-md-4 col-sm-4 p-0" >
                            <div class="form-group has-float-label">
                                <v-select v-model="checkedInvoice" multiple  :options="invoiceList" label="invoice_no" :reduce="
                                        (invoice) => invoice.invoice_id"  id="invoice_no" placeholder="Search Invoice No. ...">
                                </v-select>
                                <label for="invoice_no">Invoice No.</label>
                            </div>
                        </div>
                        <div class="col-md-4"></div>
                        <div class="icon-input col-md-4 p-0">
                            <input class="form-control float-right" style="width: 250px" type="text"
                                v-model="searchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="
                                padding: 0px;
                               height: 50vh;overflow: scroll;
                            ">
                            <div class="container p-o">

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
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="text"  v-model="fields.file_no" class="form-control" readonly>
                                            <label for="">File No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <input type="text"  v-model="fields.unit_name" class="form-control" readonly>
                                            <label for="">Unit</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group has-float-label">
                                            <input type="text"  v-model="fields.bank_name" class="form-control" readonly>
                                            <label for="">Bank</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group has-float-label" v-if="parseInt(fields.incentive_type) == 4">
                                            <div style="width:80px;height:35px;background:#ef605e;float: right;text-align: center;color: white;display: flex;align-items: center;justify-content:center;">Not Eligible</div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <table class="table table-bordered m-0">
                                            <tbody>
                                                <tr>
                                                    <td class="text-center sticky-head">Invoice No.</td>
                                                    <td class="text-center sticky-head">Bank Submit Date</td>
                                                    <td class="text-center sticky-head">Buyer</td>
                                                    <td class="text-center sticky-head">Rim Value</td>
                                                    <td class="text-center sticky-head">Country</td>
                                                    <td class="text-center sticky-head">
                                                        <input type="checkbox" v-model="isCheckAll" @click='checkAll()'>
                                                    </td>
                                                </tr>
                                                <tr v-show="!invoice_list.length">
                                                    <td colspan="6" class="text-center text-danger">
                                                        No Records Found
                                                    </td>
                                                </tr>
                                                <tr v-show="invoice_list.length" v-for="(invoice, i) in invoice_list" :key="i" :class="parseInt(fields.incentive_type) === 4 && parseInt(invoice.incentive_status) == 0 ? 'bg-danger text-white' : ''">
                                                    <td class="text-center">
                                                        {{ invoice.invoice_no }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.bank_sub_date }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.buyer_name }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ invoice.rim_value }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ invoice.cnt_name }}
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
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="invoiceListDataModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="confirmSelectedInvoice()">
                                Confirm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "CashIncentiveEntry",
    data() {
        return {
            invoiceListDataModal:false,
            incentive_types:[1,4],
            fields:{
                code:'',
                incentive_type:'',
                file_id:'',
                file_no:'',
                unit_id:'',
                unit_name:'',
                bank_id:'',
                bank_name:'',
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
            loader:false
        };
    },

    props: ["attributes"],
    created() {
        this.files = this.attributes.files;
        this.fields.incentive_type = 1;
        this.fields.code = this.attributes.tracking_code;
    },
    computed: {
        file_list()
        {
            let resultArray = this.files;
            if (this.fileSearchValue != "" && this.fileSearchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.file_no
                            ?.toLowerCase()
                            .includes(this.fileSearchValue.toLowerCase().trim()) ||
                        item.unit_name
                            ?.toLowerCase()
                            .includes(this.fileSearchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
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
        setType(type)
        {
            this.fields = {
                code: this.attributes.tracking_code,
                incentive_type:type,
                file_id:'',
                file_no:'',
                unit_id:'',
                unit_name:'',
                bank_id:'',
                bank_name:'',
                total_rim_value:0,
                total_incentive_value:0,
                invoices:[]
            },
            this.invoiceList = [];
            this.checkedInvoice = [];
            this.isCheckAll = false;
            this.fileSearchValue = "";
            this.invoiceSearchValue = "";
        },
        showInvoiceList(file)
        {
            this.loader = true;
            this.invoiceList - [];
            this.fields.invoices = [];
            this.checkedInvoice = [];
            this.isCheckAll = false;
            this.fields.file_id = file.file_id;
            this.fields.file_no = file.file_no;
            this.fields.unit_id = file.unit_id;
            this.fields.unit_name = file.unit_name;
            this.fields.bank_id = '';
            this.fields.bank_name = '';
            this.invoiceListDataModal = true;
            this.fields.total_rim_value = 0;
            this.fields.total_incentive_value = 0;
            try {
                axios
                    .get(`/commercial/cash-incentive/invoice-list/${this.fields.file_id}/${this.fields.incentive_type}`)
                    .then((response) => {

                        if(response.data.invoices.length && response.data.type == 'success')
                        {
                            this.invoiceList = response.data.invoices;
                            this.fields.bank_id = response.data.invoices[0].bank_id;
                            this.fields.bank_name = response.data.invoices[0].bank_name;
                            setTimeout(() => {
                                this.loader = false;
                            }, 500);
                        }else{
                            $.notify(response.data.message,response.data.type);
                            this.invoiceListDataModal = false;
                            this.loader = false;
                        }
                        
                    });
            } catch (e) {
                console.log(e);
            }
        },
        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedInvoice = [];
            if(this.isCheckAll && this.invoiceList.length > 0){ // Check all
                Object.values(this.invoiceList).forEach((item) => {
                    this.checkedInvoice.push(item.invoice_id);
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
                this.checkedPO.splice(checked_invoice_array_index, 1); // 2nd parameter means remove one item only
                this.fields.invoices.splice(index, 1);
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
        applyInvoice()
        {
            try {
                axios
                    .post(`/commercial/cash-incentive/store`,this.fields)
                    .then((response) => {
                        $.notify(response.data.message,response.data.type);
                        if(response.data.type == 'success')
                        {
                            window.location.replace(window.location.origin + '/commercial/cash-incentive/percentage-list');
                            // if(this.fields.incentive_type == 1)
                            // {
                            //     window.location.replace(window.location.origin + '/commercial/cash-incentive/one-percent-list');
                            // }else if(this.fields.incentive_type == 4)
                            // {
                            //     window.location.replace(window.location.origin + '/commercial/cash-incentive/four-percent-list');
                            // }
                        }
                        
                    });
            } catch (e) {
                console.log(e);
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
</style>
