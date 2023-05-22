<template>
    <div>
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">PI Copy</div>
                    <div class="panel-body">
                        <div class="row" v-if="dataLoading">
                            <div class="col">
                                <div class="panel">
                                    <div class="panel-body pt-5">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="item_section">
                            <!-- <div v-if="pidata.item_name === 'Thread' || pidata.item_name === 'D-CORE'">
                                <div class="panel panel-info border-panel">
                                    <div class="panel-body">
                                        <ThreadComponentEdit :inputs="inputs" :pidata="pidata" :ship_modes="ship_modes"
                                                             :pi_categories="pi_categories" />
                                    </div>
                                </div>
                            </div>
                            <div v-else-if="pidata.item_name === 'Zipper' || pidata.item_name === 'Hidden Zipper' || pidata.item_name === 'Drawcord'">
                                <div class="panel panel-info border-panel">
                                    <div class="panel-body">
                                        <ZipperComponentEdit :inputs="inputs" :pidata="pidata" :ship_modes="ship_modes"
                                                             :pi_categories="pi_categories" :suppliers="attributes.suppliers" :units="attributes.units" />
                                    </div>
                                </div>
                            </div> -->
                            <div v-if="pi_details.others.length > 0">
                                <BookingDetailsCopy :pi="pi" :pi_details="pi_details" :attributes="attributes" :pi_categories="pi_categories" :sales_contract="sales_contract"></BookingDetailsCopy>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    import BookingDetailsCopy from './BookingDetailsCopy.vue';
    export default {
        name: "PICopy",
        components: {
            BookingDetailsCopy
        },
        props:['attributes'],
        data() {
            return {
                url: window.location.origin,
                dataLoading: true,
                pi: {},
                pi_details:{
                    others: [],
                    thread: [],
                    zipper: [],
                },
                pi_categories: ['Foreign', 'Local'],
                sales_contract: [],
                /*itemLoading: false,
                inputs: {
                    pi_no: '',
                    ship_mode: '2',
                    pi_date: '',
                    pi_category: 'Foreign',
                    hs_code:'',
                    remarks: '',
                    total_pi_qty: 0,
                    total_pi_value: 0,
                    pi_per_unit_price: 0,
                },
                pi_categories: ['Foreign', 'Local'],
                attachments:"",
                pidata:[],
                ship_modes:[],*/
            }
        },

        created() {
            this.piPreview();
        },
        methods:{
            piPreview(){
                let showUrl = this.url+'/merch/pi-copy-data/'+this.attributes.id;
                axios.get(showUrl)
                .then(response => {
                    console.log(response.data);
                    if(response.data.type === 'success'){
                        this.pi = response.data.pi;
                        this.pi_details = response.data.pi_details;
                        this.sales_contract = response.data.sales_contract;
                        setTimeout(() => this.dataLoading = false, 200);
                        
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            }

        },
    }
</script>
<style scoped>
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(45vh);
        overflow: auto;
    }
    .icon-input {
      position: relative;
    }
    .icon-input i {
      position: absolute;
      top: 0;
      right: 0px;
      width: 30px;
      height: 35px;
      background: #0796a5;
      display: flex;
      justify-content: center;
      align-items: center;
      border-radius: 0 6px 6px 0;
      color: white;
    }
    .modal-content{
        position:relative;
    }
    .modal-header{
        position: fixed;
        top: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }
    .modal-body{
        padding-top: 0px;
        margin-top: 60px;
        height: 100%;
        overflow: scroll;
    }
    .modal-footer{
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }

    .sticky-heading{
        position: sticky;
        top:62px;
        z-index: 999;
        background: #f0f0f0;
        box-shadow: 0 0.5px 1px 0px rgba(0,0,0,0.2);

    }
    .has-float-label label, .has-float-label > span
    {
        z-index: 0 !important;
    }
    .disable-color::after{
        background-color: #c8c8c8;
    }
</style>
