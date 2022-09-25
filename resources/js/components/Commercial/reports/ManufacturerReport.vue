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
                                    style="width: 50%; float: left">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printGSP()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                                
                            </div>
                        </div>
                        <h4 class="text-center">Manufacturer's Report</h4>
                        <hr>
                        <div style="width:100%;" id="printArea">
                            <div class="panel-body">
                                <div class="row">
                                <div class="col">
                                    <div class="row">
                                        <div class="col">
                                            <div style="text-align:left !important">
                                            <img class="" :src="data.hr_unit_logo" alt="Image Not Found" style="max-height: 70px;"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row fixed-a4-height">
                                        <div style="width:100%;">
                                            <p style="margin:0;"><b style="text-decoration:underline;font-size:16px;">MANUFACTURER'S DECLERATION</b></p>
                                            <p style="margin:0;font-weight:normal;margin-bottom:15px;">I declared that:<br>
                                                        (a) The last process in the manufacture of the goods described below was performed in Bangladesh; and</p>
                                            <p style="margin:0;font-weight:normal;">(b) Not less than 50% of their total factory cost is represented by the sum of the allowable expenditure of the factory on materials, labor 
                                                and overheads and the cost of inner containers of Bangladesh.</p>
                                               
                                        </div>
                                        <!-- <table class="table table-borderless" style="width:100%;">
                                            <tbody>
                                                <tr>
                                                    <td><p style="margin:0;"><b style="text-decoration:underline;font-size:16px;">MANUFACTURER'S DECLERATION</b></p></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p style="margin:0;">I declared that:<br>
                                                        (a) The last process in the manufacture of the goods described below was performed in Bangladesh; and</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p style="margin:0;">(b) Not less than 50% of their total factory cost is represented by the sum of the allowable expenditure of the factory on materials, labor and overheads and the cost of inner containers of Bangladesh.</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table table-borderless" style="width:100%;">
                                            <tbody>
                                                <tr>
                                                    <td><p style="font-weight:bold;margin:0;font-size:14px;">Description of Goods: <span style="text-transform:uppercase;font-size:14px;" v-for="(gm_desc,i) in data.po_garment_description" :key="i" :class="parseInt(i) !== 0 ? 'custom-margin' : ''">{{ gm_desc }}<br></span></p></td>
                                                </tr>
                                            </tbody>
                                        </table> -->
                                        <table class="table table-bordered custom-table" style="width:100%;">
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" style="border:1px solid white;border-bottom:1px solid black;">
                                                         <p style="font-weight:bold;margin:0;font-size:14px;">Description of Goods: <span style="text-transform:uppercase;font-size:12px;" v-for="(gm_desc,i) in data.po_garment_description" :key="i" :class="parseInt(i) !== 0 ? 'custom-margin' : ''">{{ gm_desc }}<br></span></p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;">Item No.</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;">Marks and No<br> of Packages</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;">Quantity of<br> Goods</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;">Description of Goods</td>
                                                    <td style="text-align:center;font-weight:bold;border-top:1px solid black;">Number and date<br> of Invoice</td>
                                                </tr>
                                               <tr>
                                                    <td style="height:400px;vertical-align: top;text-align:center;"><span style="font-weight:normal;">{{ data.b_name }}</span></td>
                                                    <td style="height:400px;vertical-align: top;text-align:center;"><span style="font-weight:normal;">{{ data.total_ctn_qty }} CTNS</span></td>
                                                    <td style="height:400px;vertical-align: top;text-align:center;"><span style="font-weight:normal;">{{ data.total_invoice_qty }} PCS</span></td>
                                                    <td style="height:400px;vertical-align: top;">
                                                        <span style="text-transform:uppercase;font-weight:normal;" v-for="(gm_desc,i) in data.po_garment_description" :key="i">{{ gm_desc }} <br></span>
                                                        <span style="text-transform:uppercase;font-weight:normal;" v-for="(fb_desc,i) in data.po_fabric_description" :key="i">{{ fb_desc }}<br></span>
                                                        <span style="font-weight:normal;">PO. - STYLE - FABRIC - COLOR NO <br></span>
                                                        <span style="font-weight:normal;" v-for="(po,i) in data.export_po" :key="i">{{ po.po_no }}/{{ po.stl_no }}<br></span>
                                                    </td>
                                                    <td style="height:400px;vertical-align: top;"><span style="font-weight:normal;">{{ data.invoice_no }}<br>DT. {{ data.invoice_date }}</span></td>

                                               </tr>
                                            </tbody>
                                        </table>
                                         <table class="table table-borderless" style="width:100%;">
                                            <tbody>
                                                <tr>
                                                    <tr>
                                                        <td style="hright:150px;">
                                                            <img src="/assets/commercial/images/signature/ceil_zahead.png" alt="Authorized Signature" style="width:150px;margin-left:150px;">
                                                        </td>
                                                    </tr>
                                                    <td>
                                                        <p style="margin:0;font-weight:normal;">
                                                            Name of Manufacturing Company: {{ data.hr_unit_name }} <br>
                                                        Date: {{ data.current_date }} <br>
                                                        If the decleration is on the invoice for the goods, a reference in the body of the decleration to the invoice lines covered by the decleration in an acceptable alternative to completing the 'Description of goods' label. <br>
                                                        Only invoice if a Developing Country that is not a Least Developed Country is cited in (b)
                                                        </p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                         </table>
                                    </div>
                                    <div class="row" style="border-bottom: 2px solid #000;margin:0;">
                                        
                                        <p style="margin:0 10px 0 0;">{{data.hr_unit_name}}</p>
                                    
                                    </div>
                                    <div class="row footer-address-section" style="margin:0;">
                                        <div class="col" style="border-right: 2px solid #000;">
                                            <p>Factory:{{data.hr_unit_address}}</p>
                                            <p>{{data.hr_unit_telephone}}</p>
                                            <p>Email:mbmcomm@mbmdhaka.com</p>
                                        </div>
                                        <div class="col">
                                            <p>Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)</p>
                                            <p>Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411</p>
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
    </div>
</template>
<script>
import moment from "moment";
export default {
    name: "ManufacturerReport",
    data() {
        return {
            base_url: window.location.origin,
            
        };
    },
    props: ["data", "fields"],

    methods: {
        
        onScroll: function (event) {
            
        },


        printGSP() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/manufacturer-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
    mounted() {

    },
};
</script>
<style scoped>


.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}

.bt-1 {
  border-top: 1px solid #000;
  width:137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td{
    border:1px solid #000;
}
.custom-table tr td{
    border:1px solid #000;
}
.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p{
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height{
  height:800px !important;
  min-height:800px !important;
}
.custom-margin{
    margin-left:155px;
}
</style>
