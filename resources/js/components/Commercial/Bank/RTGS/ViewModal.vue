<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ item.code }} RTGS</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print"
                                    @click="printFunction()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result content-result" id="body_result_section">
                            <div class="panel">
                                <div class="panel-body">
                                    <div class="row" id="printAreaOdc">
                                        <div class="col">
                                            <div class="row">
                                                <div class="col p-0">
                                                    <div style="text-align:left;">
                                                        <img
                                                            class=""
                                                            :src="image_src"
                                                            alt="Image Not Found"
                                                            style="max-height: 90px;margin-right: 20px;"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row fixed-a4-height">
                                                <div class="col py-0" style="text-align:justify;">
                                                    <p class="mb-0">{{ item.ref_code }}</p>
                                                    <p class="mb-0">{{ item.date }}</p>
                                                    <br />
                                                    <p class="mb-0">The Manager</p>
                                                    <p style="font-weight: bold;text-transform: uppercase;">{{ item.from_bank }}</p>
                                                    <p style="margin-bottom:5px;">{{ item.bank_branch_address }}</p>
                                                    <table class="table table-borderless table-sm" style="margin:0 !important;" width="100%">
                                                        <tbody>
                                                            <tr>
                                                                <td style="vertical-align:top;padding: 0 !important;" width="15%">Attention:</td>
                                                                <td style="vertical-align:top;padding: 0 !important;" width="85%">
                                                                    <ol style="margin:0;">
                                                                        <li v-for="(att,i) in JSON.parse(item.attention)" :key="i" style="font-weight:bold;text-decoration:underline;">{{ att.name }}</li>
                                                                    </ol>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p style="margin:0;">Dear Sir,</p>
                                                    <p style="font-weight: 600 !important;margin: 5px 0;">
                                                        Subject: <u style="font-weight:bold;">Issuance of RTGS for US $ {{ item.total_amount }} in favor of The {{ item.to_bank }} Bank.</u>
                                                    </p>
                                                    <p style="margin-bottom:10px;">
                                                        We have learnt from you that a payment of <b>{{item.tt_amount}}</b> has been received at your Bank.
                                                        The aforesaid payment is against following export documents of {{ item.unit.hr_unit_name }}, (<b>{{ item.to_bank_ac }}</b>).
                                                    </p>
                                                    <p>
                                                        <b>EXP Form against the aforesaid payment has been certified by {{item.to_bank}} Bank. We as such, request you to issue an RTGS for
                                                         US $ {{ item.total_amount }} in favor of {{item.to_bank}} Bank. Drawn on Bangladesh Bank and transfer to the concerned Bank.</b>
                                                    </p>

                                                    <div style="width:100%;">
                                                        <table class="table table-bordered table-sm" id="invoice_table" style="width:90%;margin:5px auto;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="font-weight:bold;text-align:center;">Swift Ref</td>
                                                                    <td style="font-weight:bold;text-align:center;">Sales Contract No.</td>
                                                                    <td style="font-weight:bold;text-align:center;">Invoice No.</td>
                                                                    <td style="font-weight:bold;text-align:center;">Exp No.</td>
                                                                    <td style="font-weight:bold;text-align:center;">Invoice Value</td>
                                                                    <td style="font-weight:bold;text-align:center;">TT RECEIVED</td>
                                                                    <td style="font-weight:bold;text-align:center;">Issue RTGS</td>
                                                                </tr>
                                                                <template v-for="(sr,i) in item.rtgs_ref">
                                                                    <tr v-for="(invoice,j) in sr.invoices"  :key="i+'_'+j">
                                                                        <td v-if="j === 0" :rowspan="sr.invoices.length" style="text-align:center;">{{sr.swift_ref}}</td>
                                                                        <td style="text-align:center;">{{ invoice.sc_no }}</td>
                                                                        <td style="text-align:center;">{{ invoice.invoice_no }}</td>
                                                                        <td style="text-align:center;">{{ invoice.exp_no }}</td>
                                                                        <td  style="text-align:center;">$ {{ invoice.amount }}</td>
                                                                        <td v-if="j === 0"  style="text-align:center;" :rowspan="sr.invoices.length">$ {{ sr.total_amount }}</td>
                                                                        <td v-if="i === 0 && j === 0"  style="text-align:center;" :rowspan="item.total_child">$ {{ item.total_amount }}</td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <template v-if="item.description">
                                                        <div v-html="item.description" style="width:100%;">

                                                        </div>
                                                    </template>

                                                    <p style="margin:0;"> We hereby authorize you to deduct your charge, against the above transaction from our current </p>
                                                    <p style="margin:0;"><b>{{ item.from_bank_ac }}</b></p>
                                                    <br />
                                                    <p>Thanking you,</p>
                                                    <p>Yours truly,</p>
                                                    <p style="margin-bottom:50px;">
                                                        For {{ item.unit.hr_unit_name }}
                                                    </p>

                                                    <p>Authorized Signature</p>

                                                </div>
                                            </div>
                                            <br />
                                            <div class="content-footer-part">
                                                <div
                                                    class="row bb-2"
                                                    style="font-style: italic"
                                                >
                                                    <p>
                                                        {{ item.unit.hr_unit_name }}
                                                    </p>
                                                </div>
                                                <div
                                                    class="row footer-address-section"
                                                >
                                                    <div class="col br-2">
                                                        <p>
                                                            Factory:
                                                            {{
                                                                item.unit
                                                                    .hr_unit_address
                                                            }}
                                                        </p>
                                                        <p>
                                                            {{
                                                                item.unit
                                                                    .hr_unit_telephone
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
            </div>
        </div>
</template>

<script>
export default {
    name:"ViewModal",
    props:['item'],
    data() {
        return {
            image_src: "",
        };
    },
    created(){
        this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
    },
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/rtgs.css",
                ],
            });

            print.render(document.getElementById("printAreaOdc"));
        },


    },


}
</script>

<style scoped>
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
#invoice_table th,
#invoice_table th{
    white-space: nowrap;
}
p {
    margin: 0;
}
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
</style>
