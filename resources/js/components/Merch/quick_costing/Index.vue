<template>
    <div>
        <!-- <div class="iq-accordion career-style mat-style dropdown-menu-select ">
            <div class="overlay"></div>
            <div class="iq-card iq-accordion-block mb-3 accordion-active job-card-accordion">
                <div class="active-mat clearfix">
                  <div class="container-fluid">
                     <div class="row">
                        <div class="col-sm-12"><a class="accordion-title"><span class="header-title" style="line-height:1.8;"> Quick Costing </span> </a></div>
                     </div>
                  </div>
                </div>
                <div class="accordion-details pt-4 pl-4 pr-4" style="margin-left: 20%;">
                    
               </div>
            </div>
        </div> -->

        <div class="search-costing">
            <div class="panel">
                <div class="panel-body">
                    <form>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.style" label="stl_info" :filterable="false" :options="styles" @search="onSearch" id="style" placeholder="type to search style ...">
                                        <template slot="no-options">
                                          type to search style ...
                                        </template>
                                        <template slot="option" slot-scope="option">
                                            <div class="d-center">
                                            {{ option.stl_info }}
                                            </div>
                                        </template>
                                        <template slot="selected-option" slot-scope="option">
                                            <div class="selected d-center">
                                            {{ option.stl_info }}
                                            </div>
                                        </template>
                                    </v-select>
                                    <label for="style"> Style No </label>
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-success btn-md" @click="generate()"><i class="fa fa-refresh"></i> Search</button>
                                
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <router-view :key="$route.path" :params="fields" ></router-view>
            </div>
        </div>
    </div>
</template>
<script>
    import moment from 'moment'
    import Report from './Report';
    import VueRouter from 'vue-router';
    const router = new VueRouter({
        mode: 'history',
        routes: [
            {
              path: '/merch/quick-costing/create?stl_id=:id',
              name: 'quickcosting',
              component: Report,
              props: true
            },
            {
              path: '/merch/quick-costing/create',
              name: 'emptystyle',
              component: Report,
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
        name: "Quick-Costing",
        data() {

            return {
                fields: {
                    style:'',
                },
                styles:[],
                errors: {},
            }
        },
        props:['attributes', 'allstyles'],
        router,
        methods:{
            onSearch(search, loading){
                if(search.length > 2) {
                    loading(true);
                    axios.get('/merch/search/ajax-style-search-with-buyer-brand', {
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
                }
            },
            setStyle(){
                axios.get('/merch/search/single-style-search', {
                    params: {
                      keyword: this.attributes.stl_id
                    }
                })
                .then(response => {
                    this.fields.style = response.data
                    if(response.data.stl_id !== undefined){
                        this.generate();
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
            },
            generate(){
                
                if(this.fields.style !== undefined && this.fields.style !== ''){
                    this.$router.push({ name: 'quickcosting', params: { id: this.fields.style.stl_id } });
                }else {
                    // $('#style').notify('Style No required', 'error');
                    this.$router.push({ name: 'emptystyle'});
                }
            },
        },
        mounted(){
            if(this.attributes.stl_id !== undefined && this.attributes.stl_id !== ''){
                this.setStyle();
            }else{
                
            }
        }
    }
</script>
<style>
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
    .dropdown-menu-select{
        position: relative;
        z-index: 1;
    }
    .table-section-content{
        position: relative;
        z-index: 0
    }
</style>