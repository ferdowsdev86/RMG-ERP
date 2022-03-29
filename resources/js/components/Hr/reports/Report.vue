<template>
	<div class="row">
		<div class="col-sm-2 pr-0">
            <div class="panel" style="height:98%">
                <div class="panel-body">
                    <div class="form-group mb-2 report-section-fixed">
                        <label for="" class="m-0 fwb"><h5>Available Column </h5></label> 
                        <hr class="mt-2"> 
                        <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availablecolumn">
                            <input type="checkbox" :value="column" :id="column.sl" checked="checked" class="custom-control-input bg-primary sta"> 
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
                                data-original-title="Print Report" style="font-size: 12px;"><i
                                class="las la-print"></i></button>
                            </div>
                            <div class="col-sm-6" style="width: 50%; float:left">
                                <h4 style="margin:4px 10px; font-weight: bold; text-align: center;">Employee Report </h4>
                                <h5 style="text-align: center;">Total Employee <b>: {{ data.totalEmployees }}</b></h5>
                                <h5 style="text-align: center;">Total Salary <b>: {{ data.totalSalary }}</b></h5>
                            </div>
                            <div class="col-sm-3" style="width: 25%; float:left"></div>
                        </div>
                    </div>
                    
                    <div class="report-section-fixed" v-on:scroll="onScroll">
                        <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">   
                            <thead>
                                <tr>
                                  <!-- <th>SL</th> -->
                                  <th v-for="col in columnSequence" class="capitalize cursor-pointer" @click="sortBy(col.name)"> 
                                        <span v-html="columnName(col)"></span> 
                                        <span v-if="sort.field === col.name" class="dataTables_filter">
                                            <i :class="sort.desc?'las la-sort-amount-down':'las la-sort-amount-up'"></i>
                                        </span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>  
                                <tr v-for="(d) in sortedData">
                                    <td v-for="col in columnSequence">{{ d[col.name] }}</td>
                                </tr>
                                <tr v-if="resultData.length === 0">
                                    <td :colspan="selectedcolumn.length"> <p class="text-center">No Data Found!</p> </td>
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
    import moment from 'moment'
    
    export default {
        name: "Adv-Filter-Report",
        data() {
            return {
                errors:[],
                loader:false,
                resultData:[],
                sort: {
                    field: '',
                    format: 'text',
                    desc: false       
                },
                dataCount:0,
                dataLimit:100,
                clientHeight:0,
                
            }
        },
        props:['data', 'availablecolumn', 'selectedcolumn'],
        
        computed: {
            columnSequence(){
                return _.orderBy(this.selectedcolumn, 'sl', 'asc');
            },
            sortedData:function() {
                
                let self = this;
                let field = self.sort.field;
                if(field === 'designation'){
                    field = 'grade_sequence';
                }else if(field === 'unit'){
                    field = 'as_unit_id';
                }
                try {
                    return self.resultData.sort((a,b) => {
                        let modifier = 1;
                        if(self.sort.desc) modifier = -1;
                        if(self.sort.format === 'digit'){
                            if(a[field] < b[field]) return a[field] - b[field];
                            if(a[field] > b[field]) return b[field] - a[field];
                            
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
        
        watch: {
            
        },
        methods:{
            columnName(text){
                return text.name;
                // return text.name.replace(/(?:_)/g, ' ');
            },
            
            sortBy: function (field){
                if(['designation', 'unit', 'salary'].includes(field)){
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
                if(self.data.data.length > self.dataCount){
                    setTimeout(function(){
                        let start = self.dataCount;
                        let end = start + self.dataLimit;
                        let data = self.data.data.slice(start, end);
                        self.resultData = self.resultData.concat(data);
                        self.dataCount = self.resultData.length;
                    }, 400);
                }else{
                    console.log('No data found!')
                } 
            },
            
            
        },
        mounted(){
            this.resultData = this.data.data;
        }
    }
</script>