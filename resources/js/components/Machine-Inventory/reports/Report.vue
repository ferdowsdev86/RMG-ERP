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
            
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 25%; float:left">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print"
                                    @click="printReport()" data-toggle="tooltip"
                                    data-placement="top" title=""
                                    data-original-title="Print Report" style="font-size: 14px;"><i
                                    class="las la-print"></i></button>

                                    <!-- <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a> -->
                                </div>
                                <div class="col-sm-6" style="width: 50%; float:left">
                                    <h4 style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize">{{ fields.report_type }} Report </h4>
                                    <h5 style="text-align: center;">Unit <b>: <span v-for="u in getData.input.unit"> {{ getData.unit[u].hr_unit_short_name }},  </span></b></h5>
                                    <h5 style="text-align: center;">Total Employee <b>: {{ getData.totalEmployees }}</b></h5>
                                    
                                </div>
                                <div class="col-sm-3" style="width: 25%; float:left"></div>
                            </div>
                        </div>
                        
                        <div class="report-section-fixed" v-on:scroll="onScroll">
                            <table v-if="fields.report_type === 'skill-matrix'" class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">   
                                <thead>
                                    <tr>
                                        <th :colspan="columnSequence.length" class="text-center text-white bg-primary">Operator Detail</th>
                                        <th :colspan="getData.columnOprCount" class="text-center text-white bg-success">Operation Skill Detail</th>
                                        <th :colspan="getData.columnSumCount" class="text-center text-white bg-info">Operator Summary</th>
                                    </tr>
                                    <tr>
                                      <th v-for="col in columnSequence" class="capitalize cursor-pointer text-center bg-primary text-white" @click="sortBy(col.name)"> 
                                            <span v-html="columnName(col)"></span> 
                                            <!-- <span class="dataTables_filter">
                                                <i :class="sort.field === col.name && sort.desc?'las la-sort-amount-down':'las la-sort-amount-up'"></i>
                                            </span> -->

                                        </th>
                                        <th v-if="fields.report_type === 'skill-matrix'" v-for="(addcol,k) in getData.addColumnInfo" class="capitalize cursor-pointer text-center bg-success text-white"> 
                                            <span>{{ addcol }}</span>
                                        </th>
                                        <th v-if="fields.report_type === 'skill-matrix'" v-for="addcolsum in getData.addColumnSummary" class="capitalize cursor-pointer text-center bg-info text-white"> 
                                            <span v-html="columnSumName(addcolsum)"></span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>  
                                    <tr v-for="(d) in sortedData">
                                        <td v-for="col in columnSequence">
                                            <p v-if="col.name === 'name' ||col.name === 'designation' ||col.name === 'department'||col.name === 'service_length'" class="">
                                                <a class="text-black" v-if="col.name === 'name'" :href="base_url+'/hr/recruitment/employee/show/'+d.id" target="_blank" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee Details">
                                                    {{ d[col.name] }}
                                                </a>
                                                <a v-else>
                                                    {{ d[col.name] }}
                                                </a>
                                            </p>
                                            <p v-else>
                                                {{ d[col.name] }}
                                            </p>
                                        </td>
                                        <td v-if="fields.report_type === 'skill-matrix'" v-for="(addcol,dk) in getData.addColumnInfo" class="capitalize">
                                            <span>
                                                {{ d.skill_details[dk]?d.skill_details[dk].efficiency_level+' %':'' }}
                                                
                                            </span>
                                        </td>
                                        <td v-if="fields.report_type === 'skill-matrix'" v-for="adcolsum in getData.addColumnSummary">
                                            {{ d[adcolsum]?d[adcolsum]:'' }}
                                        </td>
                                    </tr>
                                    <tr v-if="resultData.length === 0">
                                        <td :colspan="parseInt(fields.columns.length) + parseInt(getData.columnOprCount) + parseInt(getData.columnSumCount)"> <p class="text-center">No Data Found!</p> </td>
                                    </tr>
                                </tbody>
                            </table>
                            <template v-else>
                                <div class="row m-0">
                                    <div class="col-6 " style="margin-bottom:20px;" v-for="(lineWise, k) in resultData">
                                        <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5"> 
                                            <thead>
                                                <tr>
                                                    <th colspan="4" class="text-center">{{ k }}</th>
                                                </tr>
                                                <tr>
                                                    <th class="bg-info text-white">Grade</th>
                                                    <th class="bg-info text-white">Person</th>
                                                    <th class="bg-info text-white">Percentage</th>
                                                    <th class="bg-info text-white">Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(d, dk) in lineWise.data">
                                                    <td>{{ getData.designation[dk]?getData.designation[dk].hr_designation_name:'' }}</td>
                                                    <td>{{ d.person }}</td>
                                                    <td>{{ d.percent }} %</td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center"><b>Total</b></td>
                                                    <td><b>{{ lineWise.total }}</b></td>
                                                    <td><b>100.00 %</b></td>
                                                    <td></td>
                                                </tr>
                                            </tbody> 
                                        </table>
                                    </div>
                                </div>
                                
                            </template>
                            
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    import moment from 'moment'
    
    export default {
        name: "IE-Adv-Filter-Report",
        data() {
            return {
                base_url: window.location.origin,
                loader:true,
                resultData:[],
                getData:[],
                sort: {
                    field: '',
                    format: 'text',
                    desc: false       
                },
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
                    let resultArray = $.map(self.resultData, function(value, index) { return [value]; });
                    $('.app-loader').hide();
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

                axios.get('/ie/reports/builder-data', {
                    params: self.fields
                })
                .then(response => {
                    self.resultData = [];
                    // $('.app-loader').hide();
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        setTimeout(function(){
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            self.resultData = response.data.data;
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            if(self.fields.report_type !== 'line-wise-summary'){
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
                self.urldata = '/ie/reports/builder-data?'+query+'&export=excel';
            },
            columnName(text){
                return text.name.replace(/(?:_)/g, ' ');
            },
            columnSumName(text){
                return text.replace(/(?:_)/g, ' ');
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

            printReport(){
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url + "/assets/css/print/machine/print.css",
                    ],
                });
                print.render(document.getElementById("report-section"));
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