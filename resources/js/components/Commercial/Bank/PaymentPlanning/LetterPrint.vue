<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5)"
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
                                                        item.master_data.file_no
                                                    }}
                                                    /{{
                                                        item.master_data.ref_no
                                                    }}/{{
                                                        item.buyer.b_shortname
                                                    }}/{{
                                                        item.bank.short_code
                                                    }}
                                                </p>
                                                <p class="mb-0">
                                                    {{ month[date.getMonth()] }}
                                                    {{ date.getDate() }} ,
                                                    {{ date.getFullYear() }}
                                                </p>
                                                <br />
                                                <p class="mb-0">The Manager,</p>
                                                <p style="font-weight: bold">
                                                    {{ item.bank.bank_name }}
                                                </p>
                                                <p>
                                                    {{ item.branch.address }}
                                                </p>
                                                <p
                                                    style="
                                                        text-align: center;
                                                        font-weight: bold;
                                                    "
                                                >
                                                    Attn:
                                                    {{
                                                        item.master_data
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
                                                    <span
                                                        v-for="(
                                                            con_val, con_key
                                                        ) of Object.values(
                                                            item.lc_contract_no
                                                        )"
                                                        :key="con_key"
                                                    >
                                                        {{ con_val }}
                                                        <span
                                                            v-if="
                                                                con_key !=
                                                                Object.keys(
                                                                    item.lc_contract_no
                                                                ).length -
                                                                    1
                                                            "
                                                            >,
                                                        </span> </span
                                                    >.
                                                </p>
                                                <br />
                                                <p>Dear Sir,</p>
                                                <p>
                                                    We have learnt from
                                                    yourselves that payment
                                                    against export bill no.
                                                    <span
                                                        v-for="(
                                                            exp_val, exp_key
                                                        ) of item.child_data"
                                                        :key="exp_key"
                                                    >
                                                        INV#{{
                                                            exp_val.invoice_no
                                                        }}
                                                        for
                                                        {{
                                                            exp_val.currency_name
                                                        }}{{
                                                            exp_val.currency_symbol
                                                        }}
                                                        {{
                                                            exp_val.total_invoice_value
                                                        }}<span
                                                            v-if="
                                                                exp_key !=
                                                                Object.keys(
                                                                    item.child_data
                                                                ).length -
                                                                    1
                                                            "
                                                            >,
                                                        </span>
                                                    </span>
                                                    has been received by
                                                    yourselves. Further there is
                                                    a balance of
                                                    <span v-if="this.item.child_data.length != 0">
                                                        {{
                                                        item.child_data[0]
                                                            .currency_name
                                                        }}{{
                                                            item.child_data[0]
                                                                .currency_symbol
                                                        }}
                                                    </span>
                                                   
                                                    {{ dad_amount }} in our
                                                    MARGIN account against the
                                                    subject export L/C.
                                                </p>
                                                <br />
                                                <p>
                                                    We request you to settle as
                                                    follows:
                                                </p>
                                                <p>
                                                    1. Credit
                                                    {{
                                                        item.master_data
                                                            .fc_percantage
                                                    }}% to our ERQ account.
                                                    <br />
                                                    2. Transfer
                                                    {{
                                                        item.master_data
                                                            .cd_percantage
                                                    }}% to our Current account.
                                                    <br />
                                                    3. Retain the balance amount
                                                    in our MARGIN account.
                                                    <br />
                                                    4. Transfer
                                                    {{
                                                        item.master_data
                                                            .tax_at_source
                                                    }}% to our Tax At Source
                                                    account from our current
                                                    account. <br />
                                                    5. Transfer
                                                    {{
                                                        item.master_data
                                                            .rmg_fund
                                                    }}% to Central fund account
                                                    (RMG Sector) from our
                                                    current account.
                                                </p>

                                                <br />
                                                <p>Thanking you,</p>
                                                <p>Yours truly,</p>
                                                <p>
                                                    For
                                                    {{ item.unit.hr_unit_name }}
                                                </p>
                                                <img
                                                    class=""
                                                    :src="signature"
                                                    alt="Image Not Found"
                                                    style="max-height: 70px"
                                                />

                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                                <p>
                                                    Printed By:
                                                    <span class="bb-1">
                                                        {{
                                                            item.user.name
                                                        }}</span
                                                    >
                                                </p>
                                                <p
                                                    style="
                                                        text-align: center;
                                                        font-weight: bold;
                                                        font-size: 16px;
                                                    "
                                                >
                                                    <!-- --- AMOUNT
                                                    {{
                                                        item.master_data
                                                            .currency_symbol
                                                    }} -->
                                                    {{
                                                        item.master_data.amount
                                                    }}
                                                </p>
                                                <p
                                                    style="
                                                        text-align: center;
                                                        font-weight: bold;
                                                        font-size: 12px;
                                                    "
                                                >
                                                    Total Bill Amount:
                                                    {{ total_invoice_amount }}
                                                </p>
                                                <p
                                                    style="
                                                        text-align: center;
                                                        font-weight: bold;
                                                        font-size: 10px;
                                                    "
                                                >
                                                    {{
                                                        item.master_data
                                                            .short_note
                                                    }}
                                                </p>
                                                <div
                                                    v-if="
                                                        Object.keys(
                                                            realize_table.data
                                                        ).length != 0
                                                    "
                                                >
                                                    <p
                                                        style="
                                                            text-align: center;
                                                            font-weight: bold;
                                                            font-size: 10px;
                                                        "
                                                    >
                                                        Please show overseas
                                                        Bank charge from
                                                        Invoice#<span
                                                            v-for="(
                                                                rea_val, rea_key
                                                            ) of realize_table.data"
                                                            :key="rea_key"
                                                        >
                                                            {{
                                                                rea_val.invoice_no
                                                            }}
                                                            <span
                                                                style="
                                                                    font-size: 10px;
                                                                "
                                                                v-if="
                                                                    rea_key !=
                                                                    Object.keys(
                                                                        realize_table.data
                                                                    ).length -
                                                                        1
                                                                "
                                                                >,
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <div
                                                        style="
                                                            text-align: -webkit-center;
                                                        "
                                                    >
                                                        <table
                                                            class="table-bordered table-sm"
                                                            style="
                                                                text-align: center;
                                                            "
                                                        >
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        scope="col"
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        SL NO.
                                                                    </th>
                                                                    <th
                                                                        scope="col"
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        Invoice
                                                                        No
                                                                    </th>
                                                                    <th
                                                                        scope="col"
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        Invoice
                                                                        Amount
                                                                    </th>
                                                                    <th
                                                                        scope="col"
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        Realized
                                                                        Amount
                                                                    </th>
                                                                    <th
                                                                        scope="col"
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        FCC
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr
                                                                    v-for="(
                                                                        rea_val,
                                                                        rea_key
                                                                    ) of realize_table.data"
                                                                    :key="
                                                                        rea_key
                                                                    "
                                                                >
                                                                    <th
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        {{
                                                                            rea_key +
                                                                            1
                                                                        }}
                                                                    </th>
                                                                    <th
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        {{
                                                                            rea_val.invoice_no
                                                                        }}
                                                                    </th>
                                                                    <th
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        {{
                                                                            rea_val.currency_symbol
                                                                        }}{{
                                                                            rea_val.total_invoice_value
                                                                        }}
                                                                    </th>
                                                                    <th
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        {{
                                                                            rea_val.currency_symbol
                                                                        }}{{
                                                                            rea_val.realize_amount
                                                                        }}
                                                                    </th>
                                                                    <th
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        {{
                                                                            rea_val.currency_symbol
                                                                        }}{{
                                                                            rea_val.fcc.toFixed(
                                                                                2
                                                                            )
                                                                        }}
                                                                    </th>
                                                                </tr>

                                                                <tr>
                                                                    <th
                                                                        colspan="4"
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    ></th>

                                                                    <th
                                                                        style="
                                                                            font-size: 11px;
                                                                        "
                                                                    >
                                                                        {{
                                                                            realize_table
                                                                                .data[0]
                                                                                .currency_symbol
                                                                        }}{{
                                                                            realize_table.total_fcc
                                                                        }}
                                                                    </th>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <p>
                                                    {{
                                                        item.master_data
                                                            .description
                                                    }}
                                                </p>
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
            realize_table: {
                data: [],
                total_fcc: null,
            },
            date: new Date(),
            image_src: "",
            signature: "",
            shipping_guarantee_mode: "",
            total_invoice_amount: null,
            dad_amount: null,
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
        // this.signature =
        //     window.location.origin +
        //     this.item.unit.hr_unit_authorized_signature;
        this.signature =
            window.location.origin +
            "/assets/commercial/images/signature/ceil_zahead.png";
    },

    created() {
        let totalValue = 0;
        Object.values(this.item.child_data).forEach((val) => {
            totalValue += val.total_invoice_value
                ? parseFloat(val.total_invoice_value)
                : 0;
        });
        this.total_invoice_amount = totalValue;
        this.dad_amount =
            totalValue -
            (totalValue * parseFloat(this.item.master_data.fc_percantage)) /
                100 +
            (totalValue * parseFloat(this.item.master_data.cd_percantage)) /
                100;

        let fcc_total = 0;
        Object.values(this.item.child_data).forEach((val) => {
            if (val.realize_amount && val.fcc_amount != 0) {
                this.realize_table.data.push({
                    invoice_no: val.invoice_no,
                    total_invoice_value: val.total_invoice_value,
                    realize_amount: val.realize_amount,
                    fcc: val.total_invoice_value - val.realize_amount,
                    currency_symbol: val.currency_symbol,
                });
                fcc_total +=
                    parseFloat(val.total_invoice_value - val.realize_amount) ??
                    0;
            }
        });
        this.realize_table.total_fcc = fcc_total.toFixed(2);
    },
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

.fixed-a4-height {
    /* height: 800px !important;
    min-height: 800px !important; */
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
