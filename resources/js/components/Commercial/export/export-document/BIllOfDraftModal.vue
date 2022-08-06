<template>
    <div class="row">
        
        <!--Add Ud Modal Start -->
    <div
      class="modal right fade"
      id="billOfDraftModal"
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
            >Export Document</h6>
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
                  <div class="row" >
                    <div class="col">
                      <div class="row">
                        <div class="col b-1" style="text-align: center;">
                          <h4>BILL OF LADING</h4>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-5" >
                          <div class="row">
                            <div class="col">
                              <div class="row">
                                <div class="col b-1">
                                    <h6 class=""> SHIPPER: (FULL NAME & ADDRESS)</h6>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  <h6>CUTTING EDGE INDUSTRIES LTD.</h6>
                                  <p>1612, DAKHIN  SALNA, SALNA BAZAR,</p>
                                  <p>GAZIPUR SADAR, </p>
                                  <p>GAZIPUR, BANGLADESH</p>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  <h6> CONSIGNEE: (FULL NAME & ADDRESS)</h6>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  <p>TO THE ORDER OF:</p>
                                  <p >THE HSBC LTD, LEVEL 12, SHANTA WESTERN TOWER TEJGAON I/A, DHAKA-1208,</p>
                                  <p>BANGLADESH</p>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                    <h6> NOTIFY PARTY: (FULL NAME & ADDRESS / TEL / FAX NO.)</h6>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  <p>LSCETB</p>
                                  <p>LEVI STRAUSS & CO. (CANADA) INC.</p>
                                  <p>90 CLAIREVILLE DRIV</p>
                                  <p>ETOBICOKE ON CANADA M9W 5Y1.</p>
                                </div>
                              </div>
                             
                            </div>
                          </div>
                        </div>
                        <div class="col-2" >
                          
                        </div>
                        <div class="col-5" >
                          <div class="row">
                            <div class="col">
                              <div class="row">
                                <div class="col b-1">
                                    <h6 class=""> CARRIER BL NO: </h6>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  <h6> CONSIGNEE: (FULL NAME & ADDRESS)</h6>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  <p>TO THE ORDER OF:</p>
                                  <p >THE HSBC LTD, LEVEL 12, SHANTA WESTERN TOWER TEJGAON I/A, DHAKA-1208,</p>
                                  <p>BANGLADESH</p>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                    <h6> NOTIFY PARTY: (FULL NAME & ADDRESS / TEL / FAX NO.)</h6>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col b-1">
                                  <p>LSCETB</p>
                                  <p>LEVI STRAUSS & CO. (CANADA) INC.</p>
                                  <p>90 CLAIREVILLE DRIV</p>
                                  <p>ETOBICOKE ON CANADA M9W 5Y1.</p>
                                </div>
                              </div>
                             
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        
                      </div>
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
              <button type="button"
                                class="btn btn-primary btn-sm"
                                @click="update()" tabindex="0">
              <i class="fa fa-save"></i> Update
              </button> 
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
                        
        };
    },

    props: ["item"],

    mounted() {
        // console.log(this.item);
        $("#billOfDraftModal").modal("show");
        
    },
    created() {
      
      
    },
    computed: {
        
    },
    methods: {
      update(){
            
            try{
                axios.patch('/commercial/export/export-document/'+this.fields.export_master_id, this.fields)

                .then(response => {
                        // console.log(response.data);
                        if(response.data.type === 'success'){
                           
                            $("#billOfDraftModal").modal("hide");
                            this.$emit('hideModal');
                            this.$emit('getData',response.data.value)
                            
                        }
                        
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
                $.notify(response.data.message, response.data.type);
            }
        },
        setImportFromEpz(){
          if(this.import_fabric_from_epz){
              this.fields.import_from_epz = 0;
          }else{
            this.fields.import_from_epz = 1;
          }
        }
        
    },
    
};
</script>

<style scoped>
.b-1{
  border: 1px solid #000;
}
</style>
