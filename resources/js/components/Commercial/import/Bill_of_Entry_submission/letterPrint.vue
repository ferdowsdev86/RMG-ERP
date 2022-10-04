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
                                                <div style="text-align:right;">
                                                    <img
                                                        class=""
                                                        :src="image_src"
                                                        alt="Image Not Found"
                                                        style="max-height: 70px"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height mt-4">
                                            <div class="col py-0">
                                                <p class="mb-0">
                                                    {{
                                                        item.master_data
                                                            .bill_submission_code
                                                    }}
                                                    /{{ item.bank.short_code }}
                                                </p>
                                                <p class="mb-0">
                                                    {{
                                                        item.master_data
                                                            .submission_date
                                                    }}
                                                </p>
                                                <br />
                                                <p class="mb-0">The Manager,</p>
                                                <p style="font-weight: bold">
                                                    {{ item.bank.bank_name }}
                                                </p>
                                                <p>
                                                    {{ item.branch.address }}
                                                </p>

                                                <br />
                                                <p
                                                    style="
                                                        font-weight: 600 !important;
                                                    "
                                                >
                                                    Subject: Submission of
                                                    Photocopy Bills of Entry.
                                                </p>
                                                <br />
                                                <p>Dear Sir,</p>
                                                <p>
                                                    We are submitting herewith
                                                    the foolowing photocopy of
                                                    Bill of Entry for your
                                                    onward submission to the
                                                    exchange control dept. of
                                                    Bangladesh Bank.
                                                </p>
                                                <br />
                                                <table
                                                    class="table table-borderless"
                                                >
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">
                                                                <p style="text-decoration:underline;">Sl. NO</p>
                                                            </th>
                                                            <th scope="col">
                                                                <p style="text-decoration:underline;">Import L/C No</p>
                                                            </th>
                                                            <th scope="col">
                                                                <p style="text-decoration:underline;">Invoice Value</p>
                                                            </th>
                                                            <th scope="col">
                                                                <p style="text-decoration:underline;">Bills of Entry
                                                                No</p>
                                                            </th>

                                                            <th scope="col">
                                                                <p style="text-decoration:underline;">Date</p>
                                                            </th>
                                                            <th scope="col">
                                                                <p style="text-decoration:underline;">File No.</p>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(child_data, ch_key) in item.child_data">
                                                            <td>
                                                                {{ch_key+1}}
                                                            </td>
                                                            <td>{{child_data.lc_number}}</td>
                                                            <td>{{child_data.currency_name}}{{child_data.currency_symbol}} {{child_data.pkg_value}}</td>
                                                            <td>{{child_data.entry_no}}</td>
                                                            <td>{{child_data.entry_date}}</td>
                                                            <td>{{child_data.file_no}}</td>

                                                        </tr>
                                                        <tr>
                                                            <td colspan="6">Kindly acknowledge receipt</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>Thanking you,</p><br>
                                                <p>Yours Faithfully,</p>
                                                <p>
                                                    For
                                                    {{ item.unit.hr_unit_name }}
                                                </p>
                                                <!-- <img
                                                    class=""
                                                    :src="signature"
                                                    alt="Image Not Found"
                                                    style="max-height: 70px"
                                                /> -->
                                                <br><br><br>

                                                <p class="bt-1" style="margin-bottom:10px;">
                                                    (Authorized Signature)
                                                </p>
                                                <p  style="margin-bottom:10px;">Encls {{item.total_bill}} ({{item.total_bill_in_word}}) Bills of Entry.</p>
                                                <p>
                                                    <span>
                                                        {{
                                                            item.user.name
                                                        }}</span
                                                    >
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
    name: "bill_of_entry",
    data() {
        return {
            realize_table: {
                data: [],
                total_fcc: null,
            },
            date: new Date(),
            image_src: "",
            // signature: "",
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
        // this.signature =
        //     window.location.origin +
        //     "/assets/commercial/images/signature/ceil_zahead.png";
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
