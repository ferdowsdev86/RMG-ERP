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

    },
    
    methods:{
        columnName(text){
            return text.name.replace(/(?:_)/g, ' ');
        },
            
    },
    mounted(){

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