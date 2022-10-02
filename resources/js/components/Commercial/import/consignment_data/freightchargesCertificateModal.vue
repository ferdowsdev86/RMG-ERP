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

                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                                <div
                                                    class="row"
                                                    style="font-weight: bold"
                                                >
                                                    <div class="col-5">
                                                        <div class="row">
                                                            <div
                                                                class="col-6 border"
                                                            >
                                                                See&nbsp;Chapter&nbsp;7
                                                            </div>
                                                            <div
                                                                class="col-6 border"
                                                            >
                                                                Para 16
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div
                                                                class="col-6 border"
                                                            >
                                                                See&nbsp;Chapter&nbsp;10
                                                            </div>
                                                            <div
                                                                class="col-6 border"
                                                            >
                                                                1(vii)(b), (ix)
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4"></div>
                                                    <div class="col-3">
                                                        <div class="row">
                                                            <div
                                                                class="col-6 border"
                                                            >
                                                                APP. 5
                                                            </div>
                                                            <div
                                                                class="col-6 border"
                                                            >
                                                                13
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br />
                                                <br />

                                                <div
                                                    class="row border"
                                                    style="font-weight: bold"
                                                >
                                                    FORM OF CERTIFICATE TO BE
                                                    ISSUED BY THE AUTHORISED
                                                    DEALER IN CASE OF IMPORT ON
                                                    FOB BASIS/SIMILAR OTHER
                                                    PERMISSIBLE ARRANGEMENTS
                                                    WHERE TRANSPORTATION CHARGE
                                                    ARE TO BE PAID IN BANGLADESH
                                                    TAKA/OTHER CURRENCY
                                                </div>
                                                <br />
                                                <br />

                                                <div
                                                    class="row border"
                                                >
                                                <div class="col">
                                                    <p style="text-align: center;"><b><u>CERTIFICATE</u></b></p>
                                                    <br />
                                                    <p>Certificate that the amount of freight/transportation charges payable in <b>USD {{item
                                                    .import_master.freight_charge}}</b> (currency namew with amount) as indicated in the House Bill of Lading No. <b>
                                                                        {{item
                                                                        .import_master.transp_doc_no2}}
                                                                    </b> B dated the <b>
                                                                        {{item
                                                                        .import_master.transp_doc_date}}
                                                                    </b> in respect of <b>{{item
                                                                    .import_master.ship_company_name}}</b>imported by Messers <b>{{
                                                                        item.unit
                                                                            .hr_unit_name
                                                                    }}</b>From <b>{{item
                                                                    .import_master.sup_name}}</b> per s.s........................ has been duly endorsed on the exchange Monitoring Copy of the relative L.C Authorization From No. <b>{{item.btb_child.lca_no}} & {{item.btb_child.last_ship_date}}</b> dated the <b> DC NO. {{item
                                                                    .import_master.lc_number}} </b> under our stamp and signature.
                                                                </p>
                                                                <br/>
                                                                <table
                                                    class="table"
                                                >
                                                    <tr>
                                                        <td style="width: 40%">
                                                            Signature of the bank official
                                                        </td>
                                                        <td style="width: 60%">
                                                            :...............................................................................................................

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 40%">
                                                            Name of the bank official
                                                        </td>
                                                        <td style="width: 60%">
                                                            :...............................................................................................................

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 40%">
                                                            Designation
                                                        </td>
                                                        <td style="width: 60%">
                                                            :...............................................................................................................

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 40%">
                                                            P.A No.
                                                        </td>
                                                        <td style="width: 60%">
                                                            :...............................................................................................................

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 40%">
                                                            Contract Phone No.
                                                        </td>
                                                        <td style="width: 60%">
                                                            :...............................................................................................................

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 40%">
                                                            Name of the AD
                                                        </td>
                                                        <td style="width: 60%">
                                                            :...............................................................................................................

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 40%">
                                                            Stamp of the AD
                                                        </td>
                                                        <td style="width: 60%">
                                                            :...............................................................................................................

                                                        </td>
                                                    </tr>



                                                </table>
                                                <br>
                                                Date:...........................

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
