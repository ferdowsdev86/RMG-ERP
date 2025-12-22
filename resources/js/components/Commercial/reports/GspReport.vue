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
                                    <button type="button" class="btn btn-sm btn-danger hidden-print" @click="download">
                                        <i class="las la-file-pdf"></i>
                                    </button>
                                </div>
                                
                            </div>
                        </div>
                        <h4 class="text-center">GSP Report</h4>
                        <hr>
                        <div class="report-gsp-fixed" id="printArea" style="background-color: #999;">
                            <template v-if="parseInt(data.mr_buyer_b_id) == 68 && parseInt(data.country_id) == 230">
                                <div class="container-page" style="width: 210mm; height: 250mm; margin: 0 auto; background-color: #fff;">
                                    <div style="margin-left: 24mm; margin-right: 11mm; margin-top: 17mm; display: flex; flex-wrap: wrap;">
                                        <div style="padding-right: 0; padding-left: 15px; flex: 0 0 50%; max-width: 50%;">
                                            <div style="display: flex; flex-wrap: wrap;">
                                                <div style="position: relative; flex: 0 0 100%; max-width: 100%; ">
                                                    <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; margin-top: 8mm;">
                                                        <b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">{{ data.unit_name }}</b></p>
                                                    <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; width: 201px;"><b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">{{ data.unit_address.replace(/<\/?[^>]+(>|$)/g, "").trim() }}</b></p>
                                                    
                                                    <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; position: absolute; top: 4mm; right: 10mm;" v-if="parseInt(data.hr_unit_id) == 1">
                                                        <b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">EPB REGN. <br />NO.BD00208</b>
                                                    </p>
                                                    
                                                    <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; position: absolute; top: 4mm; right: 10mm;" v-if="parseInt(data.hr_unit_id) == 2">
                                                        <b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">EPB REGN. <br />NO.BD05326</b>
                                                    </p>
                                                </div>
                                            </div>
                                            <div style="display: flex; flex-wrap: wrap;">
                                                <div style="flex: 0 0 100%; max-width: 100%; line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; margin-top: 12mm; text-transform: uppercase;">
                                                    <b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">{{ data.address.replace(/<\/?[^>]+(>|$)/g, "").trim() }}</b>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="flex: 0 0 50%; max-width: 50%; position: relative; width: 100%; padding-right: 15px; padding-left: 15px;">
                                            <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; margin-left: 12mm; margin-top: 1.2mm;"><b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">{{ data.invoice_no }}</b></p>
                                            <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; margin-top: 24mm; text-align: center;"><b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">{{ 'BANGLADESH' }}</b></p>
                                        </div>
                                    </div>
                                    <div style="margin-left: 24mm; margin-right: 11mm; display: flex; flex-wrap: wrap; margin-top: 14mm;">
                                        <div style="padding-right: 0; padding-left: 15px; flex: 0 0 50%; max-width: 50%; margin-bottom: 15mm;">
                                            <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; text-transform: uppercase;"><b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">{{ data.port_of_loading }} BY {{ data.ship_name == 'Sea/Ship' ? 'SEA' : data.ship_name }}</b></p>
                                            <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; text-transform: uppercase;"><b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">B/L NO. {{ data.bl_no }} DT {{ data.bl_date }}</b></p>
                                            <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; text-transform: uppercase;"><b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">VESSEL NAME: {{ data.vessel_name }}</b></p>
                                            <p style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace; text-transform: uppercase;"><b style="line-height: 10px; font-size: 10px; font-family: 'Courier New', Courier, monospace;">CONTAINER NO: {{ data.container_no }}</b></p>
                                        </div>
                                        <div style="flex: 0 0 50%; max-width: 50%; position: relative; width: 100%; padding-right: 15px; padding-left: 15px;">&nbsp;</div>
                                    </div>
                                    <div style="margin-left: 24mm; margin-right: 11mm; display: flex; flex-wrap: wrap; height: 96mm; margin-top: 2mm;">
                                        <div style="flex: 0 0 6.33333333%; max-width: 6.33333333%;">
                                            <p style="margin-top: 15mm; font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; text-align: center;"><b style="font-size: 10px; line-height: 8px; font-family: 'Courier New', Courier, monospace;">01 (ONE)</b></p>
                                        </div>
                                        <div style="flex: 0 0 8.33333333%; max-width: 8.33333333%;">
                                            <p style="margin-top: 15mm; font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; text-align: center;"><b style="font-size: 10px; line-height: 8px; font-family: 'Courier New', Courier, monospace;">AS PER INVOICE</b></p>
                                        </div>
                                        <div style="flex: 0 0 50%; max-width: 50%; padding-left: 22px; padding-right: 10mm;">
                                            <p style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-top: 6mm; margin-left: 4px;">
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">{{ data.t_cat_qty }} CTNS</b> <br />
                                                <span style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;" v-html="data.mul_des"></span> <br />
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 15px;">PO NO.: </b><b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 12px;" v-html="addNewLine(data.po_no)"></b> <br />
                                                
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">STYLE NO: </b>{{ data.pc9 }} <br />
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">CAT NO: </b> {{ [...new Set(
                                                data.po_info
                                                    .map(item => item.cat_no) // Extract values
                                                    .filter(cat => cat !== null) // Remove nulls
                                                    .map(String) // Convert numbers to strings
                                            )].join(', ') }} <br />
                                                <!-- <span style="position: relative; top: 6px;"> -->
                                                    <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">CONTRACT NO.: {{ data.lc_contract_no }} </b> <br />
                                                <!-- </span> -->
                                            <!-- </p>
                                            <p style="margin-top: 5px; line-height: 10px;"> -->
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">DT. {{ data.contract_issue_date }}</b> <br />
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">EXP NO.: {{ data.exp_no }}</b> <br />
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">DT. {{ data.exp_date }}</b> <br />
                                                <span v-if="parseInt(data.hr_unit_id) == 1">
                                                    <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-left: 12px;">BGMEA REG NO. : 061</b> <br />
                                                    <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-left: 12px;">BIN NO. : 000450295-0401</b>
                                                </span>

                                                <span v-if="parseInt(data.hr_unit_id) == 2">
                                                    <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-left: 12px;">BGMEA REG NO. : 4477</b>
                                                    <br />
                                                    <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-left: 12px;">BIN NO. : 000449599-0103</b>
                                                </span> <br />
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-left: 12px;">S/B NO. : {{ data.shipping_bill_no }}</b> <br />
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-left: 12px;">DT. : {{ data.shipping_bill_date }}</b>
                                                
                                            </p>
                                        </div>
                                        <div style="flex: 0 0 8.33333333%; max-width: 8.33333333%;">
                                            <p style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-top: 15mm;">
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">"W"</b> <br />
                                                <b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;" v-html="data.mul_hs_code"></b>
                                            </p>
                                        </div>
                                        <div style="flex: 0 0 8.33333333%; max-width: 8.33333333%;">
                                            <p style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-top: 15mm;"><b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">{{ data.t_qty }}</b></p>
                                            <p style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-top: 30mm;"><b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; text-transform: uppercase;">({{ data.t_qty_word }}) PCS ONLY</b></p>
                                        </div>
                                        <div style="flex: 0 0 14.33333333%; max-width: 14.33333333%; padding-left: 18px;">
                                            <p style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-top: 15mm; margin-left: 4px"><b style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px;">{{ data.invoice_no }}</b></p>
                                            <p style="font-size: 10px; font-family: 'Courier New', Courier, monospace; line-height: 10px; margin-top: 12mm; margin-left: 4px;"><b style="font-size: 10px; font-family: 'Times New Roman', Times, serif; line-height: 10px;">DT {{ data.current_date }}</b></p>
                                        </div>
                                    </div>
                                    <div style="margin-left: 24mm; margin-right: 11mm; display: flex; flex-wrap: wrap;">
                                        <div style="padding-right: 0; padding-left: 15px; flex: 0 0 50%; max-width: 50%;">
                                            &nbsp;
                                        </div>
                                        <div style="flex: 0 0 50%; max-width: 50%; position: relative; width: 100%; padding-right: 15px; padding-left: 15px;">
                                            <p style="text-align: center; margin-top: 19mm; font-size: 10px; line-height: 10px; font-family: 'Courier New', Courier, monospace;"><b style="font-size: 10px; line-height: 10px; font-family: 'Courier New', Courier, monospace;">BANGLADESH</b></p>
                                            <p style="margin-top: 24mm; text-transform: uppercase; font-size: 10px; line-height: 10px; font-family: 'Courier New', Courier, monospace;"><b style="font-size: 10px; line-height: 10px; font-family: 'Courier New', Courier, monospace;">{{ data.country_name }}</b></p>
                                            <p style="margin-top: 8mm; font-size: 10px; text-transform: uppercase; line-height: 10px; font-family: 'Courier New', Courier, monospace;"><b style="font-size: 10px; line-height: 10px; font-family: 'Courier New', Courier, monospace;">{{ data.current_date }}</b></p>
                                            <p style="width: 35mm; position: absolute; right: 10mm; bottom: 9mm;"><img style="width: inherit" src="/assets/commercial/images/signature/ceil_zahead.png" alt="Signature of Mr. Zaheed"></p>
                                        </div>
                                    </div>
                                </div>
                                
                            </template>

                            <template v-else>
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
                            </template>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { data } from "jquery";
import moment from "moment";
export default {
    name: "GspReport",
    data() {
        return {
            base_url: window.location.origin,
            alphabets:['A','B','C','D','E','F','G','H','I']
        };
    },
    props: ["data", "fields"],

    methods: {
        download() {
            window.open(`/commercial/reports/gsp-report-download-pdf/${this.fields.export_master_id}`, '_blank');
        },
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
        addNewLine(text){
          // Split the invoices string by ', '
          let parts = text.split(',');

          // Define the threshold for new line insertion
          // let threshold = containsMBLorHBL ? 2 : 3;
          let threshold = 4;

          // Join the parts array, adding a newline after every threshold element
          let result = parts.reduce((acc, cur, index) => {
          // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ',';
            }

            return acc;
          }, '');

          return result.replace(/,$/, '');
       }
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
