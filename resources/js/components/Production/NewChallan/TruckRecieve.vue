<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="col-md-12 text-right">
              
            </div>
            <v-app>
                <v-main>
                    <v-row>
                        <v-col>
                            <div class="panel-heading">
                                <v-card-title class="custom-header" style="font-size: 17px !important;">
                                    Truck Recieve List
                                    <v-spacer></v-spacer>
                                    <v-text-field
                                        class="search-modify"
                                        v-model="search"
                                        append-icon="mdi-magnify"
                                        label="Search"
                                        single-line
                                        hide-details
                                    ></v-text-field>
                                </v-card-title>
                            </div>

                               
                            <div class="panel-body approval-panel-body mobile-view" style="display:none"  >
                                                <table class="table table-bordered text-center" style="width:100%; display: table;">
                                                <thead>
                                                    <tr>
                                                    <th scope="col" style="width: 5%;">SL</th>
                                                    <th scope="col" style="width: 20%;">Challan NO</th>
                                                    <th scope="col" style="width: 20%;">Truck NO</th>
                                                    <th scope="col" style="width: 20%;">Unit</th>
                                                    <th scope="col" style="width: 35%;">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                    <tr 
                                                    v-for="(data, k) in resultMobileViewData" :key="k"
                                                    >
                                                    <th >{{k + 1}}</th>
                                                    <td>{{data.challan_no}}</td>
                                                    <td>{{data.vehicle_no}}</td>
                                                    <td>{{data.hr_unit_short_name}}</td>
                                                    <td> 
                                                     <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="view(data.aid)"><i class="ace-icon fa fa-eye"></i></a>
                                                     <a v-if="data.truck_unload_date == null" class='btn btn-xs btn-success text-white' @click="unloadingDate(data, tableData.indexOf(data))"><i class="fa fa-check-square-o"></i></a>
                                                     <a v-if="data.truck_unload_date != null" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Process Completed" class='btn btn-xs btn-link text-white' ><i class="las la-check-circle text-green " style="font-size: 19px !important;"></i></a>
                                                    
                                                    </td>
                                                    </tr>
                                                </tbody>
                                                </table>
                                                  
                                                </div>
                
                                <div class="panel-body web-view">
                                <v-data-table
                                    :headers="headers"
                                    :items="filteredData"
                                    :items-per-page="5"
                                    :search="search"
                                    class="elevation-2"
                                >
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                

                                    <!-- <template v-slot:item.actions="{ item }">
                                        <div class="btn-group">
                                            <a
                                                type="button"
                                                class="action-btn dropdown-toggle"
                                                data-toggle="dropdown"
                                                aria-haspopup="true"
                                                aria-expanded="false"
                                                title="Action"
                                            >
                                                <i
                                                    class="las la-cog action-icon-group"
                                                ></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="view(item.id)"
                                                    ><i
                                                        class="ace-icon fa fa-eye bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >View</span
                                                    >
                                                </a>
                                                <a
                                                    type="button"
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="edit(item.id)"
                                                    ><i
                                                        class="ace-icon fa fa-pencil bigger-120"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Edit</span
                                                    >
                                                </a>
                                                <a
                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="
                                                        deleteChallan(
                                                            item.id,
                                                            tableData.indexOf(
                                                                item
                                                            )
                                                        )
                                                    "
                                                    ><i
                                                        class="fa fa-trash text-danger"
                                                    ></i>
                                                    <span class="text-black"
                                                        >Delete</span
                                                    >
                                                </a>
                                            </div>
                                        </div>
                                    </template> -->
                                </v-data-table>
                            </div>
                        </v-col>
                    </v-row>
                </v-main>

                           <!-- Unload modal -->
                    <v-dialog v-model="dialogUnloadingDate" max-width="400px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center"  style=" font-size: 12px;" >Unloading Process Complete {{fields.challen_no}}?</v-card-title>
                        
                        
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn   class="btn btn-xs btn-danger text-white cancelButton"  style=" font-size: 12px!important; height: 29px!important;  min-width: 34px!important;" @click="dialogUnloadingDate = false">Cancel</v-btn>
                        <v-btn class="btn btn-xs btn-primary text-white confirmButton"  style="font-size: 12px!important; height: 29px!important;  min-width: 34px!important; " @click="confirmDate">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- Unload modal -->

                <!-- view modal -->
                          <v-dialog v-model="dialogView"  >
                    <v-card>

                        <v-card-title class="font-weight-bold text-center"  style=" font-size: 12px;" >
                <table class="table table-bordered text-center" style="width:100%; display: table;">
                                              
                                <tbody>
                                    <tr>
                                        <td style=" font-size: 6px; line-height: 0.7rem;">Challan NO :</td>
                                        <td style=" font-size: 6px; line-height: 0.7rem;">{{viewData.challen_no}}</td>
                                        <td style=" font-size: 6px; line-height: 0.7rem;">Vehicle No :</td>
                                        <td style=" font-size: 6px; line-height: 0.7rem;">{{viewData.vehicle_no}}</td>
                                        <td style=" font-size: 6px; line-height: 0.7rem;" >Unit :</td>
                                        <td style=" font-size: 6px; line-height: 0.7rem;">{{viewData.unit_id}}</td>
                                    </tr>

                                

                                    <tr>
                                    <td style=" font-size: 6px; line-height: 0.7rem;">Truck Unload <br>  Date :</td>
                                    <td style=" font-size: 6px; line-height: 0.7rem;">{{viewData.truck_unload_date}}</td>
                                    <td style=" font-size: 6px; line-height: 0.7rem;" >Transport name :</td>
                                    <td style=" font-size: 6px; line-height: 0.7rem;">{{viewData.transport_name}}</td>
                                    <td style=" font-size: 6px; line-height: 0.7rem;">Destination :</td>
                                    <td style=" font-size: 6px; line-height: 0.7rem;">{{viewData.destination}}</td>

                                    </tr>
                                </tbody>
                            </table>
                        </v-card-title>
                                            <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn   class="btn btn-xs btn-danger text-white cancelButton"  style=" font-size: 10px!important; height: 25px!important;  min-width: 30px!important;" @click="dialogView = false">Cancel</v-btn>
                       
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- view modal -->

             

          
                <!-- view -->
                <ViweModal
                    v-if="viewModal"
                    :data="viewData"
                    @hideModal="viewModal = false"
                />
                <!-- end view -->
                <!-- Create -->
                <CreateModal
                    v-if="createModal"
                    :data="createData"
                    @hideModal="createModal = false"
                />
                <!-- end Create -->
                <!-- edit -->
                <EditModal
                    v-if="editModal"
                    :data="editData"
                    @hideModal="editModal = false"
                />
                <!-- end edit -->
            </v-app>
        </div>

        
    </div>
</template>

<script>
import ViweModal from "./ViewTruckRecieve";
import CreateModal from "./Create";
import EditModal from "./Edit";

export default {
    name: "Challan_List",
    components: {
        ViweModal,
        CreateModal,
        EditModal,
    },
    data() {
        return {
            viewModal: false,
            viewData: {},
            createModal: false,
            createData: {},
            editModal: false,
            editData: {},
            dialogUnloadingDate: false,
            dialogView: false,
            filterPoNOInput: "",
            search: "",
            
            fields:{
                id: '',
                challen_no: '',
                truck_unload_date: ''
            },
            viewData:{
               
            },
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Challan NO",
                    value: "challan_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "hr_unit_short_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ship Mode",
                    value: "shipping_mode_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Challan Type",
                    value: "challan_type_name",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Destination",
                    value: "destination",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                     text: 'Actions', 
                     value: 'actions',
                    //  width: '5%',
                     align: 'center', 
                     sortable: false ,
                     divider: true
                },
            
               
            ],
            tableData: [],
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.tableData = this.data;
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (this.filterPoNOInput) {
                conditions.push(this.filterPoNO);
            }
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }
            return this.tableData;
        },
        resultMobileViewData: function () {
            let filteredPo = this.tableData;
            if (this.search && this.search.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {  
              return (value.challan_no
                ?.toLowerCase()
                .includes(this.search.toLowerCase().trim()) 
                );
                });
            }
            return filteredPo;
        },
    },
    methods: {
        unloadingDate(data,k){
            this.dialogUnloadingDate = true;
            this.fields.challen_no = data.challan_no;
            this.fields.id = data.id;
            this.fields.index = k;
            console.log(data);
        },

        dialogViewMothod(data,k){
            this.viewData.id = data.id;
            this.viewData.challen_no = data.challan_no;
            this.viewData.vehicle_no = data.vehicle_no;
            this.viewData.unit_id = data.unit_id;
            this.viewData.transport_name = data.transport_name;
            this.viewData.destination = data.destination;
            this.viewData.index = k;
            console.log(data);
            this.dialogView = true;
        },
        confirmDate(){
            axios.post("/production/challan/truck_receive_apporve",this.fields)
                   .then((response) => {
                
                        if(response.data.status === true)
                        {
                        var k = this.fields.index;
                        this.filteredData[k].truck_unload_date = response.data.value.truck_unload_date;
                             this.dialogUnloadingDate = false;
                        }
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                   })
        },
        filterPoNO(item) {
            return item.po_no
                ?.toLowerCase()
                .includes(this.filterPoNOInput.toLowerCase());
        },
       
        create() {
            axios.get("/production/challan/list/create").then((response) => {
                if (response.data.type === "success") {
                    this.createData = response.data.value;
                } else {
                    this.createData = [];
                }
                this.createModal = true;
            });
        },
        edit(challan_id) {
            let self = this;
            this.editData = [];
            try {
                axios
                    .get("/production/challan/list/" + challan_id + "/edit")
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.editData = response.data;
                            self.editModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        deleteChallan(challan_id, index) {
            if (confirm("are you sure?"))
                axios
                    .delete("/production/challan/list/" + challan_id)
                    .then((resp) => {
                        $.notify("SuccessFully Challan delete", "success");
                        this.tableData.splice(index, 1);
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },
        view(challan_id) {
          
            let self = this;
           
            this.viewData = [];
            try {
                axios
                    .get("/production/challan/list/" + challan_id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewData = response.data;
                            self.viewModal = true;
                            consol.log(this.viewData);
                        }
                        consol.log(response.data);
                       
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
<style scoped></style>
