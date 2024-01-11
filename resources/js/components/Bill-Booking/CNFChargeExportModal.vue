<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">C&F Export Bill</h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="sampleModal">
                        <div class="modal-content-result content-result" id="body_result_section">
                            <template v-if="loader">
                                <div class="row">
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
                            </template>
                            <template v-else>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-2 col-sm-4 px-1 py-0 pb-3" v-if="fields.id">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control text-left" id="package_qty" v-model="inputField.invoice_no" readonly>
                                                <label for="import_master_id" >Invoice No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-4 px-1 py-0 pb-3" v-else>
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="inputField.export_master_id" :filterable="false" @input="setExportData()" :options="invoices" label="invoice_no"
                                                    :reduce="invoice=>invoice.id" @search="onSearch" id="file_no" placeholder="Type to search Invoice No. ...">
                                                <template slot="no-options">
                                                Type to search Invoice No. ...
                                                </template>
                                                </v-select>
                                                <label for="invoice_no" >Invoice No.</label>
                                                <small v-if="errors.export_master_id" class="text-danger">{{ errors.export_master_id[0] }}</small>
                                            </div>
                                        </div>


                                        <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control text-right" id="package_qty" v-model="inputField.total_invoice_value" readonly>
                                                <label for="import_master_id" >INV Value US $</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="bl_no" v-model="inputField.bl_no" readonly>
                                                <label for="import_master_id" >B.L. No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="date" class="form-control" id="bl_date" v-model="inputField.bl_date" readonly>
                                                <label for="import_master_id" >B.L. Date</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 px-1 py-0 pb-3">
                                            <div class="form-group has-float-label">
                                                <input type="file" class="form-control"
                                                        style="line-height: 17px; margin-bottom: 0px;"
                                                        @change="onFileChange($event)" id="files" ref="files"
                                                        multiple="multiple"/>
                                                <label :for="'file_path'">File</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered table-sm" id="invoice_table">
                                        <tbody>
                                            <tr>
                                                <td class="text-left" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"><b style="font-size: 16px;">Micellaneous</b></td>
                                                <td class="text-center" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"><b>Inc. (+) / Exc. (-)</b></td>
                                                <td colspan="2" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"></td>
                                            </tr>
                                            <template v-for="(group,i) in inputField.category_groups">
                                                <template v-for="(category,j) in group">
                                                    <tr :key="i+'_'+j">
                                                        <td style="font-weight:bold;" colspan="4"><span v-if="i === 0">{{ alphabets[j] }} </span>{{ category.cat_name }}</td>
                                                    </tr>
                                                    <tr v-for="(type,k) in category.type_list" :key="i+'_'+j+'_'+k">
                                                        <td>{{ k+1 }}. {{ type.type_name }}</td>
                                                        <td class="text-center">
                                                            <label class="switch">
                                                                <input type="checkbox" @click="toggleCheckbox(type)" :checked="parseInt(type.calculation) === 2 ? true :false">
                                                                <div class="slider round"></div>
                                                            </label>
                                                        </td>
                                                        <td class="text-right" style="border-right:1px solid white;">TK</td>
                                                        <td style="border-left:1px solid white;">
                                                            <input style="font-size:14px;" type="text" @keydown.enter="focusNext($event)" v-model="type.amount" @input="calculateTotal()" class="form-control text-right input_size bg-white" :id="`micellaneous_${i+'_'+j+'_'+k}`"></input>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr :key="i">
                                                    <td class="text-right" colspan="2"><b style="font-size: 14px;">SUB TOTAL</b></td>
                                                    <td class="text-right" style="border-right:1px solid white;"><b style="font-size: 14px;">TK</b></td>
                                                    <td class="text-right" v-if="i === 0" style="border-left:1px solid white;"><b style="font-size: 14px;">{{ inputField.total_micellaneous_cost }}</b></td>
                                                    <td class="text-right" v-if="i === 1" style="border-left:1px solid white;"><b style="font-size: 14px;">{{ inputField.total_charge }}</b></td>
                                                </tr>
                                            </template>



                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-primary">
                                                <td class="text-right" colspan="2"><b style="font-size: 14px;">GRAND TOTAL</b></td>
                                                <td class="text-right" style="border-right:1px solid #089bab;"><b style="font-size: 14px;">TK</b></td>
                                                <td class="text-right" style="border-left:1px solid #089bab;"><b style="font-size: 14px;">{{ inputField.grand_total }}</b></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Close
                    </button>
                    <template>
                        <button class="btb btn-sm btn-success" @click="save()">
                            <i v-if="btn_loader" class="fa fa-spinner fa-spin"></i>
                            <i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                            Save
                        </button>
                    </template>

                </div>
            </div>
        </div>


    </div>
</template>

<script>
export default {
    name: "CNFChargeExport",
    data() {
        return {
            loader:false,
            files: [],
            bill_files:[],
            alphabets: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'],
            btn_loader: false,
            inputField: {
                bl_no: "",
                bl_date: "",
                export_master_id:"",
                total_invoice_qty: "",
                total_invoice_value: "",
                category_groups: [],
                total_micellaneous_cost: 0,
                total_charge: 0,
                grand_total: 0,
            },
            invoices:[],
            errors:{}
        };
    },
    props: ["fields"],
    created() {
        this.loader = true;
        this.getCategories();
        _.merge(this.inputField, this.fields);

    },
    computed: {

    },
    methods: {
        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                    inputs[index + 1].focus();
            }
        },
        async getCategories() {
            await axios.get('/bill_tracking/bill_receive/get-export-categories')
                .then(response => {
                    this.inputField.category_groups = response.data;
                    if(this.fields.id)
                    {
                        this.editItem();
                    }else{
                        this.loader = false;
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },
        editItem()
        {
            axios
                .get(`/commercial/export/cf_export_bill_show/${this.fields.subject_id}`)
                .then((response) => {
                    this.loader = false;
                    if(response.data.type === 'success')
                    {
                        const bill = response.data.bill;

                        this.inputField.subject_id= bill.id;
                        this.inputField.export_master_id=bill.export_master_id;
                        this.inputField.invoice_no=bill.invoice_no;
                        this.inputField.bl_no=bill.bl_no;
                        this.inputField.bl_date=bill.bl_date;
                        this.inputField.total_invoice_qty= bill.total_invoice_qty;
                        this.inputField.total_invoice_value= bill.total_invoice_value;
                        this.inputField.total_micellaneous_cost= bill.total_micellaneous_cost;
                        this.inputField.total_charge= bill.total_charge;
                        this.inputField.grand_total= bill.grand_total;

                        let total_micellaneous_cost = 0;
                        let total_charge = 0;
                        let grand_total = 0;

                        Object.values(this.inputField.category_groups).forEach((group,key) => {
                            Object.values(group).forEach((category) => {
                                Object.values(category.type_list).forEach((type) => {
                                    let bill_child = bill.childs[type.type_id];
                                    type.amount = bill_child ? parseFloat(bill_child.amount) : 0;
                                    type.calculation = bill_child ? bill_child.calculation : type.calculation;
                                    if(parseFloat(type.amount) > 0)
                                    {
                                        if(key === 0)
                                        {
                                            total_micellaneous_cost += parseFloat(type.amount);
                                        }else{
                                            total_charge += parseFloat(type.amount);
                                        }
                                        grand_total += parseFloat(type.amount);
                                        if(parseInt(type.calculation) === 2)
                                        {
                                            grand_total -= parseFloat(type.amount);
                                        }
                                    }

                                });
                            });
                        });
                        this.inputField.total_micellaneous_cost = parseFloat(total_micellaneous_cost).toFixed(2);
                        this.inputField.total_charge = parseFloat(total_charge).toFixed(2);
                        this.inputField.grand_total = parseFloat(grand_total).toFixed(2);
                        this.errors = {};
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }
                })
                .catch((error) => {
                    this.errors = true;
                });
        },
        onSearch(search, loading){
            if(search.length) {
                this.invoices = [];
                loading(true);
                axios.get(`/commercial/export/cf_export_bill/invoice_list/${search}`)
                .then(response => {
                    this.invoices = response.data;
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
        setExportData()
        {
            this.inputField.total_invoice_qty = "";
            this.inputField.total_invoice_value = "";
            this.inputField.bl_no = "";
            this.inputField.bl_date = "";
            let invoice =  this.invoices.filter((invoice) => {
                    return (
                        parseInt(invoice.id) == parseInt(this.inputField.export_master_id)
                    );
                })[0];
            this.inputField.total_invoice_qty = invoice.total_invoice_qty;
            this.inputField.total_invoice_value = invoice.total_invoice_value;
            this.inputField.bl_no = invoice.bl_no;
            this.inputField.bl_date = invoice.bl_date;
        },
        toggleCheckbox(type) {
            type.calculation = type.calculation === '1' ? '2' : '1';
            this.calculateTotal();
        },
        calculateTotal() {
            let total_micellaneous_cost = 0;
            let total_charge = 0;
            let grand_total = 0;

            Object.values(this.inputField.category_groups).forEach((group,key) => {
                Object.values(group).forEach((category) => {
                    Object.values(category.type_list).forEach((type) => {
                        if(parseFloat(type.amount) > 0)
                        {
                            if(key === 0)
                            {
                                total_micellaneous_cost += parseFloat(type.amount);
                            }else{
                                total_charge += parseFloat(type.amount);
                            }
                            grand_total += parseFloat(type.amount);
                            if(parseInt(type.calculation) === 2)
                            {
                                grand_total -= parseFloat(type.amount);
                            }
                        }

                    });
                });
            });
            this.inputField.total_micellaneous_cost = parseFloat(total_micellaneous_cost).toFixed(2);
            this.inputField.total_charge = parseFloat(total_charge).toFixed(2);
            this.inputField.grand_total = parseFloat(grand_total).toFixed(2);
        },

        save() {
            this.btn_loader = true;
            if(!this.inputField.export_master_id)
            {
                 $.notify('Invoice No. is required','error');
            }else if(!this.inputField.bl_no)
            {
                 $.notify('B/L No field is required','error');
            }else if(!this.inputField.bl_date)
            {
                 $.notify('B/L Date field is required','error');
            }else if(parseFloat(this.inputField.grand_total) <= 0)
            {
                 $.notify('Grand Total value must be greater than 0!','error');
            } else {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };
                let formData = new FormData();
                if (this.bill_files) {
                    for (var i = 0; i < this.bill_files.length; i++) {
                        let file = this.bill_files[i];

                        formData.append("files[" + i + "]", file);
                    }
                }
                formData.append("fields", JSON.stringify(this.inputField));
                axios
                    .post("/bill_tracking/bill_receive/export_cnf_bill_store", formData, config)
                    .then((res) => {
                        if (res.data.type === 'success') {
                            this.$emit('resoldTableData');
                            this.$parent.supplierInvoice = false;
                            this.$emit('hideModal');
                        }
                        this.btn_loader = false;
                        $.notify(res.data.message, res.data.type);
                    }).catch((err) => {
                        console.log(err);
                    });
            }
        },
        onFileChange(event) {
            this.bill_files = event.target.files;
        },
    },
};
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
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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


/* This bridges the gap so you can mouse into the tooltip without it disappearing */



/* CSS Triangles - see Trevor's post */


#invoice_table td b {
    font-size: 10px;
}

#invoice_table th,
#invoice_table th {
    white-space: nowrap;
}

.input_size {
    font-size: 10px;
    height: 30px !important;
}

.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
    margin: 0;
    vertical-align: middle;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #101010;
    -webkit-transition: 0.4s;
    transition: 0.4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #089bab;
}

input:focus+.slider {
    box-shadow: 0 0 1px #101010;
}

input:checked+.slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
</style>
