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
                            <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availcolumn" :key="column.sl">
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

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment'

export default {
    name: "filterReport",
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

            axios.get('/merch/reports/builder/data', {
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
                        self.availableColumnChagne();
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
            self.urldata = '/merch/reports/builder/data?'+query+'&export=excel';
        },
        columnName(text){
            return text.name.replace(/(?:_)/g, ' ');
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