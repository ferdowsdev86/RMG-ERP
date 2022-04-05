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
                                                    <th rowspan="2" width="2%" ><button class="btn btn-xs btn-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button></th>
                                                    <th rowspan="2" width="15" class="vertical-align">SL</th>
                                                    <th rowspan="2" width="150" class="vertical-align">Item </th>
                                                    <th rowspan="2" width="150" class="vertical-align">Item Description</th>
                                                    <th rowspan="2" width="100" class="vertical-align">Invoice No</th>                                                    
                                                    <th rowspan="2" width="100" class="vertical-align">Rack No</th>
                                                    <th rowspan="2" width="130" class="vertical-align">UOM</th>
                                                    <th rowspan="2" width="80" class="vertical-align">Qty</th>
                                                    <th rowspan="2" width="80" class="vertical-align">Price</th>
                                                    <th rowspan="2" width="80" class="vertical-align">value</th>
                                                </tr>
                                                
                                            </thead>
                                           
                                            <tbody class="xyz-body">
                                                    <tr v-for="(store_recieve, k) in store_recieves" :key="k" class="text-center active">
                                                        <td><button class="btn btn-xs btn-danger" @click="removeRow(k, store_recieve)"><i class="ace-icon fa fa-minus"></i></button></td>
                                                        <td>{{k+1}}</td>
                                                        <!-- <td><input type="text" class="form-control" v-model="store_recieve.name"></td> -->
                                                        <td><div>
                                                            <input type="text"  v-model="store_recieve.name" @keyup="getData()" autocomplete="off" class="form-control" />
                                                            <div class="panel-footer" v-if="search_data.length">
                                                                <ul class="list-group">
                                                                <a href="#" class="list-group-item" v-for="data1 in search_data" @click="getName(data1.item_name)">{{ data1.item_name }}</a>
                                                                </ul>
                                                            </div>
                                                            </div>
                                                        </td>
                                                        <td><input type="text" class="form-control" v-model="store_recieve.description"></td>
                                                        <td><input type="text" class="form-control" v-model="store_recieve.invoice_no"></td>
                                                        <td><input type="text" class="form-control" v-model="store_recieve.rack_no"></td>
                                                        <td><input type="text" class="form-control" v-model="store_recieve.uom"></td>
                                                        
                                                        <td><input type="text" class="form-control" v-model="store_recieve.qty"></td>
                                                        <td><input type="text" class="form-control" v-model="store_recieve.price"></td>
                                                        <td><input type="text" class="form-control" v-model="store_recieve.value" readonly disabled></td>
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
    name: "StoreRecieve",
    data() {
        return {
            fields:{
                name:"",
                sub_category:"",
                description:"",
                item_code:""
            },
            store_recieves: [{
                name: "",
                description: "",
                invoice_no: "",
                rack_no: "",
                uom: "",
                qty:"",
                price:"",
                value:""
            }],
            search_data:[]
        };
    },
     props: ['sub_category','items'],
    
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            
            // console.log(this.search_data);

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
        addRow() {
            this.store_recieves.push({
                name: "",
                description: "",
                invoice_no: "",
                rack_no: "",
                uom: "",
                qty:"",
                price:"",
                value:""
            });
        },
        removeRow(index, store_recieve) {
            var idx = this.store_recieves.indexOf(store_recieve);
            // console.log(idx, index);
            if (idx > -1) {
                this.store_recieves.splice(idx, 1);
            }
        },
        getData:function(){
        this.search_data = this.items;
        console.log(this.search_data)
      },
      getName:function(name){
        this.store_recieves.name = name;
        console.log(this.store_recieves.name)
        this.search_data = [];
      }
        
        
    }
};
</script>


<style>


</style>