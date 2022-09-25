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
                        <h4 class="text-center">GSP Report</h4>
                        <hr>
                        <div class="report-gsp-fixed"
                            id="printArea">
                            <table class="table table-borderless unitAddress" :class="data.country_name === 'india'?'unitTopExIn':data.country_name === 'korea'?'unitTopExKor':''" style="width: 30%;margin-left:42px;margin-top:10px;">
                                <tr>
                                    <th>{{ data.unit_name }}</th>
                                    <th style="width: 25%">EPB REGN</th>
                                </tr>
                                <tr>
                                    <th>{{ data.unit_address }}</th>
                                    <th style="width: 25%">NO.{{ data.setup !== null?data.setup.epb_regn:'' }}</th>
                                </tr>
                            </table>

                            <table class="table table-borderless issuedAddress" :class="data.country_name === 'india'?'issuedTopExIn':data.country_name === 'korea'?'issuedTopExKor':''" style="width: 5%;margin-left:42px;">
                                <tr>
                                    <th>BANGLADESH</th>
                                </tr>
                            </table>

                            <table class="table table-borderless consignedAddress" :class="data.country_name === 'india'?'consignedTopExIn':data.country_name === 'korea'?'consignedTopExKor':''" style="width: 45%;margin-left:44px;">
                                <tr>
                                    <th>
                                        <p v-html="data.address"></p>
                                    </th>
                                </tr>
                            </table>

                            <table class="table table-borderless transportAddress" :class="data.country_name === 'india'?'transportTopExIn':data.country_name === 'korea'?'transportTopExKor':''" style="width: 45%;margin-left:44px;">
                                <tr>
                                    <th>{{ data.port_of_loading }} BY {{ data.ship_name }}</th>
                                </tr>
                                <tr>
                                    <th>
                                        B/L NO: {{ data.bl_no }}
                                        &nbsp;&nbsp;  <span v-if="data.country_name === 'australia' || data.country_name === 'korea' || data.country_name === 'india'">ON BOARD</span>
                                        <span v-else>SAILING</span>
                                        DT.{{ data.vessel_sail }}
                                    </th>
                                </tr>
                                <tr>
                                    <th>F/VESSEL: {{ data.feeder_vessel }}</th>
                                </tr>
                                <tr v-if="data.mr_buyer_b_id === '68'">
                                    <th>CONTAINER NO: {{ data.container_no }}</th>
                                </tr>
                            </table>

                            <table v-if="(data.country_name === 'india' || data.country_name ==='korea') && data.mr_buyer_b_id !== '49'" class="table table-borderless tableAddressInKo"
                                style="width: 95%;margin-left:42px;">
                                <template v-if="data.mr_buyer_b_id === '49'">
                                    <tr>
                                        <th style="width:15%; text-align: left; text-transform: uppercase">
                                            <p v-html="data.mul_hs_code"></p> 
                                            <br />
                                            <br />

                                        </th>
                                        <th style="width:15%; text-align: left; text-transform: uppercase">
                                            <p>As PER <br /> INVOICE</p>
                                            
                                        </th>
                                        <th style="width:30%; position:relative; text-align: left; text-transform: uppercase ">
                                            <p>{{ data.t_cat_qty }} <span v-if="data.t_cat_qty > 1">CARTONS</span><span v-else>CARTON</span></p>
                                            <br />
                                            <p>PO NO.: {{ data.po_no }}</p>
                                            <br>
                                            <p v-html="data.mul_des"></p>
                                            <br>
                                            <p>STYLE NO: {{ data.stl_short_no }}</p>
                                            
                                        </th>
                                        <th style="width:15%; text-align: center;">
                                            <p>"B" <br> 48 %</p>
                                        </th>
                                        <th style="width:15%; text-align: center;">
                                            <p style="text-align: center">
                                                {{ data .t_qty }}
                                            </p>
                                            &nbsp; ({{ data.t_qty_word }})
                                            <br /> PCS ONLY.
                                            <div v-if="data.country_name === 'korea'">
                                                <br>
                                                <p style="text-align: center">
                                                    N. WEIGHT: <br> {{ data.net_weight }} KG
                                                </p>
                                            </div>
                                        </th>
                                        <th style="width:15%; text-align: center;">
                                            
                                        </th>
                                        <th v-if="data.country_name === 'india'" style="width:15%;">
                                            <p>US$ {{ data.t_value }} <br />(US DOLLARS <br>{{ data.t_value_word }})</p>
                                        </th>
                                    </tr>
                                </template>
                                <template v-else-if="data.mr_buyer_b_id === '68'">
                                    <tr v-for="(item, k) in data.po_info">
                                        <th class="th-lev-first" style="text-align: left; text-transform: uppercase">
                                            <p>{{ item.hs_code }}</p> 
                                            <br />
                                            <br />

                                        </th>
                                        <th class="th-lev-sec" style="text-align: left; text-transform: uppercase">
                                            <p>{{ item.carton_qty }} <span v-if="item.carton_qty > 1">CTNS</span><span v-else>CTN</span></p>
                                            <br />
                                        </th>
                                        <th class="th-lev-thir" style="position:relative; text-align: left; text-transform: uppercase ">
                                            <p>{{ item.garment_description }}</p>
                                            <br />
                                            <p >ORDER:{{ item.po_no }}</p>
                                        </th>
                                        <th :class="data.country_name === 'korea'?'th-ko-fou':'th-ind-fou'" style="text-align: center;">
                                            <p>"B" <br> 48 %</p>
                                        </th>
                                        <th :class="data.country_name === 'korea'?'th-ko-fi':'th-ind-fi'" style="text-align: center;">
                                            <p style="text-align: center">
                                                {{ item .inv_qty }}
                                            </p>
                                            
                                            <div v-if="parseInt(data.po_info.length) < 2">
                                                <p style="text-align: center">
                                                    &nbsp; ({{ item.qty_word }})
                                                    <br /> PCS ONLY.  
                                                </p>
                                            </div>
                                            <div v-if="data.country_name === 'korea' && parseInt(data.po_info.length) < 2">
                                                
                                                <p style="text-align: center">
                                                    N. WEIGHT: <br> {{ data.net_weight }} KG
                                                </p>
                                            </div>
                                        </th>
                                        <th class="th-ind-six" style="text-align: center;"> 
                                        </th>
                                        <th v-if="data.country_name === 'india'" class="th-ind-sev">
                                            <p>US$ {{ item.po_value }} </p>
                                            <div v-if="parseInt(data.po_info.length) < 2">
                                                <br />
                                                <p>(US DOLLARS <br>{{ item.value_word }})</p>
                                            </div>

                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="th-lev-first"></th>
                                        <th class="th-lev-sec"></th>
                                        <th class="th-lev-thir">
                                            <p>CONTRACT NO.:<br> {{ data.lc_contract_no }}</p><br>
                                            <p>DT. {{ data.contract_issue_date }}</p>
                                            <p>EXP NO. : <br>{{ data.exp_no }}</p><br>
                                            <p>DT. {{ data.exp_date }}</p>
                                        </th>
                                        <th>
                                        </th>
                                        <th style="width:10%">
                                            <div v-if="parseInt(data.po_info.length) > 1">
                                                <p style="border-top: 1px solid #ccc; text-align:center">
                                                    {{ data.t_qty }}
                                                </p>
                                                <p style="text-align:center">
                                                    ({{ data.t_qty_word }})
                                                    <br /> PCS ONLY.
                                                </p>
                                                <br>
                                                <p v-if="data.country_name === 'korea'" style="text-align: center">
                                                    N. W:{{ data.net_weight }} KG
                                                </p>
                                            </div>
                                        </th>
                                        <th style=" text-align: center; position: relative;">
                                            {{ data.invoice_no }} <br />DT.{{ data.invoice_date }}
                                        </th>
                                        <th v-if="data.country_name === 'india'">
                                            <div v-if="parseInt(data.po_info.length) > 1">
                                                <p style="border-top: 1px solid #ccc; text-align:center">
                                                    {{ data.t_vales }}
                                                </p>
                                                <p style="text-align:center">
                                                    ({{ data.t_qty_word }})
                                                    <br /> PCS ONLY.
                                                </p>
                                            </div>
                                        </th>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr v-for="(item, k) in data.po_info">
                                        <th :class="data.mr_buyer_b_id==='68'?'th-lev-first':'th-ind-first'" style="text-align: left; text-transform: uppercase">
                                            <p>{{ item.hs_code }}</p> 
                                            <br />
                                            <br />

                                        </th>
                                        <th :class="data.mr_buyer_b_id==='68'?'th-lev-sec':'th-ind-sec'" style="text-align: left; text-transform: uppercase">
                                            <p>{{ item.carton_qty }} <span v-if="item.carton_qty > 1">CTNS</span><span v-else>CTN</span></p>
                                            <br />
                                        </th>
                                        <th :class="data.mr_buyer_b_id==='68'?'th-lev-thir':'th-ind-thir'" style="position:relative; text-align: left; text-transform: uppercase ">
                                            
                                            <p>{{ item.garment_description }}</p>
                                            <br />
                                            <div v-if="parseInt(data.size_group_status) === 1" v-for="(sg,k) in item.size_group">
                                                <p>({{ alphabets[k] }})  {{ sg.group_name }} &nbsp; &nbsp; CAT NO. : {{ sg.cat_no }}</p>
                                            </div>
                                            <p >ORDER:{{ item.po_no }}</p>
                                            
                                        </th>
                                        <th :class="data.country_name === 'korea'?'th-ko-fou':'th-ind-fou'"style="text-align: center;">
                                            <p>"B" <br> 48 %</p>
                                        </th>
                                        <th :class="data.country_name === 'korea'?'th-ko-fi':'th-ind-fi'" style="text-align: center;">
                                            <div v-if="parseInt(data.size_group_status) === 1">
                                                <br>
                                                <br>
                                                <div v-for="(sg,k) in item.size_group">
                                                    <p style=" margin-bottom:5px;">{{ sg.size }} PCS</p>
                                                </div>

                                                <p style="text-align: center; border-top:1px solid #000; margin-top:5px;">
                                                    {{ item .size_total_qty }} PCS
                                                </p>
                                                &nbsp; ({{ item.size_total_word }})
                                                <br /> PCS ONLY.
                                            </div>
                                            <div v-else>
                                                <p style="text-align: center">
                                                    {{ item .inv_qty }}
                                                </p>
                                                &nbsp; ({{ item.qty_word }})
                                                <br /> PCS ONLY.
                                            </div>
                                            
                                            <div v-if="data.country_name === 'korea'">
                                                
                                                <p style="text-align: center">
                                                    N. WEIGHT: <br> {{ data.net_weight }} KG
                                                </p>
                                            </div>
                                        </th>
                                        <th class="th-ind-six" style="text-align: center;">
                                            
                                        </th>
                                        <th v-if="data.country_name === 'india'" class="th-ind-sev">
                                            <p>US$ {{ item.po_value }} <br />(US DOLLARS <br>{{ item.value_word }})</p>
                                        </th>
                                    </tr>
                                </template>
                                
                                <tr v-if="data.mr_buyer_b_id !== '68'">
                                    <th></th>
                                    <th></th>

                                    <th class="th-ind-thir2">
                                        
                                        <p>CONTRACT NO.:<br> {{ data.lc_contract_no }}</p><br>
                                        <p>DT. {{ data.contract_issue_date }}</p>
                                        <p>EXP NO. : <br>{{ data.exp_no }}</p><br>
                                        <p>DT. {{ data.exp_date }}</p>
                                        
                                    </th>
                                    <th>
                                        
                                    </th>
                                    <th>
                                        
                                    </th>
                                    <th class="th-ind-six" style=" text-align: center; position: relative; bottom: 60px;">
                                        {{ data.invoice_no }} <br />DT.{{ data.invoice_date }}
                                    </th>
                                    <th v-if="data.country_name === 'india'">
                                        
                                    </th>
                                </tr>
                            </table>
                            <table v-else class="table table-borderless" :class="data.mr_buyer_b_id==='68'?'tableAddressLev':'tableAddress'"
                                style="width: 95%;margin-left:44px;">
                                <!-- only for levi's -->
                                <template v-if="data.mr_buyer_b_id === '68'">
                                    <tr v-for="(item, k) in data.po_info">
                                        <th style="width: 20%; text-align: left; text-transform: uppercase">
                                            <p>{{ k+1 }}</p><p style="text-transform: uppercase">({{ item.sl_word }})</p> 
                                        </th>

                                        <th style="width: 30%">
                                            <p>{{ item.carton_qty }} <span v-if="item.carton_qty > 1">CTNS</span><span v-else>CTN</span></p>
                                            <p>{{ item.garment_description }}</p>
                                            
                                            <div v-if="data.mr_buyer_b_id === '68'">
                                                <p>P.O. NO.:{{ item.po_no }}</p>
                                                <p>STYLE NO: {{ item.material }}</p>
                                            </div>
                                            <div v-else>
                                                <p>AS PER ORDER NO.:{{ item.po_no }}</p>
                                            </div>
                                            <p>CAT NO. : {{ item.cat_no }}</p>
                                            
                                        </th>
                                        <th style="width: 12%; text-align: center;">
                                            <p>"W"</p>
                                            <p>{{ item.hs_code }}</p>
                                        </th>
                                        <th style="width: 10%; text-align: center;">
                                            <p style="text-align: center">
                                                {{ item .inv_qty }}
                                            </p>
                                            <div v-if="parseInt(data.po_info.length) < 2">
                                                &nbsp; ({{ item.qty_word }})
                                                <br /> PCS ONLY.
                                            </div>
                                        </th>
                                        <th style="width: 12%; text-align: center;">
                                            
                                        </th>
                                    </tr>
                                </template>
                                
                                <!-- only for g-star -->
                                <template v-else-if="data.mr_buyer_b_id === '49'">
                                    <tr>
                                        <th style="width: 20%; text-align: left; text-transform: uppercase">
                                            <p>1</p>
                                            
                                            <br />
                                        </th>

                                        <th style="width: 30%">
                                            <p>{{ data.t_cat_qty }} <span v-if="data.t_cat_qty > 1">CARTONS</span><span v-else>CARTON</span></p>
                                            <br />
                                            <p>PO NO.: {{ data.po_no }}</p>
                                            <br>
                                            <p v-html="data.mul_des"></p>
                                            <br>
                                            <p>STYLE NO: {{ data.stl_short_no }}</p>
                                            
                                            <br>
                                            <p>CAT NO. : {{ data.mul_cat_code }}</p>
                                            
                                        </th>
                                        <th style="width: 12%; text-align: center;">
                                            <p>"W"</p>
                                            <p v-html="data.mul_hs_code"></p>
                                        </th>
                                        <th style="width: 10%; text-align: center;">
                                            <p style="text-align: center">
                                                {{ data .t_qty }}
                                            </p>
                                            &nbsp; ({{ data.t_qty_word }})
                                            <br /> PCS ONLY.
                                            
                                        </th>
                                        <th style="width: 12%; text-align: center;">
                                            
                                        </th>
                                    </tr>
                                </template>
                                
                                <!-- other buyer -->
                                <template v-else>
                                    <tr v-for="(item, k) in data.po_info">
                                        <th style="width: 20%; text-align: left; text-transform: uppercase">
                                            <p>{{ k+1 }}</p><p style="text-transform: uppercase">({{ item.sl_word }})</p> 
                                            
                                            <br />
                                        </th>

                                        <th style="width: 30%">
                                            <p>{{ item.carton_qty }} <span v-if="item.carton_qty > 1">CTNS</span><span v-else>CTN</span></p>
                                            <br />
                                            <p>{{ item.garment_description }}</p>
                                            <br />
                                            <div v-if="parseInt(data.size_group_status) === 1" v-for="(sg,k) in item.size_group">
                                                <p>({{ alphabets[k] }})  {{ sg.group_name }} &nbsp; &nbsp; CAT NO. : {{ sg.cat_no }}</p>
                                            </div>
                                            <div v-if="data.mr_buyer_b_id === '68'">
                                                <p>P.O. NO.:{{ item.po_no }}</p>
                                                <p>STYLE NO: {{ item.material }}</p>
                                            </div>
                                            <div v-else>
                                                <p>AS PER ORDER NO.:{{ item.po_no }}</p>
                                            </div>
                                            <div v-if="parseInt(data.size_group_status) !== 1">
                                                <p>CAT NO. : {{ item.cat_no }}</p>
                                            </div>
                                            
                                        </th>
                                        <th style="width: 12%; text-align: center;">
                                            <p>"W"</p>
                                            <br>
                                            <br>
                                            <div v-if="parseInt(data.size_group_status) === 1" v-for="(sg,k) in item.size_group">
                                                <p>{{ sg.hs_code }}</p>
                                            </div>
                                            <div v-else>
                                                <p>{{ item.hs_code }}</p>
                                            </div>
                                        </th>
                                        <th style="width: 10%; text-align: center;">
                                            <br>
                                            <div v-if="parseInt(data.size_group_status) === 1">
                                                <br>
                                                <br>
                                                <br>
                                                <div v-for="(sg,k) in item.size_group">
                                                    <p>{{ sg.size }} PCS</p>
                                                </div>
                                                <p style="text-align: center; border-top:1px solid #000">
                                                    {{ item .size_total_qty }}
                                                </p>
                                                &nbsp; ({{ item.size_total_word }})
                                                <br /> PCS ONLY.
                                            </div>
                                            <div v-else>
                                                <p style="text-align: center">
                                                    {{ item .inv_qty }}
                                                </p>
                                                &nbsp; ({{ item.qty_word }})
                                                <br /> PCS ONLY.
                                            </div>
                                            
                                            
                                        </th>
                                        <th style="width: 12%; text-align: center;">
                                            
                                        </th>
                                    </tr> 
                                   
                                </template>
                                
                                <tr>
                                    <th style="width: 20%; text-align: left">
                                        
                                        <div v-if="data.mr_buyer_b_id === '68'" style="margin-left:15px;">
                                            <p>LOT NO.</p>
                                            <p style="text-transform:uppercase">TO: {{ data.warehouse_name }}</p>
                                            <p><u>SIDE MARK</u></p>
                                            <p>G.W.:</p>
                                            <p>N.W. :</p>
                                            <p>MEAS :</p>
                                        </div>
                                        <div v-else-if="data.mr_buyer_b_id === '49'" style="margin-left:15px;">
                                            <p>SHIPPING <br>MARK.</p>
                                            <br>
                                            <p>As PER <br>INVOICE</p>
                                        </div>
                                        <div v-else>
                                            <p>TO: {{ data.dc_code }}</p>
                                            <p>ORDER NO.:{{ data.po_no }}</p>
                                            <p>SIZE: </p>
                                            <p>COLOUR :</p>
                                            <p>NO. OF PCS IN CRTN :</p>
                                            <p>CRTN NO.:</p>
                                            <p>CRTN MSRMMNT:</p>
                                        </div>
                                    </th>

                                    <th style="width: 30%">
                                        
                                        <p>CONTRACT NO.:{{ data.lc_contract_no }}</p>
                                        <p>DT. {{ data.contract_issue_date }}</p>
                                        <p>EXP NO. : {{ data.exp_no }}</p>
                                        <p>DT. {{ data.exp_date }}</p>
                                        <br />
                                        <p>BGMEA REG NO. : {{ data.setup !== null?data.setup.bgmea_reg_no:'' }}</p>
                                        <p>BIN NO. : {{ data.setup !== null?data.setup.bin_no:'' }}</p>
                                        <p>S/B NO.:{{ data.shipping_bill_no }}</p>
                                        <p>DT : {{ data.shipping_bill_date }}</p>
                                    </th>
                                    <th>
                                        
                                    </th>
                                    <th>
                                        <div v-if="data.mr_buyer_b_id === '68' && parseInt(data.po_info.length) > 1">
                                            <p style="border-top: 1px solid #ccc; text-align:center">
                                                {{ data.t_qty }}
                                            </p>
                                            <p style="text-align:center">
                                                ({{ data.t_qty_word }})
                                                <br /> PCS ONLY.
                                            </p>
                                        </div>
                                    </th>
                                    <th style="width: 12%; text-align: center; position: relative; bottom: 60px;">
                                        {{ data.invoice_no }} <br />DT.{{ data.invoice_date }}
                                    </th>
                                </tr>
                            </table>

                            <table class="table table-borderless "
                                style="width: 10%" :class="data.country_name !== 'india'?data.country_name !== 'korea' ?'declarationAddress':'declarationLeftAddressKor':'declarationLeftAddress'">
                                <tr>
                                    <th>BANGLADESH</th>
                                </tr>
                            </table>

                            <table class="table table-borderless" :class="data.country_name !== 'korea'? data.country_name !== 'india'?'declarationdateddress':'declarationdateddressInd':'declarationdLeftateddress'" style="width: 20%">
                                <tr>
                                    <th>
                                        <div v-if="data.country_name === 'india'">
                                            <p style="text-transform:uppercase; margin-left:50px;"> {{ data.country_name }}</p>
                                            <br>
                                            <br>
                                            <br>
                                        </div>
                                        <div v-else>
                                            <p style="text-transform:uppercase"> {{ data.country_name }}</p>
                                            <br>
                                            <br>
                                        </div>
                                        <p>DHAKA, {{ data.current_date }}</p>
                                    </th>
                                </tr>
                            </table>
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
            alphabets:['A','B','C','D','E','F','G','H','I']
        };
    },
    props: ["data", "fields"],

    methods: {
        
        onScroll: function (event) {
            
        },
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

        printGSP() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/gsp-print-report.css",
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
table,
th,
tr,
td {
    border: 1px solid black;
}
.empty-cell {
    border: none;
    background: white;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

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
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}

#printArea table thead tr th {
    border-bottom: none !important;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
</style>
