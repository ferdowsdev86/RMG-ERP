<template>
            <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Bank Account Type</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="bank_account_type" name="prd_type_name" placeholder="Enter Bank Account type" class="form-control" v-model="fields.acc_type_name" autocomplete="off" required/>
                                  <label for="bank_account_type" > Bank Account Type </label>
                                </div>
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
            <div class="col-sm-8">
                <div class="panel panel-info">
                    <div class="panel-body table-responsive"  style="margin-bottom: 5px;">
                        
                        <v-app>
                            <v-main>
                                <v-container>
                                        <v-row>
                                            <v-col>
                                                <v-card>
                                                    <v-card-title class="custom-header table-info">
                                                    Bank Account Type
                                                    <v-spacer></v-spacer>
                                                    <v-text-field
                                                        v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                    ></v-text-field>
                                                    </v-card-title>
                                                    <v-data-table
                                                        :headers="headers"
                                                        :items="bank_account"
                                                        :items-per-page="10"
                                                        :search="search"
                                                        class="elevation-1"
                                                    >
                                                    <template #item.index="{ item }">
                                                        {{ bank_account.indexOf(item) +1 }}
                                                    </template>
                                                    <template v-slot:item.actions="{ item }">

                                                        <v-icon  style="color:#089bab"
                                                            small
                                                            @click="deleteCountry(item)"
                                                        >
                                                            mdi-delete
                                                        </v-icon>
                                                    </template>
                                                    </v-data-table>
                                                </v-card>
                                            </v-col>
                                            
                                        </v-row>
                                        
                                </v-container>
                            </v-main>
                        </v-app>



                    </div>
                    
                </div>
            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "BankType",
    data() {
        return {
            fields:{
                acc_type_name:""
            },
            search:"",
            headers: [
                {
                    text: '#',
                    align: 'center',
                    sortable: false,
                    value: 'index',
                    width: '20%',
                    divider: true,
                    class: 'custom-header'

                },
                { text: 'Name', value: 'acc_type_name',width: '60%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '20%', sortable: false ,divider: true},
                
                
                
            ],
            bank_account:[]
        };
    },
    props: ['bank'],
    mounted() {
        // console.log(this.bank);
    },
    created() {
            this.bank_account = this.bank;
            console.log(this.bank_account);

        },
    methods: {
       save(){
            

            try{
                axios.post('/commercial/setup/bank_account_type', this.fields)
               
                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            this.bank.unshift(response.data.value)
                            this.fields={
                                acc_type_name:""
                            };
                            
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteTel(id){
            try{
                axios.delete(`/api/tel/${id}`)
                .then(res=>this.fetchAll())
            }catch(e){
                console.log(e)
            }
        }

    }
};
</script>

<style>
.v-application--wrap{
    min-height: 0vh !important;
}
.custom-header{
    font-weight: bold !important;
    
}
</style>