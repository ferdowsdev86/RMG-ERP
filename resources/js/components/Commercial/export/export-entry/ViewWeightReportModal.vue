<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.invoice_no}} Invoice Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-info hidden-print"
                                    @click="$emit('showAllReport',item.id)"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    Show All Report
                                </button>
                               <!-- <a @click="excelDownloadReport()"
                                    target="_blank"
                                    class="btn btn-sm btn-info hidden-print"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Excel Download"
                                    style="font-size: 14px"
                                >
                                    <i class="fa fa-file-excel-o"></i>
                                </a> -->
                                <!-- <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/pdf`"
                                    target="_blank"
                                    class="btn btn-sm btn-danger hidden-print"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="PDF Download"
                                    style="font-size: 14px"
                                >
                                    <i class="fa fa-file-pdf-o"></i>

                                </a> -->
                            </div>
                        </div>

                    </div>
                    <div class="modal-body">

                        <div style="width:100%" id="printArea">
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-align:center;border:1px solid white;border-bottom:1px solid black;">
                                            <b style="font-size:15px;">{{item.hr_unit_name}}</b><br>
                                            <span class="address" style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">{{ item.hr_unit_address }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding-top:10px;text-align:center;border-left:1px solid white;border-bottom:1px solid white;
                                        border-right:1px solid white;border-top:1px solid black;"><b style="font-size:13px;">WEIGHT LIST</b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                                        <td width="25%" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.invoice_no }}</b></td>
                                        <td rowspan="11" width="50%" style="text-transform:uppercase;vertical-align:middle !important;padding: 5px;border-bottom: 0px;">
                                            <div style="width:200px;margin:0 auto;border: 1px solid black;padding: 10px;">
                                                <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>SHIPPING MARKS</b></p>
                                                <p style="margin:0;"><b>{{item.b_name}} {{item.destination}}</b></p>
                                                <br>
                                                <p style="margin:0;"><b>CARTON NO</b></p>
                                                <p style="margin:0;"><b>GROSS WEIGHT</b></p>
                                                <p style="margin:0;"><b>NET WEIGHT</b></p>
                                                <p style="margin:0;"><b>SUPPLIER ITEM CODE</b></p>
                                                <p style="margin:0;"><b>OVIESSE ITEM CODE</b></p>
                                                <p style="margin:0;"><b>PS PER INNER BOX/BLISTER</b></p>
                                                <p style="margin:0;"><b>TOTAL PCS PER MASTER</b></p>
                                                <p style="margin:0;"><b>CARTON</b></p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" style="text-align:left;border-left:0px;padding: 0 5px;"><b>: {{ item.invoice_date }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>L/C Number</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.elc_no }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.elc_date }}</b></td>
                                    </tr>

                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Exp No.</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.exp_no }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.exp_date }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>B/L No.</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.bl_no }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;"><b>: {{ item.vessel_sail }}</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Port Of Loading</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: {{ item.port_of_loading }}, Bangladesh</b></td>
                                    </tr>
                                    <tr>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-right:0px;padding: 0 5px;"><b>Country Of Destination</b></td>
                                        <td width="25%" style="text-align:left;border-bottom:0px;border-left:0px;padding: 0 5px;text-transform:uppercase;"><b>: {{ item.destination }}</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-transform:uppercase;vertical-align:top !important;padding: 5px; border-bottom: 0px;" width="50%">
                                            <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify:</b></p>
                                            <p style="margin:0;"><b v-html="item.np_address"></b></p>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                            <table class="table table-bordered custom-table c-table" width="100%">
                                <tbody>
                                    <template v-for="(pdata,i) in item.packing_data">
                                        <template v-if="i === 0">
                                            <tr :key="i">
                                                <td rowspan="2" style="text-align:center;"><b>STYLE</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>DIVISION</b></td>
                                                <td :colspan="item.total_column" style="text-align:center;"><b>SIZE</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>GROUP</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>SIZE</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>TOTAL QTY</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>CTN QTY</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>NET WT.</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>GROSS WT.</b></td>
                                                <td rowspan="2" style="text-align:center;"><b>MEAS</b></td>
                                            </tr>
                                            <tr :key="i+_+'2'">
                                                <td v-for="(size,j) in pdata.sizes" :key="j"  style="text-align:center;"><b>{{size}}</b></td>
                                                <template v-if="(parseInt(item.total_column) - parseInt(pdata.total_column)) > 0">
                                                    <td style="font-weight:bold;" v-for="(s,sk) in (parseInt(item.total_column) - parseInt(pdata.total_column))" :key="i+'_'+sk"></td>
                                                </template>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr :key="i+_+'2'">
                                                <td></td>
                                                <td></td>
                                                <td v-for="(size,j) in pdata.sizes" :key="j" style="text-align:center;"><b>{{size}}</b></td>
                                                <template v-if="(parseInt(item.total_column) - parseInt(pdata.total_column)) > 0">
                                                    <td style="font-weight:bold;" v-for="(s,sk) in (parseInt(item.total_column) - parseInt(pdata.total_column))" :key="i+'_'+sk"></td>
                                                </template>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        </template>
                                        <template v-for="(heading,h) in pdata.headlines">
                                            <tr v-for="(size,m) in heading.gender_list" :key="i+'_'+h+'_'+m">
                                                <td v-if="h === 0 && m === 0" :rowspan="pdata.rowspan" style="text-align:center;font-weight:bold;">{{pdata.po_no}}</td>
                                                <td v-if="m === 0" :rowspan="heading.rowspan" style="text-align:center;font-weight:bold;">{{heading.title}}</td>
                                                <template v-if="m === 0">
                                                    <td :rowspan="heading.rowspan" v-for="(s,sk) in heading.sizes" :key="i+'_'+k+'_'+sk" style="text-align:center;font-weight:bold;">{{s.qty}}</td>
                                                </template>

                                                <template v-if="(parseInt(item.total_column) - parseInt(pdata.total_column)) > 0 && m === 0">
                                                    <td style="font-weight:bold;"  :rowspan="heading.rowspan" v-for="(s,sk) in (parseInt(item.total_column) - parseInt(pdata.total_column))" :key="i+'_'+sk"></td>
                                                </template>
                                                <td style="text-align:center;font-weight:bold;">{{size.gender}}</td>
                                                <td style="text-align:center;font-weight:bold;">{{size.size_range}}</td>
                                                <td style="text-align:center;font-weight:bold;">{{size.qty}} Pcs</td>
                                                <td style="text-align:center;font-weight:bold;">{{size.carton}} Ctn</td>
                                                <td style="text-align:center;font-weight:bold;">{{parseFloat(size.net_weight).toFixed(2)}} Kgs</td>
                                                <td style="text-align:center;font-weight:bold;">{{parseFloat(size.gross_weight).toFixed(2)}} Kgs</td>
                                                <td style="text-align:center;font-weight:bold;">{{parseFloat(size.cbm).toFixed(2)}} CBM</td>
                                            </tr>
                                        </template>


                                        <tr :key="i+'_3'">
                                            <td :colspan="item.total_column+4" style="text-align:center;"><b>Total</b></td>
                                            <td style="text-align:center;"><b>{{pdata.qty}} Pcs</b></td>
                                            <td style="text-align:center;"><b>{{pdata.carton}} Ctn</b></td>
                                            <td style="text-align:center;"><b>{{parseFloat(pdata.net_weight).toFixed(2)}} Kgs</b></td>
                                            <td style="text-align:center;"><b>{{parseFloat(pdata.gross_weight).toFixed(2)}} Kgs</b></td>
                                            <td style="text-align:center;"><b>{{parseFloat(pdata.cbm).toFixed(2)}} CBM</b></td>
                                        </tr>

                                    </template>
                                    <tr>
                                        <td :colspan="item.total_column+4" style="text-align:center;"><b>Grand Total</b></td>
                                        <td style="text-align:center;"><b>{{item.qty}} Pcs</b></td>
                                        <td style="text-align:center;"><b>{{item.carton}} Ctn</b></td>
                                        <td style="text-align:center;"><b>{{parseFloat(item.net_weight).toFixed(2)}} Kgs</b></td>
                                        <td style="text-align:center;"><b>{{parseFloat(item.gross_weight).toFixed(2)}} Kgs</b></td>
                                        <td style="text-align:center;"><b>{{parseFloat(item.cbm).toFixed(2)}} CBM</b></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-borderless custom-table" width="100%" style="margin-top:10px !important;">
                                <tbody>
                                    <tr>
                                        <td width="20%"><b>Total Qty</b></td>
                                        <td width="2%"><b>:</b></td>
                                        <td width="20%" style="text-align:right;"><b>{{item.qty}} Pcs</b></td>
                                        <td width="78%"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%"><b>Total Ctn</b></td>
                                        <td width="2%"><b>:</b></td>
                                        <td width="20%" style="text-align:right;"><b>{{item.carton}} CTN</b></td>
                                        <td width="78%"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%"><b>Total Net Wt.</b></td>
                                        <td width="2%"><b>:</b></td>
                                        <td width="20%" style="text-align:right;"><b>{{parseFloat(item.net_weight).toFixed(2)}} KGS</b></td>
                                        <td width="78%"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%"><b>Total Gross Wt.</b></td>
                                        <td width="2%"><b>:</b></td>
                                        <td width="20%" style="text-align:right;"><b>{{parseFloat(item.gross_weight).toFixed(2)}} KGS</b></td>
                                        <td width="78%"></td>
                                    </tr>
                                    <tr>
                                        <td width="20%"><b>Total CBM</b></td>
                                        <td width="2%"><b>:</b></td>
                                        <td width="20%" style="text-align:right;"><b>{{parseFloat(item.cbm).toFixed(2)}} CBM</b></td>
                                        <td width="78%"></td>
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
    name:"ViewModal",
    props:['item'],
    data(){
        return {
            alphabets:['A','B','C','D','E','F','G','H','I']
        }
    },
    created(){
        // console.log(this.item);
    },
    methods: {
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-invoice.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        excelDownloadReport(){
            var url =
                    "data:application/vnd.ms-excel," +
                    encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
        },
        number_format(num=0){
            // return new Intl.NumberFormat('en-IN').format(num)
            return num.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        },

    },


}
</script>

<style scoped>
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
table {
    margin:0 !important;
    color: black !important;
}
.table-bordered{
    border: 0px !important;
}
.table-bordered th, .table-bordered td{
    border: 1px solid black;
}
.c-table td{
    white-space:nowrap;
}
</style>
