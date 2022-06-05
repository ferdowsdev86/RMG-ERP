<template>
    <div>
        <div class="row">
            <div class="col">

                <div class="panel">
                    
                    <div class="panel-body">
                        <div class="row mt-1">
                            <div class="col">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" v-model="fields.from_date" @input="setFromDate" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d"  autocomplete="off" />
                                    <label for="from_date">From Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" v-model="fields.to_date"  @input="setToDate" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d"  autocomplete="off" />
                                    <label for="to_date">To Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.report_type" :options="reportTypes" label="type"  placeholder="Select Type" @change="reportTypeChange">
                                        <template>
                                        <div style="display: flex; align-items: baseline">
                                            <p>{{ reportTypes}}</p>
                                        </div>
                                        </template>
                                    </v-select>
                                    <label for="reportType" >Report Type</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group pull-right">
                                    <v-btn type="submit" class="btn btn-primary btn-sm text-white" @click="filter()"><i
                                            class="fa fa-save"></i> Generate</v-btn>

                                    <!-- <v-btn type="button" @click="printDiv"
                                        class="inline btn btn-warning btn-sm text-white" title="Print">
                                        <i class="fa fa-print"></i>
                                    </v-btn> -->

                                    
                                    <!-- <button type="button" id="excel"
                                        class="showprint inline btn btn-success btn-sm" title="Excel"><i
                                            class="fa fa-file-excel-o" style="font-size:14px"></i>
                                    </button> -->

                                </div>
                            </div>
                        </div>
                        

                            

                    </div>
                </div>
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view :key="$route.path"  :fields="fields"></router-view>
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
    name: "ConsumptionReport",
    data() {
        return {
            base_url: window.location.origin,
            errors:[],
            fields:{
                report_type:'',
                from_date:'',
                to_date:''
            },
            reportTypes:['Item','Machine'],
        };
    },
    props: ["attributes"],
    router,
    mounted() {
        
    },
    created() {
            
        },
    // computed: {
    //     filteredData() {

    //         let conditions = [];
            
            
    //         if (this.filterItemInput) {
    //             conditions.push(this.filterItem);
    //         }
    //         if (this.filterRackInput) {
    //             conditions.push(this.filterRack);
    //         }

            
            
    //         if (conditions.length > 0) {
    //             return this.tableData.filter((data) => {
    //                 return conditions.every((condition) => {
    //                     return condition(data);
    //                 })
    //             })
    //         } 

    //         return this.tableData;
    //     }
    // },
    methods: {
        
        filter(){
            let data = $.param(this.fields);
            this.$router.push({ name: 'report', params: { report_type: data } });
        },
        reportTypeChange(){
            console.log('hi');
           
        },
        printDiv(){
            console.log('hi');
        },
        setFromDate()
        {   
            
            if(this.fields.from_date)
            {
                this.fields.to_date = this.fields.from_date;
            }
            
        },
        setToDate()
        {  
            if(this.fields.from_date && this.fields.to_date){
                let from_date = new Date(this.fields.from_date);
                let to_date = new Date(this.fields.to_date);
                from_date = Date.parse(from_date);
                to_date = Date.parse(to_date);
                console.log('ok');
                if(to_date > from_date)
                {
                    this.fields.to_date = this.fields.from_date;
                    $.notify('To date must be greater than or equal from date','error');
                }else{
                    console.log('not ok');
                }
            }
            
            
        }

    },
    mounted() {
        this.fields.from_date = this.attributes.from_date;
        this.fields.to_date   = this.attributes.to_date;
    }
};
</script>

<style>
.text-white{
    color:white !important;
}
</style>