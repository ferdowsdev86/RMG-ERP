<template>
    <div class="col-md-12 p-0">
        <template v-if="parseInt(item.mr_buyer_b_id) === 49">
            <table class="table table-bordered custom-table" width="100%">
                <tbody>
                    <tr>
                        <td style="text-align:center;" colspan="13">
                            <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;margin: 5px 0;font-size: 15px;">COMMERCIAL INVOICE</h4>
                        </td>
                    </tr>
                    <tr>
                        <td rowspan="4" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;" colspan="9">
                            <p style="margin:0;margin-bottom:2px;"><b>Exporter:</b></p>
                            <p style="margin:0;">
                                {{ item.hr_unit_name }} <br>
                                {{ item.hr_unit_address }}
                            </p>
                        </td>
                        <td colspan="3" style="text-align:left;padding: 0 5px;"><b>Invoice No. & Date</b></td>
                        <td style="text-align:left;border-bottom:1px solid white;padding: 0 5px;white-space: nowrap;"><b style="text-decoration: underline;">Exporter's Ref</b></td>

                    </tr>
                    <tr>
                        <td colspan="3" style="text-align:left;padding: 0 5px;"> {{ item.invoice_no }}</td>
                        <td style="text-align:left;border-top:1px solid white;padding: 0 5px;white-space: nowrap;"><b>DT:</b> {{ item.invoice_date }}</td>
                    </tr>
                    <tr><td colspan="4" style="padding: 5px;"><b>Buyer's Order No. & Date</b><br>As Below</td></tr>
                    <tr><td colspan="4" style="padding: 5px;"><b>Other Reference(s)</b><br>Style No. As Below</td></tr>
                    <tr>
                        <td rowspan="2" style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" colspan="9">
                            <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">CONSIGNEE:</b></p>
                            <p style="margin:0;" v-html="item.address"></p>
                        </td>
                        <td style="text-transform:uppercase;vertical-align:top !important;padding: 5px;" colspan="4">
                            <p style="margin:0;margin-bottom:2px;"><b style="margin:0;">Buyer (If others than consignee):</b></p>
                        </td>
                    </tr>
                    <tr><td colspan="4" style="vertical-align: top;padding: 5px;"><b>Country Of Origin Of Goods <br></b>Bangladesh</td></tr>
                    <tr>
                        <td colspan="3" style="vertical-align: top;padding: 5px;"><b>Pre-Carriage By: </b><br>TRUCK</td>
                        <td colspan="3" style="vertical-align: top;padding: 5px;"><b>Place Of Receipt By Pre-Carrier: </b><br>{{ item.port_of_loading }}</td>
                        <td colspan="3" style="vertical-align: top;padding: 5px;"><b>Vessel No: </b><br>BY {{ item.shipping_mode_name }}</td>
                        <td colspan="4" style="vertical-align: top;padding: 5px;"><b style="text-decoration: underline;">Terms Of Delivery and Payment</b><br>{{ item.incoterm }}, DHAKA<br>TT</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="vertical-align: top;padding: 5px;"><b>Port Of Loading: </b><br>{{ item.port_of_loading }}</td>
                        <td colspan="3" style="vertical-align: top;padding: 5px;"><b>Port Of Discharge: </b><br>{{ item.port_name }}</td>
                        <td colspan="3" style="vertical-align: top;padding: 5px;"><b>Final Destination: </b><br>{{ item.destination }}</td>
                        <td colspan="4"><b style="font-size: 12px;padding: 5px;">SALES MAN SAMPLES</b></td>
                    </tr>
                    <tr>
                        <td rowspan="3" style="text-align: center;padding: 5px;"><b>No &amp; Kind Of Pkgs.</b></td>
                        <td colspan="8" style="text-align: center;padding: 5px;"><b>Description Of Goods</b><br><p style="float: left !important;">{{ item.garment_description }}</p></td>
                        <td rowspan="3" style="text-align: center;padding: 5px;"><b>Qunatity<br>(PKS)</b></td>
                        <td rowspan="3" style="text-align: center;padding: 5px;"><b>Qunatity<br>(PCS)</b></td>
                        <td rowspan="3" style="text-align: center;padding: 5px;"><b>Rate<br>USD/PC</b></td>
                        <td rowspan="3" style="text-align: center;padding: 5px;"><b>Amount<br>USD</b></td>
                    </tr>
                    <tr>
                        <td colspan="8" style="padding: 5px;"><b>Description Of Goods &amp;/Or Services<br>Article Description</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;padding: 5px;"><b>Style Name</b></td>
                        <td style="text-align: center;padding: 5px;"><b>Fabric Description</b></td>
                        <td style="text-align: center;padding: 5px;"><b>Fabric Composition</b></td>
                        <td style="text-align: center;padding: 5px;"><b>Fabric No</b></td>
                        <td style="text-align: center;padding: 5px;"><b>Style NO</b></td>
                        <td style="text-align: center;padding: 5px;"><b>Order NO</b></td>
                        <td style="text-align: center;padding: 5px;"><b>HS Code</b></td>
                        <td style="text-align: center;padding: 5px;"><b>Color Code</b></td>
                    </tr>
                    <tr v-for="(po,i) in item.po_info" :key="i">
                        <td :rowspan="item.po_info.length" v-if="i === 0" style="text-align:center;white-space: nowrap;">{{ parseInt(item.total_ctn_qty) }} Ctns</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.stl_description ? textReplace(po.stl_description) : '' }}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.garment_description }}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.fabric_description }}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ item.order_costing[po.mr_order_entry_order_id] }}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.stl_no ? po.stl_no.split('-')[0] : '' }}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.po_no }}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.hs_code}}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.pc9 ? po.pc9.split('-')[0] : ''}}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.inv_qty}}</td>
                        <td style="text-align:center;white-space: nowrap;" class="pt-6">{{ po.inv_qty}}</td>
                        <td style="text-align:right;white-space: nowrap;" class="pt-6">{{ item.currency_symbol }}{{ po.unit_price}}</td>
                        <td style="text-align:right;white-space: nowrap;" class="pt-6">{{ item.currency_symbol }}{{ po.value}}</td>
                    </tr>
                    <tr>
                        <td style="text-align:center;padding: 5px;"><b>{{ parseInt(item.total_ctn_qty) }} CTNS</b></td>
                        <td colspan="8"></td>
                        <td style="text-align:center;padding: 5px;"><b>{{ parseInt(item.total_invoice_qty) }} PK</b></td>
                        <td style="text-align:center;padding: 5px;"><b>{{ parseInt(item.total_invoice_qty) }} PCS</b></td>
                        <td></td>
                        <td style="text-align:right;padding: 5px;"><b>{{ item.currency_symbol }} {{ parseFloat(item.total_invoice_value).toFixed(2) }}</b></td>
                    </tr>
                    <tr><td colspan="14" style="padding: 5px;"><b>Total N.WT: &nbsp;&nbsp; {{ item.total_net_weight }} KGS<br>Total G.WT: &nbsp;&nbsp; {{ item.total_gross_weight }} KGS</b></td></tr>
                    <tr><td colspan="14" style="text-align: center;text-transform: uppercase;padding: 5px;"><b>INVOICE VALUE IN WORDS: U.S. DOLLARS {{ item.total_invoice_value_in_words }}</b></td></tr>
                    <tr v-if="item.decleration">
                        <td colspan="14" style="border:1px solid white;text-align:justify;padding:5px 5px 15px 5px; text-transform:uppercase;">
                            <p v-if="parseInt(item.hr_unit_id) === 2">
                                The Exporter "Cutting Edge Industries Ltd." having the REX number "{{ item.decleration_data.rex_no }}" dt. {{ item.decleration_data.rex_date }} of the products covered by
                                this documents declares that, except where otherwise clearly indicated these products are of Bangladesh preferential origin according
                                to the rules of origin of the Generalized System of Preferences of European Union and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                            </p>
                            <p v-if="parseInt(item.hr_unit_id) === 1">
                                The Exporter "MBM GARMENTS LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union
                                and that the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                            </p>
                            <p v-if="parseInt(item.hr_unit_id) === 3">
                                The Exporter "ABSOLUTE QUALITY WEAR LTD." having the REX number "{{ item.decleration_data.rex_no }}" of the products covered by this documents declares that, except where otherwise clearly
                                indicated these products are of Bangladesh preferential origin according to the rules of origin of the Generalized System of Preferences of European Union and that
                                the origin criterion in "W" HS CODE {{ item.declaration_hscode }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="white-space: nowrap;border-right:1px solid white;border-bottom:1px solid white;padding: 5px 5px 0 5px;"><b>EXP No</b></td>
                        <td colspan="3" style="border-left:1px solid white;border-bottom:1px solid white;padding: 5px 5px 0 5px;;"><b>: {{ item.exp_no }}</b></td>
                        <td colspan="10" rowspan="5" style="vertical-align: top;padding: 5px 5px 0 5px;;">
                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Delivery Address:</b></p>
                            <div style="margin:0;text-transform: uppercase;" v-html="item.delivery_address"></div>
                        </td>
                    </tr>
                    <tr>
                        <td style="white-space: nowrap;border-right:1px solid white;border-bottom:1px solid white;padding: 0 5px;"><b>Date</b></td>
                        <td colspan="3" style="border-left:1px solid white;border-bottom:1px solid white;padding: 0 5px;"><b>: {{ item.exp_date }}</b></td>
                    </tr>
                    <tr>
                        <td style="white-space: nowrap;border-right:1px solid white;border-bottom:1px solid white;padding: 0 5px;"><b>Contract NO</b></td>
                        <td colspan="3" style="border-left:1px solid white;border-bottom:1px solid white;padding: 0 5px;"><b>: {{ item.elc_no }}</b></td>
                    </tr>
                    <tr>
                        <td style="white-space: nowrap;border-right:1px solid white;border-bottom:1px solid white;padding: 0 5px;"><b>Date</b></td>
                        <td colspan="3" style="border-left:1px solid white;border-bottom:1px solid white;padding: 0 5px;"><b>: {{ item.elc_date }}</b></td>
                    </tr>
                    <tr>
                        <td colspan="4" style="padding: 0 5px 5px 5px;;">
                            <br>
                            <b>
                                G.S. AMS<br>
                                Order NO<br>
                                Style NO<br>
                                C/NO
                            </b>
                        </td>
                    </tr>
                </tbody>
            </table>
        </template>
    </div>
</template>

<script>
export default {
    name:"SMS",
    props:['item'],
    data(){
        return {

        }
    },
    methods:{
        textReplace(txt)
        {
            return txt.replace(/&#39;/g,"'");
        }
    }

}
</script>

<style scoped>
.table-bordered th, .table-bordered td{
    border: 1px solid black;
}
</style>
