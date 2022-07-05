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
                                    
                                </div>
                                <div class="col-sm-6" style="width: 50%; float:left">
                                    <h4 style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize">{{ fields.report_type }} Wise Consumption Report </h4>
                                    <h5 style="text-align: center; margin:4px 10px;font-weight: 500;">
                                        {{ fields.from_date }} To {{ fields.to_date }}
                                    </h5>
                                    
                                </div>
                                <div class="col-sm-3" style="width: 25%; float:left"></div>
                            </div>
                        </div>
                        
                        <div class="report-section-fixed" v-on:scroll="onScroll">
                            <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">   
                                <thead>
                                    <tr>
                                      <th class="center" width="2%">SL</th>
                                      <th class="center" width="35%" v-if="fields.report_type == 'Machine'">Machine</th>
                                      <th class="center">Item</th>
                                      <th class="center" v-if="fields.report_type == 'Machine'">Unit</th>
                                      <th class="center" v-if="fields.report_type == 'Machine'">Qty</th>
                                      <!-- <th class="center" width="20%" v-if="fields.report_type == 'Machine'">Consumption</th> -->
                                      <th v-if="fields.report_type == 'Item'" class="center" width="20%">UOM</th>
                                      <th v-if="fields.report_type == 'Item'" class="center" width="20%">Rate</th>
                                      <th v-if="fields.report_type == 'Item'" class="center" width="20%">Value</th>
                                    </tr>
                                </thead>
                                <tbody>  
                                    <template v-if="fields.report_type == 'Item'">
                                        <tr v-for="(item,k) in resultData" :key="k">
                                            <td class="center" v-if="fields.report_type == 'Item'">{{ k+1 }}</td>
                                            <td class="center" v-if="fields.report_type == 'Item'" >{{item.item_name}}</td>
                                            <td v-if="fields.report_type == 'Item'" class="center" >{{item.uom_name}}</td>
                                            <td v-if="fields.report_type == 'Item'" class="center" >{{item.item_price}} </td>
                                            <td v-if="fields.report_type == 'Item'" class="center" >{{item.total_price}}</td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <template  v-for="(machine,k) in resultData">
                                                <tr v-for="(item,index) in machine.items" :key="machine.id">
                                                    <td v-if="index == 0 && fields.report_type == 'Machine'" :rowspan="machine.items.length == 0 ? 1 : machine.items.length">{{ k+1 }}</td>
                                                    <td v-if="index == 0 && fields.report_type == 'Machine'" :rowspan="machine.items.length == 0 ? 1 : machine.items.length" class="center" >
                                                        {{machine.machine_name}} - {{machine.machine_no}}
                                                    </td>
                                                    <td class="center"  v-if="fields.report_type == 'Machine'">{{item.item_name}}</td>
                                                    <td class="center"  v-if="fields.report_type == 'Machine'">{{item.uom_name}}</td>
                                                    <td class="center"  v-if="fields.report_type == 'Machine'">{{item.qty}}</td>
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
                counter:0,
                sort: {
                    field: '',
                    format: 'text',
                    desc: false       
                },
                dataCount:0,
                dataLimit:100,
                clientHeight:0,
                urldata:'',
                sl:0,
                
            }
        },
        props:[ 'fields'],
        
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

                axios.get('/store/reports/get-report', {
                    params: self.fields
                })
                
                .then(response => {
                    self.resultData = [];
                    $('.app-loader').hide();
                    // console.log(response.data.data.summery)
                    if(response.data.type === 'success'){
                        setTimeout(function(){
                            
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                           
                                self.getData = response.data.data;
                                self.resultData = response.data.data.summery;
                                console.log(self.resultData)
                            
                            
                            
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            // self.availableColumnChagne();
                        }, 1000); 
                    }else{
                        self.loader = false;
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
                // let self = this;
                // if(self.getData.data.length > self.dataCount){
                //     setTimeout(function(){
                //         let start = self.dataCount;
                //         let end = start + self.dataLimit;
                //         let data = self.getData.data.slice(start, end);
                //         self.resultData = self.resultData.concat(data);
                //         self.dataCount = self.resultData.length;
                //     }, 400);
                // }else{
                //     console.log('No data found!')
                // } 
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
