<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addUd"><i class="las la-plus-circle"></i> Add New Ud</button>
                    <!-- <button class="btn btn-success btn-sm" @click="addFoc"><i class="las la-plus-circle"></i> Add New Foc</button> -->
                </div>
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Ud List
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

                                <div class="panel-body">
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :items-per-page="5"
                                        :search="search"
                                        class="elevation-2"
                                    >
                                        <template
                                            v-slot:header.file.file_no="{
                                                header,
                                            }"
                                        >
                                            {{ header.text }}
                                            <v-menu
                                                offset-y
                                                :close-on-content-click="false"
                                            >
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <v-btn
                                                        icon
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <v-icon
                                                            small
                                                            :color="
                                                                filterFileNo
                                                                    ? '#089bab'
                                                                    : ''
                                                            "
                                                        >
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div
                                                    style="
                                                        background-color: white;
                                                        width: 280px;
                                                    "
                                                >
                                                    <v-text-field
                                                        v-model="
                                                            filterFileNo
                                                        "
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                        @click="
                                                            filterFileNo =
                                                                ''
                                                        "
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn
                                                    >
                                                </div>
                                            </v-menu>
                                        </template>



                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>

                                        <template
                                            v-slot:item.actions="{ item }"
                                        >

                                            <a v-if="item.ud_type == 'PI'"
                                                :href="
                                                    '/commercial/import/ud/amendment/amendment_view/' +
                                                    item.id
                                                "
                                                type="button"
                                                class="btn btn-xs btn-warning text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud View"
                                                ><i
                                                    class="ace-icon fa fa-eye bigger-120"
                                                ></i
                                            ></a>
                                            <a v-if="item.ud_type == 'FOC'"
                                                :href="
                                                    '/commercial/import/ud/amendment/foc_view/' +
                                                    item.id
                                                "
                                                type="button"
                                                class="btn btn-xs btn-warning text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Foc View"
                                                ><i
                                                    class="ace-icon fa fa-eye bigger-120"
                                                ></i
                                            ></a>
                                        
                                            <!-- <a 
                                                
                                                @click="amendUd(item.id)"
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud Amend"
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a> -->
                                            <a 
                                                
                                            :href="
                                                    '/commercial/import/ud/amendment/' +
                                                    item.id
                                                "
                                                type="button"
                                                class="btn btn-xs btn-primary text-white article-update"
                                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud Amend"
                                                ><i
                                                    class="ace-icon fa fa-pencil bigger-120"
                                                ></i
                                            ></a>
                                            
                                        </template>
                                        
                                    </v-data-table>
                                </div>
                            </v-col>
                        </v-row>
                    </v-main>
                </v-app>
            </div>
        </div>
        <!--Add Ud Modal Start -->
        <CreateUdModal v-if="CreateUdModal" :item="data.file_no" :detailsInfo="checkedPiItems" :gmt_qty="garment_qty" @hideCreateUdModal="CreateUdModal = false"  @getBtbId="searchPI" />
        <CreateUdAmendModal v-if="CreateUdAmendModal"  @hideCreateUdAmendModal="CreateUdAmendModal = false" :amendUdData="amendUdData" />
        <!--Add Ud Modal End -->
    
    <!--Add Ud Amend Modal Start -->
  
    <!--Amend Ud Modal End -->

    <!--Pi Info Start -->
    <PiItemInfoModal v-if="PiItemInfoModal"   @hidePiInfoModal="PiItemInfoModal = false"  :piInfo="piData" @sendPiItems="setPiItems" @totalGmtQty="sendGmtQty"/>
    <!-- Pi Info Modal End-->
    
    </div>
</template>

<script>

  import CreateUdModal from './CreateUdModal';
  import CreateUdAmendModal from './CreateUdAmendModal';
  import PiItemInfoModal from './PiItemInfoModal';
  
export default {
    name: "UdList",
    components: {
      CreateUdModal,
      CreateUdAmendModal,
      PiItemInfoModal
    },
    data() {
        return {
          filterFileNo: "",
          search: "",
          CreateUdModal:false,
          CreateUdAmendModal:false,
          PiItemInfoModal:false,
          piData: [],
          amendUdData: [],
          garment_qty:'',
          checkedPiItems: [],
          headers: [
              {
                  text: "SL",
                  align: "center",
                  sortable: false,
                  value: "index",

                  divider: true,
                  class: "custom-header",
              },
              
              {
                  text: "Ud No",
                  value: "ud_no",
                  align: "center",

                  filterable: true,
                  divider: true,
              },
              {
                  text: "Ud Date",
                  value: "ud_date",
                  align: "center",

                  filterable: true,
                  divider: true,
              },
              {
                  text: "Ud Type",
                  value: "ud_type",
                  align: "center",

                  filterable: true,
                  divider: true,
              },
              {
                  text: "Garment",
                  value: "garment_qty",
                  align: "center",

                  filterable: true,
                  divider: true,
              },
              {
                  text: "Actions",
                  value: "actions",
                  align: "center",
                  width: "130px",
                  sortable: false,
                  divider: true,
              },
          ],
          tableData: [],
        };
    },

    props: ["data"],

    mounted() {
        // console.log('hi');
    },
    created() {
        this.tableData = this.data.ud_master;
        // this.btbMaster = this.data.btb_master;

        // console.log(this.tableData);
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterFileNo) {
                conditions.push(this.filterFileNoData);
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
    },
    methods: {
        filterFileNoData(item) {
            return item.file.file_no
                .toLowerCase()
                .includes(this.filterFileNo.toLowerCase());
        },
        addUd(){
          this.CreateUdModal= true;
            
        },
        
        
      searchPI(btb_master_id) {          
        this.PiItemInfoModal = true;
        axios({
              url: '/commercial/import/ud/get_pi_info',
              method: 'post',
              data: btb_master_id
            })
          .then((response) => {
            this.piData = response.data.pi_data;
          })
          .catch((error) => {
            console.log(error);
            this.errors = true;
          });


        },

        
        setPiItems(piItem){
          this.checkedPiItems = piItem;
        },
        sendGmtQty(gmtQty){
          this.garment_qty = gmtQty;
        },
        amendUd(item_id){

            axios.get(`/commercial/import/ud/amendment/${item_id}`)
            .then((response) => {
            // this.CreateUdAmendModal = true;
            // this.amendUdData = response.data;
            // console.log(response.data);
            })
            .catch((error) => {
            console.log(error);
            this.errors = true;
            });
            
        }
      },
    
};
</script>
<style scoped>
.modal-footer{
        position: sticky;
        bottom: 0;
        background-color: inherit; /* [1] */
        z-index: 1055; /* [2] */
    }
</style>