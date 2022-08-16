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
                                            Item List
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

                                            <template v-slot:header.sub_category_name="{ header }">
                                                {{ header.text }}
                                                <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="filterSubCategoryInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px">
                                                    <v-text-field
                                                    v-model="filterSubCategoryInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                    @click="filterSubCategoryInput = ''"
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
                                            <v-select v-model="fields.sub_category_id" :options="sub_categories" id="sub_category_id" label="sub_category_name" :reduce="sub_category=>sub_category.id" placeholder="Select Sub Category"></v-select>
                                            <label for="sub_category_id" >Sub Category</label>
                                            <small v-if="errors.sub_category_id" class="text-danger">{{ errors.sub_category_id[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <input type="text" id="name" class="form-control" v-model="fields.name" autocomplete="off" />
                                            <label for="name" >Item Name </label>
                                            <small v-if="errors.name" class="text-danger">{{ errors.name[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <input type="text" id="department" class="form-control" v-model="fields.department" autocomplete="off" />
                                            <label for="department" >Department </label>
                                            <small v-if="errors.department" class="text-danger">{{ errors.department[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="fields.is_approval" :options="is_approval" id="is_approval" label="value" :reduce="item=>item.key" placeholder="Select Please"></v-select>
                                            <label for="is_approval" >Is Approval?</label>
                                            <small v-if="errors.is_approval" class="text-danger">{{ errors.is_approval[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="fields.is_transaction" :options="is_transaction" id="is_transaction" label="value" :reduce="item=>item.key" placeholder="Select Please"></v-select>
                                            <label for="is_transaction" >Is Transactional?</label>
                                            <small v-if="errors.is_transaction" class="text-danger">{{ errors.is_transaction[0] }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12" v-if="fields.is_transaction === 2">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.dependencies" :options="items" multiple id="dependencies" label="name" :reduce="item=>item.id" placeholder="Select Please"></v-select>
                                            <label for="dependencies" >Dependencies</label>
                                            <small v-if="errors.dependencies" class="text-danger">{{ errors.dependencies[0] }}</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="form-group has-float-label">
                                            <textarea id="description" class="form-control" v-model="fields.description" autocomplete="off"></textarea>
                                            <label for="description" >Description</label>
                                            <small v-if="errors.description" class="text-danger">{{ errors.description[0] }}</small>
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
    name: "ComplianceItem",
    data() {
        return {
            filterItemNameInput: "",
            filterSubCategoryInput: "",
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields:{},
            search:"",
            headers: [
                { text: 'SL', align: 'center',sortable: false,value: 'index',divider: true,class: 'custom-header'},
                { text: 'Item', value: 'name', align: 'center',filterable: true ,divider: true},
                { text: 'Sub Category', value: 'sub_category_name', align: 'center', filterable: true ,divider: true},
                { text: 'Department', value: 'department', align: 'center', filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',align: 'center', sortable: false ,divider: true},
            ],
            tableData:[],
            items:[],
            sub_categories:[],
            errors:{},
            is_transaction:[{key:1,value:'Yes'},{key:2,value:'No'}],
            is_approval:[{key:1,value:'Yes'},{key:2,value:'No'}]
        };
    },
   props: ["attributes"],
    created() {
        this.tableData = this.attributes.item_list;
        this.sub_categories = this.attributes.sub_categories;
        this.item_list();
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (this.filterSubCategoryInput) {
                conditions.push(this.filterSubCategory);
            }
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
         filterSubCategory(item) {
            return item.sub_category.name
                ?.toLowerCase()
                .includes(this.filterSubCategoryInput.toLowerCase());
        },
        filterItemName(item) {
            return item.item_name
                ?.toLowerCase()
                .includes(this.filterItemNameInput.toLowerCase());
        },
        item_list(){
            this.items = [];
            try{
                axios.get('/compliance-item-list')
                .then(response => {
                    this.items = response.data;
                })
            } catch (e){
                console.log(e);
            }
        },
        save(){
                // this.fields.alternative_name = this.tags
            try{
                axios.post('/compliance-item', this.fields)
                .then(response => {
                        if(response.data.status === true){
                            this.dialog = false;
                            this.filteredData.unshift(response.data.value);
                            this.item_list();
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
                sub_category_id:'', 
                name:'', 
                description:'',
                is_transaction:2,
                is_approval:2,
                dependencies:[],
                department:''
            };
            this.errors = {};
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Add New Item`;
        },
        editItem(data, k){
            this.fields = {
                id:'', 
                sub_category_id:'', 
                name:'', 
                description:'',
                is_transaction:2,
                is_approval:2,
                dependencies:[],
                department:''
            };
            this.errors = {};
            this.fields.id = data.id;
            this.fields.sub_category_id = parseInt(data.sub_category_id);
            this.fields.name= data.name;
            this.fields.description= data.description;
            this.fields.is_transaction= parseInt(data.is_transaction);
            this.fields.is_approval= parseInt(data.is_approval);
            this.fields.dependencies = data.dependencies;
            this.fields.department = data.department;
            this.fields.index = k;
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Edit ${data.name} Data`;
        },
        update(){

            try{
                axios.put('/compliance-item/'+this.fields.id, this.fields)
                .then(response => {
                    if(response.data.status === true){
                        var k = this.fields.index;
                        this.filteredData[k].name= response.data.value.name;
                        this.filteredData[k].sub_category_name = response.data.value.sub_category_name;
                        this.filteredData[k].description = response.data.value.description;
                        this.filteredData[k].dependencies = response.data.value.dependencies;
                        this.filteredData[k].is_transaction = response.data.value.is_transaction;
                        this.filteredData[k].is_approval = response.data.value.is_approval;
                        this.filteredData[k].department = response.data.value.department;
                        this.dialog = false;
                        this.item_list();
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
                axios.delete('/compliance-item/'+this.fields.id)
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