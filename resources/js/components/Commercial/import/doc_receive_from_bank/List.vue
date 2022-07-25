<template>
  <div class="panel panel-info">
    <div class="panel-body">
      <v-app>
        <v-main>
          <v-row>
            <v-col>
              <div class="panel-heading">
                <v-card-title class="custom-header">
                  Doc Receive From Bank List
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
                  <template #item.index="{ item }">
                    {{ tableData.indexOf(item) + 1 }}
                  </template>
                  <template v-slot:header.lc_number="{ header }">
                    {{ header.text }}
                    <v-menu offset-y :close-on-content-click="false">
                      <template v-slot:activator="{ on, attrs }">
                        <v-btn icon v-bind="attrs" v-on="on">
                          <v-icon
                            small
                            :color="filterIlcNbrInput ? '#089bab' : ''"
                          >
                            mdi-filter
                          </v-icon>
                        </v-btn>
                      </template>
                      <div style="background-color: white; width: 280px">
                        <v-text-field
                          v-model="filterIlcNbrInput"
                          autofocus
                          class="pa-4"
                          type="text"
                          label="Enter the search term"
                        ></v-text-field>
                        <v-btn
                          @click="filterIlcNbrInput = ''"
                          small
                          text
                          color="primary"
                          class="ml-2 mb-2"
                          >Clean</v-btn
                        >
                      </div>
                    </v-menu>
                  </template>

                  <template v-slot:item.actions="{ item }">
                    <a
                      type="button"
                      class="btn btn-xs btn-primary text-white article-update"
                      @click="updateDate(item, tableData.indexOf(item))"
                      ><i class="ace-icon fa fa-pencil bigger-120"></i
                    ></a>
                    <a
                      type="button"
                      class="btn btn-xs btn-success text-white article-update"
                      @click="view(item, tableData.indexOf(item))"
                      ><i class="ace-icon fa fa-eye bigger-120"></i
                    ></a>
                  </template>
                </v-data-table>
              </div>
            </v-col>
          </v-row>
        </v-main>
      </v-app>
    </div>
    <v-row justify="center">
      <v-dialog v-model="dialog" persistent max-width="700px">
        <v-card>
          <v-card-title class="modal-card-title">
            <h6 class="font-weight-bold modal-h4 text-center">
              Update Document Receive Date
            </h6>
          </v-card-title>

          <v-card-text class="card-padding">
            <v-container>
              <v-row>
                <v-col cols="6" sm="6" md="6">
                  <div class="form-group has-required has-float-label">
                    <input
                      type="date"
                      id="sg_rcv_date"
                      class="form-control"
                      v-model="fields.sg_rcv_date"
                      autocomplete="off"
                      required
                    />
                    <label for="sg_rcv_date"> SG Receive Date </label>
                  </div>
                </v-col>
                <v-col cols="6" sm="6" md="6">
                  <div class="form-group has-required has-float-label">
                    <input
                      type="date"
                      id="original_doc_rcv_date"
                      class="form-control"
                      v-model="fields.original_doc_rcv_date"
                      autocomplete="off"
                      required
                    />
                    <label for="original_doc_rcv_date"> Original Doc Receive Date </label>
                  </div>
                </v-col>
              </v-row>
              <v-row>
                <v-col cols="4" sm="4" md="4">
                  <div class="form-group has-required has-float-label">
                    <input
                      type="date"
                      id="bl_sent_to_cnf_date"
                      placeholder="Enter UD Date"
                      class="form-control"
                      v-model="fields.bl_sent_to_cnf_date"
                      autocomplete="off"
                      required
                    />
                    <label for="bl_sent_to_cnf_date"> Original BL Sent to CNF Date </label>
                  </div>
                </v-col>
                <v-col cols="4" sm="4" md="4">
                  <div class="form-group has-required has-float-label">
                    <input
                      type="date"
                      id="sg_rcv_date_from_cnf"
                      class="form-control"
                      v-model="fields.sg_rcv_date_from_cnf"
                      autocomplete="off"
                      required
                    />
                    <label for="sg_rcv_date_from_cnf"> SG Receive Date From C&F</label>
                  </div>
                </v-col>
                <v-col cols="4" sm="4" md="4">
                  <div class="form-group has-required has-float-label">
                    <input
                      type="date"
                      id="sg_submit_to_bank_date"
                      class="form-control"
                      v-model="fields.sg_submit_to_bank_date"
                      autocomplete="off"
                      required
                    />
                    <label for="sg_submit_to_bank_date"> SG Submit To Bank Date </label>
                  </div>
                </v-col>
              </v-row>
            </v-container>
            <small class="required-indicator-color"
              >*indicates required field</small
            >
          </v-card-text>
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="blue darken-1" text @click="dialog = false">
              Close
            </v-btn>
            <v-btn color="blue darken-1" text @click="update()"> Update </v-btn>
          </v-card-actions>
        </v-card>
      </v-dialog>
    </v-row>

    <v-row justify="center">
      <v-dialog v-model="viewDialog" persistent max-width="500px">
        <v-card>
          <v-card-title class="modal-card-title">
            <h6 class="font-weight-bold modal-h4 text-center">
              Update Document Receive Date
            </h6>
          </v-card-title>

          <v-card-text class="card-padding">
            <v-container>
              <v-row>
                <v-col cols="12" sm="12" md="12">
                  <table class="table  table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>SG Receive Date</th>
                            <td>{{itemData.sg_rcv_date}}</td>
                        </tr>
                        <tr>
                            <th>Original Doc Receive Date</th>
                            <td>{{itemData.original_doc_rcv_date}}</td>
                        </tr>
                        <tr>
                            <th>Original BL Sent to CNF Date</th>
                            <td>{{itemData.bl_sent_to_cnf_date}}</td>
                        </tr>
                        <tr>
                            <th>SG Receive Date From C&F</th>
                            <td>{{itemData.sg_rcv_date_from_cnf}}</td>
                        </tr>
                        <tr>
                            <th>SG Submit to Bank date</th>
                            <td>{{itemData.sg_submit_to_bank_date}}</td>
                        </tr>
                    </tbody>
                  </table>
                </v-col>
                
              </v-row>
              
            </v-container>
            
          </v-card-text>
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="blue darken-1" text @click="viewDialog = false">
              Close
            </v-btn>
            
          </v-card-actions>
        </v-card>
      </v-dialog>
    </v-row>
  </div>
</template>

<script>
export default {
  name: "DocReceiveFromBank",
  data() {
    return {
      filterIlcNbrInput: "",
      search: "",
      dialog: false,
      viewDialog: false,
      fields: {
        sg_rcv_date: "",
        original_doc_rcv_date: "",
        bl_sent_to_cnf_date: "",
        sg_rcv_date_from_cnf: "",
        sg_submit_to_bank_date: "",
        import_master_id: ""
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
          text: "File",
          value: "file",
          align: "center",
          // width: "20%",
          filterable: true,
          divider: true,
        },
        {
          text: "ILC Nbr",
          value: "lc_number",
          align: "center",
          // width: "20%",
          filterable: true,
          divider: true,
        },
        {
          text: "Value",
          value: "value",
          align: "center",
          // width: "20%",
          filterable: true,
          divider: true,
        },
        {
          text: "Pkg",
          value: "package",
          align: "center",
          filterable: true,
          divider: true,
        },

        {
          text: "Supplier",
          value: "sup_name",
          align: "center",
          filterable: true,
          divider: true,
        },
        {
          text: "Sup Code",
          value: "sup_code",
          align: "center",
          filterable: true,
          divider: true,
        },
        {
          text: "Shipping Mode",
          value: "shipping_mode_name",
          align: "center",
          filterable: true,
          divider: true,
        },
        {
          text: "Actions",
          value: "actions",
          width: "100px",
          align: "center",
          sortable: false,
          divider: true,
        },
      ],
      tableData: [],
      itemData: [],
    };
  },

  props: ["data"],

  mounted() {},
  created() {
    this.tableData = this.data;
    console.log(this.tableData);
  },
  computed: {
    filteredData() {
      let conditions = [];

      if (this.filterIlcNbrInput) {
        conditions.push(this.filterIlcNbr);
      }
      if (this.filterItemNameInput) {
        conditions.push(this.filterItemName);
      }
      if (this.filterItemCodeInput) {
        conditions.push(this.filterItemCode);
      }
      if (this.filterDescriptionInput) {
        conditions.push(this.filterDescription);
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
    filterIlcNbr(item) {
      return item.lc_number
        ?.toLowerCase()
        .includes(this.filterIlcNbrInput.toLowerCase());
    },
    updateDate(data, k) {
      this.dialog = true;
      this.fields.import_master_id = data.id;
      this.fields.sg_rcv_date = data.sg_rcv_date;
      this.fields.original_doc_rcv_date = data.original_doc_rcv_date;
      this.fields.bl_sent_to_cnf_date = data.bl_sent_to_cnf_date;
      this.fields.sg_rcv_date_from_cnf = data.sg_rcv_date_from_cnf;
      this.fields.sg_submit_to_bank_date = data.sg_submit_to_bank_date;
      this.fields.index = k;
    //   console.log(data)
    },
    view(data, k) {
        let import_master_id = data.id;
      axios
        .get(`/commercial/import/doc_receive_from_bank/${import_master_id}`)
        .then((response) => {
          this.itemData = response.data.value;
          console.log(this.itemData);
        })
        .catch((error) => {
          console.log(error);
          this.errors = true;
        });

      this.viewDialog = true;
    }
    ,
    update(){
            
            try{
                axios.patch('/commercial/import/doc_receive_from_bank/'+this.fields.import_master_id, this.fields)

                .then(response => {
                        // console.log(response.data);
                        if(response.data.type === 'success'){
                            var k = this.fields.index;
                            this.tableData[k].sg_rcv_date = response.data.value.sg_rcv_date;
                            this.tableData[k].original_doc_rcv_date = response.data.value.original_doc_rcv_date;
                            this.tableData[k].bl_sent_to_cnf_date = response.data.value.bl_sent_to_cnf_date;
                            this.tableData[k].sg_rcv_date_from_cnf = response.data.value.sg_rcv_date_from_cnf;
                            this.tableData[k].sg_submit_to_bank_date = response.data.value.sg_submit_to_bank_date;
                            this.dialog = false;
                        }
                        
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
                $.notify(response.data.message, response.data.type);
            }
        },
  },
};
</script>
<style></style>
