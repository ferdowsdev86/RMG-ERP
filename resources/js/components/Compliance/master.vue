<template>
  <div class="row">

    <div class="col-md-12">
      <div class="panel panel-info">
        <div class="row">
            <div class="col-md-2 text-left pl-5">
                <button type="button"
                            class="btn btn-sm btn-success"
                            @click="printReport" data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                            ><i class="las la-print"></i></button>
                            <a
                        :href="urldata"
                        target="_blank"
                        class="btn btn-sm btn-info hidden-print"
                        id="excel"
                        data-toggle="tooltip"
                        data-placement="top"
                        title=""
                        data-original-title="Excel Download"
                        ><i class="fa fa-file-excel-o"></i></a>
            </div>
            <div class="col-md-5">
                <div class="row" style="align-items: center">
                    <div class="col-sm-3">
                        <button
                            class="btn btn-sm w-100 btn-outline-primary"
                            :class="
                                search_params.unit.length > 0
                                    ? 'btn-outline-success'
                                    : 'btn-outline-primary'
                            "
                            @click="openNav('unit', 'click')"
                            @mouseover="openNav('unit', 'mouseover')"
                            @mouseleave="openNav('unit', 'mouseleave')"
                        >
                            Unit
                        </button>
                    </div>
                    <div class="col-sm-9 input-col">
                        <div id="unitShow" class="sidepanel">
                            <div
                                class="row"
                                style="padding-left: 15px"
                                v-if="showAttributes.unit.show"
                            >
                                <div
                                    class="col p-0 pr-1"
                                    v-for="(unit, key) in unitList"
                                    :key="key"
                                >
                                    <div
                                        class="custom-control custom-checkbox custom-checkbox-color-check text-left"
                                    >
                                        <input
                                            type="checkbox"
                                            class="custom-control-input bg-primary unit"
                                            :id="'unit-' + key"
                                            v-model="search_params.unit"
                                            :value="unit"
                                            @click="master_document_table_data()"
                                        />
                                        <label
                                            class="custom-control-label"
                                            :for="'unit-' + key"
                                        >
                                            <p>{{ unit }}</p>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group has-float-label select-search-group">
                    <v-select v-model="search_params.items" multiple :options="item" label="name"
                        :reduce="(item) => item.id" @input="master_document_table_data()" placeholder="Choose Document Type..."></v-select>
                    <label for="document_type">Document Type</label>
                </div>
            </div>
            <div class="col-md-2 text-right pr-5">
                <button class="btn btn-primary btn-sm" @click="addMaster"><i class="las la-plus-circle"></i> Add New</button>
            </div>
        </div>
        <v-app>
          <v-main>
            <!-- <v-container> -->
            <v-row>
              <v-col>
                <!-- <v-card> -->

                <div class="panel-heading">
                  <v-card-title class="custom-header">
                    Document Entry List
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

                <div class="panel-body" id="printArea">
                     <div class="col-md-12 report-header">
                        <div style="text-align:center;width:100%;"><h5 style="margin:0;font-size:16px;"><b>Document Entry List</b></h5></div>
                    </div>
                  <v-data-table
                    :headers="headers"
                    :items="filteredData"
                    :items-per-page="10"
                    :search="search"
                    class="elevation-2 table table-bordered masterTable"
                  >
                  <template v-slot:header.unit="{ header }">
                      {{ header.text }}
                      <v-menu offset-y :close-on-content-click="false" class="hidden-print">
                        <template v-slot:activator="{ on, attrs }" class="hidden-print">
                          <v-btn icon v-bind="attrs" v-on="on" class="hidden-print">
                            <v-icon class="hidden-print"
                              small
                              :color="filterUnitInput ? '#089bab' : ''"
                            >
                              mdi-filter
                            </v-icon>
                          </v-btn>
                        </template>
                        <div style="background-color: white; width: 280px" class="hidden-print">
                          <v-text-field
                            v-model="filterUnitInput"
                            autofocus
                            class="pa-4 hidden-print"
                            type="text"
                            label="Enter the search term"
                          ></v-text-field>
                          <v-btn
                            @click="filterUnitInput = ''"
                            small
                            text
                            color="primary"
                            class="ml-2 mb-2 hidden-print"
                            >Clean</v-btn
                          >
                        </div>
                      </v-menu>
                    </template>
                  <template v-slot:header.sub_category_name="{ header }">
                      {{ header.text }}
                      <v-menu offset-y :close-on-content-click="false" class="hidden-print">
                        <template v-slot:activator="{ on, attrs }" class="hidden-print">
                          <v-btn icon v-bind="attrs" v-on="on" class="hidden-print">
                            <v-icon
                              small
                              :color="filterSubCategoryNameInput ? '#089bab' : ''"
                            >
                              mdi-filter
                            </v-icon>
                          </v-btn>
                        </template>
                        <div style="background-color: white; width: 280px" class="hidden-print">
                          <v-text-field
                            v-model="filterSubCategoryNameInput"
                            autofocus
                            class="pa-4 hidden-print"
                            type="text"
                            label="Enter the search term"
                          ></v-text-field>
                          <v-btn
                            @click="filterSubCategoryNameInput = ''"
                            small
                            text
                            color="primary"
                            class="ml-2 mb-2 hidden-print"
                            >Clean</v-btn
                          >
                        </div>
                      </v-menu>
                    </template>

                    <template v-slot:header.name="{ header }">
                      {{ header.text }}
                      <v-menu offset-y :close-on-content-click="false" class="hidden-print">
                        <template v-slot:activator="{ on, attrs }" class="hidden-print">
                          <v-btn icon v-bind="attrs" v-on="on" class="hidden-print">
                            <v-icon
                              small
                              :color="filterNameInput ? '#089bab' : ''"
                            >
                              mdi-filter
                            </v-icon>
                          </v-btn>
                        </template>
                        <div style="background-color: white; width: 280px" class="hidden-print">
                          <v-text-field
                            v-model="filterNameInput"
                            autofocus
                            class="pa-4hidden-print"
                            type="text"
                            label="Enter the search term"
                          ></v-text-field>
                          <v-btn
                            @click="filterNameInput = ''"
                            small
                            text
                            color="primary"
                            class="ml-2 mb-2hidden-print"
                            >Clean</v-btn
                          >
                        </div>
                      </v-menu>
                    </template>


                    <template #item.index="{ item }">
                      {{ tableData.indexOf(item) + 1 }}
                    </template>
                    <template v-slot:item.expiry_date="{ item }">
                      <p
                        :style="
                          item.expiry_date_background === true ? 'color: red;font-size: .875rem;margin: 0 !important;' : 'font-size: .875rem;margin: 0 !important;'
                        "
                      >
                        {{ item.expiry_date }}
                      </p>
                    </template>

                    <template v-slot:item.actions="{ item }" class="hidden-print">
                      <a
                        type="button"
                        class="btn btn-xs btn-primary text-white article-update hidden-print"
                        @click="editMaster(item, tableData.indexOf(item))"
                        ><i class="ace-icon fa fa-pencil bigger-120"></i
                      ></a>
                      <a
                        class="btn btn-xs btn-danger text-white hidden-print" 
                        @click="
                          deleteSubCategory(item, tableData.indexOf(item))
                        "
                        ><i class="fa fa-trash"></i
                      ></a>

                      <a
                        type="button"
                        class="btn btn-xs text-white article-update btn-success hidden-print"
                        :href="
                          '/compliance/master/master_file_download/' + item.id
                        "
                        ><i class="ace-icon fa fa-download bigger-120"></i
                      ></a>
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

    <!-- Start :: Add/Edit Modal -->
    <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">{{ modalTitle }}</h4>
                    <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-danger btn-sm"
                    @click="dialog = false"
                    ><i class="fa fa-window-close"></i
                    ></a>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-required has-float-label">
                                        <v-select
                                        v-model="fields.unit"
                                        :options="unit"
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
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <v-select
                                        v-model="fields.item"
                                        :options="item"
                                        label="name"
                                        :reduce="(name) => name.id"
                                        placeholder="Select Item"
                                        >
                                        
                                        </v-select>
                                        <label for="item">Item </label>
                                    </div>

                                    <div class="form-group has-required has-float-label">
                                        <input
                                        type="date"
                                        id="renewal-data"
                                        placeholder="Enter Renewal Data"
                                        class="form-control"
                                        v-model="fields.renewal_data"
                                        autocomplete="off"
                                        required
                                        />
                                        <label for="renewal_data">Renewal Date</label>
                                    </div>

                                    <div class="form-group has-required has-float-label">
                                        <input
                                        type="date"
                                        id="expiry-data"
                                        placeholder="Enter Expiry Data"
                                        class="form-control"
                                        v-model="fields.expiry_data"
                                        autocomplete="off"
                                        required
                                        />
                                        <label for="expiry_data">Expiry Date</label>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <v-select
                                        :options="[
                                            { label: 'Active', value: 1 },
                                            { label: 'InActive', value: 0 },
                                        ]"
                                        v-model="fields.status"
                                        autocomplete="off"
                                        placeholder="Select Status"
                                        label="label"
                                        :reduce="(label) => label.value"
                                        ></v-select>
                                        <label for="status">Status</label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                        type="text"
                                        id="remarks"
                                        placeholder="Enter Remarks"
                                        class="form-control"
                                        v-model="fields.remarks"
                                        autocomplete="off"
                                        />
                                        <label for="remarks">Remarks </label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                        type="file"
                                        id="file"
                                        placeholder="Enter File Upload"
                                        class="form-control"
                                        v-on:change="onFileChange1"
                                        autocomplete="off"
                                        style="height: auto"
                                        />
                                        <label for="file"> File Upload </label>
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
    <!-- End :: Add/Edit Modal -->

      <!-- delete modal -->

      <v-dialog v-model="dialogDelete" max-width="500px">
        <v-card>
          <v-card-title class="font-weight-bold text-center"
            >Are you sure you want to delete
            {{ fields.name }}?</v-card-title
          >
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="blue darken-1" text @click="dialogDelete = false"
              >Cancel</v-btn
            >
            <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
            <v-spacer></v-spacer>
          </v-card-actions>
        </v-card>
      </v-dialog>
      <!-- delete modal -->
    
  </div>
  <!-- /.page-content -->
</template>
<script>
export default {
  name: "SubCategory",
  data() {
    return {
        filterUnitInput: "",
        filterNameInput: "",
        filterSubCategoryNameInput: "",
        file1: "",
        dataView: {},
        showAttributes: {
            unit: { show: false },
        },
        dialogDelete: false,
        dialogView: false,
        dialog: false,
        modalType:'Add',
        modalTitle:'',
        fields: {
            id:"",
            unit: "",
            item_id: "",
            item: "",
            renewal_data: "",
            expiry_data: "",
            status: "",
            remarks: "",
        },
        search_params:{
            unit:[],
            items:[]
        },
        search: "",
        headers: [
            {
            text: "SL",
            align: "center",
            sortable: false,
            value: "index",
            width: "7%",
            divider: true,
            class: "custom-header",
            },
            {
            text: "Unit",
            value: "unit",
            align: "center",
            width: "15%",
            filterable: true,
            divider: true,
            },
            {
            text: "Category",
            value: "sub_category_name",
            align: "center",
            width: "15%",
            filterable: true,
            divider: true,
            },
            {
            text: "Item",
            value: "name",
            align: "center",
            width: "20%",
            filterable: true,
            divider: true,
            },
            {
            text: "Renewal Date",
            value: "renewal_date",
            align: "center",
            width: "10%",
            filterable: true,
            divider: true,
            },
            {
            text: "Expiry Date",
            value: "expiry_date",
            align: "center",
            width: "10%",
            filterable: true,
            divider: true,
            },
            {
            text: "Remarks",
            value: "remarks",
            align: "center",
            width: "10%",
            filterable: true,
            divider: true,
            class:"hidden-print"
            },
            {
            text: "Actions",
            value: "actions",
            width: "20%",
            align: "center",
            sortable: false,
            divider: true,
            class:"hidden-print"
            },
        ],
        tableData: [],
        unitList:[],
        urldata:"",
    };
  },
  props: ["allunit",'unit', "item", "master_report"],

  mounted() {},

  created() {
    this.tableData = this.master_report;
    this.unitList = this.allunit;
  },
  computed: {
    filteredData() {
      let conditions = [];

      if (this.filterNameInput) {
        conditions.push(this.filterName);
      }
      if (this.filterSubCategoryNameInput) {
        conditions.push(this.filterSubCategoryName);
      }
      if (this.filterUnitInput) {
        conditions.push(this.filterUnit);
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
     openNav(type, category) {
        let flag = 0;
        let set = 0;
        if (category === "click") {
            flag = 1;
        }
        if (this.showAttributes[type].flag === 1) {
            set = 1;
        }
        if (flag === 1 || set === 0) {
            if (flag === 1 && set === 0) {
                this.showAttributes[type].show = true;
            } else {
                if (category === "mouseover") {
                    this.showAttributes[type].show = true;
                } else if (category === "mouseleave") {
                    this.showAttributes[type].show = false;
                } else {
                    this.showAttributes[type].show = this.showAttributes[
                        type
                    ].show
                        ? false
                        : true;
                }
            }

            if (category === "click") {
                this.showAttributes[type].flag = this.showAttributes[type]
                    .show
                    ? 1
                    : 0;
            }
        }
    },
    addMaster(){
        this.fields = {
            id:"",
            unit: "",
            item_id: "",
            item: "",
            renewal_data: "",
            expiry_data: "",
            status: "",
            remarks: "",
        },
        this.errors = {};
        this.dialog = true;
        this.modalType = 'Add';
        this.modalTitle = `Add New Document`;
    },
    viewData(data) {
      this.dataView = data;
      $("#viewModal2").modal("show");
    },
    onFileChange1(e) {
      this.file1 = e.target.files[0];
    },

    downloadItem(url, label) {
      axios
        .get(
          "http://127.0.0.1:8000/storage/fileUploadMasterReport/" +
            url +
            ".png",
          { responseType: "blob" }
        )
        .then((response) => {
          const blob = new Blob([response.data], {
            type: "image/png",
          });
          const link = document.createElement("a");
          link.href = URL.createObjectURL(blob);
          link.download = label.item;
          link.click();
          URL.revokeObjectURL(link.href);
        })
        .catch(console.error);
    },
    filterName(item) {
      return item.name
        ?.toLowerCase()
        .includes(this.filterNameInput.toLowerCase());
    },
    filterSubCategoryName(item) {
      return item.sub_category_name
        ?.toLowerCase()
        .includes(this.filterSubCategoryNameInput.toLowerCase());
    },
    filterUnit(item) {
      return item.unit
        ?.toLowerCase()
        .includes(this.filterUnitInput.toLowerCase());
    },
    save() {
      try {
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };

        let formData = new FormData();
        formData.append("file1", this.file1);
        formData.append("fields", JSON.stringify(this.fields));
        axios.post("compliance-master", formData, config).then((response) => {
          if (response.data.type === "success") {
            this.filteredData.unshift(response.data.value);
            this.dialog = false;
          }
          $.notify(response.data.message, response.data.type);
        });
      } catch (e) {
        console.log(e);
      }
    },
    editMaster(data, k) {
        this.fields.id = data.id;
        this.fields.unit = data.unit;
        this.fields.item = parseInt(data.item_id);
        this.fields.name = data.item;
        this.fields.renewal_data = data.renewal_date;
        this.fields.expiry_data = data.expiry_date;
        this.fields.status = parseInt(data.status);
        this.fields.remarks = data.remarks;
        this.fields.index = k;
        this.dialog = true;
        this.modalType = 'Edit';
        this.modalTitle = `Edit Document`;
    },
    update() {
      try {
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };

        let formData = new FormData();
        formData.append('_method', 'PATCH');
        formData.append("file1", this.file1);
        formData.append("fields", JSON.stringify(this.fields));
        axios
          .post("/compliance-master/"+this.fields.id,formData, config)

          .then((response) => {
            var k = this.fields.index;
            console.log(response.data.value, k);
            if (response.data.type === "success") {
              var k = this.fields.index;

              this.filteredData[k].unit = response.data.value.unit;
              this.filteredData[k].item_id = response.data.value.item_id;
              this.filteredData[k].name = response.data.value.name;
              this.filteredData[k].renewal_date = response.data.value.renewal_date;
              this.filteredData[k].expiry_date = response.data.value.expiry_date;
              this.filteredData[k].expiry_date_background = response.data.value.expiry_date_background;
              this.filteredData[k].status = response.data.value.status;
              this.filteredData[k].remarks = response.data.value.remarks;
              this.dialog = false;
            }

            $.notify(response.data.message, response.data.type);
          });
      } catch (e) {
        console.log(e);
      }
    },
    deleteSubCategory(data, k) {
      this.dialogDelete = true;
      this.fields.id = data.id;
      this.fields.unit = data.unit;
      this.fields.index = k;
    },

    deleteConfirm() {
      try {
        axios
          .delete("/compliance-master/" + this.fields.id)
          .then((response) => {
            if (response.data.type === "success") {
              var k = this.fields.index;
              this.filteredData.splice(k, 1);
              this.dialogDelete = false;
            }

            $.notify(response.data.message, response.data.type);
          });
      } catch (e) {
        console.log(e);
      }
    },
    printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store/compliance.css",
                ],
            });
            print.render(document.getElementById("printArea"));
    },
    master_document_table_data(){
        setTimeout(() => {
        axios
            .get("/compliance/master-document-data", {
                params: this.search_params,
            })
            .then((response) => {
                this.tableData = [];
                if (response.data.type === "success") {

                        this.tableData = response.data.data;
                        this.filteredData;
                        this.urldata = response.data.url_data;
                } 
            })
            .catch((error) => {
                console.log(error);
            });
        }, 50);
    }
  },
  
};
</script>

<style scoped>
.report-header{display: none;}
</style>
