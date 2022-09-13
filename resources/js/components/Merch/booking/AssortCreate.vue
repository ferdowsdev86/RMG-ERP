<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div v-if="dataLoading" class="animationLoading">
                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                    <bookingDetails v-else :getdata="getdata" :summary="summary" :fields="fields" :suppliers="suppliers"></bookingDetails>
                </div>
            </div>
        </div>
        
    </div>
</template>
<script>
    import moment from 'moment'
    import bookingDetails from './BookingDetails.vue';
    
    export default {
        name: "Assort-Booking-Create",
        components: {
            bookingDetails
        },
        props:['attributes'],
        data() {
            return {
                url: window.location.origin,
                dataLoading: true,
                getdata:[],
                summary:{},
                fields: {},
                suppliers: []
            }
        },
 
        computed:{
            
        },
        created() {
            
        },
        methods:{
            loadPreview(){
                axios.post(this.url+'/merch/order-assort-booking-report', this.fields)
                .then(response => {
                    if(response.data.type === 'success'){
                        this.getdata = response.data.value;
                        this.summary = response.data.summary.item;
                        this.dataLoading = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error)
                })
            }
        },
        mounted(){
            this.fields = this.attributes.fields;
            this.loadPreview();
        }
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
