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
                        data-original-title="Back to BTB List"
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
                                <div class="row" id="printAreaOdc">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col py-0">
                                                <div>
                                                    <img
                                                        class=""
                                                        :src="image_src"
                                                        alt="Image Not Found"
                                                        style="max-height: 70px"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height my-1">
                                            <div class="col py-0">
                                                <p class="mb-0">
                                                    {{
                                                        item.cm_sales_contract
                                                            .file_no
                                                    }}
                                                    /{{
                                                        item.cm_payment_planning
                                                            .ref_no
                                                    }}/{{
                                                        item.cm_sales_contract
                                                            .b_shortname
                                                    }}/{{
                                                        item.cm_sales_contract
                                                            .bank_short_code
                                                    }}
                                                </p>
                                                <br />
                                                <p class="mb-0">
                                                    {{ month[date.getMonth()] }}
                                                    {{ date.getDate() }} ,
                                                    {{ date.getFullYear() }}
                                                </p>
                                                <br />
                                                <p class="mb-0">The Manager,</p>
                                                <p style="font-weight: bold">
                                                    {{
                                                        item.cm_sales_contract
                                                            .bank_name
                                                    }}
                                                </p>

                                                <p>
                                                    {{
                                                        item.cm_sales_contract
                                                            .bank_address
                                                    }}
                                                </p>
                                                <p
                                                    style="
                                                        text-align: end;
                                                        font-weight: bold;
                                                    "
                                                >
                                                    Attn:
                                                    {{
                                                        item.cm_payment_planning
                                                            .attn_name
                                                    }}
                                                </p>
                                                <br />
                                                <p
                                                    style="
                                                        font-weight: 600 !important;
                                                    "
                                                >
                                                    Subject: Settlement of
                                                    Bill(s) against Export L/C
                                                    No.
                                                    {{
                                                        item.cm_sales_contract
                                                            .lc_contract_no
                                                    }}

                                                    .
                                                </p>
                                                <br />
                                                <br />
                                                <p>Dear Sir,</p>
                                                <br />
                                                <br />
                                                <p>
                                                    We have learnt from
                                                    yourselves that payment
                                                    against export bill no.
                                                    <span
                                                        v-for="(
                                                            exp_val, exp_key
                                                        ) of item.export_master"
                                                        :key="exp_key"
                                                    >
                                                        INV#{{
                                                            exp_val.invoice_no
                                                        }}
                                                        for
                                                        {{
                                                            item
                                                                .cm_sales_contract
                                                                .currency_name
                                                        }}{{
                                                            item
                                                                .cm_sales_contract
                                                                .currency_symbol
                                                        }}
                                                        {{
                                                            exp_val.total_invoice_value
                                                        }}<span
                                                            v-if="
                                                                exp_key !=
                                                                Object.keys(
                                                                    item.export_master
                                                                ).length -
                                                                    1
                                                            "
                                                            >,
                                                        </span>
                                                    </span>
                                                    has been received by
                                                    yourselves. Further there is
                                                    a balance of --- --- ------
                                                    in our MARGIN account
                                                    against the subject export
                                                    L/C.
                                                </p>
                                                <br />
                                                <p>
                                                    We request you to settle as
                                                    follows:
                                                </p>
                                                <br />
                                                <p>
                                                    1. Credit
                                                    {{
                                                        item.cm_payment_planning
                                                            .fc_percantage
                                                    }}% to our ERQ account.
                                                    <br />
                                                    2. Transfer
                                                    {{
                                                        item.cm_payment_planning
                                                            .cd_percantage
                                                    }}% to our Current account.
                                                    <br />
                                                    3. Retain the balance amount
                                                    in our MARGIN account.
                                                    <br />
                                                    4. Transfer
                                                    {{
                                                        item.cm_payment_planning
                                                            .tax_at_source
                                                    }}% to our Tax At Source
                                                    account from our current
                                                    account. <br />
                                                    5. Transfer
                                                    {{
                                                        item.cm_payment_planning
                                                            .rmg_fund
                                                    }}% to Central fund account
                                                    (RMG Sector) from our
                                                    current account.
                                                    <br />
                                                </p>

                                                <br />
                                                <p>Thanking you,</p>
                                                <br />
                                                <p>Yours truly,</p>
                                                <p>
                                                    For
                                                    {{ item.unit.hr_unit_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                                <p>
                                                    Printed By:
                                                    <span class="bb-1">
                                                        ----</span
                                                    >
                                                </p>
                                            </div>
                                        </div>
                                        <div class="content-footer-part">
                                            <div
                                                class="row bb-2"
                                                style="font-style: italic"
                                            >
                                                <p>
                                                    <!-- {{ item.unit.hr_unit_name }} -->
                                                </p>
                                            </div>
                                            <div
                                                class="row footer-address-section"
                                            >
                                                <div class="col br-2">
                                                    <p>
                                                        Factory:
                                                        <!-- {{
                                                            item.unit
                                                                .hr_unit_address
                                                        }} -->
                                                    </p>
                                                    <p>
                                                        <!-- {{
                                                            item.unit
                                                                .hr_unit_telephone
                                                        }} -->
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
                <div class="modal-footer">
                    <a
                        class="prev_btn btn btn-danger btn-sm"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        style="color: white"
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
    name: "Shipping_Guarantee",
    data() {
        return {
            date: new Date(),
            image_src: "",
            shipping_guarantee_mode: "",
            month: [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ],
        };
    },
    filters: {
        // currency(value) {
        //     return new Intl.NumberFormat("en-US", {
        //         style: "currency",
        //         currency: "USD",
        //     }).format(value);
        // },
    },
    props: ["item"],

    mounted() {
        this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
    },
    created() {},
    computed: {},
    methods: {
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
</style>
