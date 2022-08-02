<template>
    <div class="row">
        <div class="col-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <button
                                type="button"
                                class="btn btn-sm btn-primary hidden-print float-right"
                                @click="printFunction()"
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
                    <div class="panel w100"  id="printArea" style="width:100%;">
                        <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;position: relative;width:100%;">
                            <div style="position: absolute;left:0;top:5px;">
                                <img :src="pi_data.unit_logo" :alt="pi_data.pi_master.hr_unit.hr_unit_name" style="max-height:50px;" />
                            </div>
                            <table class="table table-borderless " style="width:100%;">
                                <tbody>
                                    <tr><td style="text-align:center;padding: 0 !important;"><p style="margin:0;text-align:center;font-weight:600;color:black;font-size:16px;">{{ pi_data.pi_master.hr_unit.hr_unit_name }}</p></td></tr>
                                    <tr><td style="text-align:center;padding: 0 !important;"><p style="margin:0;text-align:center;font-size:12px;">{{ pi_data.pi_master.hr_unit.hr_unit_address }} </p></td></tr>
                                    <tr><td style="text-align:center;padding: 0 !important;"><p style="margin:0;text-align:center;font-size:12px;"> <b>Email:</b> support@mbmdhaka.com.com, <b>Tel :</b> {{ pi_data.pi_master.hr_unit.hr_unit_telephone }}</p></td></tr>
                                </tbody>
                            </table>
                        </div>
                        <table class="table table-bordered table-heading" style="width:100%;">
                            <tbody>
                                <tr>
                                    <td><b>PI No.:</b></td>
                                    <td>{{ pi_data.pi_master.pi_no }}</td>
                                    <td><b>PI Qty:</b></td>
                                    <td>{{ pi_data.pi_master.total_pi_qty }}</td>
                                </tr>
                                <tr>
                                    <td><b>Buyer:</b></td>
                                    <td>{{ pi_data.buyer }}</td>
                                    <td><b>Supplier:</b></td>
                                    <td>{{ pi_data.supplier }}</td>
                                </tr>
                                <tr>
                                    <td><b>Category:</b></td>
                                    <td>{{ pi_data.pi_master.pi_category }}</td>
                                    <td><b>Ship Mode:</b></td>
                                    <td>{{ pi_data.pi_master.ship_mode }}</td>
                                </tr>
                                <tr>
                                    <td><b>PI Date:</b></td>
                                    <td>{{ pi_data.pi_master.pi_date }}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <br>
                        <table class="table table-bordered"  style="width:100%;">
                            <thead>
                                <tr>
                                    <th class="vertical-align-center">Booking Reference</th>
                                    <th class="vertical-align-center">Main Category</th>
                                    <th class="vertical-align-center">Item Description</th>
                                    <th class="vertical-align-center">Style</th>
                                    <th class="vertical-align-center">Article</th>
                                    <!-- <th class="vertical-align-center">Supplier</th> -->
                                    <th class="vertical-align-center">Consumption <br>& Extra (%)</th>
                                    <th class="vertical-align-center">Construction</th>
                                    <th class="vertical-align-center">UOM</th>
                                    <th class="vertical-align-center">Unit Price</th>
                                    <th class="vertical-align-center">Color</th>
                                    <th class="vertical-align-center">Size</th>
                                    <th class="vertical-align-center">Currency</th>
                                     <th class="vertical-align-center">Shipment <br> Date</th>
                                    <th class="vertical-align-center">Booking Qty</th>
                                    <th class="vertical-align-center">PI Qty</th>
                                    <th class="vertical-align-center">PI Value</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(pi,index) in pi_data.pi_details" :key="index">
                                    <td class="vertical-align-center">{{ pi.booking_id }}</td>
                                    <td class="vertical-align-center">{{ pi.mcat_name }}</td>
                                    <td class="vertical-align-center">{{ pi.item_name }}<br> {{ pi.item_description }}</td>
                                    <td class="vertical-align-center">{{ pi.stl_no }}</td>
                                    <td class="vertical-align-center">{{ pi_data.get_article[pi.mr_article_id] != null?pi_data.get_article[pi.mr_article_id].art_name:N/A }}</td>
                                    <!-- <td class="vertical-align-center">{{ pi.sup_name }}</td> -->
                                    <td class="vertical-align-center">{{ pi.consumption }}</td>
                                    <td class="vertical-align-center">{{ pi.construction }}</td>
                                    <td class="vertical-align-center">{{ pi.uom }}</td>
                                    <td class="vertical-align-center">{{ pi.pi_unit_price }}</td>
                                    <td class="vertical-align-center">{{ pi.clr_name }}</td>
                                    <td class="vertical-align-center">{{ pi.tex_count }} - <br>{{ pi.size }}</td>
                                    <td class="vertical-align-center">{{ pi.currency }}</td>
                                    <td class="vertical-align-center">{{ pi.delivery_date }}</td>
                                    <td class="vertical-align-center">{{ pi.booking_qty }}</td>
                                    <td class="vertical-align-center">{{ pi.pi_qty }}</td>
                                    <td class="vertical-align-center">{{ pi.pi_value }}</td>
                                </tr>
                            </tbody>
                            <tfoot class="sum-tfoot" style="text-align: right;">
                                <tr class="tr_visible">
                                    <td colspan="13" style="text-align: right;"><b>Total Fabric</b></td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.fab_total_booking_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.fab_total_pi_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.fab_total_pi_value).toFixed(2) }}</td>

                                </tr>
                                <tr class="tr_visible" style="text-align: right;">
                                    <td colspan="13" style="text-align: right;"><b>Total Sewing Accessories</b></td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.sw_total_booking_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.sw_total_pi_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.sw_total_pi_value).toFixed(2) }}</td>

                                </tr>
                                <tr class="tr_visible" style="text-align: right;">
                                    <td colspan="13" style="text-align: right;"><b>Total Finishing Accessories</b></td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.fin_total_booking_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.fin_total_pi_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.fin_total_pi_value).toFixed(2) }}</td>

                                </tr>

                                <tr class="tr_visible" style="text-align: right;">
                                    <td colspan="13" style="text-align: right;"><b>Grand Total</b></td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.grand_total_booking_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.grand_total_pi_qty).toFixed(2) }}</td>
                                    <td style="text-align: right;">{{ parseFloat(pi_data.grand_total_pi_value).toFixed(2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="panel w100 mt-5" v-if="pi_data.pi_files.length > 0">
                        <table class="table table-bordered table-heading" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center">SL</th>
                                <th class="text-center">File Type</th>
                                <th class="text-center">File Name</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(file,index) in pi_data.pi_files" :key="index">
                                <td class="text-center">{{index+1}}</td>
                                <td class="text-center" v-html="file.icon"></td>
                                <td class="text-left">{{file.file_name}}</td>
                                <td class="text-center"><a :href="file.file_path" download class="btn btn-primary"><i
                                                    class="ace-icon fa fa-download bigger-120"
                                                ></i> Download</a></td>
                            </tr>
                        </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name:'ProformaInvoice',
    props: ['pi_data'],
    data () {
        return {

        }
    },
    mounted () {
        //console.log(this.pi_data);
    },
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    // base_url + "/assets/css/print/store/requisitionview.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
}
</script>

<style>

</style>
