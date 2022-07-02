<template>
        <div class="row">
            <div class="col-sm-5">

                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Sub Category</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.category" :options="category" label="category_name" :reduce="category_name=>category_name.id" placeholder="Select Category">
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.category_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="category" > Category </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="sub_cat_name" placeholder="Enter Sub Category Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="sub_cat_name" > Sub Category Name </label>
                                </div>

                                <div class="form-group has-float-label">
                                  <input type="text" id="remarks" placeholder="Enter Remarks" class="form-control" v-model="fields.remarks" autocomplete="off"/>
                                  <label for="remarks" > Remarks </label>
                                </div>
                                <div class="">
                                    <label> &nbsp; </label>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                      <input type="radio" id="tag-basic" v-model="fields.tag" class="custom-control-input bg-primary" :value="'basic'" checked>
                                      <label class="custom-control-label" for="tag-basic"> Basic </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                      <input type="radio" id="tag-auxiliary" v-model="fields.tag" class="custom-control-input bg-primary" :value="'auxiliary'">
                                      <label class="custom-control-label" for="tag-auxiliary"> Auxiliary</label>
                                    </div>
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
            <div class="col-sm-7">
                <div class="panel panel-info">
                    <v-app>
                        <v-main>
                            <!-- <v-container> -->
                                <v-row>
                                    <v-col>
                                        <!-- <v-card> -->

                                            <div class="panel-heading">
                                                <v-card-title class="custom-header">
                                                    Sub Category List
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
                                                :items-per-page="5"
                                                :search="search"
                                                class="elevation-2"
                                                >

                                                <template v-slot:header.name="{ header }">
                                                    {{ header.text }}
                                                    <v-menu offset-y :close-on-content-click="false">
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterNameInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                        </v-btn>
                                                    </template>
                                                    <div style="background-color: white; width: 280px">
                                                        <v-text-field
                                                        v-model="filterNameInput"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                        ></v-text-field>
                                                        <v-btn
                                                        @click="filterNameInput = ''"
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn>
                                                    </div>
                                                    </v-menu>
                                                </template>

                                                <template v-slot:header.tag="{ header }">
                                                    {{ header.text }}
                                                    <v-menu offset-y :close-on-content-click="false">
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterCategoryInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                        </v-btn>
                                                    </template>
                                                    <div style="background-color: white; width: 280px">
                                                        <v-text-field
                                                        v-model="filterCategoryInput"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                        ></v-text-field>
                                                        <v-btn
                                                        @click="filterCategoryInput = ''"
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn>
                                                    </div>
                                                    </v-menu>
                                                </template>
                                                <template v-slot:header.description="{ header }">
                                                    {{ header.text }}
                                                    <v-menu offset-y :close-on-content-click="false">
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterRemarksInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                        </v-btn>
                                                    </template>
                                                    <div style="background-color: white; width: 200px">
                                                        <v-text-field
                                                        v-model="filterRemarksInput"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                        ></v-text-field>
                                                        <v-btn
                                                        @click="filterRemarksInput = ''"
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
                                                        <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editSubCategory(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                        <a  class='btn btn-xs btn-danger text-white' @click="deleteSubCategory(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                                </template>
                                                </v-data-table>
                                            </div>

                                        <!-- </v-card> -->
                                    </v-col>

                                </v-row>
                            <!-- </v-container> -->
                        </v-main>
                        <!-- export button -->
                            <div class="table-footer-prepend d-flex pl-2 align-center">
                                <!-- <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="#089bab"
                                            v-on="on"

                                        >

                                        <i class="las la-print"></i>
                                    </v-btn>
                                    </template>
                                    <span>Print</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="red"
                                            v-on="on"

                                        >

                                        <i class="fa fa-file-excel-o"></i>
                                    </v-btn>
                                    </template>
                                    <span>Excell</span>
                                </v-tooltip>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on }">

                                    <v-btn small
                                            class="ma-1"
                                            color="green"
                                            v-on="on"

                                        >


                                        <i class="las la-file-csv"></i>
                                    </v-btn>
                                    </template>
                                    <span>CSV</span>
                                </v-tooltip> -->
                            </div>
                            <!-- export button -->
                    </v-app>
                </div>
                <!-- edit-modal -->
                <v-row justify="center">
                    <v-dialog
                    v-model="dialog"
                    persistent
                    max-width="500px"
                    >

                    <v-card>

                        <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">Edit Sub Category Information</h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                        <v-container>
                            <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fieldsEdit.category" :options="category" label="category_name" :reduce="category_name=>category_name.id" placeholder="Select Category">
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.category_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="category" > Category </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="sub_cat_name" placeholder="Enter Sub Category Name" class="form-control" v-model="fieldsEdit.name" autocomplete="off" required/>
                                  <label for="sub_cat_name" > Sub Category Name </label>
                                </div>

                                <div class="form-group has-float-label">
                                  <input type="text" id="remarks" placeholder="Enter Remarks" class="form-control" v-model="fieldsEdit.remarks" autocomplete="off"/>
                                  <label for="remarks" > Remarks </label>
                                </div>
                                <div class="">
                                    <label> &nbsp; </label>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                      <input type="radio" id="update-tag-basic" v-model="fieldsEdit.tag" class="custom-control-input bg-primary" :value="'basic'" checked>
                                      <label class="custom-control-label" for="update-tag-basic"> Basic </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                      <input type="radio" id="update-tag-auxiliary" v-model="fieldsEdit.tag" class="custom-control-input bg-primary" :value="'auxiliary'">
                                      <label class="custom-control-label" for="update-tag-auxiliary"> Auxiliary</label>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                        <small class="required-indicator-color">*indicates required field</small>
                        </v-card-text>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="update()"
                        >
                            Update
                        </v-btn>
                        </v-card-actions>
                    </v-card>
                    </v-dialog>
                </v-row>
                <!-- edit-modal -->

                <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.name}}?</v-card-title>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- delete modal -->

            </div>
        </div><!-- /.page-content -->
</template>
<script>
export default {
    name: "SubCategory",
    data() {
        return {
            filterNameInput: '',
            filterCategoryInput: '',
            filterRemarksInput: '',
            dialogDelete: false,
            dialog: false,
            fields:{
                name:"",
                category:"1",
                remarks:"",
                tag: 'basic'
            },
            fieldsEdit:{
                id: "",
                name:"",
                category:"",
                remarks:"",
                tag: ''
            },
            search:"",
            headers: [
                {
                    text: 'SL',
                    align: 'center',
                    sortable: false,
                    value: 'index',
                    width: '7%',
                    divider: true,
                    class: 'custom-header'

                },
                { text: 'Category', value: 'tag', align: 'center', width: '23%',filterable: true ,divider: true},
                { text: 'Sub Category', value: 'name', align: 'center', width: '20%',filterable: true ,divider: true},
                { text: 'Remarks', value: 'description', align: 'center', width: '25%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '25%',align: 'center', sortable: false ,divider: true},



            ],
            tableData:[]
        };
    },
     props: ['category','subcategory'],

    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            this.tableData = this.subcategory;
    },
    computed: {
            filteredData() {

                let conditions = [];


                if (this.filterNameInput) {
                    conditions.push(this.filterName);
                }
                if (this.filterCategoryInput) {
                    conditions.push(this.filterCategory);
                }
                if (this.filterRemarksInput) {
                    conditions.push(this.filterRemarks);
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
        filterName(item) {
            return item.name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterCategory(item) {
            return item.tag?.toLowerCase().includes(this.filterCategoryInput.toLowerCase());
        },
        filterRemarks(item) {
            return item.description?.toLowerCase().includes(this.filterRemarksInput.toLowerCase());
        },
        save(){
            console.log(this.fields);
            try{
                axios.post('/store/setup/sub-category', this.fields)

                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            this.filteredData.unshift(response.data.value)
                            this.fields={
                                name:"",
                                category:"",
                                remarks:""
                            };

                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        editSubCategory(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.category = data.category_id;
            this.fieldsEdit.remarks = data.description;
            this.fieldsEdit.tag = data.tag;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update(){
            try{
                axios.patch('/store/setup/sub-category/'+this.fieldsEdit.id, this.fieldsEdit)

                .then(response => {
                    // console.log(response.data);
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            // console.log(this.filteredData[k]);
                            this.filteredData[k].name = response.data.value.name;
                            this.filteredData[k].category.category_name = response.data.value.category.category_name;
                            this.filteredData[k].description = response.data.value.description;
                            this.filteredData[k].tag = response.data.value.tag;
                            this.fieldsEdit={
                                id: "",
                                name:"",
                                category:"",
                                remarks:"",
                                tag:""
                            };
                            this.dialog = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteSubCategory(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.index = k;
        },


        deleteConfirm(){
            try{
                axios.delete('/store/setup/sub-category/'+this.fieldsEdit.id)

                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            this.filteredData.splice(k, 1);
                             this.dialogDelete = false;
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
