<template>
    <div role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-6 d-flex py-0">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{ item.po_no+' - Size Breakdown Details' }}</h5>

                    </div>
                    <div class="col-md-6 text-right py-0">
                        <button type="button" class="btn btn-sm btn-warning mr-2 hidden-print pull-right"
                            @click="printDetailsReport"><i
                                class="fa fa-print"></i></button>
                        <button type="button"
                            class="btn btn-sm btn-success mr-2 hidden-print pull-right"
                            @click="excelDetailsDownload"><i
                                class="fa fa-file-excel-o"></i></button>
                    </div>
                </div>
                <div class="modal-body p-3">
                    <div id="report-section-fixed" style="height: 85vh;overflow: scroll;width: 100% Im !important;">
                        <div class="row" v-if="pageLoader">
                                <div class="col">
                                    <div class="panel">
                                        <div class="panel-body pt-5">
                                            <div class="pageload report-section-fixed">
                                                <div class="animationLoading">
                                                    <div id="container-loader">
                                                        <div id="one"></div>
                                                        <div id="two"></div>
                                                        <div id="three"></div>
                                                    </div>
                                                    <div id="four"></div>
                                                    <div id="five"></div>
                                                    <div id="six"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="row">
                                <div class="col-md-12" v-if="Object.keys(report_data).length !== 0">
                                    <div class="panel">
                                        <div class="panel-body " id="report-section-data">
                                            <div class="headline pl-40">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td  style="text-align: center;padding: 0;">
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">PO Size Breakdown Reconciliation Report</h5>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40" style="margin-top: 10px;">
                                                <table class="table table-bordered table-hover table-sm custom-table" border="1" style="width:100%;">
                                                    <tr>
                                                        <td style="border-right: none;"><b>Buyer</b></td>
                                                        <td style="border-left: none;"><b>:</b> {{ report_data.po_data.b_name }}</td>
                                                        <td style="border-right: none;"><b>Order Code</b></td>
                                                        <td style="border-left: none;"><b>:</b> {{ report_data.po_data.order_code }}</td>
                                                        <td style="border-right: none;"><b>Style</b></td>
                                                        <td style="border-left: none;"><b>:</b> {{ report_data.po_data.stl_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border-right: none;"><b>Style</b></td>
                                                        <td style="border-left: none;"><b>:</b> {{ report_data.po_data.stl_no }}</td>
                                                        <td style="border-right: none;"><b>PO No</b></td>
                                                        <td style="border-left: none;"><b>:</b> {{ report_data.po_data.po_no }}</td>
                                                        <td style="border-right: none;"><b>Ex-Fty</b></td>
                                                        <td style="border-left: none;"><b>:</b> {{ report_data.po_data.po_ex_fty }}</td>
                                                    </tr>
                                                </table>
                                                <br>
                                                <table class="table table-bordered table-hover table-sm custom-table" border="1" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td :rowspan="2" style="text-align: center;background-color: #cee3f5;"><b>Section</b></td>
                                                            <td style="background: #ffe4c0 !important;text-align: center;" :colspan="report_data.inseams.length > 0 ? report_data.sizes.length+1 : report_data.sizes.length"><b>Sizes</b></td>
                                                            <td style="text-align: center;background-color: #cee3f5;" :rowspan="2"><b>Total</b></td>
                                                            <td style="text-align: center;background-color: #cee3f5;" :rowspan="2" v-if="report_data.inseams.length === 0"><b>Percentage (%)</b></td>
                                                            <td style="text-align: center;background-color: #cee3f5;" :rowspan="2"><b>Remarks</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td v-if="report_data.inseams.length > 0" style="text-align: center;background: #dfffbb;"><b>Inseam</b></td>
                                                            <td v-for="(size,i) in report_data.sizes" :key="i" style="text-align: center;background: #dfffbb;"><b>{{ size }}</b></td>
                                                        </tr>


                                                        <template v-if="report_data.inseams.length > 0">
                                                            <tr v-for="(inseam,j) in report_data.inseams" :key="j+'_o'">
                                                                <td style="text-align: center;" :rowspan="report_data.inseams.length" v-if="j===0"><b>Order Qty</b></td>
                                                                <td style="text-align: center;"><b>{{ inseam }}</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[size]['inseams'][inseam].size_qty }}</td>
                                                                <td style="text-align: center;">{{ report_data.inseam_data[inseam].size_qty }}</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>{{ report_data.po_size_data[size].total_size_qty }}</b></td>
                                                                <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                             <!--Cutting::Start-->
                                                            <tr v-for="(inseam,j) in report_data.inseams" :key="j+'_c'">
                                                                <td style="text-align: center;" :rowspan="report_data.inseams.length" v-if="j===0"><b>Cutting Qty</b></td>
                                                                <td style="text-align: center;"><b>{{ inseam }}</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[size]['inseams'][inseam].cut_qty }}</td>
                                                                <td style="text-align: center;">{{ report_data.inseam_data[inseam].cut_qty }}</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>{{ report_data.po_size_data[size].total_cut_qty }}</b></td>
                                                                <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0) }}</b> </td>
                                                                <td style="text-align: justify;"><span style="color: red;font-weight: bold;" v-if="parseFloat(report_data.production_data[1] || 0) > 0 && (parseFloat(report_data.production_data[1] || 0) !== Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0))">The production cutting quantity is displayed as {{ parseFloat(report_data.production_data[1] || 0) }} pcs.<br>Where
                                                                    {{ Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0) > parseFloat(report_data.production_data[1] || 0) ?
                                                                    (Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0) - parseFloat(report_data.production_data[1] || 0)) :
                                                                    (parseFloat(report_data.production_data[1] || 0) - Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0))  }} pcs manually entered outside the ERP cutting system.</span></td>
                                                            </tr>
                                                            <tr  style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Percentage (%)</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>{{ parseFloat(report_data.po_size_data[size].total_size_qty) > 0 ? Math.round((parseFloat(report_data.po_size_data[size].total_cut_qty)/parseFloat(report_data.po_size_data[size].total_size_qty))*100) : 0 }}</b></td>
                                                                <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?
                                                                Math.round((parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0))/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0 }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <!--Cutting::End-->
                                                            <!--Sewing::Start-->
                                                            <tr v-for="(inseam,j) in report_data.inseams" :key="j+'_c'">
                                                                <td style="text-align: center;" :rowspan="report_data.inseams.length" v-if="j===0"><b>Sewing Qty</b></td>
                                                                <td style="text-align: center;"><b>{{ inseam }}</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">0</td>
                                                                <td style="text-align: center;">0</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>0</b></td>
                                                                <td style="text-align: center;"><b>{{ report_data.production_data[2] || 0 }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Percentage (%)</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>0</b></td>
                                                                <td style="text-align: center;"><b>{{  Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?  Math.round((parseFloat(report_data.production_data[2] || 0)/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0}}</b></td>
                                                                <td></td>
                                                            </tr>
                                                             <!--Sewing::End-->
                                                            <!--Finishing::Start-->
                                                            <tr v-for="(inseam,j) in report_data.inseams" :key="j+'_c'">
                                                                <td style="text-align: center;" :rowspan="report_data.inseams.length" v-if="j===0"><b>Finishing Qty</b></td>
                                                                <td style="text-align: center;"><b>{{ inseam }}</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">0</td>
                                                                <td style="text-align: center;">0</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>0</b></td>
                                                                <td style="text-align: center;"><b>{{ report_data.production_data[3] || 0 }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Percentage (%)</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>0</b></td>
                                                                <td style="text-align: center;"><b>{{  Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?  Math.round((parseFloat(report_data.production_data[3] || 0)/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0}}</b></td>
                                                                <td></td>
                                                            </tr>
                                                             <!--Finishing::End-->
                                                            <!--Shipped::Start-->
                                                            <tr v-for="(inseam,j) in report_data.inseams" :key="j+'_c'">
                                                                <td style="text-align: center;" :rowspan="report_data.inseams.length" v-if="j===0"><b>Shipped Qty</b></td>
                                                                <td style="text-align: center;"><b>{{ inseam }}</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">0</td>
                                                                <td style="text-align: center;">0</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>0</b></td>
                                                                <td style="text-align: center;"><b>{{ report_data.shipped_data || 0 }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr style="background-color: #cee3f5;">
                                                                <td colspan="2" style="text-align: center;"><b>Percentage (%)</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>0</b></td>
                                                                <td style="text-align: center;"><b>{{  Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?  Math.round((parseFloat(report_data.shipped_data || 0)/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0}}</b></td>
                                                                <td></td>
                                                            </tr>
                                                             <!--Shipped::End-->
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td style="text-align: center;"><b>Order Qty</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[size].total_size_qty }}</td>
                                                                <td style="text-align: center;">{{ Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) }}</td>
                                                                <td></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align: center;"><b>Cutting Qty</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[size].total_cut_qty }}</td>
                                                                <td style="text-align: center;">{{ Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0) }}</td>
                                                                <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?
                                                                Math.round((parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0))/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0 }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align: center;"><b>Sewing Qty</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">0</td>
                                                                <td style="text-align: center;">{{ report_data.production_data[2] || 0 }}</td>
                                                                <td style="text-align: center;"><b>{{  Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?  Math.round((parseFloat(report_data.production_data[2] || 0)/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0}}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align: center;"><b>Finishing Qty</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">0</td>
                                                                <td style="text-align: center;">{{ report_data.production_data[3] || 0 }}</td>
                                                                <td style="text-align: center;"><b>{{  Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?  Math.round((parseFloat(report_data.production_data[3] || 0)/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0}}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align: center;"><b>Shipped Qty</b></td>
                                                                <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">0</td>
                                                                <td style="text-align: center;">{{ report_data.shipped_data || 0 }}</td>
                                                                <td style="text-align: center;"><b>{{  Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?  Math.round((parseFloat(report_data.shipped_data || 0)/parseFloat(Object.values(report_data.po_size_data).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0}}</b></td>
                                                                <td></td>
                                                            </tr>
                                                        </template>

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
        </div>
    </div>
</template>

<script>
export default {
    name:"PoSizeBreakdownReconciliation",
    data() {
        return {
            pageLoader:false,
            report_data:{},
        }
    },
    props:['item'],
    created() {
        this.fetchData();
    },
    methods: {
        async fetchData()
        {
            this.pageLoader = true;
            await axios
                    .get('/po-size-breakdown-reconciliation-report-data', {params:{po_id:this.item.po_id}})
                    .then((res) => {
                        this.report_data = res.data;
                        this.pageLoader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
        },
        printDetailsReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section-data"));
        },
        excelDetailsDownload() {
            var myBlob =  new Blob( [$("#report-section-data").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.report_data.po_data.po_no+"-po-size-breakdown-reconciliation-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style>

</style>
