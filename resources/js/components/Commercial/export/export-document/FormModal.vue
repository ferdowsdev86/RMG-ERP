<template>
    <div class="row">
        
        <!--Add Ud Modal Start -->
    <div
      class="modal right fade"
      id="exportDocumentModal"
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
            <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            >Export Document</h5>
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
              <div class="panel">
                <div class="panel-body">
                  <div class="row">
                    <div class="col-4">
                      <div class="form-group  has-float-label">
                        <input
                          type="text"
                          id="cus_noting"
                          placeholder="Enter Cus Noting"
                          class="form-control"
                          v-model="fields.cus_noting"
                          autocomplete="off"
                          required
                        />
                        <label for="cus_noting"> Cus Noting </label>
                      </div>
                      
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="assessment_date"
                          placeholder="Assessment Date"
                          class="form-control"
                          v-model="fields.assessment_date"
                          autocomplete="off"
                          required
                        />
                        <label for="assessment_date"> Assessment Date </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="examine_date"
                          placeholder="Examin Date"
                          class="form-control"
                          v-model="fields.examine_date"
                          autocomplete="off"
                          required
                        />
                        <label for="examine_date"> Examin Date </label>
                      </div>

                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="exp_release_date"
                          placeholder="Exp Release Date"
                          class="form-control"
                          v-model="fields.exp_release_date"
                          autocomplete="off"
                          required
                        />
                        <label for="exp_release_date"> Exp Release Date </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="ex_factory_date"
                          placeholder="Ex-Factory"
                          class="form-control"
                          v-model="fields.ex_factory_date"
                          autocomplete="off"
                          required
                        />
                        <label for="ex_factory_date"> Ex-Factory Date </label>
                      </div>
                        <div class="form-group has-float-label">
                            <v-select
                              v-model="fields.feeder_mode"
                              :options="feeder_modes"
                              label="feeder_modes"
                              
                              placeholder="Select Feeder Mode"
                              
                            >
                              
                            </v-select>
                            <label for="lc"> Feeder Mode </label>
                          </div>
                      
                    </div>

                    <div class="col-4">
                      <div class="form-group  has-float-label">
                        <input
                          type="text"
                          id="shipping_bill_no"
                          placeholder="Shipping Bill No"
                          class="form-control"
                          v-model="fields.shipping_bill_no"
                          autocomplete="off"
                          required
                        />
                        <label for="shipping_bill_no"> Shipping Bill NO </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="shipping_bill_date"
                          placeholder="Shipping Bill Date"
                          class="form-control"
                          v-model="fields.shipping_bill_date"
                          autocomplete="off"
                          required
                        />
                        <label for="shipping_bill_date"> Shipping Bill Date </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="text"
                          id="shipping_discount"
                          placeholder="Shipping Discount"
                          class="form-control"
                          v-model="fields.shipping_discount"
                          autocomplete="off"
                          required
                        />
                        <label for="shipping_discount"> Shipping Discount </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="text"
                          id="passbook_vol_no"
                          placeholder="Enter Passbook Vol No"
                          class="form-control"
                          v-model="fields.passbook_vol_no"
                          autocomplete="off"
                          required
                        />
                        <label for="passbook_vol_no"> Passbook Vol NO </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="text"
                          id="passbook_page_no"
                          placeholder="Enter Passbook Page NO"
                          class="form-control"
                          v-model="fields.passbook_page_no"
                          autocomplete="off"
                          required
                        />
                        <label for="passbook_page_no"> Passbook Page NO </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="text"
                          id="feeder_amount"
                          placeholder="Feeder Amount"
                          class="form-control"
                          v-model="fields.feeder_amount"
                          autocomplete="off"
                          required
                        />
                        <label for="feeder_amount"> Feeder Amount </label>
                      </div>

                      
                    </div>

                    

                    <div class="col-4">
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="lc_receive_date"
                          placeholder="LC Rec Date"
                          class="form-control"
                          v-model="fields.lc_receive_date"
                          autocomplete="off"
                          required
                        />
                        <label for="lc_receive_date"> LC Rec Date </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="text"
                          id="bl_no"
                          placeholder="BL NO"
                          class="form-control"
                          v-model="fields.bl_no"
                          autocomplete="off"
                          required
                        />
                        <label for="bl_no"> BL NO </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="bl_date"
                          placeholder="BL Date"
                          class="form-control"
                          v-model="fields.bl_date"
                          autocomplete="off"
                          required
                        />
                        <label for="bl_date"> BL Date </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="bl_release_date"
                          placeholder="BL Release Date"
                          class="form-control"
                          v-model="fields.bl_release_date"
                          autocomplete="off"
                          required
                        />
                        <label for="bl_release_date"> BL Release Date </label>
                      </div>
                      <div class="form-group  has-float-label">
                        <input
                          type="date"
                          id="bl_surrender_date"
                          placeholder="BL Surrender Date"
                          class="form-control"
                          v-model="fields.bl_surrender_date"
                          autocomplete="off"
                          required
                        />
                        <label for="bl_surrender_date"> BL Surrender Date </label>
                      </div>
                        <div class="row"
                        style="
                            
                            margin-top: 0px !important;
                            ">
                        
                        <div
                            class="col-6"
                            style="
                            padding-bottom: 0px !important;
                            padding-top: 7px !important;
                            "
                        >
                            <div
                            class="custom-control custom-switch"
                            >
                            <input
                          type="checkbox"
                           class="custom-control-input " 
                           v-model="fields.import_from_epz" 
                           id="import_from_epz" >
                            <label
                                class="custom-control-label"
                                
                                :for="'import_from_epz'"
                                >Import Fabric From Epz</label
                            >
                            
                            </div>
                        </div>

                        <div class="col-6" style="padding-bottom: 0px !important;padding-top: 0px !important">
                            <div class="form-group" style="margin-bottom: 0px !important">
                            <button
                                type="button"
                                class="btn btn-primary btn-sm"
                                @click="update()"
                                style="width: 100%; border-radius: 5px"
                            >
                                Update
                            </button>
                            </div>
                        </div>
                        </div>
                        
                    </div>
                                       
                  </div>
                </div>
            <!-- /.end panel body -->
            </div>


            </div>
          </div>
          <div class="modal-footer">
            <div class="inner_buttons">
              
              <a
                class="prev_btn btn btn-outline-danger btn-sm"
                data-toggle="tooltip"
                data-dismiss="modal"
                @click="$emit('hideModal')"
                ><i class="las la-times"></i> Cancel
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--Add Ud Modal End -->
    



    </div>
</template>

<script>
export default {
    name: "CustomInfoForm",
    data() {
        return {
            filterFileNo: "",
            search: "",
            fields: {
                cus_noting: "",
                assessment_date: "",
                examine_date: "",
                exp_release_date: "",
                ex_factory_date: "",
                feeder_mode: "",
                shipping_bill_no: "",
                shipping_bill_date: "",
                shipping_discount: "",
                passbook_vol_no: "",
                passbook_page_no: "",
                feeder_amount: "",
                lc_receive_date: "",
                bl_no: "",
                bl_date: "",
                bl_release_date: "",
                bl_surrender_date: "",
                import_from_epz: ""
                                
            },
            feeder_modes:['Collected','PMP'],            
        };
    },

    props: ["item"],

    mounted() {
        // console.log(this.item);
        $("#exportDocumentModal").modal("show");
        
    },
    created() {
      
      this.fields.cus_noting = this.item.cus_noting;
      this.fields.assessment_date = this.item.assessment_date;
      this.fields.examine_date = this.item.examine_date;
      this.fields.exp_release_date = this.item.exp_release_date;
      this.fields.ex_factory_date = this.item.ex_factory_date;
      this.fields.feeder_mode = this.item.feeder_mode;
      this.fields.shipping_bill_no = this.item.shipping_bill_no;
      this.fields.shipping_bill_date = this.item.shipping_bill_date;
      this.fields.shipping_discount = this.item.shipping_discount;
      this.fields.passbook_vol_no = this.item.passbook_vol_no;
      this.fields.passbook_page_no = this.item.passbook_page_no;
      this.fields.feeder_amount = this.item.f_amount;
      this.fields.lc_receive_date = this.item.lc_receive_date;
      this.fields.bl_no = this.item.bl_no;
      this.fields.bl_date = this.item.bl_date;
      this.fields.bl_release_date = this.item.bl_release_date;
      this.fields.bl_surrender_date = this.item.bl_surrender_date;
      this.fields.import_from_epz = this.item.import_from_epz;
    },
    computed: {
        
    },
    methods: {
      update(){
            
            try{
                axios.patch('/commercial/export/export-document/'+this.fields.import_master_id, this.fields)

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
