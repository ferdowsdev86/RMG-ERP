<template>
        <div class="row">
            <div class="col-sm-5">

                <div class="panel panel-info">
         <v-app>
                        <v-main>
                            
                            <!-- <v-container> -->
                                <v-row>
                                    <v-col>
                                        <!-- <v-card> -->

                                            <div class="panel-heading">
                                                <v-card-title class="custom-header">
                                                   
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

                                                <template v-slot:header.category.category_name="{ header }">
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

 <template v-slot:item.name="{ item }">
    <a type="button" class='btn btn-xs btn-link' @click="report_item(item, tableData.indexOf(item))" >{{item.name}}</a>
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
                                
                            </div>
                            <!-- export button -->
                    </v-app>
                </div>
            </div>
            <div class="col-sm-7 text-center">
                <div class="panel panel-info p-2">

  <v-row>

 <v-col>
 <input type="checkbox" id="checkbox" v-model="checked" value="MBM" />
<label for="checkbox">MBM</label>
 </v-col>
 <v-col>
<input type="checkbox" id="checkbox" v-model="checked" value="CEIL" />
<label for="checkbox">CEIL</label>
 </v-col>
 <v-col>
<input type="checkbox" id="checkbox" v-model="checked" value="AQL" />
<label for="checkbox">AQL</label>
 </v-col>
 <v-col>
<input type="checkbox" id="checkbox" v-model="checked" value="MFW" />
<label for="checkbox">MFW</label>
 </v-col>
 <v-col>
<input type="checkbox" id="checkbox" v-model="checked"  value="CEW" />
<label for="checkbox">CEW</label>
 </v-col>
 <v-col>
<input type="checkbox" id="checkbox" v-model="checked" value="FCL" />
<label for="checkbox">FCL</label>
 </v-col>
         </v-row>


 <v-row>
    <v-col>

<table class="table">
  <thead>
    <tr>
     
      <th scope="col">Unit</th>
      <th scope="col">Item</th>
      <th scope="col">Status</th>
    </tr>
  </thead>
  <tbody>
    <tr  v-for="selectMaster in selectMaster1" :key="selectMaster.id">
      <td>{{selectMaster.unit}}</td>
      <td>{{selectMaster.item}}</td>
      <td  v-if="selectMaster.status == 1" > <a type="button" class='btn btn-xs btn-success' @click="moreInformation(selectMaster.id, selectMaster)" >Active</a></td>
      <td  v-if="selectMaster.status == 0" ><a type="button" class='btn btn-xs btn-danger' @click="moreInformation(selectMaster.id, selectMaster)" >Inactive</a></td>
    </tr>
  
  </tbody>
</table>
</v-col>
 </v-row>      
                </div>

            </div>
			
			<div class="col-12">
                <div class="panel panel-info">


                    <v-row>
    <v-col>

<table class="table" id="print">
  <thead>
    <tr>
     
      <th scope="col">Unit</th>
      <th scope="col">Item</th>
      <th scope="col">Renewal Date</th>
       <th scope="col">Expiry_date</th>
       <th scope="col">Remarks</th>
        <th scope="col">Status</th>

    </tr>
  </thead>
  <tbody>
    <tr  v-for="moreInfo in moreInfo1" :key="moreInfo.id">
      <td>{{moreInfo.unit}}</td>
      <td>{{moreInfo.item}}</td>
      <td>{{moreInfo.renewal_date}}</td>
      <td>{{moreInfo.expiry_date}}</td>
      <td>{{moreInfo.remarks}}</td>
      <td  v-if="moreInfo.status == 1" > <a type="button" class='btn btn-xs btn-success' @click="moreInformation2(moreInfo.id, moreInfo)" >Active</a></td>
      <td  v-if="moreInfo.status == 0" ><a type="button" class='btn btn-xs btn-danger' @click="moreInformation2(moreInfo.id, moreInfo)" >Inactive</a></td>
    </tr>
  
  </tbody>
</table>
</v-col>



 </v-row>

<v-row>
 <div class="col text-end">
    <a type="button"  class='btn btn-xs btn-success'>Print</a>

</div>
</v-row>


                
                </div>
            
              

            

            </div>
        </div>
</template>
<script>
export default {
    name: "itemList",
    data() {
        return {
            checked:[],
            moreInfo1:[],
            selectMaster1:[],
            dataChecker:[],
            dataInfor:[],
            status: 'not_accepted',
            filterNameInput: '',
            filterCategoryInput: '',
            filterRemarksInput: '',
            dialogDelete: false,
            dialog: false,
            fields:{
               unit:[],
                item_name:""
            },
            fieldsEdit:{
                id: "",
                name:"",
                category:"",
                remarks:""
            },
            search:"",
            headers: [
                { text: 'Category', value: 'sub_category.category.category_name', align: 'center', width: '23%',filterable: true ,divider: true},
                { text: 'Sub Category', value: 'sub_category.sub_category_name', align: 'center', width: '20%',filterable: true ,divider: true},
                { text: 'Item', value: 'name', align: 'center', width: '20%',filterable: true ,divider: true},
            ],
			
	
            tableData:[]
        };
    },
     props: ['itemlist'],

    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            //this.tableData = this.subcategory;
            this.tableData= this.itemlist;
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

        report_item(data, k){

          
             this.fields.unit = this.checked,
             this.fields.item_name = data.name,
         
    axios.post('mbmUnit', this.fields)
                       .then(response => {
                       console.log(response.data);
                         this.selectMaster1= response.data;

                        if(response.data.type === 'success'){
                            this.filteredData.unshift(response.data.value)
                            this.fields={
                                unit:[],
                                item_name:"",
                            };

                        }
                       
                    })


        },
        moreInformation(k,data){

//this.moreInfo = data;

this.moreInfo1.push(data); 


          //  alert('hi');
           console.log(this.moreInfo1);
        },
        editSubCategory(){

        },
        filterName(item) {
            return item.name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterCategory(item) {
            return item.category.category_name?.toLowerCase().includes(this.filterCategoryInput.toLowerCase());
        },
        filterRemarks(item) {
            return item.description?.toLowerCase().includes(this.filterRemarksInput.toLowerCase());
        },
        save(){
            console.log(this.fields);
            try{
                axios.post('compliance-subCategory', this.fields)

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
            this.fieldsEdit.sub_category_name = data.sub_category_name;
            this.fieldsEdit.category = data.category_id;
            this.fieldsEdit.remarks = data.remarks;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update(){
            try{
                axios.patch('/compliance-subCategory/'+this.fieldsEdit.id, this.fieldsEdit)

                .then(response => {
                    // console.log(response.data);
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            // console.log(this.filteredData[k]);
                            this.filteredData[k].name = response.data.value.name;
                            this.filteredData[k].category.category_name = response.data.value.category.category_name;
                            this.filteredData[k].description = response.data.value.description;
                            this.fieldsEdit={
                                id: "",
                                name:"",
                                category:"",
                                remarks:""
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
                axios.delete('/compliance-subCategory/'+this.fieldsEdit.id)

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
