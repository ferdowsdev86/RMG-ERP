<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to Consignment List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">C&F Import
                        Charge</h5>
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
                                <div class="row">
                                    <div class="col-2">
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <v-select class="select-data" v-model="inputField.type"
                                                :options="['Internal', 'External']" placeholder="Choose Type..."></v-select>
                                            <label for="type"> Type </label>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group mb-0 pb-0 has-float-label">
                                            <input type="file" class="form-control"
                                                    style="line-height: 17px; margin-bottom: 0px;"
                                                    @change="onFileChange($event)" id="files" ref="files"
                                                    multiple="multiple"/>
                                            <label :for="'file_path'">File</label>
                                        </div>
                                    </div>
                                    <div class="col-4 pb-0" v-if="inputField.type == 'External'">
                                        <div class="form-group mb-0 pb-0 has-float-label has-required">
                                            <v-select v-model="inputField.cnf_agent_id" :options="agents" id="supplier_id"
                                                    label="name" :reduce="(sup) => parseInt(sup.id)"
                                                    placeholder="Select Please..."></v-select>
                                            <label for="supplier_id">C&F Agents</label>
                                        </div>
                                    </div>
                                    <div class="col-2 pb-0" v-if="inputField.type == 'External'">
                                        <div class="form-group mb-0 pb-0 has-float-label has-required">
                                            <v-select v-model="inputField.epz_id" :options="epzs" id="epz_id"
                                                    label="name" :reduce="(epz) => parseInt(epz.id)"
                                                    placeholder="Select Please..."></v-select>
                                            <label for="epz_id">EPZ/Port</label>
                                        </div>
                                    </div>
                                    <div class="col-2 pb-0" v-if="inputField.type == 'External'">
                                        <div class="form-group mb-0 pb-0 has-float-label has-required">
                                            <input type="date" class="form-control" v-model="inputField.bill_of_date" id="bill_of_date"/>
                                            <label for="bill_of_date">Bill/Invoice Date</label>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <input type="text" class="form-control text-right" id="package_qty" v-model="inputField.file_no" readonly>
                                            <label for="import_master_id" >File No.</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-2 col-sm-4" v-else>
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <v-select v-model="inputField.file_id" :filterable="false" @input="setFileData()"
                                                :options="files" label="file_no" :reduce="file => file.file_id" @search="onSearch"
                                                id="file_no" placeholder="Type to search File No. ...">
                                                <template slot="no-options">
                                                    Type to search File No. ...
                                                </template>
                                            </v-select>
                                            <label for="file_no">File No.</label>
                                        </div>
                                    </div> -->
                                    <div class="col-md-2 col-sm-4" v-if="inputField.id">
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <input type="text" class="form-control text-right" id="bl_no" v-model="inputField.bl_no" readonly>
                                            <label for="bl_no" >BL No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4" v-else>
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <v-select v-model="inputField.import_master_id" :filterable="false" @input="setConsignmentData()"
                                                :options="consignments" label="bl_no" @search="onSearch"
                                                :reduce="consignment => consignment.import_master_id" id="import_master_id"
                                                placeholder="Type to search BL No. ...">
                                                <template slot="no-options">
                                                    Type to search BL No. ...
                                                </template>
                                            </v-select>
                                            <label for="import_master_id">BL No.</label>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <input type="text" class="form-control text-right" id="bl_date"
                                                v-model="inputField.bl_date" readonly>
                                            <label for="bl_date">BL Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <input type="text" class="form-control text-right" id="ctns"
                                                v-model="inputField.package" readonly>
                                            <label for="ctns">CTNS</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <input type="text" class="form-control text-right" id="pkg_value"
                                                v-model="inputField.pkg_value" readonly>
                                            <label for="pkg_value">INV Value US $</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group mb-0 pb-0 has-required has-float-label">
                                            <input type="text" class="form-control" id="bill_no"
                                                v-model="inputField.bill_no">
                                            <label for="bill_no">{{ inputField.type == 'Internal' ? 'BE No.' : 'Bill/Invoice No.' }}</label>
                                        </div>
                                    </div>
                                    <div class="col-2 pb-0" v-if="inputField.type == 'External'">
                                        <div class="form-group mb-0 pb-0 has-float-label">
                                            <input type="text" class="form-control text-right" v-model="inputField.exchange_rate" id="exchange_rate"/>
                                            <label for="exchange_rate">Exchange Rate</label>
                                        </div>
                                    </div>
                                    <div class="col-10 pb-0" v-if="inputField.type == 'External'">
                                        <div class="form-group mb-0 pb-0 has-float-label">
                                            <input type="text" class="form-control" v-model="inputField.remarks" id="remarks"/>
                                            <label for="remarks">Remarks</label>
                                        </div>
                                    </div>

                                </div>
                                <div class="row" v-if="inputField.type == 'Internal'">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-sm" id="invoice_table">
                                            <tbody>
                                                <tr>
                                                    <td class="text-left"
                                                        style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;">
                                                        <b style="font-size: 16px;">Miscellaneous</b>
                                                    </td>
                                                    <!-- <td class="text-left"
                                                        style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;">
                                                        <b style="font-size: 16px;">Account</b>
                                                    </td> -->
                                                    <td class="text-center"
                                                        style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;">
                                                        <b>Inc.&nbsp;(+)&nbsp;/&nbsp;Exc.&nbsp;(-)</b>
                                                    </td>
                                                    <td colspan="2"
                                                        style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;">
                                                    </td>
                                                </tr>
                                                <template v-for="(group, i) in inputField.internal.category_groups">
                                                    <template v-for="(category, j) in group">
                                                        <tr :key="i + '_' + j">
                                                            <td style="font-weight:bold;" colspan="5"><span v-if="i === 0">{{
                                                                alphabets[j] }}) </span>{{ category.cat_name }}</td>
                                                        </tr>
                                                        <tr v-for="(type, k) in category.type_list" :key="i + '_' + j + '_' + k">
                                                            <td>{{ k + 1 }}. {{ type.type_name }}</td>
                                                            <!-- <td>
                                                                <v-select
                                                                    v-if="type.type_id == 60 || type.type_id == 33 || type.type_id == 34 || type.type_id == 35 || type.type_id == 36"
                                                                    v-model="type.account_id" :options="chart_of_accounts"
                                                                    label="value" :reduce="(acc) => acc.id"
                                                                    :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account..." :required="type.amount > 0 ? true : false" />
                                                            </td> -->
                                                            <td class="text-center">
                                                                <label class="switch">
                                                                    <input type="checkbox" @click="toggleCheckbox(type)"
                                                                        :checked="parseInt(type.calculation) === 2 ? true : false">
                                                                    <div class="slider round"></div>
                                                                </label>
                                                            </td>
                                                            <td class="text-right" style="border-right:1px solid white;">TK</td>
                                                            <td style="border-left:1px solid white;">
                                                                <input style="font-size:14px;" @keydown.enter="focusNext($event)" type="text" v-model="type.amount"
                                                                    @input="calculateTotal()"
                                                                    class="form-control text-right input_size bg-white"
                                                                    :id="`miscellaneous_${i + '_' + j + '_' + k}`"/>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="i">
                                                        <td>
                                                            <b style="font-size: 14px;" v-if="i === 0">
                                                                Miscellaneous Account
                                                            </b>
                                                        </td>
                                                        <!-- <td style="width: 450px;">
                                                            <v-select v-if="i === 0"
                                                                v-model="inputField.internal.miscellaneous_account_id"
                                                                :options="chart_of_accounts" label="value" :reduce="(acc) => acc.id"
                                                                :selectable="acc => acc.selectable"
                                                                placeholder="Select Account..." :required="inputField.internal.total_miscellaneous_cost > 0 ? true : false"/>
                                                        </td> -->
                                                        <td class="text-right">
                                                            <b style="font-size: 14px;">
                                                                SUB&nbsp;TOTAL
                                                            </b>
                                                        </td>
                                                        <td class="text-right" style="border-right:1px solid white;"><b
                                                                style="font-size: 14px;">TK</b></td>
                                                        <td class="text-right" v-if="i === 0" style="border-left:1px solid white;">
                                                            <b style="font-size: 14px;">{{
                                                                inputField.internal.total_miscellaneous_cost }}</b>
                                                        </td>
                                                        <td class="text-right" v-if="i === 1" style="border-left:1px solid white;">
                                                            <b style="font-size: 14px;">{{ inputField.internal.total_charge }}</b>
                                                        </td>
                                                    </tr>
                                                </template>



                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-primary">
                                                    <td class="text-right" colspan="2"><b style="font-size: 14px;">GRAND TOTAL</b>
                                                    </td>
                                                    <td class="text-right" style="border-right:1px solid #089bab;">
                                                        <b style="font-size: 14px;">TK</b>
                                                    </td>
                                                    <td class="text-right" style="border-left:1px solid #089bab;">
                                                        <b style="font-size: 14px;">{{ inputField.internal.grand_total }}</b>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="row" v-if="inputField.type == 'External'">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-sm" id="invoice_table">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th class="text-center text-uppercase">Particulars of Charges</th>
                                                    <th class="text-center  text-uppercase"></th>
                                                    <th class="text-center  text-uppercase">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr v-for="(type, i) in inputField.external.category" :key="i">
                                                    <td style="font-weight:bold;"><span>{{ i+1 }}. </span>{{ type.type_name }}
                                                    </td>
                                                    <!-- <td style="width: 450px;">
                                                        <v-select v-model="type.account_id" :options="chart_of_accounts"
                                                            label="value" :reduce="(acc) => acc.id"
                                                            :selectable="acc => acc.selectable" placeholder="Select Account..." />
                                                    </td> -->
                                                    <td class="text-right"><b>TK</b></td>
                                                    <td style="border-left:1px solid white;">
                                                        <input style="font-size:14px;" type="text" @keydown.enter="focusNext($event)" v-model="type.amount"
                                                            @input="calculateExtTotal()"
                                                            class="form-control text-right input_size bg-white"
                                                            :id="`external_cost_${i}`" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td class="text-right"><b style="font-size: 14px;">TOTAL</b> </td>
                                                    <td class="text-right"><b>TK</b></td>
                                                    <td class="text-right">
                                                        <b style="font-size: 14px;">{{ inputField.external.sub_total }}</b>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right"><b style="font-size: 14px;">ITC LESS (-)</b> </td>
                                                    <td class="text-right"><b>TK</b></td>
                                                    <td class="text-right">

                                                        <b style="font-size: 14px;"><input type="text" v-model="inputField.external.discount_amount" @input="inputField.external.grand_total = parseFloat(inputField.external.sub_total || 0) - parseFloat(inputField.external.discount_amount || 0)" min="0" class="form-control bg-white text-right"></b>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right"><b style="font-size: 14px;">GRAND TOTAL</b> </td>
                                                    <td class="text-right"><b>TK</b></td>
                                                    <td class="text-right">
                                                        <b style="font-size: 14px;">{{ inputField.external.grand_total }}</b>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                </div>
                            </template>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger btn-sm mr-2"
                        @click="$emit('hideModal')"><i class="fa fa-times"></i> Close
                    </button>
                    <template>
                        <button class="btb btn-sm btn-success" style="font-size: 14px;" @click="save()" :disabled="btn_disabled">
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
    name: "CNFChargeImport",
    data() {
        return {
            loader:false,
            files: [],
            bill_files:[],
            consignments: [],
            chart_of_accounts: [],
            alphabets: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'],
            btn_loader: false,
            btn_disabled: false,
            inputField: {
                type: 'Internal',
                bl_no: '',
                file_id: null,
                file_no: null,
                import_master_id: null,
                epz_id:'',
                cnf_agent_id:'',
                package: '',
                bl_date: '',
                pkg_value: '',
                bill_no: '',
                bill_type:'',
                remarks:'',
                exchange_rate:'',
                internal: {
                    miscellaneous_account_id: null,
                    category_groups: [],
                    total_miscellaneous_cost: '',
                    total_charge: '',
                    grand_total: '',
                },
                external: {
                    category: [],
                    sub_total: '',
                    discount_amount: '',
                    grand_total: '',
                },
            }
        };
    },

    props: ["fields","agents","epzs"],

    mounted() {
    },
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
        sortExternalCategories(category)
        {
            return category.sort(function(a, b) {
                // Convert both type_names to lowercase for case-insensitive sorting
                let typeA = a.type_name.toLowerCase();
                let typeB = b.type_name.toLowerCase();

                // Compare type names
                if (typeA < typeB) {
                    return -1;
                } else if (typeA > typeB) {
                    return 1;
                } else {
                    return 0;
                }
            });
},
        async getCategories() {
            await axios.get('/bill_tracking/bill_receive/getCategories')
                .then(response => {
                    this.inputField.internal.category_groups = response.data.internal_categories;
                    this.inputField.external.category = this.sortExternalCategories(response.data.external_categories);
                    this.chart_of_accounts = response.data.chart_of_accounts;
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
            this.loader = true;
            axios
                .get(`/commercial/import/cf_import_bill_show/${this.fields.subject_id}`)
                .then((response) => {
                    this.loader = false;
                    if(response.data.type === 'success')
                    {
                        const bill = response.data.bill;
                        this.inputField.type = bill.type;
                        this.inputField.subject_id= bill.id;
                        this.inputField.file_id=bill.file_id;
                        this.inputField.file_no=bill.file_no;
                        this.inputField.import_master_id= bill.import_master_id;
                        this.inputField.bill_no= bill.bill_no;
                        this.inputField.bl_no= bill.bl_no;
                        this.inputField.bl_date= bill.bl_date;
                        this.inputField.package= bill.package;
                        this.inputField.pkg_value= bill.pkg_value;
                        this.inputField.bill_type= bill.bill_type;
                        this.inputField.cnf_agent_id= bill.cnf_agent_id;
                        this.inputField.epz_id= bill.epz_id;
                        this.inputField.remarks= this.fields.remarks;
                        this.inputField.exchange_rate= this.fields.exchange_rate;

                        if(this.inputField.type === 'Internal')
                        {
                            this.inputField.internal.total_miscellaneous_cost= bill.total_micellaneous_cost;
                            this.inputField.internal.total_charge= bill.total_charge;
                            this.inputField.internal.grand_total= bill.grand_total;

                            let total_micellaneous_cost = 0;
                            let total_charge = 0;
                            let grand_total = 0;
                            Object.values(this.inputField.internal.category_groups).forEach((group,key) => {
                                Object.values(group).forEach((category) => {
                                    Object.values(category.type_list).forEach((type) => {

                                        let bill_child = bill.childs[parseInt(type.type_id)];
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
                            this.inputField.internal.total_miscellaneous_cost = parseFloat(total_micellaneous_cost).toFixed(2);
                            this.inputField.internal.total_charge = parseFloat(total_charge).toFixed(2);
                            this.inputField.internal.grand_total = parseFloat(grand_total).toFixed(2);
                        }else{
                            this.inputField.external.grand_total= bill.grand_total;
                            let sub_total = 0;
                            let discount_amount = 0;
                            let grand_total = 0;
                            Object.values(this.inputField.external.category).forEach((type) => {
                                console.log(bill.childs,type);
                                let bill_child = bill.childs[parseInt(type.id)];
                                type.amount = bill_child ? parseFloat(bill_child.amount) : 0;
                                if(parseFloat(type.amount) > 0)
                                {
                                    grand_total += parseFloat(type.amount);
                                }

                            });
                            this.inputField.external.sub_total = parseFloat(grand_total).toFixed(2);
                            this.inputField.external.discount_amount = parseFloat(bill.discount_amount || 0).toFixed(2);
                            this.inputField.external.grand_total = parseFloat(grand_total) - parseFloat(bill.discount_amount || 0).toFixed(2);
                        }

                        this.errors = {};
                        // this.loader = false;
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }
                })
                .catch((error) => {
                    this.errors = true;
                });
        },

        onSearch(search, loading) {
            if (search.length) {
                // this.files = [];
                this.consignments = [];
                loading(true);
                axios.get(`/commercial/import/cf_import_bill/bl_list?search_text=${encodeURIComponent(search)}`)
                    .then(response => {
                        // this.files = response.data;
                        this.consignments = response.data;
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
        setFileData() {
            // this.fields.id = "";
            this.inputField.bl_no = "";
            this.inputField.import_master_id = null;
            this.inputField.bill_no = "";
            this.inputField.bl_date = "";
            this.inputField.package = "";
            this.inputField.pkg_value = "";
            this.consignments = [];
            this.consignments = this.files.filter((file) => {
                return (
                    parseInt(file.file_id) == parseInt(this.inputField.file_id)
                );
            })[0].consignments;

        },
        setConsignmentData() {

            this.inputField.file_id = "";
            this.inputField.file_no = "";
            this.inputField.epz_id = "";
            this.inputField.cnf_agent_id = "";
            this.inputField.bl_no = "";
            this.inputField.bl_date = "";
            this.inputField.package = "";
            this.inputField.pkg_value = "";
            let consignment = this.consignments.filter((consignment) => {
                return (
                    parseInt(consignment.import_master_id) == parseInt(this.inputField.import_master_id)
                );
            })[0];
            this.inputField.file_id = consignment.file_id;
            this.inputField.file_no = consignment.file_no;
            this.inputField.epz_id = consignment.epz_id ? parseInt(consignment.epz_id) : '';
            this.inputField.cnf_agent_id = consignment.cnf_agent_master_id ? parseInt(consignment.cnf_agent_master_id) : '';
            this.inputField.bl_no = consignment.bl_no;
            this.inputField.bl_date = consignment.bl_date;
            this.inputField.package = consignment.package;
            this.inputField.pkg_value = consignment.pkg_value;
            this.inputField.bill_type = consignment.bill_type;
        },
        toggleCheckbox(type) {
            type.calculation = type.calculation === '1' ? '2' : '1';
            this.calculateTotal();
        },
        calculateTotal() {
            let total_miscellaneous_cost = 0;
            let total_charge = 0;
            let grand_total = 0;

            Object.values(this.inputField.internal.category_groups).forEach((group, key) => {
                Object.values(group).forEach((category) => {
                    Object.values(category.type_list).forEach((type) => {
                        if (parseFloat(type.amount) > 0) {
                            if (key === 0) {
                                total_miscellaneous_cost += parseFloat(type.amount);
                            } else {
                                total_charge += parseFloat(type.amount);
                            }
                            grand_total += parseFloat(type.amount);
                            if (parseInt(type.calculation) === 2) {
                                grand_total -= parseFloat(type.amount);
                            }
                        }

                    });
                });
            });
            this.inputField.internal.total_miscellaneous_cost = parseFloat(total_miscellaneous_cost).toFixed(2);
            this.inputField.internal.total_charge = parseFloat(total_charge).toFixed(2);
            this.inputField.internal.grand_total = parseFloat(grand_total).toFixed(2);
        },
        calculateExtTotal() {
            let sub_total = 0;
            let grand_total = 0;

            Object.values(this.inputField.external.category).forEach((type, key) => {
                if (parseFloat(type.amount) > 0) {
                    sub_total += parseFloat(type.amount);
                }
            });
            this.inputField.external.sub_total = parseFloat(sub_total).toFixed(2);
            this.inputField.external.grand_total = (parseFloat(this.inputField.external.sub_total) - parseFloat(this.inputField.external.discount_amount || 0)).toFixed(2);
        },
        save() {
            if(this.btn_disabled)
            {
                return;
            }
            this.btn_loader = true;
            console.log(this.inputField.type == 'Internal' && parseFloat(this.inputField.internal.grand_total) <= 0, parseFloat(this.inputField.internal.grand_total));
            if (!this.inputField.type) {
                $.notify('Type field is required', 'error');
                this.btn_loader = false;
            } else if (!this.inputField.file_id) {
                $.notify('File No. is required', 'error');
                this.btn_loader = false;
            } else if (!this.inputField.import_master_id) {
                $.notify('BL No. is required', 'error');
                this.btn_loader = false;
            } else if (!this.inputField.bill_no) {
                $.notify('Bill No. field is required', 'error');
                this.btn_loader = false;
            } else if (this.inputField.type == 'Internal' && (this.inputField.internal.grand_total == '' || parseFloat(this.inputField.internal.grand_total) <= 0)) {
                $.notify('Grand Total value must be greater than 0!', 'error');
                this.btn_loader = false;
            } else if (this.inputField.type == 'External' && (this.inputField.external.grand_total == '' || parseFloat(this.inputField.external.grand_total) <= 0)) {
                $.notify('Grand Total value must be greater than 0!', 'error');
                this.btn_loader = false;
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
                this.btn_disabled = true;
                axios
                    .post("/bill_tracking/bill_receive/import_cnf_bill_store", formData, config)
                    .then((res) => {

                        if (res.data.type === 'success') {
                            this.$emit('resoldTableData');
                            this.$parent.supplierInvoice = false;
                            this.$emit('hideModal');
                        }
                        this.btn_loader = false;
                        this.btn_disabled = false;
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
