<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="FOC Certificate"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    ></h5>
                    <button
                        type="button"
                        class="close"
                        @click="$emit('hideModal')"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div
                        class="modal-content-result content-result"
                        id="body_result_section"
                    >
                        <div class="panel">
                            <div class="panel-body">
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
                                <div v-else class="container-fluid">
                                    <div class="row">

                                        <div class="col-md-4">
                                            <div class="form-group has-requierd has-float-label">
                                                <input type="text" v-model="fields.lc_contract_no" id="sc_contract_no" class="form-control" readonly>
                                                <label for="lc_bank_branch_id">Sales Contract No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group has-requierd has-float-label">
                                                <v-select
                                                    class="select-data"
                                                    id="lc_bank_branch_id"
                                                    v-model="fields.amend_list" multiple
                                                    :options="amendList"
                                                    label="amend_no"
                                                    :reduce="(amend) => amend.amend_no" placeholder="Select Amend No. ..."
                                                ></v-select>
                                                <label for="lc_bank_branch_id">Amend No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group has-requierd has-float-label">
                                                <button
                                                    type="button"
                                                    @click="generateReport"
                                                    class="btn btn-success"
                                                >
                                                    <i class="fa fa-search"></i> Generate
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="printAreaOdc" v-if="showReport">
                                        <div class="row" v-if="report_loader">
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
                                        <div  class="col" v-else>
                                            <div class="row">
                                                <div class="col">
                                                    <div
                                                        style="
                                                            text-align: right !important;
                                                        "
                                                    >
                                                        <img
                                                            class=""
                                                            :src="image_src"
                                                            alt="Image Not Found"
                                                            style="max-height: 70px"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row fixed-a4-height">
                                                <div class="col">
                                                <p>{{ report_data.code }}</p><br>
                                                <p>
                                                {{ report_data.current_date }}
                                                </p>
                                                <br />
                                                <p>The Manager,</p>
                                                <p>{{report_data.bank_name}}</p>
                                                <p>{{ report_data.bank_address}}</p>
                                                <br />
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="80px;padding:0;vertical-align: top;"><b>Subject: </b></td>
                                                            <td style="vertical-align: top;"><b>Submission of Amendment No. {{ report_data.amend_list }} against Contract No. {{ report_data.lc_contract_no }} dated {{ report_data.contract_date }}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <p>Dear Sir,</p>
                                                <br />
                                                <p style="text-align:justify;">
                                                    We are submitting here with the following Contract Amendment {{ report_data.amend_list }}:
                                                </p>
                                               <table class="table table-borderless amend" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td><p style="text-decoration:underline;">amendment_section No. &amp; Date</p></td>
                                                            <td><p style="text-decoration:underline;">Buyer/Consignee</p></td>
                                                            <td style="text-align:center;"><p style="text-decoration:underline;">Increased/Decreased Value</p></td>
                                                            <td style="text-align:center;"><p style="text-decoration:underline;">Total Valued</p></td>
                                                        </tr>
                                                        <tr v-for="(amend,i) in report_data.amends" :key="i">
                                                            <td>
                                                                {{ amend.amend_no }}  Dated {{ amend.amend_date }}
                                                            </td>
                                                            <td>
                                                                {{ report_data.b_name }}<br> {{ report_data.b_country }}
                                                            </td>
                                                            <td style="text-align:center;">{{ report_data.currency_symbol ? report_data.currency_symbol : '$' }} {{ amend.amend_value }}</td>
                                                            <td style="text-align:center;">{{ report_data.currency_symbol ? report_data.currency_symbol : '$' }} {{ amend.after_amend_currenct_value }}</td>
                                                        </tr>
                                                    </tbody>
                                               </table>
                                               <p>Kindly acknowledge receipt.</p>
                                                <br />
                                                <p>Thanking you,</p>
                                                <p>Yours faithfully,</p>
                                                <p>
                                                    For {{ report_data.hr_unit_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)<br>
                                                </p>
                                                <br/>
                                                <p>Encls: <span style="text-decoration:underline;">As Stated</span></p>
                                            </div>
                                            </div>
                                            <div class="content-footer-part">
                                                <div
                                                    class="row bb-2"
                                                    style="font-style: italic"
                                                >
                                                    <p>
                                                        {{ report_data.hr_unit_name }}
                                                    </p>
                                                </div>
                                                <div
                                                    class="row footer-address-section"
                                                >
                                                    <div class="col br-2">
                                                        <p>
                                                            Factory:{{
                                                                report_data.hr_unit_address
                                                            }}
                                                        </p>
                                                        <p>
                                                            {{
                                                                report_data.hr_unit_telephone
                                                            }}
                                                        </p>
                                                        <p>
                                                            Email:mbmcomm@mbmdhaka.com
                                                        </p>
                                                    </div>
                                                    <div class="col">
                                                        <p>
                                                            Corporate Office: Plot:
                                                            # 1358, Road # 50
                                                            (old),9 (new)
                                                        </p>
                                                        <p>
                                                            Avenue # 11, Mirpur
                                                            DOHS,Dhaka, PABX:
                                                            +8809611 411 411
                                                        </p>
                                                        <p>
                                                            Email:info@mbmdhaka.com
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a
                        class="prev_btn btn btn-danger btn-sm"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        @click="$emit('hideModal')"
                        ><i class="las la-times"></i> Cancel
                    </a>
                    <button 
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="printFunction()"
                        tabindex="0"
                    >
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "LCAmendmentForwarding",
    data() {
        return {
            image_src: "",
            amendList:[],
            fields:{
                sc_id:'',
                lc_contract_no:'',
                amend_list:[]
            },
            report_data:{},
            showReport:false,
            loader:false,
            report_loader:false,
        };
    },
    props: ["item"],
    created() {
        this.fields.sc_id = this.item.id;
        this.fields.lc_contract_no = this.item.lc_contract_no;
        this.amendListData();
        
    },
    methods: {
        amendListData(){
            this.loader = true;
            this.amendList = [];
            try {
                axios
                    .get("/commercial/export/sales_contract/amend_list/" + this.item.id)
                    .then((response) => {
                        this.amendList = response.data;
                        this.loader = false;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        generateReport() {
            if(this.fields.amend_list.length > 0)
            {
                this.report_loader = true;
                this.report_data = {};
                try {
                    axios
                        .post("/commercial/export/sales_contract/lc_amendment_forwarding", this.fields)
                        .then((response) => {
                            this.report_data = response.data;
                            this.image_src = window.location.origin + response.data.hr_unit_logo;
                            this.showReport = true;
                            this.report_loader = false;
                        });
                } catch (e) {
                    console.log(e);
                }
            }else{
                $.notify('Please select amend no.','error');
            }
            
        },
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/odc-from-bank.css",
                ],
            });

            print.render(document.getElementById("printAreaOdc"));
        },
    },
};
</script>

<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}
.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit; /* [1] */
    z-index: 1055; /* [2] */
}
span {
    font-size: 12px;
}
table.subject td{padding: 0px !important;}
</style>
