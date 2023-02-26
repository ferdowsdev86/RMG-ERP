<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 50%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printB255E()"
                                        data-toggle="tooltip" data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center">B255E Report</h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div style="margin: 1in 0.75in;">
                                <div class="d-flex justify-content-between">
                                    <div style="align-self: center;">
                                        <img src="/assets/images/canada_certificate_of_origin_1.gif" alt=""
                                            style="height: 25px;">
                                    </div>
                                    <div>
                                        <div class="d-flex px-1"
                                            style="border: 2px solid black; background: black; color: white; font-weight: 700;">
                                            <div style="align-self: center;">PROTECTED</div>
                                            <div style="font-size: 22px;align-self: center;" class="px-1"> B </div>
                                            <div style="align-self: center;">when completed</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3" style="text-align: center; font-weight: 600; font-size: 12px;">
                                    CERTIFICATE OF ORIGIN<br />
                                    Textile and Apparel Goods Originating in a Least Developed Country
                                </div>

                                <div style="margin: 0 20px">
                                    <p style="font-size: 8px" class="m-0 p-0">
                                        Please print or type
                                    </p>
                                    <div style="border: 1px solid black">
                                        <table style="width: 100%">
                                            <tr>
                                                <td style="width: 50%; font-size: 8px;">
                                                    1.Exporter's business name, address and country
                                                </td>
                                                <td style="width: 50%; font-size: 8px; border-left: 1px solid black;">
                                                    2.Business name and address
                                                    of importer in
                                                    <span style="text-transform: lowercase; font-size: 8px;">
                                                        {{ data.country_name }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td class="pb-3"
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 12px;">
                                                    {{ data.unit_name }} <br />
                                                    {{ data.unit_address }}
                                                </td>
                                                <td class="pb-3"
                                                    style="width: 50%; border-left: 1px solid black; font-weight: 600; vertical-align: baseline; font-size: 12px;">
                                                    <p v-html="data.address" style=" font-weight: 600;  font-size: 12px;">
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="width: 100%; font-size: 8px;">
                                                    3.Means of transport and
                                                    route (if Known)
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid black;">
                                                <td class="pb-3" colspan="2"
                                                    style="width: 100%; font-weight: 600; font-size: 12px;">
                                                    SHIPMENT FROM {{ data.port_of_loading }}, BANGLADESH<br />
                                                    SHIPMENT TO: {{ data.discharge_port }} {{ data.country_name }} BY {{
                                                        data.ship_name }}<br />
                                                    FEEDER VESSEL : {{ data.feeder_vessel }}
                                                    <br />
                                                    BL NO: {{ data.bl_no }} DATE {{ data.bl_date }}
                                                </td>
                                            </tr>
                                        </table>

                                        <table style="width: 100%">
                                            <tr style="border-bottom: 1px solid black;">
                                                <td style="font-size: 8px; text-align: center;">
                                                    4.Markings and number of
                                                    packages
                                                </td>
                                                <td
                                                    style="font-size: 8px; text-align: center; border-left: 1px solid black;">
                                                    5.Description of good(s)
                                                </td>
                                                <td
                                                    style="font-size: 8px; text-align: center; border-left: 1px solid black;">
                                                    6.Preference criterion
                                                </td>
                                                <td
                                                    style="font-size: 8px; text-align: center; border-left: 1px solid black;">
                                                    7.Number and date of
                                                    invoices
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td style="font-size: 10px; vertical-align: baseline;font-weight: 700">
                                                    {{ data.total_carton_qty }} CTNS
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700">
                                                    <span v-for="(gd, gd_key) in Object.values(data.garment_descriptions)"
                                                        :key="gd_key" style="font-size: 10px">
                                                        {{ gd }}
                                                        <span style="font-size: 10px;" v-if="gd_key != Object.keys(data.garment_descriptions).length -
                                                            2 && gd_key + 1 != Object.keys(data.garment_descriptions).length
                                                        ">,
                                                        </span>
                                                        <span v-else>
                                                            <span style="font-size: 10px;"
                                                                v-if="Object.keys(data.garment_descriptions).length != 1 && gd_key + 1 != Object.keys(data.garment_descriptions).length">
                                                                &
                                                            </span>
                                                        </span>
                                                    </span>
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;">

                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td style="font-size: 10px; vertical-align: baseline;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                    <span style="font-size: 10px">
                                                        STYLE:
                                                        <span v-for="(clr_name, cl_key) in Object.values(
                                                            data.clr_names
                                                        )" :key="cl_key" style="font-size: 10px;">
                                                            {{ clr_name }}
                                                            <span style="font-size: 10px;" v-if="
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
                                                            ">,
                                                            </span>
                                                            <span v-else><span style="font-size: 10px;" v-if="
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
                                                            ">
                                                                    &
                                                                </span>
                                                            </span>
                                                        </span>;
                                                        PO:
                                                        <span v-for="(po_no, po_key) in Object.values(
                                                            data.po_nos
                                                        )" :key="po_key" style="font-size: 10px;">
                                                            {{ po_no }}
                                                            <span style="font-size: 10px;" v-if="
                                                                po_key !=
                                                                Object.keys(
                                                                    data.po_nos
                                                                )
                                                                    .length -
                                                                2 &&
                                                                po_key +
                                                                1 !=
                                                                Object.keys(
                                                                    data.po_nos
                                                                ).length
                                                            ">,
                                                            </span>
                                                            <span v-else><span style="font-size: 10px;" v-if="
                                                                Object.keys(
                                                                    data.po_nos
                                                                )
                                                                    .length !=
                                                                1 &&
                                                                po_key +
                                                                1 !=
                                                                Object.keys(
                                                                    data.po_nos
                                                                )
                                                                    .length
                                                            ">
                                                                    &
                                                                </span>
                                                            </span>
                                                        </span>;
                                                        QTY: {{ data.total_inv_qty }}
                                                        PCS
                                                    </span>
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                    "E"
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                    {{
                                                        data.invoice_no
                                                    }}
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td style="font-size: 10px; vertical-align: baseline;font-weight: 700;">
                                                    LSCI
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                    <span style="font-size: 10px">
                                                        CONTRACT NO:{{
                                                            data.lc_contract_no
                                                        }}
                                                    </span>
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">

                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                    DATE: {{ data.invoice_date }}
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td style="font-size: 10px; vertical-align: baseline;font-weight: 700;">
                                                    {{ data.discharge_port }}
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                    <span style="font-size: 10px">
                                                        DATE: {{
                                                            data.contract_issue_date
                                                        }}
                                                    </span>
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td style="font-size: 10px; vertical-align: baseline;font-weight: 700;">
                                                    C/NO.
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td style="font-size: 10px; vertical-align: baseline;font-weight: 700;">
                                                    MADE IN
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td style="font-size: 10px; vertical-align: baseline;font-weight: 700;">
                                                    BANGLADESH
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                            <tr style="border: 1px solid black;">
                                                <td
                                                    style="font-size: 10px; vertical-align: baseline;font-weight: 700;height: 18.8px;">
                                                </td>
                                                <td
                                                    style="font-size: 10px; border-left: 1px solid black; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; vertical-align: baseline; text-align: center; font-size: 12px;font-weight: 700;">
                                                </td>
                                                <td
                                                    style="border-left: 1px solid black; font-size: 12px; vertical-align: baseline;font-weight: 700;">
                                                </td>
                                            </tr>
                                        </table>

                                        <div style="font-size: 8px;border-bottom: 1px solid black;">
                                            8.As the exporter, I hereby
                                            declarethat the above details and
                                            statements are correct namely:
                                            <br /><br />
                                            1. all the goods were produced in
                                            <span
                                                style="padding: 0px 115px; border-bottom: 1px solid black; font-weight: 600;">BANGLADESH</span>
                                            and
                                            <p style="font-size: 8px; margin-left: 335px;">
                                                (name of country)
                                            </p>
                                            2.the goods comply with the
                                            requirements specified for those
                                            goods in the general preferential
                                            Tariff and least Developed Tariff
                                            Rules of Origin.
                                        </div>
                                        <table style="width: 100%">
                                            <tr style="border-bottom: 1px solid black;">
                                                <td style="width: 50%; font-size: 10px;">
                                                    Name: <br>
                                                    <Span style="font-weight: 600; ">
                                                        MD. ABU ZAHEAD
                                                    </Span>
                                                </td>
                                                <td style="width: 50%; font-size: 10px; border-left: 1px solid black;">
                                                    Position in the company <br>
                                                    <Span style="font-weight: 600; ">
                                                        SENIOR MANAGER
                                                    </Span>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid black;">
                                                <td style="width: 50%; font-size: 10px;">
                                                    Telephone number: <br>
                                                    <Span style="font-weight: 600;">
                                                        9678411412
                                                    </Span>
                                                </td>
                                                <td style="width: 50%; font-size: 10px; border-left: 1px solid black;">
                                                    Facsimile number <br>
                                                    <Span style="font-weight: 600; ">
                                                        8802801351
                                                    </Span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="height: 0.75in"></td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="width: 70%; font-size: 10px; text-align: center; vertical-align: baseline;border-bottom: 1px solid black;">
                                                </td>
                                                <td
                                                    style="width: 30%; font-size: 10px;text-align: center;vertical-align: baseline;">
                                                    <div style="border-bottom: 1px solid black; margin-left: 12px;">
                                                        {{
                                                            data.current_date
                                                        }}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid black;">
                                                <td
                                                    style="width: 70%; font-size: 10px; text-align: center; vertical-align: baseline;">
                                                    Signature
                                                </td>
                                                <td
                                                    style="width: 30%; font-size: 10px;text-align: center;vertical-align: baseline;">
                                                    Date (dd/mm/yyyy)
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <table style="width: 100%; margin-top: 15px;">
                                        <tr>
                                            <td style="font-size: 10px; width: 33.3%;">
                                                B255 E (17)
                                            </td>
                                            <td style="font-size: 10px; width: 33.3%;">
                                                (Ce formulaire existe aussi en français)
                                            </td>
                                            <td style="font-size: 10px; width: 33.3%;">
                                                <div class="d-flex justify-content-between">
                                                    <div style="align-self: center;">
                                                        BSF314 E
                                                    </div>
                                                    <div>
                                                        <img src="/assets/images/canada_certificate_of_origin_2.gif"
                                                            alt="" style="height: 25px;">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    </table>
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
        onScroll: function (event) { },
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
    mounted() { },
};
</script>
<style scoped>
@import "../../../../../public/assets/css/print/commercial/B255E-print-report.css";
</style>
