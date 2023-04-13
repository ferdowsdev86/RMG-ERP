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
                                                        style="height: 120px"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                                <p>
                                                    {{
                                                        item.unit
                                                            .hr_unit_short_name
                                                    }}-{{
                                                        item.import_master
                                                            .file_no
                                                    }}/{{
                                                        item.import_master
                                                            .sup_code
                                                    }}/{{ date.getFullYear() }}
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
                                                <p>{{item.import_master.bank_name}}</p>
                                                <p>{{ item.import_master.bank_address}}</p>

                                                <br />
                                                <p>
                                                    <b
                                                        >ATTN:
                                                        {{ inputData.attn }}</b
                                                    >
                                                </p>

                                                <br />
                                                <p
                                                    style="
                                                        font-weight: 600 !important;
                                                    "
                                                >
                                                    Subject: Submission of Bank
                                                    Guarantee "{{
                                                        inputData.type
                                                    }}".
                                                </p>
                                                <br />
                                                <p>Dear Sir,</p>
                                                <br />
                                                <br />
                                                <p>
                                                    We are returning herewith
                                                    the following Bank
                                                    Guarantee.
                                                </p>
                                                <table
                                                    class="table table-bordered text-center"
                                                >
                                                    <tr>
                                                        <td>
                                                            Bank Guarantee No,
                                                            Date & L/C #
                                                        </td>
                                                        <td>
                                                            Bill of entry no. &
                                                            date
                                                        </td>
                                                        <td>
                                                            CONTAINER NUMBER
                                                        </td>
                                                        <td>B/L Number & Date</td>
                                                        <td>Number of Pkgs/Roll/Bales</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .bank_guarantee_no
                                                            }}
                                                            <br />
                                                            DT.
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .bank_guarantee_date
                                                            }}
                                                            <br />
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .lc_number
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .entry_no
                                                            }}
                                                            <br />
                                                            DT.
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .entry_date
                                                            }}
                                                        </td>
                                                        <td>
                                                            <span
                                                                v-for="(
                                                                    conval,
                                                                    conkey
                                                                ) of item.container"
                                                                :key="conkey"
                                                            >
                                                                {{ conval.name }}
                                                                <span v-if="
                                                                        conkey !=
                                                                        Object.keys(
                                                                            item.container
                                                                        )
                                                                            .length -
                                                                            1
                                                                    " >
                                                                    <br/>
                                                                </span>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            {{
                                                                item
                                                                    .import_master.
                                                                    transp_doc_no1
                                                            }}
                                                            <br/>
                                                            {{
                                                                item
                                                                    .import_master.
                                                                    transp_doc_date
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                item
                                                                    .import_master
                                                                    .package
                                                            }}
                                                        </td>
                                                    </tr>
                                                </table>
                                                <br />
                                                <p>
                                                    Kindly acknowledge receipt and do the needful.
                                                </p>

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

                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                                <p>
                                                    Encls : 1 (One) Bank Guarantee.
                                                </p>
                                                <br/>
                                                <p>
                                                    {{ item.user.name }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="content-footer-part">
                                            <div
                                                class="row bb-2"
                                                style="font-style: italic"
                                            >
                                                <p style="font-family: 'Italianno', cursive; color: #d0a446; font-weight: bolder;">
                                                    {{ item.unit.hr_unit_name }}
                                                </p>
                                            </div>
                                            <div
                                                class="row footer-address-section"
                                            >
                                                <div class="col br-2">
                                                    <p>
                                                        <span style="font-weight: 700;">Factory:</span> {{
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
                                                        <span style="font-weight: 700;">Corporate Office:</span> Plot:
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
    props: ["item", "inputData"],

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
                    base_url + "/assets/css/print/commercial/footer.css",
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
