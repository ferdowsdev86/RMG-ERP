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
                                                    <p>
                                                        Date:
                                                        {{
                                                            month[
                                                                date.getMonth()
                                                            ]
                                                        }}
                                                        {{ date.getDate() }} ,
                                                        {{ date.getFullYear() }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                                <p style="text-align: center">
                                                    <b
                                                        ><u
                                                            style="
                                                                font-size: xx-large;
                                                            "
                                                        >
                                                            Inspection
                                                            Certificate</u
                                                        ></b
                                                    >
                                                </p>
                                                <br />
                                                <table
                                                    class="table table-bordered"
                                                >
                                                    <tr>
                                                        <td style="width: 50%">
                                                            BUYER NAME
                                                        </td>
                                                        <td style="width: 50%">
                                                            :
                                                            {{
                                                                item.unit
                                                                    .hr_unit_name
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%">
                                                            SUPPLIER NAME
                                                        </td>
                                                        <td style="width: 50%">
                                                            :
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .sup_name
                                                            }}
                                                            <br />
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .epz_address
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%">
                                                            DESCRIPTION OF GOODS
                                                        </td>
                                                        <td style="width: 50%">
                                                            :
                                                            <span
                                                                v-if="
                                                                    item
                                                                        .import_master
                                                                        .fabrics_item
                                                                "
                                                                >Fabric</span
                                                            >
                                                            <span
                                                                v-if="
                                                                    item
                                                                        .import_master
                                                                        .fabrics_item &&
                                                                    item
                                                                        .import_master
                                                                        .accessories_item
                                                                "
                                                                >, </span
                                                            ><span
                                                                v-if="
                                                                    item
                                                                        .import_master
                                                                        .accessories_item
                                                                "
                                                                >Accessories</span
                                                            >
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%">
                                                            Amount
                                                        </td>
                                                        <td style="width: 50%">
                                                            :
                                                            <span
                                                                v-if="
                                                                    typeof item
                                                                        .currency[
                                                                        item
                                                                            .import_master
                                                                            .pkg_currency_id
                                                                    ] !=
                                                                    'undefined'
                                                                "
                                                            >
                                                                {{
                                                                    item
                                                                        .currency[
                                                                        item
                                                                            .import_master
                                                                            .pkg_currency_id
                                                                    ]
                                                                        .currency_name
                                                                }}
                                                                {{
                                                                    item
                                                                        .currency[
                                                                        item
                                                                            .import_master
                                                                            .pkg_currency_id
                                                                    ]
                                                                        .currency_symbol
                                                                }} </span
                                                            >{{
                                                                item
                                                                    .import_master
                                                                    .pkg_value
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%">
                                                            QUANTITY & SIZE
                                                        </td>
                                                        <td style="width: 50%">
                                                            :
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .package
                                                            }}
                                                            <span
                                                                v-if="
                                                                    item
                                                                        .import_master
                                                                        .pkg_uom_id
                                                                "
                                                                >{{
                                                                    item.uom[
                                                                        item
                                                                            .import_master
                                                                            .pkg_uom_id
                                                                    ]
                                                                        .measurement_short_name
                                                                }}</span
                                                            >
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%">
                                                            L/C NO & DT
                                                        </td>
                                                        <td style="width: 50%">
                                                            :
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .lc_number
                                                            }}
                                                            DT.
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .lc_date
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%">
                                                            Export/ Contract NO
                                                            & DT
                                                        </td>
                                                        <td style="width: 50%">
                                                            <span
                                                                v-for="(
                                                                    gd, gd_key
                                                                ) in Object.values(
                                                                    item.sales_contract
                                                                )"
                                                                :key="gd_key"
                                                                style="
                                                                    font-size: 10px;
                                                                "
                                                            >
                                                                {{
                                                                    gd.lc_contract_no
                                                                }}
                                                                DT.
                                                                {{
                                                                    gd.contract_issue_date
                                                                }}

                                                                <span
                                                                    style="
                                                                        font-size: 10px;
                                                                    "
                                                                    v-if="
                                                                        gd_key !=
                                                                            Object.keys(
                                                                                item.sales_contract
                                                                            )
                                                                                .length -
                                                                                2 &&
                                                                        gd_key +
                                                                            1 !=
                                                                            Object.keys(
                                                                                item.sales_contract
                                                                            )
                                                                                .length
                                                                    "
                                                                    >,
                                                                    <br />
                                                                </span>
                                                                <span v-else>
                                                                    <span
                                                                        style="
                                                                            font-size: 10px;
                                                                        "
                                                                        v-if="
                                                                            Object.keys(
                                                                                item.sales_contract
                                                                            )
                                                                                .length !=
                                                                                1 &&
                                                                            gd_key +
                                                                                1 !=
                                                                                Object.keys(
                                                                                    item.sales_contract
                                                                                )
                                                                                    .length
                                                                        "
                                                                    >
                                                                        &
                                                                        <br />
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%">
                                                            INVOICE & DT
                                                        </td>
                                                        <td style="width: 50%">
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .imp_code
                                                            }}
                                                            DT.
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .rcv_date
                                                            }}
                                                        </td>
                                                    </tr>
                                                </table>
                                                <br />
                                                <br />
                                                <br />

                                                <p>
                                                    For
                                                    {{ item.unit.hr_unit_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                                <p class="bt-1">
                                                    Encls: As stated
                                                </p>
                                            </div>
                                        </div>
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
