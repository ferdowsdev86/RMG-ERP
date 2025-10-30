<template>
    <div>
        <div class="iq-accordion career-style mat-style  ">
            <div class="overlay"></div>
            <div class="iq-card iq-accordion-block mb-3 accordion-active job-card-accordion">
                <div class="active-mat clearfix">
                  <div class="container-fluid">
                     <div class="row">
                        <div class="col-sm-12">
                            <a class="accordion-title">
                                <span class="header-title" style="line-height:1.8;"> Filter - {{ title }}</span>
                                <!-- <a @click="onChangeMode" class="pull-right btn btn-sm btn-outline-primary"> <i class="fa " :class="attributes.mode == 'close_open'?'fa-list':'fa-folder-open-o'"></i> {{ attributes.mode == 'close_open'?'Reconciliation List':'Reconciliation Close/Open'}} &nbsp; &nbsp;</a> -->
                            </a>
                        </div>
                     </div>
                  </div>
                </div>
                <div class="accordion-details pb-0 pl-4 pt-4 pr-4" style="margin-left: 1%;">
                    <form>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.unit"
                                        multiple
                                        :options="attributes.unit_list"
                                        label="hr_unit_short_name"
                                        :reduce="(unit) => unit.hr_unit_id"
                                        placeholder="Choose unit..."
                                    ></v-select>
                                    <label for="unit">Unit</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.buyer"
                                        multiple
                                        :options="attributes.buyer_list"
                                        label="b_shortname"
                                        :reduce="(buyer) => buyer.b_id"
                                        placeholder="Choose Buyer..."
                                        @input="buyerFilter()"
                                    ></v-select>
                                    <label for="buyer">Buyer</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.users"
                                        :options="attributes.users"
                                        label="name"
                                        :reduce="(user) => user.id"
                                        placeholder="Choose Users..."
                                        multiple
                                    ></v-select>
                                    <label for="user">Users</label>
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.brand_id"
                                        :options="attributes.brand_list"
                                        label="br_name"
                                        :reduce="(brand) => brand.br_id"
                                        placeholder="Choose Brand..."
                                    ></v-select>
                                    <label for="brand">Brand</label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        @search="onSearchStyle"
                                        v-model="fields.stl_id"
                                        :options="styles"
                                        label="stl_no"
                                        :reduce="(style) => style.stl_id"
                                        @input="getDependentData('style')"
                                        placeholder="Choose Style...">
                                        <template slot="no-options">
                                            Type to search Style No. ...
                                        </template>
                                    </v-select>
                                    <label for="style">Style</label>
                                </div>
                                <div class="form-group has-float-label select-search-group" >
                                    <v-select
                                        @search="onSearchOrder"
                                        v-model="fields.order_id"
                                        :options="orders"
                                        label="order_code"
                                        :reduce="(order) => order.order_id"
                                        placeholder="Choose Order...">
                                        <template slot="no-options">
                                            Type to search Order No. ...
                                        </template>
                                    </v-select>
                                    <label for="order">Order</label>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-inline mb-3">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input
                                                    type="radio"
                                                    id="form-order"
                                                    class="date_type custom-control-input"
                                                    v-model="fields.ex_fty_type"
                                                    value="order"
                                                    checked/>
                                                <label class="custom-control-label cursor-pointer" for="form-order">
                                                    Order
                                                </label>
                                            </div>

                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio"
                                                    id="form-po"
                                                    class="date_type custom-control-input"
                                                    v-model="fields.ex_fty_type"
                                                    value="po" />
                                                <label class="custom-control-label cursor-pointer" for="form-po">
                                                    PO
                                                </label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio"
                                                    id="form-export"
                                                    class="date_type custom-control-input"
                                                    v-model="fields.ex_fty_type"
                                                    value="export" />
                                                <label class="custom-control-label cursor-pointer" for="form-export">
                                                    Export
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label select-search-group" >
                                            <input type="date" v-model="fields.ex_factory_from" class="report_date datepicker form-control" id="to_date_from" placeholder="Y-m-d" autocomplete="off" @input="dateChange('ex_factory_from', 'ex_factory_to')"
                                            />
                                            <label for="ex_factory_from">Ex Factory From</label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label select-search-group">
                                            <input type="date" v-model="fields.ex_factory_to" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off"
                                            />
                                            <label for="ex_factory_to">Ex Factory To</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-inline mb-3">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input
                                                    type="radio"
                                                    id="form-week"
                                                    class="date_type custom-control-input"
                                                    v-model="fields.date_type"
                                                    @click="onClickType"
                                                    value="month"
                                                    checked/>
                                                <label class="custom-control-label cursor-pointer" for="form-week">
                                                    Month
                                                </label>
                                            </div>

                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio"
                                                    id="form-range"
                                                    @click="onClickType"
                                                    class="date_type custom-control-input"
                                                    v-model="fields.date_type"
                                                    value="year" />
                                                <label class="custom-control-label cursor-pointer" for="form-range">
                                                    Year
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class=" px-0">
                                            <div class="form-group has-float-label">
                                                <input :type="fields.date_type" id="date_date"
                                                    v-model="fields.date_data"
                                                    :placeholder="'Enter '+fields.date_type"
                                                    required="required"
                                                    autocomplete="off"
                                                    class="form-control" />
                                                <label for="date_date capitalize">{{ fields.date_type }}</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 pr-5">
                                        <button type="button" class="btn btn-outline-success btn-md pull-right" @click="generate()"><i class="fa fa-search"></i> Generate</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
               </div>
            </div>
        </div>

        <div class="page-content content-show">
            <report v-if="reportShow" :params="fields" :attributes="attributes"></report>
        </div>
    </div>
</template>
<script>
    
    import report from './Report';
    import VueRouter from 'vue-router';
    const router = new VueRouter({
        mode: 'history',
        routes: [
            {
              path: '/merch/reconciliation?mode=:mode',
              name: 'mode',
              props: true
            },
        ],
        linkActiveClass:'active'
    });
    const originalPush = VueRouter.prototype.push
    // Rewrite the push method on the prototype and handle the error message uniformly
    VueRouter.prototype.push = function push(location) {
      return originalPush.call(this, location).catch(err => err)
    }
    export default {
        name: "OrderReconciliation",
        data() {

            return {
                url: window.location.origin,
                fields: {
                    buyer:null,
                    unit:null,
                    brand_id:'',
                    month:'',
                    year:'',
                    ex_factory_from:'',
                    ex_factory_to:'',
                    order_id:'',
                    stl_id:'',
                    date_type:'month',
                    ex_fty_type:'order'
                },
                title:'Reconciliation Close / Open',
                orders:[],
                styles:[],
                errors: {},
                reportShow: false,
                viewtype:'create'
            }
        },
        props:['attributes'],
        components:{
          report
        },
        router,
        computed: {

        },
        created(){
            this.modify();
        },
        methods:{
            setViewType(viewtype){
                this.attributes.mode = viewtype;
            },
            onSearchStyle(search, loading){
                if(search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        axios.get(this.url+'/merch/search/mbm-order-no', {
                            params: {
                                keyword: search
                            }
                        })
                        .then(response => {
                            this.styles = response.data
                        })
                        .catch(error => {
                            console.log(error)
                            this.errors = true
                        })
                        .finally(() => {
                            loading(false);
                        })
                    }, 1000);
                }
            },
            onSearchOrder(search, loading) {
                if (search.length) {
                    search = search.trim()
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        axios.get('/merch/search/get-order-search', {
                            params: {
                              keyword: search
                            }
                        })
                        .then((response) => {
                            // console.log(response);
                            this.orders = response.data;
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
            onChangeMode(){
                let modeName = this.attributes.mode == 'close_open'?'list':'close_open';
                this.attributes.mode = modeName;
                this.modify();
                this.$router.push({ name: 'mode', params: { mode: modeName } });
            },
            modify(){
                this.reportShow = false;
                this.fields.mode = this.attributes.mode;
                if(this.attributes.mode == 'close_open'){
                    this.title = 'Reconciliation Close / Open';
                }else{
                    this.title = 'Reconciliation List';
                }
            },
            onClickType(){
                this.fields.date_data = null;
            },
            generate(){
                /*$("html, body").animate(
                  {
                      scrollTop: $("#report-section").offset().top,
                  }, 2000
                );*/
                this.reportShow = false;
                setTimeout(() => this.reportShow = true, 200);
            },
            dateChange(from, to) {
                
            }
        },
        mounted(){

            
        }
    }
</script>
<style scoped>
    .vs__dropdown-toggle {
        padding: 3px 0 6px;
        border-radius: 6px;
    }
    .form-control {border-radius: 6px;  }
    .career-style{
        position: relative;
    }
    .overlay{
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: .5;
        background: #ffffffe8;
        border-radius: 8px;
    }
    .select-search-group.has-float-label label, .select-search-group.has-float-label label, .has-float-label label::after, .has-float-label>span::after {
        background: #F6FBFB;
    }
    .job-card-accordion {
        backdrop-filter: blur(20.5px);
        -webkit-backdrop-filter: blur(20.5px);
        border-radius: 8px;
        transition: .2s background ease;
        animation: .4s _slideUp_1c07o_1;
        animation-timing-function: cubic-bezier(.3,.5,0,1);
        display: flex;
        flex-direction: column;
        
    }
    .accordion-title:before {
        display:none !important;
    }
    
</style>