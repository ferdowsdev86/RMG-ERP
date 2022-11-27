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
                        <h4 class="text-center">
                            Order Status Report
                           
                        </h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div class="col">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr class="success">
                                                <th width="5%">SL.</th>
                                                <th width="7.5%">Item</th>
                                                <th width="7.5%">Supplier</th>
                                                <th width="7.5%">Article</th>
                                                <th width="7.5%">Consumption</th>
                                                <th width="7.5%">UOM</th>
                                                <th width="7.5%">Unit Price</th>
                                                <th width="7.5%">Total Price</th>
                                                <th width="7.5%">Required Qty</th>
                                                <th width="7.5%">Qty</th>
                                                <th width="7.5%">Stock Qty</th>
                                                <th width="7.5%">Remaining Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
              
             
              <tr v-if="data.fabrics.length != 0" class="type-active">
                  <td colspan="13"> 
                      <h4 class="capilize">Fabric</h4> 
                  </td>
              </tr>
               <tr v-for="(item, i) in data.fabrics" :key="i">
                  <td>{{ i+1 }}</td>
                  <td>{{ item.item_name }}</td>
                  <td>{{ item.supplier != null?item.supplier.text:'' }}</td>
                  <td>{{ item.article != null?item.article.text:'' }}</td>
                  <td>{{ item.unit_consumption }}</td>
                  <td>{{ item.unit_of_measurement != null?item.unit_of_measurement.measurement_name:'' }}</td>
                  <td> {{ item.precost_unit_price }}</td>
                  <td> {{ item.total }}</td>
                  <td> {{ item.required_qty }}</td>
                  <td> {{ item.qty }}</td>
                  <td> {{ item.stock_qty }}</td>
                  <td> {{ item.remaining_qty }}</td>
              </tr>
            
            
              <tr v-if="data.trims.length!=0" class="type-active">
                  <td colspan="13"> 
                      <h4 class="capilize">Trims</h4> 
                  </td>
              </tr>
            <tr v-for="(item, i) in data.trims" :key="'A'+ i">
           
                  <td>{{ i+1 }}</td>
                  <td>{{ item.item_name }}</td>
                  <td>{{ item.supplier != null?item.supplier.text:'' }}</td>
                  <td>{{ item.article != null?item.article.text:'' }}</td>
                  <td>{{ item.unit_consumption }}</td>
                  <td>{{ item.unit_of_measurement != null?item.unit_of_measurement.measurement_name:'' }}</td>
                  <td> {{ item.precost_unit_price }}</td>
                  <td> {{ item.total }}</td>
                  <td> {{ item.required_qty }}</td>
                  <td> {{ item.qty }}</td>
                  <td> {{ item.stock_qty }}</td>
                  <td> {{ item.remaining_qty }}</td>
             
              </tr>
             
          </tbody>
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

    created() {},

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
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
};
</script>
<style scoped></style>
