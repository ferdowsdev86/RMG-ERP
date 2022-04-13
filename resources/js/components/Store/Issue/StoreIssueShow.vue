<template>
        <div class="row">
            
            <div class="col-sm-12">
                <div class="panel">
                <div class="panel-body">

                    <div id="printExcell" class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="panel panel-info">
                                        <div class="panel-heading" style="border:1px solid #d9d9d9;border-radius:5px;">
                                            <h4 class="text-center">
                                                Store Issue Information
                                            </h4>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <br>

                            <div class="row">

                                <div class="col-md-12">
    
                                    <div class="" style="border:1px solid #d9d9d9;border-radius:5px;">

                                        <table class="table custom-font-table" width="50%" cellpadding="0"
                                            cellspacing="0" border="0">
                                            <tr>
                                                <th>Issue No</th>
                                                <td>{{tableData.issue_no}}</td>
                                                <th>Issue Date</th>
                                                <td>{{tableData.issue_date}}</td>
                                            </tr>
                                            <tr>
                                                <th>Unit</th>
                                                <td>{{tableData.unit_name}}</td>
                                                <th>Department</th>
                                                <td>{{tableData.department_name}}</td>
                                            </tr>
                                        </table>

                                    </div>


                                </div> <!-- end col-md-9 -->

                            </div>






                        </div> <!-- end row -->
                    </div>
                    <div class="row">
                        <div class="col-md-12">

                            <!-- Basic Information -->
                            <div class="panel panel-default printArea ">

                                <div class="panel-collapse " style="">
                                    <div class=" table-responsive">

                                        <div id="" style="border-radius:5px; width: 100%;">
                                            <table class="custom-font-table table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>SL No</th>
                                                        <th>Item</th>
                                                        <th>Rack Name</th>
                                                        <th>UOM</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Value</th>
                                                    </tr>
                                                </thead>
                                                <tbody>                                                                                                                                                            
                                                        <tr v-if="table_length < 1">
                                                            <td colspan="7">
                                                                <h4 class="text-center">No Data Found</h4>
                                                            </td>
                                                        </tr>                                                  
                                                        <tr v-for="(data, k) in items" :key="k" v-else>
                                                            <td>{{items.indexOf(data)+1}}</td>
                                                            <td>{{data.item_name}}</td>
                                                            <td>{{data.rack_name}}</td>
                                                            <td>{{data.uom_name}}</td>
                                                            <td>{{data.qty}}</td>
                                                            <td>{{data.price}}</td>
                                                            <td>{{data.qty * data.price}}</td>   
                                                        </tr> 

                                                        <tr>
                                                            <td class="text-right" colspan="6">Total</td>
                                                            <td >{{this.fields.total}}</td>
                                                        </tr>                                                  
                                                </tbody>
                                            </table>
                                        </div><!-- /.col -->

                                    </div>
                                </div>
                            </div>

                            <!-- Advance Information -->



                        </div> <!-- END col md 12 -->


                    </div><!-- end row -->

                </div> <!-- panel body  -->
            </div><!-- panel  -->

                
            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "StoreIssueShow",
    data() {
        return {
            fields:{
                total: 0
            },
            table_length:'',
            tableData:"",
            items:[]
        };
    },
    props: ['dbdata'],
    mounted() {
        // console.log(this.dbdata);
    },
    created() {
            this.tableData = this.dbdata;
            this.table_length = this.tableData.details.length;
            this.items = this.tableData.details;
            
            // calculate total
            let total = 0;
            $.each(this.items, function(index, val){
                if(val.value !== ''){
                    total += val.qty * val.price;
                }
            });

            this.fields.total = total;
        },
    computed: {
        
        
    },
    methods: {
    }
};
</script>