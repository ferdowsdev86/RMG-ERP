<template>
    <div>
        <div class="row" v-if="loader">
            <div class="col">
                <div class="panel">
                    <div class="panel-body pt-5">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <template v-if="fields.report_type === 'head_count'">
                <HeadCount :item="getData" />
            </template>
            <template v-else>
                <div class="col-sm-2 pr-0" v-if="availColu">
                    <div class="panel" style="height:98%">
                        <div class="panel-body">
                            <div class="form-group mb-2 report-section-fixed">
                                <label for="" class="m-0 fwb"><h5>Available Column </h5></label>
                                <hr class="mt-2">
                                <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availcolumn">
                                    <input type="checkbox" v-model="fields.columns" :value="column" :id="column.sl" checked="checked" class="custom-control-input bg-primary sta" @change="availableColumnChagne">
                                    <label :for="column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div :class="availColu?'col-sm-10':'col-sm-12'">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div class="col-sm-4" style="width: 25%; float:left">
                                        <button type="button" class="btn btn-sm btn-success hidden-print" @click="availColu = !availColu" data-toggle="tooltip" data-placement="top" title="" data-original-title="Available Column" style="font-size: 14px"><i class="las la-bars"></i></button>

                                        <!-- <button type="button" class="btn btn-sm btn-primary hidden-print"
                                        onclick="printDiv('report-section')" data-toggle="tooltip"
                                        data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px;"><i
                                        class="las la-print"></i></button>

                                        <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a> -->
                                        <!-- <a v-if="fields.report_type === 'management_late'" class="btn btn-sm btn-outline-success hidden-print" data-toggle="tooltip" data-placement="top" title="" data-original-title="Show details" @click="detailsReport = !detailsReport"><i class="fa fa-eye"></i> Details </a> -->
                                        <aside class="d-inline hidden-print" v-if="fields.report_type === 'management_late'">
                                            <a @click="onClickFilter('All')" class="btn btn-sm m-1 hidden-print" :class="searchValue==''?'btn-primary text-white':'btn-outline-primary'"><span style="cursor: pointer;" class="">ALL: ({{ getData.totalEmployees }}) &nbsp; &nbsp; </span></a>
                                            <a @click="onClickFilter('HO')" class="btn btn-sm m-1 hidden-print" :class="searchValue=='HO'?'btn-primary text-white':'btn-outline-primary'"><span style="cursor: pointer;" class="">HO: ({{ getData.location_wise_data.HO?getData.location_wise_data.HO:0 }}) &nbsp; &nbsp;&nbsp; &nbsp;</span></a>
                                            <a @click="onClickFilter('MBM')" class="btn btn-sm m-1 hidden-print" :class="searchValue=='MBM'?'btn-primary text-white':'btn-outline-primary'"><span style="cursor: pointer;" class="">MBM: ({{ getData.location_wise_data.MBM?getData.location_wise_data.MBM:0 }}) </span></a>
                                            <br>
                                            <a @click="onClickFilter('CEIL')" class="btn btn-sm m-1 hidden-print" :class="searchValue=='CEIL'?'btn-primary text-white':'btn-outline-primary'" style="    margin-left: 38px !important;"><span style="cursor: pointer;" class="">CEIL: ({{ getData.location_wise_data.CEIL?getData.location_wise_data.CEIL:0 }}) &nbsp; &nbsp; </span></a>
                                            <a @click="onClickFilter('CEW')" class="btn btn-sm m-1 hidden-print" :class="searchValue=='CEW'?'btn-primary text-white':'btn-outline-primary'"><span style="cursor: pointer;" class="">CEW: ({{ getData.location_wise_data.CEW?getData.location_wise_data.CEW:0 }}) &nbsp;&nbsp; </span></a>
                                            <a @click="onClickFilter('AQL')" class="btn btn-sm m-1 hidden-print" :class="searchValue=='AQL'?'btn-primary text-white':'btn-outline-primary'"><span style="cursor: pointer;" class="">AQL: ({{ getData.location_wise_data.AQL?getData.location_wise_data.AQL:0 }})  &nbsp; &nbsp; </span></a>
                                        </aside>
                                    </div>

                                    <div class="col-sm-4" style="width: 50%; float:left">
                                        <h4 style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize">{{ fields.report_type }} Report </h4>
                                        <h5 style="text-align: center;">Total Employee <b>: {{ totalRec }}</b></h5>
                                        <!-- <h5 v-if="fields.report_type === 'attendance' || fields.report_type === 'management_late'" style="text-align: center;">
                                            {{ getData.start_date }} To {{ getData.end_date }}
                                        </h5> -->
                                        <div v-if="fields.report_type === 'attendance' || fields.report_type === 'management_late'">
                                            <h4 v-if="fields.date_type === 'month'" style="text-align: center; text-transform: capitalize;">
                                                Month Of {{ fields.year_month }}
                                            </h4>
                                            <h4 v-else style="text-align: center; text-transform: capitalize;">
                                                For {{ fields.from_date }} To {{ fields.to_date }}
                                            </h4>
                                        </div>

                                        <h5 v-if="fields.columns.includes('salary')"  style="text-align: center;">Total Salary <b>: {{ getData.totalSalary }}</b></h5>
                                    </div>
                                    <div class="col-sm-4" style="width: 25%; float:left">
                                        <!-- <table v-if="fields.report_type === 'management_late'">
                                            <tr>
                                                <td style="border-right: 1px solid #ccc;"><a @click="onClickFilter('All')"><span style="cursor: pointer;" class="text-primary">ALL: ({{ getData.totalEmployees }}) &nbsp; &nbsp; </span></a></td>
                                                <td style="padding-left: 10px;border-right: 1px solid #ccc;"><a @click="onClickFilter('MBM')"><span style="cursor: pointer;" class="text-primary">MBM: ({{ getData.location_wise_data.MBM?getData.location_wise_data.MBM:0 }})  &nbsp; &nbsp; </span></a></td>
                                                <td style="padding-left: 10px;"><a @click="onClickFilter('AQL')"><span style="cursor: pointer;" class="text-primary">AQL: ({{ getData.location_wise_data.AQL?getData.location_wise_data.AQL:0 }})  &nbsp; &nbsp; </span></a></td>
                                            </tr>
                                            <tr>
                                                <td style="border-right: 1px solid #ccc;"><a @click="onClickFilter('HO')"><span style="cursor: pointer;" class="text-primary">HO: ({{ getData.location_wise_data.HO?getData.location_wise_data.HO:0 }}) &nbsp; &nbsp; </span></a></td>
                                                <td style="padding-left: 10px;border-right: 1px solid #ccc;"><a @click="onClickFilter('CEIL')"><span style="cursor: pointer;" class="text-primary">CEIL: ({{ getData.location_wise_data.CEIL?getData.location_wise_data.CEIL:0 }}) &nbsp; &nbsp; </span></a></td>
                                                <td style="padding-left: 10px;"><a @click="onClickFilter('CEW')"><span style="cursor: pointer;" class="text-primary">CEW: ({{ getData.location_wise_data.CEW?getData.location_wise_data.CEW:0 }}) &nbsp; &nbsp; </span></a></td>
                                            </tr>
                                        </table> -->
                                        <a v-if="fields.report_type === 'management_late'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Details Report View" class="btn view list_view hidden-print pull-right p-0" @click="detailsReport = !detailsReport"><i :class="detailsReport?'las la-list-ul':'las la-th-large'"></i></a>

                                        <button type="button" class="btn btn-sm btn-outline-primary hidden-print pull-right"
                                        onclick="printDiv('report-section')" data-toggle="tooltip"
                                        data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px; margin-left: 5px;"><i
                                        class="las la-print" style="font-size: 18px;"></i></button>

                                        <a :href="urldata" target="_blank" class="btn btn-sm btn-outline-success hidden-print pull-right" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a>

                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="report-section-fixed" v-on:scroll="onScroll">
                                <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                                    <thead>
                                        <tr>
                                        <th v-for="col in columnSequence" class="capitalize cursor-pointer text-center" @click="sortBy(col.name)">
                                                <span v-html="columnName(col)"></span>
                                                <span class="dataTables_filter">
                                                    <i :class="sort.field === col.name && sort.desc?'las la-sort-amount-down':'las la-sort-amount-up'"></i>
                                                </span>

                                            </th>
                                            <th v-if="fields.report_type === 'attendance' || fields.report_type === 'absenteeism' || fields.report_type === 'management_late'" v-for="addcolsum in getData.addColumnSummary" class="capitalize cursor-pointer text-center">
                                                <span>{{ addcolsum }}</span>
                                            </th>
                                            <th v-if="fields.report_type === 'attendance' || fields.report_type === 'absenteeism' || detailsReport" v-for="addcol in getData.addColumnInfo" class="capitalize cursor-pointer text-center">
                                                <span>{{ addcol }}</span>
                                            </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(d) in sortedData">
                                            <td v-for="col in columnSequence">
                                                <p v-if="col.name === 'name' ||col.name === 'designation' ||col.name === 'department'|| col.name === 'service_length'" class="text-block-extra">
                                                    <a class="text-black" v-if="col.name === 'name'" :href="base_url+'/hr/recruitment/employee/show/'+d.id" target="_blank" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Details">
                                                        {{ d[col.name] }}
                                                    </a>
                                                    <a v-else>
                                                        {{ d[col.name] }}
                                                    </a>
                                                </p>
                                                <a v-else-if="col.name === 'id'" @click="showJobCard(d[col.name])" class="job_card text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Job Card">
                                                    {{ d[col.name] }}
                                                </a>
                                                <p v-else>
                                                    {{ d[col.name] }}
                                                </p>
                                            </td>
                                            <td v-if="fields.report_type === 'attendance' || fields.report_type === 'absenteeism' || fields.report_type === 'management_late'" v-for="adcolsum in getData.addColumnSummary">
                                                {{ d.attendance[adcolsum].status }}
                                            </td>
                                            <template v-if="fields.report_type === 'attendance' || fields.report_type === 'absenteeism' || detailsReport">
                                                <td v-if="fields.report_type === 'attendance' || fields.report_type === 'management_late'" v-for="addcol in getData.addColumnInfo" :class="d.attendance[addcol].status === 'absent'?'table-danger':d.attendance[addcol].status === 'present'?d.attendance[addcol].info.late_status === '1'?'table-warning':'table-success':''" class="capitalize">

                                                    <span v-if="d.attendance[addcol].status === 'present'">
                                                        <p class="text-block">
                                                            <span v-if="d.attendance[addcol].info.intime !== null && d.attendance[addcol].info.remarks !== 'DSI'">
                                                                {{ d.attendance[addcol].info.intime }}
                                                            </span>
                                                            <span v-else>
                                                                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                                            </span>
                                                            -
                                                            <span>
                                                                {{ d.attendance[addcol].info.outtime }}
                                                            </span>
                                                        </p>
                                                    </span>
                                                    <span v-else >
                                                        {{ d.attendance[addcol].status }}
                                                    </span>


                                                </td>
                                                <td v-else class="capitalize">
                                                    <span v-if="d.attendance[addcol].status === 'absent'">
                                                        A
                                                    </span>
                                                </td>
                                            </template>
                                        </tr>
                                        <tr v-if="resultData.length === 0">
                                            <td :colspan="fields.columns.length"> <p class="text-center">No Data Found!</p> </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- job card preview -->
            <div class="modal right fade" id="jobcardModal" tabindex="-1" role="dialog" aria-labelledby="jobcardModal">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-8 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('jobcardModal')" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Job card </h5>
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <a @click="excelDownload('printArea', 'Employee-List')" class="btn btn-sm btn-success"> <i class="fa fa-file-excel-o"></i> Excel</a>
                                &nbsp; &nbsp;
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                            <div class="modal-content-result" id="content-result-common">
                                <div v-if="jobcardModal.loading" class="ot_section">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                    </div>
                                </div>
                                <div v-else >
                                    <div class="order-table table-responsive" v-html="jobCardHtml"></div> 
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
    import HeadCount from './HeadCount';

    export default {
        name: "Adv-Filter-Report",
        components:{HeadCount},
        data() {
            return {
                base_url: window.location.origin,
                availColu:false,
                detailsReport:false,
                loader:true,
                resultData:[],
                getData:[],
                jobCardHtml: null,
                searchValue: '',
                sort: {
                    field: '',
                    format: 'text',
                    desc: false
                },
                jobcardModal: {
                    loading: false
                },
                totalRec:0,
                dataCount:0,
                dataLimit:100,
                clientHeight:0,
                urldata:''

            }
        },
        props:['attributes', 'fields', 'availcolumn'],

        computed: {
            columnSequence(){
                $('.app-loader').hide();
                return _.orderBy(this.fields.columns, 'sl', 'asc');
            },
            sortedData:function() {
                let self = this;
                let field = self.sort.field;
                if(field === 'designation'){
                    field = 'grade_sequence';
                }else if(field === 'unit'){
                    field = 'unit_sequence';
                }else if(field === 'service_length'){
                    field = 'service_count';
                }
                $('.app-loader').hide();
                this.$nextTick(() => {
                    $('[data-toggle="tooltip"]').tooltip()
                });
                try {

                    $('.app-loader').hide();
                    if(self.report_type === 'head_count')
                    {
                        return [];
                    }

                        let resultArray = $.map(self.resultData, function(value, index) { return [value]; });
                        if(this.searchValue !== ''){
                            resultArray = resultArray.filter((item) => {
                                return (item.location ?.toLowerCase().includes(
                                    this.searchValue.toLowerCase().trim()
                                ));
                            });
                        }
                        self.totalRec = resultArray.length;
                        return resultArray.sort((a,b) => {
                            let modifier = 1;
                            if(self.sort.desc) modifier = -1;
                            if(self.sort.format === 'digit'){
                                if(self.sort.desc){
                                    return a[field] - b[field];
                                }else{
                                    return b[field] - a[field];
                                }

                            }else{
                                if(a[field] < b[field]) return -1 * modifier;
                                if(a[field] > b[field]) return 1 * modifier;
                                return 0;
                            }
                        });


                } catch (error) {
                    console.log(error)
                }
            }
        },

        methods:{
            reportPreview(){
                $('html, body').animate({
                    scrollTop: $("#report-section-container").offset().top
                }, 2000);

                let self = this;
                self.fields.export = '';
                self.reportShow = true;
                self.loader = true;

                axios.get('/hr/reports/employees-report', {
                    params: self.fields
                })
                .then(response => {
                    self.resultData = [];
                    $('.app-loader').hide();
                    if(response.data.type === 'success'){
                        $('.app-loader').hide();
                        setTimeout(function(){
                             self.loader = false;
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            if(self.fields.report_type !== 'head_count')
                            {
                                self.resultData = response.data.data;
                                self.totalRec = response.data.totalEmployees;

                                self.dataCount = self.dataLimit;
                                self.availableColumnChagne();
                            }

                        }, 1000);

                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error)
                })
            },
            availableColumnChagne(){
                $('.app-loader').show();
                let self = this;
                var query = $.param(self.fields);
                self.urldata = self.base_url+'/hr/reports/employees-report?'+query+'&export=excel';
            },
            columnName(text){
                return text.name.replace(/(?:_)/g, ' ');
            },
            sortBy: function (field){
                if(this.fields.report_type === 'employee'){
                    $('.app-loader').show();
                    if(['designation', 'unit', 'salary', 'service_length'].includes(field)){
                        this.sort.format = 'digit';
                    }else{
                        this.sort.format = 'text';
                    }

                    if(field == this.sort.field){
                        this.sort.desc = !this.sort.desc
                    }else{
                        this.sort.field = field;
                        this.sort.desc = true;
                    }
                }
            },
            onScroll: function (event){
                // let content = event.target;
                // let st = content.scrollTop;
                // let sh = content.scrollHeight;
                // let ch = content.clientHeight;
                // let scrollHeight = Math.ceil(st + ch);
                // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
                //     this.clientHeight = scrollHeight;
                //     this.infinityScroll();
                // }
            },

            infinityScroll(){
                let self = this;
                if(self.getData.data.length > self.dataCount){
                    setTimeout(function(){
                        let start = self.dataCount;
                        let end = start + self.dataLimit;
                        let data = self.getData.data.slice(start, end);
                        self.resultData = self.resultData.concat(data);
                        self.dataCount = self.resultData.length;
                    }, 400);
                }else{
                    console.log('No data found!')
                }
            },
            onClickFilter(value){
                if(value === 'All'){
                    this.searchValue = '';
                    self.urldata = self.base_url+'/hr/reports/employees-report?'+query+'&export=excel';
                }else{
                    let self = this;
                    var query = $.param(self.fields);
                    self.searchValue = value;
                    self.urldata = self.base_url+"/hr/reports/employees-report?" + query + "&global_search=" + encodeURIComponent(self.searchValue) + "&export=excel";
                    console.log(self.urldata)
                }
                // console.log(value)
            },
            showJobCard(id) {
                $('#jobcardModal').modal('show');
                this.jobcardModal.loading = true;
                let dateType = this.fields.date_type;
                let monthYear = '';
                if(dateType == 'month') {
                    monthYear = this.fields.year_month;
                } else {
                    monthYear = this.fields.from_date.slice(0, 7);
                }
                axios.get('/hr/reports/job-card-report', {
                    params: {
                        associate: id,
                        month_year: monthYear
                    }
                })
                .then(response => {
                    // console.log(response)
                    this.jobCardHtml = response.data;
                    this.jobcardModal.loading = false;
                })
                .catch(error => {
                    console.log(error)
                })
                    
            },
            closeModal(id){
                $('#'+id).modal('hide');
            },
        },
        mounted(){
            this.loader = true;
            this.reportPreview();
        }
    }
</script>
<style scoped>
    .custom-control-label{
        min-width: 45px;
    }

    .report-section-fixed{
        height: calc(100vh - 185px);
        padding-bottom: 10px;
        overflow: auto;
        top: 0;
    }

    #report-section table thead tr th{
        position: sticky;
        top: 0;
        border-bottom:1px solid #ccc;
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
    }
    .text-block {
      white-space: nowrap;
      width: 80px;
    }
    .text-block-extra {
      width: 200px;
    }
</style>
