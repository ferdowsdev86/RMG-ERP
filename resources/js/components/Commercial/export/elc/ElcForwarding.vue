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
                        <i class="las la-chevron-left"></i>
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

                                        <div class="col-md-3">
                                            <div class="form-group has-requierd has-float-label">
                                                <input type="text" v-model="item.elc_no" id="sc_contract_no" class="form-control" readonly>
                                                <label for="lc_bank_branch_id">ELC No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group has-requierd has-float-label">
                                                <v-select
                                                    class="select-data"
                                                    id="lc_bank_branch_id"
                                                    v-model="amend_id"
                                                    :options="amendList"
                                                    label="amend_no"
                                                    :reduce="(amend) => amend.id" placeholder="Select Amend No. ..."
                                                ></v-select>
                                                <label for="lc_bank_branch_id">Amend No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group has-requierd has-float-label">
                                                <v-select
                                                    class="select-data"
                                                    id="reason"
                                                    v-model="reason"
                                                    :options="reasonList"
                                                    label="value"
                                                    :reduce="(amend) => amend.key" placeholder="Select Please ..."
                                                ></v-select>
                                                <label for="reason">Alternate Option</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3" v-if="reason === 'remarks'">
                                            <div class="form-group has-requierd has-float-label">
                                                <input type="text" v-model="remarks" id="remarks" class="form-control">
                                                <label for="remarks">Amend Reason</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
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

                                                <p>Dear Sir,</p>
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="80px;padding:0;vertical-align: top;"><b>Subject: </b></td>
                                                            <td style="vertical-align: top;">
                                                                <b v-if="parseInt(report_data.amend_no) === 0">Submission of Original Export LC for replacement of Sales Contract No. {{ report_data.subject_sc_no }}</b>
                                                                <b v-else>Submission of Original Export LC (AM-{{ report_data.amend_no.toString().length === 1 ? '0'+report_data.amend_no : report_data.amend_no }})</b>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <template  v-if="parseInt(report_data.amend_no) === 0">
                                                    <p style="text-align:justify;">
                                                        We are submitting herewith the following original LC No. {{ report_data.elc_no }} DATED {{ report_data.elc_date }} which is
                                                        the replacement of Sales Contract No. {{ report_data.sc_text }}, valued for US$ {{ report_data.amend_value }} of Buyer {{ report_data.b_name }}.
                                                    </p>
                                                    <p>Details as below:</p>
                                                    <table class="table table-bordered table-sm" style="width:100%;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="text-align:center;font-weight: bold;white-space: nowrap;">Export LC No.</td>
                                                                    <td style="text-align:center;font-weight: bold;">Date</td>
                                                                    <td style="text-align:center;font-weight: bold;white-space: nowrap;">Buyer Name</td>
                                                                    <td style="text-align:center;font-weight: bold;">LC Value</td>
                                                                    <td style="text-align:center;font-weight: bold;">Replacement Contract No</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="text-align:center;white-space: nowrap;">{{ report_data.elc_no }}</td>
                                                                    <td style="text-align:center;white-space: nowrap;">{{ report_data.elc_date }}</td>
                                                                    <td style="text-align:center;white-space: nowrap;">{{ report_data.b_name }}</td>
                                                                    <td style="text-align:center;white-space: nowrap;">USD {{report_data.elc_value}}</td>

                                                                    <td style="text-align:center;white-space: nowrap;" v-html="report_data.sc_no"></td>

                                                                </tr>
                                                            </tbody>
                                                    </table>
                                                </template>
                                                <template v-else>
                                                    <p style="text-align:justify;">
                                                        We are submitting herewith the following amendment of Export LC No. {{ report_data.elc_no }} DATED {{ report_data.elc_date }} which is
                                                        the replacement of Sales Contract No. {{ report_data.sc_text }}, valued for US$ {{ parseFloat(report_data.prev_amend_value) > 0 ? report_data.prev_amend_value : report_data.amend_value }} of Buyer {{ report_data.b_name }}.
                                                    </p>
                                                    <p>Details as below:</p>
                                                    <table class="table table-bordered table-sm" style="width:100%;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="font-weight: bold;text-align:center;white-space: nowrap;">Export LC No.</td>
                                                                    <td style="font-weight: bold;text-align:center;">AM</td>
                                                                    <td style="font-weight: bold;text-align:center;white-space: nowrap;">
                                                                        <template v-if="reason === 'expiry_date'">Expiry Date</template>
                                                                        <template v-else-if="reason === 'remarks'">Amend Reason</template>
                                                                        <template v-else>Increase Value</template>
                                                                    </td>
                                                                    <td style="font-weight: bold;text-align:center;">Total LC Amount</td>
                                                                    <td style="font-weight: bold;text-align:center;">Replacement Contract No</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="text-align:center;white-space: nowrap;">{{ report_data.elc_no }}</td>
                                                                    <td style="text-align:center;">{{ report_data.amend_no.toString().length === 1 ? '0'+report_data.amend_no : report_data.amend_no  }}</td>
                                                                    <td style="text-align:center;white-space: nowrap;">
                                                                        <template v-if="reason === 'expiry_date'">
                                                                            {{item.expiry_date}}
                                                                        </template>
                                                                        <template v-else-if="reason === 'remarks'">
                                                                            {{remarks}}
                                                                        </template>
                                                                        <template v-else>
                                                                            USD {{ report_data.amend_value }}
                                                                        </template>
                                                                    </td>
                                                                    <td style="text-align:center;">
                                                                        USD {{report_data.elc_value}}
                                                                    </td>
                                                                    <td style="text-align:center;" v-html="report_data.sc_no"></td>
                                                                </tr>
                                                            </tbody>
                                                    </table>
                                                </template>

                                               <p>Kindly acknowledge receipt & update the same to BBOEMS Portal. </p>
                                               <template v-if="report_data.file_previous_all_elc.length > 0">
                                                <p>Also include the same in the Export LC under our File No. {{ report_data.file_no }}</p>
                                                    <table class="table table-bordered table-sm" style="width: auto;margin:0 auto;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;font-weight: bold;">Export LC No.</td>
                                                                <td style="text-align: center;font-weight: bold;">AM No</td>
                                                                <td style="text-align: center;font-weight: bold;">Buyer Name</td>
                                                                <td style="text-align: center;font-weight: bold;">Total Amound</td>
                                                            </tr>
                                                            <tr v-for="(elc,i) in report_data.file_previous_all_elc" :key="i">
                                                                <td style="text-align: center;">{{ elc.elc_no }}</td>
                                                                <td style="text-align: center;">{{ elc.amend_no }}</td>
                                                                <td style="text-align: center;">{{ elc.b_name }}</td>
                                                                <td style="text-align: center;">USD {{ elc.total_value }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                               </template>
                                                <br />
                                                <p>Thanking you,</p>
                                                <p>Yours Truly,</p>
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
    name: "ElcForwarding",
    data() {
        return {
            image_src: "",
            amend_id:'',
            amendList:[],
            report_data:{},
            showReport:false,
            loader:false,
            report_loader:false,
            reason:'',
            remarks:'',
            reasonList:[{key:'expiry_date',value:'Expiry Date'},{key:'remarks',value:'Remarks'}]
        };
    },
    props: ["item"],
    created() {
        this.amendListData();

    },
    methods: {
        amendListData(){
            this.loader = true;
            this.amendList = [];
            try {
                axios
                    .get("/commercial/export/elc-amend-list/" + this.item.id)
                    .then((response) => {
                        this.amendList = response.data;
                        this.loader = false;
                        if(this.amendList.length === 1)
                        {
                            this.amend_id = this.amendList[0].id;
                            this.generateReport();
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        generateReport() {
            if(this.amend_id)
            {
                this.report_loader = true;
                this.report_data = {};
                try {
                    axios
                        .get(`/commercial/export/elc-forwarding-report?elc_id=${this.item.id}&amend_id=${this.amend_id}`)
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
