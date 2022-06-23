<template>
    <div>
        <div class="iq-accordion career-style mat-style dropdown-menu-select ">
            <div class="overlay"></div>
            <div class="iq-card iq-accordion-block mb-3 accordion-active job-card-accordion">
                <div class="active-mat clearfix">
                  <div class="container-fluid">
                     <div class="row">
                        <div class="col-sm-12"><a class="accordion-title"><span class="header-title" style="line-height:1.8;"> Search Costing </span> </a></div>
                     </div>
                  </div>
                </div>
                <div class="accordion-details pt-4 pl-4 pr-4" style="margin-left: 15%;">
                    <form>
                        <div class="row">
                            <div class="col-2">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.type" :options="getType" label="key"
                                :reduce="(type) => type.value" placeholder="Choose type..." @input="typeChange">
                                </v-select>
                                    <label for="type"> Type </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.type_value" label="stl_no" :filterable="false" :options="searchData" @search="onSearch" id="type_value" placeholder="type to search... ">
                                        <template slot="no-options">
                                          type to search ...
                                        </template>
                                        <template slot="option" slot-scope="option">
                                            <div class="d-center">
                                            {{ option.stl_no }}
                                            </div>
                                        </template>
                                        <template slot="selected-option" slot-scope="option">
                                            <div class="selected d-center">
                                            {{ option.stl_no }}
                                            </div>
                                        </template>
                                    </v-select>
                                    <label for="type_value"> {{ fields.type_name }} </label>
                                </div>
                            </div>
                            
                            <div class="col-3">
                                <button type="button" class="btn btn-outline-success btn-md" @click="generate()"><i class="fa fa-refresh"></i> Search</button>
                                
                            </div>
                        </div>
                    </form>
               </div>
            </div>
        </div>

        <div class="page-content content-show table-section-content">
            <router-view :key="$route.path" :params="fields" ></router-view>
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
              path: '/merch/style-costing/:stl_id+?type=:type&type_id=:id',
              name: 'costing',
              component: Report,
              props: true
            },
            {
              path: '/merch/style-costing/:stl_id',
              name: 'emptytype',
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
        name: "Style-Costing",
        data() {
            return {
                url: window.location.origin,
                fields: {
                    type_value:{},
                    type:'style',
                    type_name:'Style Name'
                },
                searchData:[],
                errors: {},
                getType: [
                    // { key: "Quick Costing", value: "quick" },
                    { key: "Style", value: "style" },
                ],
            }
        },
        props:['data', 'attributes'],
        router,
        methods:{
            onSearch(search, loading){
                if(search.length) {
                    loading(true);
                    let search_url = this.url+'/merch/search/ajax-quick-costing-search';
                    if(this.fields.type === 'style'){
                         search_url = this.url+'/merch/search/ajax-style-search';
                    }
                    axios.get(search_url, {
                        params: {
                          keyword: search
                        }
                    })
                    .then(response => {
                        this.searchData = response.data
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
            setInfo(){
                this.fields.type = this.attributes.type;
                this.fields.type_value = this.attributes.type_value;
                if(this.fields.type === 'style'){
                    this.fields.type_name = 'Style No';
                }else{
                    this.fields.type_name = 'Template Name';
                }
            },
            generate(){
                
                if(this.fields.type_value !== undefined && this.fields.type_value !== ''){
                    this.$router.push({ name: 'costing', params: { stl_id: this.data.id, type: this.fields.type,  id: this.fields.type_value.stl_id } });
                }else {
                    this.$router.push({ name: 'emptytype', params: { stl_id: this.data.id } });
                }
            },
            typeChange(){
                this.fields.type_value = {};
                this.searchData = [];
                if(this.fields.type === 'style'){
                    this.fields.type_name = 'Style No';
                }else{
                    this.fields.type_name = 'Template Name';
                }
            }
        },
        mounted(){
            this.fields.getColor = this.data.getColor;
            this.fields.getUom = this.data.getUom;
            this.fields.getFabricSupplier = this.data.getFabricSupplier;
            this.fields.getTrimsSupplier = this.data.getTrimsSupplier;
            if(this.attributes.type_id !== undefined && this.attributes.type_id !== ''){
                this.setInfo();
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