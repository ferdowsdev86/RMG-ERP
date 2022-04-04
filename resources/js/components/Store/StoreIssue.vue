<template>
        <div class="row">
            <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Item</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                
                                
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
                descriptin:"",
                description:"",
                item_code:""
            },
            store_recieve: [{
                name: "",
                description: "",
                invoice_no: "",
                rack_no: "",
                uom: "",
                qty:"",
                price:""
            }]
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
        }
        
    }
};
</script>


<style>


</style>