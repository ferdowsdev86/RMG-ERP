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
                                        @click="printB255E()"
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
                        <h4 class="text-center">B255E Report</h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div
                                style="
                                    border: 2px solid black;
                                    margin: 1in 0.75in;
                                "
                            >
                                <div
                                    class="mb-3"
                                    style="
                                        text-align: center;
                                        font-weight: 600;
                                        border-bottom: 1px solid black;
                                        font-size: 12px;
                                    "
                                >
                                    TEXTILE AND APPAREL GOODS ORIGINATING IN A
                                    LEAST DEVELOPED <br />
                                    COUNTRY (LDC) CERTIFICATE OF ORIGIN
                                </div>
                                <div class="mb-1">
                                    <div class="row" style="margin-left: 16px">
                                        <div class="col-6">
                                            <div class="row">
                                                <div
                                                    class="col-6"
                                                    style="font-size: 10px"
                                                >
                                                    <span
                                                        style="
                                                            text-transform: capitalize;
                                                            font-size: 10px;
                                                        "
                                                    >
                                                        {{ data.country_name }}
                                                    </span>
                                                    Customs<br />
                                                    and Revenue Agency
                                                </div>
                                                <div
                                                    class="col-6"
                                                    style="font-size: 10px"
                                                >
                                                    Agence des douanes <br />
                                                    et du revenu du
                                                    <span
                                                        style="
                                                            text-transform: capitalize;
                                                            font-size: 10px;
                                                        "
                                                    >
                                                        {{ data.country_name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p
                                        style="
                                            text-align: center;
                                            font-size: 12px;
                                        "
                                    >
                                        CERTIFICATE OF ORIGIN
                                    </p>
                                    <P
                                        style="
                                            text-align: center;
                                            font-size: 10px;
                                        "
                                        >Textile and Apparel Goods Origination
                                        in a Least Developed Country</P
                                    >
                                </div>
                                <div style="margin: 0 20px">
                                    <p style="font-size: 8px" class="m-0 p-0">
                                        Please print or type
                                    </p>
                                    <div style="border: 1px solid black">
                                        <table style="width: 100%">
                                            <tr>
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 8px;
                                                    "
                                                >
                                                    1.Exporter's business name
                                                    ,address and country
                                                </td>
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 8px;
                                                        border-left: 1px solid
                                                            black;
                                                    "
                                                >
                                                    2.Business name and address
                                                    of importer in
                                                    <span
                                                        style="
                                                            text-transform: lowercase;
                                                            font-size: 8px;
                                                        "
                                                    >
                                                        {{ data.country_name }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr
                                                style="border-bottom: 1px solid"
                                            >
                                                <td
                                                    class="pb-3"
                                                    style="
                                                        width: 50%;
                                                        vertical-align: baseline;
                                                        font-weight: 600;
                                                        font-size: 12px;
                                                    "
                                                >
                                                    {{ data.unit_name }} <br />
                                                    {{ data.unit_address }}
                                                </td>
                                                <td
                                                    class="pb-3"
                                                    style="
                                                        width: 50%;
                                                        border-left: 1px solid
                                                            black;
                                                        font-weight: 600;
                                                        vertical-align: baseline;
                                                        font-size: 12px;
                                                    "
                                                >
                                                    {{ data.address }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    colspan="2"
                                                    style="
                                                        width: 100%;
                                                        font-size: 8px;
                                                    "
                                                >
                                                    3.Means of transport and
                                                    route (if Known)
                                                </td>
                                            </tr>
                                            <tr
                                                style="
                                                    border-bottom: 1px solid
                                                        black;
                                                "
                                            >
                                                <td
                                                    class="pb-3"
                                                    colspan="2"
                                                    style="
                                                        width: 100%;
                                                        font-weight: 600;
                                                        font-size: 12px;
                                                    "
                                                >
                                                    {{ data.port_of_loading }}
                                                    BY {{ data.ship_name
                                                    }}<br />
                                                    F.VESSEL :
                                                    {{ data.feeder_vessel }}
                                                    <br />
                                                    BL NO. {{ data.bl_no }} DT.
                                                    {{ data.bl_date }}
                                                </td>
                                            </tr>
                                        </table>
                                        <table style="width: 100%">
                                            <tr
                                                style="
                                                    border-bottom: 1px solid
                                                        black;
                                                "
                                            >
                                                <td
                                                    style="
                                                        font-size: 8px;
                                                        text-align: center;
                                                    "
                                                >
                                                    4.Markings and number of
                                                    packages
                                                </td>
                                                <td
                                                    style="
                                                        font-size: 8px;
                                                        text-align: center;
                                                        border-left: 1px solid
                                                            black;
                                                    "
                                                >
                                                    5.Description of good(s)
                                                </td>
                                                <td
                                                    style="
                                                        font-size: 8px;
                                                        text-align: center;
                                                        border-left: 1px solid
                                                            black;
                                                    "
                                                >
                                                    6.Preference criterion
                                                </td>
                                                <td
                                                    style="
                                                        font-size: 8px;
                                                        text-align: center;
                                                        border-left: 1px solid
                                                            black;
                                                    "
                                                >
                                                    7.Number and date of
                                                    invoices
                                                </td>
                                            </tr>
                                            <tr
                                                style="
                                                    border-bottom: 1px solid
                                                        black;
                                                "
                                            >
                                                <td
                                                    style="
                                                        font-size: 10px;
                                                        vertical-align: baseline;
                                                    "
                                                >
                                                    <br /><br />GS<br />
                                                    ORDER NO <br />
                                                    STYLE NO <br />
                                                    MONTREAL
                                                    <br />C/NO
                                                </td>
                                                <td
                                                    style="
                                                        font-size: 10px;
                                                        border-left: 1px solid
                                                            black;
                                                        vertical-align: baseline;
                                                    "
                                                >
                                                    <span
                                                        style="font-weight: 700"
                                                        >{{
                                                            data.total_carton_qty
                                                        }}
                                                        CARTONS =
                                                        {{ data.total_inv_qty }}
                                                        PCS OF </span
                                                    ><br />
                                                    <p
                                                        v-for="(
                                                            gd, gd_key
                                                        ) in Object.values(
                                                            data.garment_descriptions
                                                        )"
                                                        :key="gd_key"
                                                        style="font-size: 10px"
                                                    >
                                                        {{ gd }}
                                                        <span
                                                            style="
                                                                font-size: 10px;
                                                            "
                                                            v-if="
                                                                gd_key !=
                                                                    Object.keys(
                                                                        data.garment_descriptions
                                                                    ).length -
                                                                        2 &&
                                                                gd_key + 1 !=
                                                                    Object.keys(
                                                                        data.garment_descriptions
                                                                    ).length
                                                            "
                                                            >,
                                                        </span>
                                                        <span v-else>
                                                            <span
                                                                style="
                                                                    font-size: 10px;
                                                                "
                                                                v-if="
                                                                    Object.keys(
                                                                        data.garment_descriptions
                                                                    ).length !=
                                                                        1 &&
                                                                    gd_key +
                                                                        1 !=
                                                                        Object.keys(
                                                                            data.garment_descriptions
                                                                        ).length
                                                                "
                                                            >
                                                                &
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <br />
                                                    <p style="font-size: 10px">
                                                        ORDER NO :
                                                        <span
                                                            v-for="(
                                                                po_no, PO_key
                                                            ) in Object.values(
                                                                data.po_nos
                                                            )"
                                                            :key="PO_key"
                                                            style="
                                                                font-size: 10px;
                                                            "
                                                        >
                                                            {{ po_no }}
                                                            <span
                                                                style="
                                                                    font-size: 10px;
                                                                "
                                                                v-if="
                                                                    PO_key !=
                                                                        Object.keys(
                                                                            data.po_nos
                                                                        )
                                                                            .length -
                                                                            2 &&
                                                                    PO_key +
                                                                        1 !=
                                                                        Object.keys(
                                                                            data.po_nos
                                                                        ).length
                                                                "
                                                                >,
                                                            </span>
                                                            <span v-else
                                                                ><span
                                                                    style="
                                                                        font-size: 10px;
                                                                    "
                                                                    v-if="
                                                                        Object.keys(
                                                                            data.po_nos
                                                                        )
                                                                            .length !=
                                                                            1 &&
                                                                        PO_key +
                                                                            1 !=
                                                                            Object.keys(
                                                                                data.po_nos
                                                                            )
                                                                                .length
                                                                    "
                                                                >
                                                                    &
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <br />
                                                    <p style="font-size: 10px">
                                                        STYLE NO :
                                                        <span
                                                            v-for="(
                                                                clr_name, cl_key
                                                            ) in Object.values(
                                                                data.clr_names
                                                            )"
                                                            :key="cl_key"
                                                            style="
                                                                font-size: 10px;
                                                            "
                                                        >
                                                            {{ clr_name }}
                                                            <span
                                                                style="
                                                                    font-size: 10px;
                                                                "
                                                                v-if="
                                                                    cl_key !=
                                                                        Object.keys(
                                                                            data.clr_names
                                                                        )
                                                                            .length -
                                                                            2 &&
                                                                    cl_key +
                                                                        1 !=
                                                                        Object.keys(
                                                                            data.clr_names
                                                                        ).length
                                                                "
                                                                >,
                                                            </span>
                                                            <span v-else
                                                                ><span
                                                                    style="
                                                                        font-size: 10px;
                                                                    "
                                                                    v-if="
                                                                        Object.keys(
                                                                            data.clr_names
                                                                        )
                                                                            .length !=
                                                                            1 &&
                                                                        cl_key +
                                                                            1 !=
                                                                            Object.keys(
                                                                                data.clr_names
                                                                            )
                                                                                .length
                                                                    "
                                                                >
                                                                    &
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    <br />
                                                    <br />
                                                    <br />
                                                    <p style="font-size: 10px">
                                                        CONT NO:{{
                                                            data.lc_contract_no
                                                        }}
                                                        DT:{{
                                                            data.contract_issue_date
                                                        }}
                                                    </p>
                                                    <br />
                                                </td>
                                                <td
                                                    style="
                                                        border-left: 1px solid
                                                            black;
                                                        vertical-align: baseline;
                                                        text-align: center;
                                                        font-size: 12px;
                                                    "
                                                >
                                                    <br /><br />"E"
                                                </td>
                                                <td
                                                    style="
                                                        border-left: 1px solid
                                                            black;
                                                        font-size: 12px;
                                                        vertical-align: baseline;
                                                    "
                                                >
                                                    <br /><br />{{
                                                        data.invoice_no
                                                    }}
                                                    <br />
                                                    {{ data.invoice_date }}
                                                </td>
                                            </tr>
                                        </table>
                                        <div
                                            style="
                                                font-size: 8px;
                                                border-bottom: 1px solid black;
                                            "
                                        >
                                            8.As the exporter, I hereby
                                            declarethat the above details and
                                            statements are correct namely:
                                            <br /><br />
                                            1. all the goods were produced in
                                            <span
                                                style="
                                                    padding: 0px 115px;
                                                    border-bottom: 1px solid
                                                        black;
                                                    font-weight: 600;
                                                "
                                                >BANGLADESH</span
                                            >
                                            and
                                            <p
                                                style="
                                                    font-size: 8px;
                                                    margin-left: 335px;
                                                "
                                            >
                                                (name of country)
                                            </p>
                                            2.the goods comply with the
                                            requirements specified for those
                                            goods in the general preferential
                                            Tariff and least Developed Tariff
                                            Rules of Origin.
                                        </div>
                                        <table style="width: 100%">
                                            <tr
                                                style="
                                                    border-bottom: 1px solid
                                                        black;
                                                "
                                            >
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 10px;
                                                    "
                                                >
                                                    Name:
                                                    <Span
                                                        style="
                                                            font-weight: 600;
                                                            padding-left: 50px;
                                                        "
                                                        >Mr. Abu Zahed</Span
                                                    >
                                                </td>
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 10px;
                                                        border-left: 1px solid
                                                            black;
                                                    "
                                                >
                                                    Position in the company
                                                    <Span
                                                        style="
                                                            font-weight: 600;
                                                            padding-left: 50px;
                                                        "
                                                        >Sr. Manager
                                                        (Commercial)</Span
                                                    >
                                                </td>
                                            </tr>
                                            <tr
                                                style="
                                                    border-bottom: 1px solid
                                                        black;
                                                "
                                            >
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 10px;
                                                    "
                                                >
                                                    Telephone number:
                                                    <Span
                                                        style="
                                                            font-weight: 600;
                                                            padding-left: 50px;
                                                        "
                                                        >880 9611411411 (Ext.
                                                        143)</Span
                                                    >
                                                </td>
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 10px;
                                                        border-left: 1px solid
                                                            black;
                                                    "
                                                >
                                                    Facsimile number
                                                </td>
                                            </tr>
                                            <tr
                                                style="
                                                    border-bottom: 1px solid
                                                        black;
                                                "
                                            >
                                                <td
                                                    colspan="2"
                                                    style="height: 0.75in"
                                                ></td>
                                            </tr>
                                            <tr
                                                style="
                                                    border-bottom: 1px solid
                                                        black;
                                                    height: 0.5in;
                                                "
                                            >
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 10px;
                                                        text-align: center;
                                                        vertical-align: baseline;
                                                    "
                                                >
                                                    Signature
                                                </td>
                                                <td
                                                    style="
                                                        width: 50%;
                                                        font-size: 10px;
                                                        text-align: center;
                                                        vertical-align: baseline;
                                                    "
                                                >
                                                    Date (dd/mm/yyyy)
                                                    <br />{{
                                                        data.current_date
                                                    }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <p
                                        style="
                                            font-size: 12px;
                                            font-weight: 600;
                                        "
                                    >
                                        B255E
                                    </p>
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
        };
    },
    props: ["data", "fields"],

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

        printB255E() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/B255E-print-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
    mounted() {},
};
</script>
<style scoped>
@import "../../../../../public/assets/css/print/commercial/B255E-print-report.css";
</style>
