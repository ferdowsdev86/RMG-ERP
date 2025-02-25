<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">

                        <div class="col-md-10 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.po_id" @search="onPOSearch" :filterable="true"
                                    :options="po_list" label="label" :reduce="po=>po.po_id" id="po_id"
                                    placeholder="Type to search po ...">
                                    <template slot="no-options">
                                        Type to search po ...
                                    </template>
                                </v-select>
                                <label for="po_id">PO</label>
                            </div>
                        </div>

                        <div class="col-md-2 text-right">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-danger" @click="refreshTable()"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="report-section-container" style="min-height: 450px;">
                            <div class="row" v-if="loader">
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
                                        <div class="panel-body " id="report-section">
                                            <div class="headline pl-40">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 28%;text-align: left;">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning mr-2 hidden-print"
                                                                    @click="printReport"><i
                                                                        class="fa fa-print"></i></button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success mr-2 hidden-print"
                                                                    @click="excelDownload"><i
                                                                        class="fa fa-file-excel-o"></i></button>
                                                            </td>
                                                            <td colspan="7" style="text-align: center;padding: 0;width: 50%;">
                                                                <h4 class="report_name" style="font-weight:bold;margin: 0;">{{ report_data.unit }}</h4>
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">PO Size Breakdown Reconciliation Report</h5>
                                                            </td>
                                                            <td style="width: 22%;"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40">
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
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name: 'POSizeBreakdownReconciliationReport',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                po_id:null,
            },
            po_list:[],
        };
    },
    props: ['units','default_unit'],
    mounted() {
        this.refreshTable();
    },
    methods: {
        refreshTable()
        {
            this.fields = {
                po_id:null,
            };
            this.report_data = {};
            this.po_list = [];
        },

        url() {
            // return new URLSearchParams(params).toString();
            const params = new URLSearchParams();
            Object.entries(this.fields).forEach(([key, value]) => {
                if (value !== null && value !== undefined) { // Exclude null or undefined
                    params.append(key, value);
                }
            });
            return params.toString();
        },
        async getData() {
            let flag = false;
            if(!this.fields.po_id)
            {
                flag = true;
                $.notify('Please select PO!','error');
            }

            if(!flag)
            {
                this.loader = true;
                this.report_data = {};
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );
                await axios
                    .get('/po-size-breakdown-reconciliation-report-data', {params:this.fields})
                    .then((res) => {
                        this.report_data = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.report_data.po_data.po_no+"-po-size-breakdown-reconciliation-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

        onPOSearch(search, loading) {
            if (search.length >= 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.po_list = [];
                    axios.get(`/po-size-breakdown-reconciliation-report/po-list?search_text=${search}`)
                        .then((response) => {
                            this.po_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
    },

};
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:30px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}

th, td{
    vertical-align: middle !important;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    width: 240px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.custom-table th,
.custom-table td{
    font-size: 11px !important;
}
</style>
