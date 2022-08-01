<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <ul class="nav nav-tabs" id="myTab-1" role="tablist">
                      <li class="nav-item">
                         <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Booking Number</a>
                      </li>
                      <li class="nav-item">
                         <a class="nav-link" id="filter-tab" data-toggle="tab" href="#filter" role="tab" aria-controls="filter" aria-selected="false">Advance Filter</a>
                      </li>
                   </ul>
                   <div class="tab-content" id="myTabContent-2">
                      <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                         <div class="row">
                            <div class="offset-3 col-4">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <input type="text" class="form-control" id="booking-no" v-model="fields.booking_no" placeholder="Search Booking Number" v-on:keyup.enter="bookingSearch" />
                                    <label  for="booking-no"> Booking No </label>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-success btn-md" @click="bookingSearch()"><i class="fa fa-search"></i> Search</button>
                            </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="filter" role="tabpanel" aria-labelledby="filter-tab">
                         <p>2Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                      </div>
                   </div>
                </div>
            </div>
        </div>
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                
            </div>
        </div>
        
    </div>
</template>
<script>
    import moment from 'moment'
    // import Report from './Report';
    
    export default {
        name: "PI-Create",
        data() {
            return {
                url: window.location.origin,
                fields: {
                    
                },
                errors: {}
            }
        },
        props:['attributes'],
        created() {
            
        },
        methods:{
            bookingSearch(){
                if(this.fields.booking_no.length > 0){
                    axios.get(this.url+'/merch/booking-place-info', {
                        params: {
                            type: 'no',
                            booking_no: this.fields.booking_no
                        }
                    })
                    .then(response => {
                        console.log(response.data)
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true;
                    })
                }
                
            }
        },
        mounted(){
            
        }
    }
</script>
