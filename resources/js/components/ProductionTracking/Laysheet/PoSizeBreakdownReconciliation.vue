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
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">LS-{{this.item.id}} Po Size Cutting Breakdown</h5>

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
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">PO Size Cutting Breakdown</h5>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table class="table table-borderless table-sm mb-0 table-heading" style="width:100%;">
                                    <tbody>

                                        <tr><td colspan="8" style="height: 15px;"></td></tr>
                                        <tr>
                                            <td><b>BUYER</b></td>
                                            <td><b>:</b>
                                                {{ $parent.attributes.buyers[item.mr_buyer_b_id]?.b_shortname }}</td>
                                            <td><b>ORDER</b></td>
                                            <td><b>:</b>
                                                {{ JSON.parse(item.order_data).length > 0 ? JSON.parse(item.order_data).map(r => r.order_code).join(', ') : '' }}
                                            </td>
                                            <td><b>PCD/DCD QTY</b></td>
                                            <td><b>:</b> {{ item.clr_qty }}</td>
                                            <td><b>DATE</b></td>
                                            <td><b>:</b> {{ item.laysheet_date }}</td>
                                        </tr>
                                        <tr>

                                            <td><b>COLOR</b></td>
                                            <td><b>:</b>
                                                {{ JSON.parse(item.clr_data).length > 0 ? (parseInt(item.mr_buyer_b_id) === 68 ? JSON.parse(item.clr_data).map(c => c.clr_addt_name).join(', ') : JSON.parse(item.clr_data).map(c => c.clr_name).join(', ') ): '' }}
                                            </td>
                                            <td><b>CUTTING NO</b></td>
                                            <td><b>:</b> {{ item.cut_no }}</td>
                                            <td><b>TABLE</b></td>
                                            <td><b>:</b>
                                                {{ item.cp_table_id ? $parent.attributes.cutting_tables[item.cp_table_id].type : null }}
                                            </td>
                                            <td><b>MARKER NO</b></td>
                                            <td><b>:</b> {{ item.marker_no }}</td>
                                        </tr>
                                        <tr>


                                            <td><b>MARKER WIDTH</b></td>
                                            <td><b>:</b> {{ item.marker_width }}</td>
                                            <td><b>MARKER LENGTH</b></td>
                                            <td><b>:</b> {{ item.marker_length_yds }}Y{{ item.marker_length_inch }}"</td>
                                            <td><b>LAY LENGTH</b></td>
                                            <td><b>:</b> {{ item.lay_length_yds }}Y{{ item.lay_length_inch }}"</td>
                                            <td><b>PATTERN GROUP</b></td>
                                            <td><b>:</b>{{ item.pattern_group }}</td>
                                        </tr>
                                        <tr>

                                            <td><b>S.G. GROUP</b></td>
                                            <td><b>:</b> {{ JSON.parse(item.sg_group).sort().join('+') }}</td>
                                            <td><b>MARKER EFFICIENCY</b></td>
                                            <td><b>:</b> {{ item.marker_efficiency }}</td>
                                            <td><b>PARIMETER</b></td>
                                            <td><b>:</b> {{ item.parimeter }}</td>
                                            <td><b>TOTAL CUT QTY</b></td>
                                            <td><b>:</b> {{ item.total_fabric_cutting_qty }}</td>


                                        </tr>
                                        <tr>
                                            <td><b>STYLE</b></td>
                                            <td colspan="3"><b>:</b> {{ item.stl_no }} {{ item.se_name }}</td>
                                            <td><b>STYLE DESCRIPTION</b></td>
                                            <td colspan="3"><b>:</b> {{ item.stl_description }}</td>

                                        </tr>
                                    </tbody>
                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40" style="margin-top: 10px;">

                                                <table class="table table-bordered table-sm custom-table" border="1" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td :rowspan="2" style="text-align: center;background-color: #cee3f5;"><b>PO No</b></td>
                                                            <td :rowspan="2" style="text-align: center;background-color: #cee3f5;"><b>Section</b></td>
                                                            <td style="background: #ffe4c0 !important;text-align: center;" :colspan="report_data.inseams.length > 0 ? report_data.sizes.length+1 : report_data.sizes.length"><b>Sizes</b></td>
                                                            <td style="text-align: center;background-color: #cee3f5;" :rowspan="2"><b>Total</b></td>
                                                            <td style="text-align: center;background-color: #cee3f5;" :rowspan="2" v-if="report_data.inseams.length === 0"><b>Percentage (%)</b></td>
                                                            <td :rowspan="2" style="text-align: center;background-color: #cee3f5;"><b>Country</b></td>
                                                            <td :rowspan="2" style="text-align: center;background-color: #cee3f5;"><b>PO Ex-Fty</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td v-if="report_data.inseams.length > 0" style="text-align: center;background: #dfffbb;"><b>Inseam</b></td>
                                                            <td v-for="(size,i) in report_data.sizes" :key="i" style="text-align: center;background: #dfffbb;"><b>{{ size }}</b></td>
                                                        </tr>

                                                        <template v-for="(po,i) in Object.values(report_data.po_data)">
                                                            <template v-if="report_data.inseams.length > 0">
                                                                <tr v-for="(inseam,j) in report_data.inseams" :key="i+'_'+j+'_o'">
                                                                    <td style="text-align: center;vertical-align: top;" :rowspan="(report_data.inseams.length*2)+3" v-if="j===0"><b>{{ po.po_no }}</b></td>
                                                                    <td style="text-align: center;" :rowspan="report_data.inseams.length" v-if="j===0"><b>Order Qty</b></td>
                                                                    <td style="text-align: center;"><b>{{ inseam }}</b></td>
                                                                    <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[po.po_id][size]['inseams'][inseam].size_qty }}</td>
                                                                    <td style="text-align: center;">{{ report_data.inseam_data[po.po_id][inseam].size_qty }}</td>
                                                                    <td style="text-align: center;vertical-align: top;" :rowspan="(report_data.inseams.length*2)+3" v-if="j===0"><b>{{ po.cnt_name }}</b></td>
                                                                    <td style="text-align: center;vertical-align: top;" :rowspan="(report_data.inseams.length*2)+3" v-if="j===0"><b>{{ po.po_ex_fty }}</b></td>

                                                                </tr>
                                                                <tr style="background-color: #cee3f5;">
                                                                    <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                                                    <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>{{ report_data.po_size_data[po.po_id][size].total_size_qty }}</b></td>
                                                                    <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) }}</b></td>

                                                                </tr>
                                                                <!--Cutting::Start-->
                                                                <tr v-for="(inseam,j) in report_data.inseams" :key="j+'_c'">
                                                                    <td style="text-align: center;" :rowspan="report_data.inseams.length" v-if="j===0"><b>Cutting Qty</b></td>
                                                                    <td style="text-align: center;"><b>{{ inseam }}</b></td>
                                                                    <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[po.po_id][size]['inseams'][inseam].cut_qty }}</td>
                                                                    <td style="text-align: center;">{{ report_data.inseam_data[po.po_id][inseam].cut_qty }}</td>

                                                                </tr>
                                                                <tr style="background-color: #cee3f5;">
                                                                    <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                                                    <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>{{ report_data.po_size_data[po.po_id][size].total_cut_qty }}</b></td>
                                                                    <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0) }}</b> </td>

                                                                </tr>
                                                                <tr  style="background-color: #cee3f5;">
                                                                    <td colspan="2" style="text-align: center;"><b>Percentage (%)</b></td>
                                                                    <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i"><b>{{ parseFloat(report_data.po_size_data[po.po_id][size].total_size_qty) > 0 ? Math.round((parseFloat(report_data.po_size_data[po.po_id][size].total_cut_qty)/parseFloat(report_data.po_size_data[po.po_id][size].total_size_qty))*100) : 0 }}</b></td>
                                                                    <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?
                                                                    Math.round((parseFloat(Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0))/parseFloat(Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0 }}</b></td>

                                                                </tr>
                                                                <!--Cutting::End-->


                                                            </template>
                                                            <template v-else>
                                                                <tr :key="i+'_f'">
                                                                    <td style="text-align: center;vertical-align: top;" rowspan="2"><b>{{ po.po_no }}</b></td>
                                                                    <td style="text-align: center;"><b>Order Qty</b></td>
                                                                    <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[po.po_id][size].total_size_qty }}</td>
                                                                    <td style="text-align: center;">{{ Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) }}</td>
                                                                    <td></td>
                                                                    <td style="text-align: center;vertical-align: top;" rowspan="2"><b>{{ po.cnt_name }}</b></td>
                                                                    <td style="text-align: center;vertical-align: top;" rowspan="2"><b>{{ po.po_ex_fty }}</b></td>
                                                                </tr>
                                                                <tr :key="i+'_t'">
                                                                    <td style="text-align: center;"><b>Cutting Qty</b></td>
                                                                    <td style="text-align: center;" v-for="(size,i) in report_data.sizes" :key="i">{{ report_data.po_size_data[po.po_id][size].total_cut_qty }}</td>
                                                                    <td style="text-align: center;">{{ Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0) }}</td>

                                                                    <td style="text-align: center;"><b>{{ Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0) > 0 ?
                                                                    Math.round((parseFloat(Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_cut_qty}) => parseFloat(total)+parseFloat(total_cut_qty||0),0))/parseFloat(Object.values(report_data.po_size_data[po.po_id]).reduce((total,{total_size_qty}) => parseFloat(total)+parseFloat(total_size_qty||0),0)))*100) : 0 }}</b></td>

                                                                </tr>

                                                            </template>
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
            await axios.get(`/production/laysheet-po-size-breakdown/${this.item.cpm_id}/${this.item.cpms_id}`)
                .then((res) => {
                    this.report_data = res.data;
                    this.pageLoader = false;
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
            a.download = "LS-"+this.item.id+"-po-size-breakdown-reconciliation-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style>

</style>
