<template>
    <div class="row">
      <!--Add Ud Modal Start -->
      <div
        class="modal right fade"
        id="focModal"
        tabindex="-1"
        role="dialog"
        aria-labelledby="right_modal_lg-group"
      >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <a
                class="view prev_btn"
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Back to Report"
                @click="$emit('hideModal')"
              >
                <i class="las la-chevron-left"></i>
              </a>
              <h6
                class="modal-title right-modal-title text-center"
                id="modal-title-right-group"
              >
                Foc Entry
              </h6>
              <div class="form-group has-float-label select-search-group">
                <!-- search code will be added here-->
              </div>
  
              <button
                type="button"
                class="close"
                data-dismiss="modal"
                aria-label="Close"
                @click="$emit('hideModal')"
              >
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div
                class="modal-content-result content-result"
                id="body_result_section"
              >
                <div class="panel" id="printArea">
                  
                  <div class="panel-body ">
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group has-required has-float-label">
                            <input
                                type="text"
                                id="ud_no"
                                placeholder="Enter UD No"
                                class="form-control"
                                v-model="fields.ud_no"
                                autocomplete="off"
                                required
                            />
                            <label for="ud_no"> UD NO </label>
                            </div>

                            <div class="form-group has-required has-float-label">
                            <input
                                type="date"
                                id="ud_date"
                                placeholder="Enter UD Date"
                                class="form-control"
                                v-model="fields.ud_date"
                                autocomplete="off"
                                required
                            />
                            <label for="ud_date"> UD Date </label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group has-float-label">
                            <input
                                type="text"
                                id="ud_remarks"
                                placeholder="Enter Remarks"
                                class="form-control"
                                v-model="fields.remarks"
                                autocomplete="off"
                                required
                            />
                            <label for="ud_remarks"> Remarks </label>
                            </div>
                            <div class="form-group has-float-label">
                            <v-select
                                v-model="foc_id"
                                :options="item"
                                label="invoice_no"
                                :reduce="(invoice_no) => invoice_no.id"
                                placeholder="Select Foc Invoice No"
                                
                            
                            >
                                
                            </v-select>
                            <label for="file_no">Foc Invoice</label>
                            </div>
                        </div>
                        <div class="col-4">
                            
                            <div class="form-group">
                            <button
                                type="button"
                                class="btn btn-outline-success btn-md"
                                @click="slectFocChild"
                                style="width: 100%; border-radius: 5px"
                            >
                                <i class="fa fa-refresh"></i> Search
                            </button>
                            </div>
                            
                        </div>
                        
                    </div>
                  </div>
                  <!-- /.end panel body -->
                </div>
                <div class="panel">
                    <div class="panel-heading">
                        <h6>Foc Info</h6>
                    </div>

                    <div class="panel-body">
                        <div class="row">
                        <div class="col">
                            <table
                            class="table custom-font-table detailTable table-bordered"
                            width="50%"
                            cellpadding="0"
                            cellspacing="0"
                            border="0"
                            >
                            <thead>
                                <tr>
                                <th style="vertical-align: middle" width="10%">Contract No</th>
                                    <th style="vertical-align: middle" width="10%">Po NO</th>
                                    <th style="vertical-align: middle" width="10%">Style</th>
                                    <th style="vertical-align: middle" width="10%">Supplier</th>
                                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                                    <th style="vertical-align: middle" width="10%">UOM</th>
                                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                                    <th style="vertical-align: middle" width="10%">Consumption</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, k) in fields.items" v-bind:key="k">
                                <td>{{item.lc_contract_no}}</td>
                                <td>
                                    {{ item.po_no }}
                                </td>
                                <td>{{ item.stl_no }}</td>
                                <td>{{ item.sup_name }}</td>
                                <td>{{item.order_delivery_date}}</td>
                                <td>{{item.measurement_name}}</td>
                                
                                <td> 
                                    <input
                                    type="text"
                                    v-model="item.quantity"
                                    class="form-control"
                                    autocomplete="off"
                                    required
                                    
                                    />
                                </td> 
                                <td> 
                                    <input
                                    type="text"
                                    v-model="item.consumption"
                                    class="form-control"
                                    
                                    autocomplete="off"
                                    required
                                    />
                                </td>                  
                                </tr>
                            </tbody>
                            
                            </table>
                        </div>
                        </div>
                    </div>
                    <!-- /.end panel body -->
                    </div>
              </div>
            </div>
            <div class="modal-footer">
              <a
                class="prev_btn btn btn-danger btn-sm"
                data-toggle="tooltip"
                data-dismiss="modal"
                @click="$emit('hideModal')"
                ><i class="las la-times"></i> Cancel
              </a>
              
            </div>
          </div>
        </div>
      </div>
      <!--Add Ud Modal End -->
    </div>
  </template>
  
  <script>
  export default {
    name: "FocModal",
    data() {
      return {
        base_url: window.location.origin,
        foc_id:'',
        fields: {
                
                ud_no: "",
                remarks: "",
                ud_date: "",
                ud_amend_qty: 0,
                items: [],
                
            },
        
      };
    },
  
    props: ["item"],
  
    mounted() {
      
      $("#focModal").modal("show");
    },
    created() {},
    computed: {},
    methods: {

        slectFocChild() {

            axios.get(`/commercial/import/ud/get_child_foc_info/${this.foc_id}`)
            .then((response) => {

                this.fields.items = response.data.foc_child_info;                                                                         
               
            })
            .catch((error) => {
            console.log(error);
            this.errors = true;
            });


        },
      
      
      
  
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
  