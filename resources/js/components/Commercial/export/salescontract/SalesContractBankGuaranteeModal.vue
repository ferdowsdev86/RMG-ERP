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
                                <div class="row p-0 m-0">
                                    <div class="col p-0 m-0" id="printAreaScbg" v-if="scbgInput.bank == 'Citibank'">

                                        <table
                                            class="border"
                                            style="
                                                margin-top: 72mm;
                                                margin-left: 97mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px">
                                                    {{ item.unit.hr_unit_name }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 4mm;
                                                margin-left: 62mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px">
                                                    {{ item.unit.hr_unit_address }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 15mm;
                                                margin-left: 49mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px">
                                                    {{ item.sales_contract.b_name }}, {{ item.sales_contract.b_country }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 1mm;
                                                margin-left: 42mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px; width:60mm;">
                                                    {{ item.sales_contract.lc_contract_no }}
                                                </td>
                                                <td class="border" style="font-size: 12px;width:22mm;">
                                                </td>
                                                <td class="border" style="font-size: 12px;">
                                                    {{ item.sales_contract.contract_currency_name }}{{ item.sales_contract.contract_value }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 1mm;
                                                margin-left: 45mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px;">
                                                    {{ item.sales_contract.contract_issue_date }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 97mm;
                                                margin-left: 42mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px">
                                                    {{ item.unit.hr_unit_name }}
                                                </td>
                                            </tr>
                                        </table>
                                        <div style="break-after:page"></div>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 144mm;
                                                margin-left: 82mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px">
                                                    {{ item.unit.hr_unit_name }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 1mm;
                                                margin-left: 95mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px;width: 35mm;height: 6mm;">
                                                    {{ item.sales_contract.bank_sub_date_m_d }}
                                                </td>
                                                <td class="border" style="font-size: 12px;width: 10mm;height: 6mm;">
                                                </td>
                                                <td class="border" style="font-size: 12px;width: 10mm;height: 6mm;">
                                                    {{ item.sales_contract.bank_sub_date_y }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table
                                            class="border"
                                            style="
                                                margin-top: 2mm;
                                                margin-left: 85mm;
                                            "
                                        >
                                            <tr class="border">
                                                <td class="border" style="font-size: 12px;">
                                                    {{ item.unit.hr_unit_name }}
                                                </td>
                                            </tr>
                                        </table>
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
    name: "Sales_Contract_Bank_Guarantee",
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
    props: ["item", "scbgInput"],

    mounted() {
        // this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
    },
    created() {},
    computed: {},
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/Sales_Contract_Bank_Guarantee.css",
                ],
            });

            print.render(document.getElementById("printAreaScbg"));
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
