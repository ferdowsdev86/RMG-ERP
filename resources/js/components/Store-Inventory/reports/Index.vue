<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-sm-9 report-top-section">
                        <div class="row">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.unit.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')" @mouseleave="openNav('unit', 'mouseleave')">Unit</button> 
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">
                                  
                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(unit, key) in attributes.unitList" v-if="showAttributes.unit.show">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary unit" :id="'unit-'+key" v-model="fields.unit" :value="key">
                                            <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit }}</p></label>
                                          </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                                 
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group has-float-label select-search-group capitalize">
                            <v-select v-model="fields.report_type" :options="getType" label="key" :reduce="(report_type) => report_type.value" placeholder="Choose report type..." @input="reportChange"></v-select>
                            <label for="to_designation">Report Type </label>
                        </div>
                    </div>
                </div>
                
                <div class="row ">
                    <div class="col">
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Generate</button>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view :key="$route.path" :attributes="attributes" :fields="fields" :availcolumn="availableColumn" ></router-view>
        </div>
    </div>
</template>
<script>
    import Report from './Report';
    import VueRouter from 'vue-router';
    const router = new VueRouter({
        mode: 'history',
        routes: [
            {
              path: '?:report_type',
              name: 'report',
              component: Report,
              props: true
            }
        ],
        linkActiveClass:'active'
    });
    const originalPush = VueRouter.prototype.push
    VueRouter.prototype.push = function push(location) {
      return originalPush.call(this, location).catch(err => err)
    }

    export default {
        name: "Store-Adv-Report",
        data() {
            return {
                base_url: window.location.origin,
                errors:[],
                reportShow:false,
                
                columnSection:true,
                showAttributes:{
                    unit:{'show':false},
                },
                fields: {
                    report_type:'fabric_inspection',
                    unit: [],
                    columns:[],
                },
                getSection:[],
                getDesignation:[],
                availableColumn:[],
                getType: [
                    { key: "Fabric Inventory & Inspection Status", value: "fabric_inspection" },
                ],
            }
        },
        props:['attributes'],
        router,
        computed: {
            
        },
        methods:{
            openNav(type, category){
                let flag = 0;
                let set = 0;
                if(category === 'click'){
                    flag = 1;
                }
                if(this.showAttributes[type].flag === 1){
                    set = 1;
                }
                if(flag === 1 || set === 0){
                    if(flag === 1 && set === 0){
                        this.showAttributes[type].show = true;
                    }else{
                        if(category === 'mouseover'){
                            this.showAttributes[type].show = true;
                        }else if(category === 'mouseleave'){
                            this.showAttributes[type].show = false;
                        }else{
                            this.showAttributes[type].show = this.showAttributes[type].show?false:true;
                        }
                    }

                    if(category === 'click'){
                        this.showAttributes[type].flag = this.showAttributes[type].show?1:0;
                    }
                }
            },
            columnName(text){
                return text.name.replace(/(?:_)/g, ' ');
            },
            
            filter(){
                let data = $.param(this.fields);
                this.$router.push({ name: 'report', params: { report_type: data } });
            },
            reportChange(){
                let type = this.fields.report_type;
                
            },
            
        },
        mounted(){
            if(this.attributes.report_type !== undefined && this.attributes.report_type !== ''){
                this.fields.report_type = this.attributes.report_type;
                this.reportChange();

            }
        }
    }
</script>
<style scoped>
    .custom-control-label{
        min-width: 45px;
    }
    .sidepanel  {
        width: auto;
        position: absolute;
        z-index: 1;
        height: auto;
        top: 20px;
        left: 0;
        display: inline-block;
    }
    .form-control {
        height: 28px;
    }
    .custom-control {
        padding-top: 4px;
    }
    .report-top-section{
        border-right:1px solid #ccc;
    }
    .input-col {
        z-index:0;
    }
    .z-index-1{
        z-index:1
    }
    .z-index-2{
        z-index:2
    }
    .z-index-3{
        z-index:3
    }
    .column_section_content{
        height: 355px;
        overflow: auto;
        width: auto;
    }
    .scolumn_section_content{
        height: 278px;
        overflow: auto;
        width: auto;
    }
</style>