<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printBtbCirtificate()"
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
                        <h4 class="text-center">BTB Certificate Report</h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div class="col">
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="text-align: right !important"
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
                                        <p style="font-weight: 600">
                                            {{
                                                fields.selected_file.file_no
                                            }}/{{
                                                data.sales_contract[0]
                                                    .short_code
                                            }}/{{
                                                data.sales_contract[0]
                                                    .b_shortname
                                            }}/{{
                                                date
                                                    .getFullYear()
                                                    .toString()
                                                    .substr(-2)
                                            }}
                                        </p>
                                        <br />
                                        <p>
                                            {{ month[date.getMonth()] }}
                                            {{ date.getDate() }} ,
                                            {{ date.getFullYear() }}
                                        </p>
                                        <br />
                                        <p>The Manager,</p>
                                        <p>
                                            {{
                                                data.sales_contract[0].bank_name
                                            }}
                                        </p>

                                        <p>
                                            {{
                                                data.sales_contract[0]
                                                    .bank_address
                                            }}
                                        </p>
                                        <br />
                                        <br />
                                        <p style="font-weight: 600 !important">
                                            Subject: BACK TO BACK CERTIFICATE.
                                        </p>
                                        <br />
                                        <br />
                                        <p>Dear Sir,</p>
                                        <br />
                                        <br />
                                        <p>
                                            We need a certificate on your letter
                                            head for obtaining UD Amendment from
                                            BGMEA. This certificate is against
                                            contract number
                                            <span
                                                v-for="(
                                                    gd, gd_key
                                                ) in Object.values(
                                                    data.sales_contract
                                                )"
                                                :key="gd_key"
                                                style="font-size: 10px"
                                            >
                                                #{{ gd.lc_contract_no }} dated
                                                {{ gd.contract_issue_date }}
                                                Value {{ gd.currency_name
                                                }}{{ gd.currency_symbol
                                                }}{{ gd.initial_value }}
                                                <span
                                                    style="font-size: 10px"
                                                    v-if="
                                                        gd_key !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length -
                                                                2 &&
                                                        gd_key + 1 !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length
                                                    "
                                                    >,
                                                </span>
                                                <span v-else>
                                                    <span
                                                        style="font-size: 10px"
                                                        v-if="
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length != 1 &&
                                                            gd_key + 1 !=
                                                                Object.keys(
                                                                    data.sales_contract
                                                                ).length
                                                        "
                                                    >
                                                        &
                                                    </span>
                                                </span>
                                            </span>
                                        </p>
                                        <br/>
                                        <div class="w-100">
                                            <table
                                                class="table table-sm table-bordered "
                                                style="display: table"
                                            >
                                                <thead>
                                                    <tr >
                                                        <th scope="col" style="border-color: black;">S.L</th>
                                                        <th scope="col" style="border-color: black;">
                                                            BB L/C NO. &<br />Date
                                                        </th>

                                                        <th scope="col" style="border-color: black;">
                                                            Previou Value
                                                        </th>
                                                        <th scope="col" style="border-color: black;">
                                                            Present Value
                                                        </th>
                                                        <th scope="col" style="border-color: black;">
                                                            Beneficiary
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td
                                                            colspan="5"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            v-if="
                                                                fields.btb
                                                                    .length == 0
                                                            "
                                                        >
                                                            No L/C Found
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        v-for="(
                                                            btb_item, index
                                                        ) in fields.btb"
                                                        :key="index"
                                                    >
                                                        <td>
                                                            {{ index + 1 }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                btb_item.lc_number
                                                            }}<br />{{
                                                                btb_item.lc_date
                                                            }}
                                                        </td>

                                                        <td>
                                                            {{
                                                                btb_item.lc_currency
                                                            }}
                                                            {{
                                                                btb_item.lc_currency ===
                                                                "USD"
                                                                    ? "$"
                                                                    : "৳"
                                                            }}
                                                            {{
                                                                btb_item.previous_value
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                btb_item.lc_currency
                                                            }}
                                                            {{
                                                                btb_item.lc_currency ===
                                                                "USD"
                                                                    ? "$"
                                                                    : "৳"
                                                            }}
                                                            {{
                                                                btb_item.total_amend_amount
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                btb_item.sup_name
                                                            }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>

                                       We shall appreciate if you kindly issue the same at the earliest.

                                        <br />
                                        <br />
                                        <p>Thanking you,</p>
                                        <br />
                                        <p>Yours faithfully,</p>
                                        <p>
                                            For
                                            {{ data.unit.hr_unit_name }}
                                        </p>
                                        <br />
                                        <br />
                                        <br />
                                        <br />

                                        <p class="bt-1">
                                            (Authorized Signature)
                                        </p>
                                    </div>
                                </div>
                                <div class="content-footer-part">
                                    <div
                                        class="row bb-2"
                                        style="font-style: italic"
                                    >
                                        <p>
                                            {{ data.unit.hr_unit_name }}
                                        </p>
                                    </div>
                                    <div class="row footer-address-section">
                                        <div class="col br-2">
                                            <p>
                                                Factory:{{
                                                    data.unit.hr_unit_address
                                                }}
                                            </p>
                                            <p>
                                                {{
                                                    data.unit.hr_unit_telephone
                                                }}
                                            </p>
                                            <p>Email:mbmcomm@mbmdhaka.com</p>
                                        </div>
                                        <div class="col">
                                            <p>
                                                Corporate Office: Plot: # 1358,
                                                Road # 50 (old),9 (new)
                                            </p>
                                            <p>
                                                Avenue # 11, Mirpur DOHS,Dhaka,
                                                PABX: +8809611 411 411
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
        </div>
    </div>
</template>
<script>
import moment from "moment";
export default {
    name: "filterGspReport",
    data() {
        return {
            base_url: window.location.origin,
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
    props: ["data", "fields"],

    created() {
    },

    methods: {
        onScroll: function (event) {},
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        printCo() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },
        printchCoO() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [base_url + "/assets/css/bootstrap-5-2-0.css"],
            });

            print.render(document.getElementById("printArea"));
        },
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        printBtbCirtificate() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/btb-cirtificate-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },

    mounted() {
        this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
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
