<template>
        <div class="row">
            <!-- <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Bank Account Type</h6>
                    </div>
                    
                </div>
            </div> -->
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Import Payable list</h6>
                    </div>    
                    <v-app>
                            <v-main>
                                <!-- <v-container> -->
                                <v-row>
                                    <v-col>
                                        <!-- <v-card> -->
                                            
                                           <table class="table table-bordered">
                                               <thead>
                                                   <tr>
                                                       <th>S.l</th>
                                                       <th>Fno</th>
                                                       <th>Import L/C Number</th>
                                                       <th>Supplier</th>
                                                       <th>Value</th>
                                                       <th>Item</th>
                                                       <th>Fab Qty</th>
                                                       <th>Invno</th>
                                                       <th>Pkg</th>
                                                       <th>Ship Date</th>
                                                       <th>F/Acv.dt</th>
                                                       <th>MOD</th>
                                                       <th>Acpt Date</th>
                                                       <th>UP</th>
                                                       <th>Due Date</th>
                                                    </tr>
                                               </thead>
                                               <thead>
                                                   <tr v-for='item, k in data'>
                                               <th>{{ k++ }}</th>
                                               <th>{{item.fno}}</th>
                                               <th>{{item.ilc_nbr}}</th>
                                               <th>{{item.supplier}}</th>
                                               <th>{{item.value}}</th>
                                               <th>{{item.item}}</th>
                                               <th>{{item.fab_qty}}</th>
                                               <th> </th>
                                               <th>{{item.pkg}}</th>
                                               <th>{{item.ship_date}}</th>
                                               <th>{{item.f_rcv}}</th>
                                               <th>{{item.s_mode}}</th>
                                               <th>{{item.acept_date}}</th>
                                               <th></th>    
                                               <th>{{item.due_date}}</th>    
                                                   </tr>
                                               </thead>
                                           </table>
                                            
                                        <!-- </v-card> -->
                                    </v-col>
                                    
                                </v-row> 
                                <!-- </v-container> -->
                            </v-main>

                    </v-app>

                    
                    
                </div>

                
            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "ImportDueDate",
    data() {
        return {
            sl:0,
            data:[]
        };
    },
    props: ['dbdata'],
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            this.data = this.dbdata;
             // console.log(this.data);

        },
    computed: {
    
    },
   
   
    methods: {
        

    }
};
</script>

<style>

/* .table-footer-prepend {

  margin-top: -10%;
  height: 58px;
  margin-left: 2% !important; 
} */

/* .v-btn{
    min-width: 0px !important;
   
   
} */
</style>