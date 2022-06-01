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
            <div class="col-sm-2 pr-0">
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
            <div class="col-sm-10">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 25%; float:left">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print"
                                    onclick="printDiv('report-section')" data-toggle="tooltip"
                                    data-placement="top" title=""
                                    data-original-title="Print Report" style="font-size: 14px;"><i
                                    class="las la-print"></i></button>

                                    <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a>
                                </div>
                                <div class="col-sm-6" style="width: 50%; float:left">
                                    <h4 style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize">{{ fields.report_type }} Report </h4>
                                    <h5 style="text-align: center;">Total Employee <b>: {{ getData.totalEmployees }}</b></h5>
                                    <h5 v-if="fields.report_type === 'attendance'" style="text-align: center;">
                                        {{ getData.start_date }} To {{ getData.end_date }}
                                    </h5>
                                    <h5 v-if="fields.columns.includes('salary')"  style="text-align: center;">Total Salary <b>: {{ getData.totalSalary }}</b></h5>
                                </div>
                                <div class="col-sm-3" style="width: 25%; float:left"></div>
                            </div>
                        </div>
                        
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
                                        <th v-if="fields.report_type === 'attendance' || fields.report_type === 'absenteeism'" v-for="addcol in getData.addColumnInfo" class="capitalize cursor-pointer text-center"> 
                                            <span>{{ addcol }}</span>
                                        </th>
                                        <th v-if="fields.report_type === 'attendance' || fields.report_type === 'absenteeism'" v-for="addcolsum in getData.addColumnSummary" class="capitalize cursor-pointer text-center"> 
                                            <span>{{ addcolsum }}</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>  
                                    <tr v-for="(d) in sortedData">
                                        <td v-for="col in columnSequence">
                                            <p v-if="col.name === 'name' ||col.name === 'designation' ||col.name === 'department'||col.name === 'service_length'" class="text-block-extra">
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
                                        <td v-if="fields.report_type === 'attendance' && fields.report_type === 'attendance'" v-for="addcol in getData.addColumnInfo" :class="d.attendance[addcol].status === 'absent'?'table-danger':d.attendance[addcol].status === 'present'?d.attendance[addcol].info.late_status === '1'?'table-warning':'table-success':''" class="capitalize">
                                            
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
                                        <td v-if="fields.report_type === 'attendance' || fields.report_type === 'absenteeism'" v-for="adcolsum in getData.addColumnSummary">
                                            {{ d.attendance[adcolsum].status }}
                                        </td>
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
        </div>
    </div>
</template>
<script>
    import moment from 'moment'
    
    export default {
        name: "Adv-Filter-Report",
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
            // columnSequence(){
            //     $('.app-loader').hide();
            //     return _.orderBy(this.fields.columns, 'sl', 'asc');
            // },
            // sortedData:function() {
                
            //     let self = this;
            //     let field = self.sort.field;
            //     if(field === 'designation'){
            //         field = 'grade_sequence';
            //     }else if(field === 'unit'){
            //         field = 'unit_sequence';
            //     }else if(field === 'service_length'){
            //         field = 'service_count';
            //     }
            //     $('.app-loader').hide();
            //     this.$nextTick(() => {
            //         $('[data-toggle="tooltip"]').tooltip()
            //     });
            //     try {
            //         let resultArray = $.map(self.resultData, function(value, index) { return [value]; });
            //         $('.app-loader').hide();
            //         return resultArray.sort((a,b) => {
            //             let modifier = 1;
            //             if(self.sort.desc) modifier = -1;
            //             if(self.sort.format === 'digit'){
            //                 if(self.sort.desc){
            //                     return a[field] - b[field];
            //                 }else{
            //                     return b[field] - a[field];
            //                 }
                            
            //             }else{
            //                 if(a[field] < b[field]) return -1 * modifier;
            //                 if(a[field] > b[field]) return 1 * modifier;
            //                 return 0;
            //             }
            //         });

            //     } catch (error) {
            //         console.log(error)
            //     }
            // }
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
                    // $('.app-loader').hide();
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        setTimeout(function(){
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            self.resultData = response.data.data;
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            // self.availableColumnChagne();
                        }, 1000); 
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error)
                })
            },
            // availableColumnChagne(){
            //     $('.app-loader').show();
            //     let self = this;
            //     var query = $.param(self.fields);
            //     self.urldata = '/hr/reports/employees-report?'+query+'&export=excel';
            // },
            // columnName(text){
            //     return text.name.replace(/(?:_)/g, ' ');
            // },
            // sortBy: function (field){
            //     if(this.fields.report_type === 'employee'){
            //         $('.app-loader').show();
            //         if(['designation', 'unit', 'salary', 'service_length'].includes(field)){
            //             this.sort.format = 'digit';
            //         }else{
            //             this.sort.format = 'text';
            //         }

            //         if(field == this.sort.field){
            //             this.sort.desc = !this.sort.desc
            //         }else{
            //             this.sort.field = field;
            //             this.sort.desc = true;
            //         }
            //     }  
            // },
            // onScroll: function (event){
                // let content = event.target;
                // let st = content.scrollTop;
                // let sh = content.scrollHeight;
                // let ch = content.clientHeight;
                // let scrollHeight = Math.ceil(st + ch);
                // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
                //     this.clientHeight = scrollHeight;
                //     this.infinityScroll();
                // }
            // },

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