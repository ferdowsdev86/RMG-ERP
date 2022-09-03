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
                        <div class="panel" id="printAreaOdc">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col">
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
                                                <p>
                                                    {{
                                                        item.import_master
                                                            .file_no
                                                    }}/I/

                                                    <span
                                                        v-if="
                                                            shipping_guarantee_mode ==
                                                            'air'
                                                        "
                                                        >{{
                                                            date.getFullYear()
                                                        }}</span
                                                    ><span v-else>{{
                                                        item.import_master
                                                            .sup_code
                                                    }}</span>
                                                </p>
                                                <br />
                                                <p>
                                                    Date:
                                                    {{ month[date.getMonth()] }}
                                                    {{ date.getDate() }} ,
                                                    {{ date.getFullYear() }}
                                                </p>
                                                <br />
                                                <p>The Manager,</p>
                                                <p>
                                                    {{
                                                        item.import_master
                                                            .bank_name
                                                    }}
                                                </p>

                                                <p>
                                                    {{
                                                        item.import_master
                                                            .bank_address
                                                    }}
                                                </p>
                                                <br />
                                                <br />
                                                <p
                                                    style="
                                                        font-weight: 600 !important;
                                                    "
                                                >
                                                    Subject:
                                                    <span
                                                        v-if="
                                                            shipping_guarantee_mode ==
                                                            'air'
                                                        "
                                                    >
                                                        Release order against
                                                        AWB # ------ & HAWB #
                                                        ------ DT.------
                                                    </span>
                                                    <span v-else>
                                                        DELIVERY ORDER AGAINST
                                                        CHALLAN # ED000012 DT.
                                                        29-12-2022
                                                    </span>
                                                    UNDER L/C #
                                                    {{
                                                        item.import_master
                                                            .lc_number
                                                    }}
                                                    Date.
                                                    {{
                                                        item.import_master
                                                            .lc_date
                                                    }}
                                                    <span
                                                        v-if="
                                                            shipping_guarantee_mode ==
                                                            'air'
                                                        "
                                                        >Supplier:
                                                        {{
                                                            item.import_master
                                                                .sup_name
                                                        }} </span
                                                    >.
                                                </p>
                                                <br />
                                                <br />
                                                <p>Dear Sir,</p>
                                                <br />
                                                <br />
                                                <p>
                                                    A consignmnt of
                                                    <span
                                                        v-if="
                                                            item.import_master
                                                                .fabrics_item
                                                        "
                                                    >
                                                        {{
                                                            item.import_master
                                                                .fab_qty
                                                        }}
                                                        <span
                                                            v-if="
                                                                typeof item.uom[
                                                                    item
                                                                        .import_master
                                                                        .fab_uom_id
                                                                ] != 'undefined'
                                                            "
                                                        >
                                                            {{
                                                                item.uom[
                                                                    item
                                                                        .import_master
                                                                        .fab_uom_id
                                                                ]
                                                                    .measurement_name
                                                            }}
                                                        </span>

                                                        Fabric for Readymade
                                                        Garments valued
                                                        <span
                                                            v-if="
                                                                typeof item
                                                                    .currency[
                                                                    item
                                                                        .import_master
                                                                        .fab_currency_id
                                                                ] != 'undefined'
                                                            "
                                                        >
                                                            {{
                                                                item.currency[
                                                                    item
                                                                        .import_master
                                                                        .fab_currency_id
                                                                ].currency_name
                                                            }}
                                                            {{
                                                                item.currency[
                                                                    item
                                                                        .import_master
                                                                        .fab_currency_id
                                                                ]
                                                                    .currency_symbol
                                                            }} </span
                                                        >{{
                                                            item.import_master
                                                                .fab_value
                                                        }}
                                                    </span>
                                                    <span
                                                        v-if="
                                                            item.import_master
                                                                .accessories_item
                                                        "
                                                    >
                                                        Accesories item
                                                    </span>

                                                    against L/C # 1425462545 has
                                                    been ready for delivery from
                                                    YKK Bangladesh Pte Ltd,
                                                    DEPZ, Savar By "TRUCK".
                                                </p>
                                                <br />
                                                <p>
                                                    We request you to issue
                                                    delivery order by endorsing
                                                    the enclosed documents and
                                                    issuing a Letter to
                                                    Superintendent of Customs
                                                    Excise Savar, Dhaka,
                                                    Bangladesh requesting them
                                                    to release the original
                                                    Delivery Note and
                                                    consignment in our favour.
                                                </p>
                                                <br />
                                                <p>
                                                    We hereby undertake to
                                                    accept the original
                                                    documents even if it
                                                    contains any discrepancy.
                                                </p>

                                                <br />
                                                <br />
                                                <p>Thanking you,</p>
                                                <br />
                                                <p>Yours faithfully,</p>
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
                                                    Encls:
                                                    <span class="bb-1">
                                                        As stated</span
                                                    >
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="row bb-2"
                                            style="font-style: italic"
                                        >
                                            <p>{{ item.unit.hr_unit_name }}</p>
                                        </div>
                                        <div class="row footer-address-section">
                                            <div class="col br-2">
                                                <p>
                                                    Factory:{{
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
                                                    Corporate Office: Plot: #
                                                    1358, Road # 50 (old),9
                                                    (new)
                                                </p>
                                                <p>
                                                    Avenue # 11, Mirpur
                                                    DOHS,Dhaka, PABX: +8809611
                                                    411 411
                                                </p>
                                                <p>Email:info@mbmdhaka.com</p>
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
        currency(value) {
            return new Intl.NumberFormat("en-US", {
                style: "currency",
                currency: "USD",
            }).format(value);
        },
    },
    props: ["item"],

    mounted() {
        this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
    },
    created() {
        this.shipping_guarantee_mode =
            this.item.import_master.shipping_mode_name.toLowerCase();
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
