<template>
        <div class="row">
            <div class="col-sm-12">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Recieve Item</h6>
                    </div>
                    <div class="panel-body">
                            <div class='row'>
                                    <div class='col-sm-12 table-wrapper-scroll-y table-custom-scrollbar'>
                                        <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
                                            <thead>
                                                <tr class="text-center active">
                                                    <th rowspan="2" width="2%" ></th>
                                                    <th rowspan="2" width="15" class="vertical-align">SL</th>
                                                    <th rowspan="2" width="150" class="vertical-align">Item </th>
                                                    <th rowspan="2" width="150" class="vertical-align">Item Description</th>
                                                    <th rowspan="2" width="100" class="vertical-align">Invoice No</th>                                                    
                                                    <th rowspan="2" width="100" class="vertical-align">Rack No</th>
                                                    <th rowspan="2" width="130" class="vertical-align">UOM</th>
                                                    <th rowspan="2" width="80" class="vertical-align">Qty</th>
                                                    <th rowspan="2" width="80" class="vertical-align">Price</th>
                                                </tr>
                                                
                                            </thead>
                                           
                                            <tbody class="xyz-body">
                                                    <tr v-for="(invoice_product, k) in invoice_products" :key="k" class="text-center active">
                                                        <td><button class="btn btn-success" @click="addRow">+</button></td>
                                                        <td>{{}}</td>
                                                        <td><input type="text" class="form-control"></td>
                                                        <td><input type="text" class="form-control"></td>
                                                        <td><input type="text" class="form-control"></td>
                                                        <td><input type="text" class="form-control"></td>
                                                        <td><input type="text" class="form-control"></td>
                                                        <td><input type="text" class="form-control"></td>
                                                        <td><input type="text" class="form-control"></td>
                                                    </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            
                            <div class="form-group">
                                <button class="btn btn-outline-success" @click="save" >
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>                                 
                        
                    </div>
                </div>
            </div>
            
        </div><!-- /.page-content -->
</template>
<script>
export default {
    name: "StoreIssue",
    data() {
        return {
            fields:{
                name:"",
                sub_category:"",
                description:"",
                item_code:""
            },
        };
    },
     props: ['sub_category'],
    
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            //this.bank_account = this.bank;
            // console.log(this.bank_account);

        },
    
   
   
    methods: {
        
        save(){
            
            try{
                axios.post('/store/setup/item', this.fields)
               
                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            //this.filteredData.unshift(response.data.value)
                            this.fields={
                                name:"",
                                sub_category:"",
                                description:"",
                                item_code:""
                            };
                            
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        addRow(){

        }
        
    }
};
</script>


<style>


</style>