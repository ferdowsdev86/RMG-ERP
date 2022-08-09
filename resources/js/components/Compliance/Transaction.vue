<template>
    <div class="row">
        
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                    <div class="panel-heading">
                                        <v-card-title class="custom-header">
                                            Transaction List
                                            <v-spacer></v-spacer>
                                            <v-text-field class="search-modify"
                                                v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                            ></v-text-field>
                                        </v-card-title>
                                    </div>

                                    <div class="panel-body ">

                                        <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :items-per-page="15"
                                        :search="search"
                                        class="elevation-2"
                                        >

                                            <template v-slot:header.name="{ header }">
                                                {{ header.text }}
                                                <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="filterItemNameInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px">
                                                    <v-text-field
                                                    v-model="filterItemNameInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                    @click="filterItemNameInput = ''"
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn>
                                                </div>
                                                </v-menu>
                                            </template>

                                            <template #item.index="{ item }">
                                                {{ tableData.indexOf(item) +1 }}
                                            </template>
                                            <template v-slot:item.actions="{ item }">
                                                    <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editItem(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                    <a  class='btn btn-xs btn-danger text-white' @click="deleteItem(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                            </template>
                                        </v-data-table>
                                    </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ modalTitle }}</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row pt-3">
                                   <div class="col-md-12">
                                    <div class="form-group has-required has-float-label">
                                        <v-select
                                        v-model="fields.unit"
                                        :options="units"
                                        label="hr_unit_short_name"
                                        :reduce="
                                            (hr_unit_short_name) =>
                                            hr_unit_short_name.hr_unit_short_name
                                        "
                                        placeholder="Select Unit"
                                        >
                                        <template slot="option.id" slot-scope="option">
                                            <div style="display: flex; align-items: baseline">
                                            <p>
                                                {{ option.hr_unit_short_name }}
                                            </p>
                                            </div>
                                        </template>
                                        </v-select>
                                        <label for="unit"> Unit </label>
                                        <small v-if="errors.unit" class="text-danger">{{ errors.unit[0] }}</small>
                                    </div>
                                   </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="fields.item_id" :options="items" id="item_id" label="name" :reduce="item=>item.id" placeholder="Select Please"></v-select>
                                            <label for="item_id" >Paying For</label>
                                            <small v-if="errors.item_id" class="text-danger">{{ errors.item_id[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="fields.transaction_item_id" :options="transactional_items" id="transaction_item_id" label="name" :reduce="item=>item.id" placeholder="Select Please"></v-select>
                                            <label for="transaction_item_id" >Payable Item</label>
                                            <small v-if="errors.transaction_item_id" class="text-danger">{{ errors.transaction_item_id[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <input type="text" id="paid_amount" class="form-control" v-model="fields.paid_amount" autocomplete="off" />
                                            <label for="paid_amount" >Paid Amount</label>
                                            <small v-if="errors.paid_amount" class="text-danger">{{ errors.paid_amount[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <input type="date" id="paid_date" class="form-control" v-model="fields.paid_date" autocomplete="off" />
                                            <label for="paid_date" >Paid Date</label>
                                            <small v-if="errors.paid_date" class="text-danger">{{ errors.paid_date[0] }}</small>
                                        </div>
                                    </div>

                                   
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false">Close</button> 
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- edit-modal -->
        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"><h6 class="delete_title">Are you sure you want to delete {{ modalTitle }}?</h6></v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <button text @click="dialogDelete = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                <button text @click="deleteConfirm" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
    </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "ItemTransaction",
    data() {
        return {
            filterItemNameInput: "",
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields:{
                unit:'',
                item_id:'',
                transaction_item_id:'',
                paid_amount:'',
                paid_date:''
            },
            search:"",
            headers: [
                 { text: 'SL', align: 'center',sortable: false,value: 'index',divider: true,class: 'custom-header'},
                { text: 'Unit', value: 'unit', align: 'center',filterable: true ,divider: true},
                { text: 'Paid For', value: 'name', align: 'center',filterable: true ,divider: true},
                { text: 'Paid Item', value: 'transaction_name', align: 'center',filterable: true ,divider: true},
                { text: 'Paid Amount', value: 'paid_amount', align: 'right', filterable: true ,divider: true},
                { text: 'Paid Date', value: 'paid_date', align: 'center', filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',align: 'center', sortable: false ,divider: true},
            ],
            tableData:[],
            items:[],
            transactional_items:[],
            units:[],
            sub_categories:[],
            errors:{},
            is_transaction:[{key:1,value:'Yes'},{key:2,value:'No'}]
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.transactions;
        this.items = this.attributes.items;
        this.transactional_items = this.attributes.transactional_items;
        this.fields.paid_date = this.attributes.date;
        this.units = this.attributes.units;
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (this.filterItemNameInput) {
                conditions.push(this.filterItemName);
            }
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    })
                })
            }
            return this.tableData;
        }
    },

    methods: {
        filterItemName(item) {
            return item.name
                ?.toLowerCase()
                .includes(this.filterItemNameInput.toLowerCase());
        },

        save(){
                // this.fields.alternative_name = this.tags
            try{
                axios.post('/compliance-item-transaction', this.fields)
                .then(response => {
                        if(response.data.status === true){
                            this.dialog = false;
                            this.filteredData.unshift(response.data.value);
                        }else{
                            this.errors = response.data.errors;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                console.log(e);
            }
        },
        addItem(){
            this.fields = {
                id:'', 
                unit:'',
                item_id:'',
                transaction_item_id:'',
                paid_amount:'',
                paid_date:this.attributes.date
            };
            this.errors = {};
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Add New Transaction`;
        },
        editItem(data, k){
            this.fields = {
                id:'', 
                unit:'',
                item_id:'',
                transaction_item_id:'',
                paid_amount:'',
                paid_date:''
            };
            this.errors = {};
            this.fields.id = data.id;
            this.fields.item_id = parseInt(data.item_id);
            this.fields.transaction_item_id = parseInt(data.transaction_item_id);
            this.fields.unit= data.unit;
            this.fields.paid_amount= data.paid_amount;
            this.fields.paid_date= data.paid_date;
            this.fields.index = k;
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Edit ${data.name} Transaction Data`;
        },
        update(){

            try{
                axios.put('/compliance-item-transaction/'+this.fields.id, this.fields)
                .then(response => {
                    if(response.data.status === true){
                        var k = this.fields.index;
                        this.filteredData[k].item_id= response.data.value.item_id;
                        this.filteredData[k].unit= response.data.value.unit;
                        this.filteredData[k].name= response.data.value.name;
                        this.filteredData[k].transaction_name= response.data.value.transaction_name;
                        this.filteredData[k].paid_amount = response.data.value.paid_amount;
                        this.filteredData[k].paid_date = response.data.value.paid_date;
                        this.dialog = false;
                    }
                    $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                })
            } catch (e){
                console.log(e)
            }
        },
        deleteItem(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.modalTitle = data.name;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/compliance-item-transaction/'+this.fields.id)
                .then(response => {
                        if(response.data.status === true){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                console.log(e)
            }
        },

    }
};
</script>

<style scoped>
.form-control{
    height: 40px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
</style>