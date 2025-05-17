<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-heading">
                <b>Contract Information</b>
            </div>
            <div class="panel-body">
                <table class="table table-bordered">
                    <tr class="border-bottom-none">
                        <th class="border-right-none">Buyer</th>
                        <td class="border-left-none">
                            {{ resultData.sales.b_name }}

                        </td>
                        <th class="border-right-none margin-right">
                            Export LC / Contract No
                        </th>
                        <td class="border-right-none">
                            {{ resultData.sales.lc_contract_no }}
                        </td>
                        <th class="border-right-none">Contract Qty</th>
                        <td class="border-left-none">
                            {{ resultData.total_qty }}
                        </td>
                        <th class="border-right-none">Export Type</th>
                        <td>{{ resultData.sales.lc_contract_type }}</td>
                    </tr>
                    <tr class="">
                        <th class="border-right-none">Unit</th>
                        <td class="border-left-none">
                            {{ resultData.sales.hr_unit_name }}
                        </td>
                        <th class="border-right-none margin-right">
                            Contract Source
                        </th>
                        <td class="border-right-none">
                            {{ resultData.sales.contract_no_by }}
                        </td>
                        <th class="border-right-none">Contract Value</th>
                        <td class="border-left-none">
                            {{ resultData.total_value }}
                        </td>
                        <th class="border-right-none">Contract Issue Date</th>
                        <td>{{ resultData.sales.contract_issue_date }}</td>
                    </tr>
                    <tr  v-if="parseInt(resultData.sales.lsa_status) === 1">
                        <th class="border-right-none">Apparel Issue Date</th>
                        <td><input type="date" class="form-control" v-model="inputField.apparel_issue_date"  /></td>
                        <th class="border-right-none">HS Code</th>
                        <td colspan="3">
                            <v-select multiple
                                class="select-data"
                                v-model="inputField.hs_codes"
                                :options="data.hs_codes"
                                label="hs_code"
                                :reduce="(hs) => hs.id"
                                placeholder="Select Please..."
                            ></v-select>
                        </td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="panel panel-info">
            <div class="panel-heading">
                <b>Amend Information</b>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-sm table-bordered" style="width:100%;">
                            <thead>
                                <tr class="text-center">
                                    <th>Amend No</th>
                                    <th>Amend Date</th>
                                    <th>Amend Value</th>
                                    <th>Amend Apparel Date</th>
                                    <th>Send to Bank</th>
                                    <th>Sending Date</th>
                                    <th>Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="Object.values(inputField.amends).length > 0">
                                    <tr class="text-center" v-for="(amend,i) in Object.values(inputField.amends)" :key="i">
                                        <td>{{ amend.amend_no }}</td>
                                        <td>{{ amend.elc_amend_date }}</td>
                                        <td>{{ amend.lsa_value ? amend.lsa_value : amend.contract_value  }}</td>
                                        <td><input type="date" class="form-control" v-model="amend.amend_apparel_date"  /></td>
                                        <td>
                                            <input class="form-check-input" type="checkbox" id="sendToBankToggle" v-model="amend.sending_bank"
                                                :true-value="1" :false-value="0" @change="handleSendToBank(amend)"
                                                style="margin-top: -0.30rem;">
                                        </td>
                                        <td >
                                            <input  v-if="amend.sending_bank == 1"  type="date" class="form-control" v-model="amend.sending_date" />
                                        </td>
                                        <td>

                                            <a v-if="resultData.sales.mr_buyer_b_id == 68 && resultData.sales.lsa_status ==1" :href="'/merch/sales_contract/report_pdf_download/'+resultData.sales.id+'?amend_seclected_id='+ amend.id +'&type=lsa_sales_contract'"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print" target="_blank">
                                                                            <i class="fa fa-download"
                                                                                :class="'text-success'"></i><span
                                                                                class="text-black">Download</span>
                                                                        </a>

                                            <a v-else :href="'/merch/sales_contract/report_pdf_download/'+resultData.sales.id+'?amend_seclected_id='+ amend.id"
                                                class="dropdown-item btn btn-sm btn-secondary hidden-print" target="_blank">
                                                <i class="fa fa-download"
                                                    :class="'text-success'"></i><span
                                                    class="text-black">Download</span>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-info">
            <div class="panel-heading">
                <b>Bank Information</b>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-4">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                class="select-data"
                                v-model="inputField.file"
                                :options="resultData.file"
                                label="file_no"
                                :reduce="(file_no) => file_no.id"
                                placeholder="Choose File..."
                            ></v-select>

                            <label for="file">File</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                class="select-data"
                                id="buyer_bank"
                                v-model="inputField.buyer_bank"
                                :options="resultData.bank"
                                label="bank_name"
                                :reduce="(bank_name) => bank_name.id"
                                placeholder="Choose Bank..."
                                @input="bankToBranch(inputField.buyer_bank,1)"
                            ></v-select>
                            <label for="buyer_bank">Buyer Bank</label>
                        </div>
                    </div>
                       <div class="col-4">
                        <div class="form-group has-float-label">
                            <v-select
                                class="select-data"
                                 id="buyer_bank_branch_id"
                                v-model="inputField.buyer_bank_branch_id"
                                :options="buyer_bank_branch_id"
                                label="branch_name"
                                :reduce="(branch_name) => branch_name.id"
                            ></v-select>

                            <label for="buyer_bank_branch_id">Buyer Bank Branch</label>
                        </div>
                    </div>
                    <template v-if="parseInt(resultData.sales.lsa_status) === 1">
                        <div class="col-4">
                            <div class="form-group has-required has-float-label">
                                <v-select
                                    class="select-data"
                                    id="buyer_apparel_bank_id"
                                    v-model="inputField.buyer_apparel_bank_id"
                                    :options="resultData.bank.filter(bnk => parseInt(bnk.type) === 2)"
                                    label="bank_name"
                                    :reduce="(bank_name) => bank_name.id"
                                    placeholder="Choose Bank..."
                                    @input="bankToBranch(inputField.buyer_apparel_bank_id,3)"
                                ></v-select>
                                <label for="buyer_apparel_bank_id">Apparel Buyer Bank</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group has-float-label">
                                <v-select
                                    class="select-data"
                                    id="buyer_apparel_bank_branch_id"
                                    v-model="inputField.buyer_apparel_bank_branch_id"
                                    :options="buyer_apparel_bank_branch_id"
                                    label="branch_name"
                                    :reduce="(branch_name) => branch_name.id"
                                ></v-select>

                                <label for="buyer_apparel_bank_branch_id">Apparel Buyer Bank Branch</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group has-required has-float-label">
                                <v-select
                                    class="select-data"
                                    id="ref_lien_bank_id"
                                    v-model="inputField.ref_lien_bank_id"
                                    :options="resultData.bank"
                                    label="bank_name"
                                    :reduce="(bank_name) => bank_name.id"
                                    placeholder="Choose Bank..."
                                    @input="bankToBranch(inputField.ref_lien_bank_id,4)"
                                ></v-select>
                                <label for="ref_lien_bank_id">Apparel Lien Bank</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group has-float-label">
                                <v-select
                                    class="select-data"
                                    id="ref_lien_bank_branch_id"
                                    v-model="inputField.ref_lien_bank_branch_id"
                                    :options="ref_lien_bank_branch_id"
                                    label="branch_name"
                                    :reduce="(branch_name) => branch_name.id"
                                ></v-select>

                                <label for="ref_lien_bank_branch_id">Apparel Lien Bank Branch</label>
                            </div>
                        </div>
                    </template>
                    <div class="col-4">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                class="select-data"
                                id="supplier_bank"
                                v-model="inputField.supplier_bank"
                                :options="resultData.bank.filter(bnk => parseInt(bnk.type) === 1)"
                                 label="bank_name"
                                :reduce="(bank_name) => bank_name.id"
                                placeholder="Choose Bank..."
                                 @input="bankToBranch(inputField.supplier_bank,2)"
                            ></v-select>
                            <label for="supplier_bank">Lien Bank</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group has-float-label">
                            <v-select
                                class="select-data"
                                id="lc_bank_branch_id"
                                v-model="inputField.lc_bank_branch_id"
                                :options="lc_bank_branch_id"
                                label="branch_name"
                                :reduce="(branch_name) => branch_name.id"
                            ></v-select>
                            <label for="lc_bank_branch_id">Lien Bank Branch</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="row">
                            <div class="col-5">
                                <div
                                    class="form-group  has-float-label"
                                >
                                    <input
                                        type="number"
                                        v-model="inputField.value"
                                        class="form-control"
                                        autocomplete="off"
                                        placeholder="Enter Value"
                                    />

                                    <label for="country">Value</label>
                                </div>
                            </div>
                            <div class="col-7">
                                <div
                                    class="form-group  has-float-label"
                                >
                                    <v-select
                                        class="select-data"
                                        v-model="inputField.currency"
                                        :options="
                                            Object.values(
                                                resultData.currency_mode
                                            )
                                        "
                                        label="currency_name"
                                        placeholder="Choose Currency..."
                                        :reduce="(currency_name) => currency_name.id"
                                    ></v-select>

                                    <label for="country">Currency</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group  has-float-label">
                            <input
                                type="text"
                                v-model="inputField.ud_no"
                                class="form-control"
                                autocomplete="off"
                                placeholder="Enter UD No."
                            />

                            <label for="country">UD NO.</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group  has-float-label">
                            <input
                                type="date"
                                v-model="inputField.ud_date"
                                class="form-control"
                                autocomplete="off"
                            />

                            <label for="country">UD Date</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="submit-invoice invoice-save-btn pull-right">
                            <button
                                type="button"
                                @click="save"
                                class="btn btn-outline-success"
                            >
                                <i class="fa fa-save"></i> Save
                            </button>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
export default {
    name: "SalesContractEdit",
    data() {
        return {
            resultData: [],
            sending_bank: 0,
            inputField: {
                file: null,
                buyer_bank: null,
                supplier_bank: null,
                buyer_bank_branch_id:null,
                lc_bank_branch_id:null,
                value: null,
                currency: null,
                buyer_apparel_bank_id:null,
                buyer_apparel_bank_branch_id:null,
                ref_lien_bank_id:null,
                ref_lien_bank_branch_id:null,
                apparel_issue_date:null,
                amends:[],
                hs_codes:[]
            },
            lc_bank_branch_id:[],
            buyer_bank_branch_id:[],
            buyer_apparel_bank_branch_id:[],
            ref_lien_bank_branch_id:[],
        };
    },

    props: ["data"],

    mounted() {
        this.inputField.file = this.resultData.sales.file_no_id;

        this.inputField.buyer_bank = this.resultData.sales.btb_bank_id
            ? parseInt(this.resultData.sales.btb_bank_id)
            : null;
        this.inputField.buyer_bank_branch_id = this.resultData.sales.buyer_bank_branch_id
            ? parseInt(this.resultData.sales.buyer_bank_branch_id)
            : null;

        this.inputField.buyer_apparel_bank_id = this.resultData.sales.buyer_apparel_bank_id
            ? parseInt(this.resultData.sales.buyer_apparel_bank_id)
            : null;
        this.inputField.buyer_apparel_bank_branch_id = this.resultData.sales.buyer_apparel_bank_branch_id
            ? parseInt(this.resultData.sales.buyer_apparel_bank_branch_id)
            : null;

        this.inputField.ref_lien_bank_id = this.resultData.sales.ref_lien_bank_id
            ? parseInt(this.resultData.sales.ref_lien_bank_id)
            : null;
        this.inputField.ref_lien_bank_branch_id = this.resultData.sales.ref_lien_bank_branch_id
            ? parseInt(this.resultData.sales.ref_lien_bank_branch_id)
            : null;

        this.inputField.supplier_bank = this.resultData.sales.lc_open_bank_id
            ? parseInt(this.resultData.sales.lc_open_bank_id)
            : null;
        this.inputField.lc_bank_branch_id = this.resultData.sales.lc_bank_branch_id
            ? parseInt(this.resultData.sales.lc_bank_branch_id)
            : null;



        this.inputField.value = this.resultData.sales.initial_value;
        this.inputField.currency = this.resultData.sales.currency_id? parseInt(this.resultData.sales.currency_id):'';

        this.inputField.ud_no = this.resultData.sales.ud_no;
        this.inputField.ud_date = this.resultData.sales.ud_date;
        this.inputField.apparel_issue_date = this.resultData.sales.apparel_issue_date;
        this.inputField.hs_codes = this.resultData.sales.hs_code ? JSON.parse(this.resultData.sales.hs_code) : [];
        this.inputField.amends = this.resultData.amend;
    },
    created() {
        this.resultData = this.data;
        this.buyer_bank_branch_id = this.data.branch;
        this.buyer_apparel_bank_branch_id = this.data.branch;
        this.lc_bank_branch_id = this.data.branch;
        this.ref_lien_bank_branch_id = this.data.branch;
        this.inputField.id = this.resultData.sales.id;

    },
    computed: {},
    methods: {
    handleSendToBank(row) {
        if (row.sending_bank == 1) {
            row.sending_bank = 1;
        } else {
            row.sending_bank = 0;
            row.sending_date ='';
        }
    },

    bankToBranch(data,condition){
 axios.get('/commercial/export/sales_contract/branch/'+data)
            .then((response) => {

                  if(condition==1){
                    this.buyer_bank_branch_id=response.data;
                    this.inputField.buyer_bank_branch_id=null;
                }else if(condition==2){
                    this.lc_bank_branch_id=response.data;
                    this.inputField.lc_bank_branch_id=null;
                }else if(condition == 3){
                    this.buyer_apparel_bank_branch_id=response.data;
                    this.inputField.buyer_apparel_bank_branch_id=null;
                }else{
                    this.ref_lien_bank_branch_id = response.data;
                    this.inputField.ref_lien_bank_branch_id = null;
                }
            })
            .catch((error) => {
                console.log(error);
            });
                },
        save() {
            try {
                axios
                    .post(
                        "/commercial/export/sales_contract/insert_bank_and_file_data",
                        this.inputField
                    )
                    .then((response) => {
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type=='success'){
                            window.location = "/commercial/export/sales_contract/sales_contract_list"
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
