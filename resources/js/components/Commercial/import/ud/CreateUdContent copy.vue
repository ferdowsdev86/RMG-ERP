<template>
    <div class="row">
        <div class="col-3">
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
        <div class="col-3">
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
            <input
                type="text"
                id="ud_gmt_qty"
                
                class="form-control"
                v-model="fields.garment_qty"
                autocomplete="off"
                readonly
            />
            <label for="ud_gmt_qty"> Garment Qty </label>
            </div>
        </div>
        <div class="col-3">
            <div class="form-group has-float-label">
            <v-select
                v-model="file_id"
                :options="filesUd"
                label="file_no"
                :reduce="(file_no) => file_no.id"
                placeholder="Select File No"
                @input="slectFileNo"
            
            >
                
            </v-select>
            <label for="file_no"> File</label>
            </div>
            <div class="form-group has-float-label">
            <v-select
                v-model="fields.lc"
                :options="btbMaster"
                label="lc_number"
                :reduce="(lc_number) => lc_number.id"
                placeholder="Select Lc No"
                @input="slectLcNo"
                multiple
            >
                
            </v-select>
            <label for="lc"> Lc No </label>
            </div>
            
        </div>
        <div class="col-md-3">
            <div class="form-group">
            <button
                type="button"
                class="btn btn-outline-success btn-md"
                @click="searchPiForUd()"
                style="width: 100%; border-radius: 5px"
            >
                <i class="fa fa-refresh"></i> Search
            </button>
            </div>
            <div class="form-group">
            <!-- <button type="button" class="btn btn-primary btn-sm" id="add_order_button" data-toggle="modal" data-target="#right_modal_lg-group" style="width:100%;border-radius: 5px;">Add Order</button> -->
            <button
                type="button"
                class="btn btn-primary btn-sm"
                @click="saveUd()"
                style="width: 100%; border-radius: 5px"
            >
                Save
            </button>
            </div>
        </div>
        
    </div>  
    
</template>
  
  <script>

  export default {
    name: "CreateUdContent",
    
    data() {
        return {
        base_url: window.location.origin,
        change_ud_to_foc:true,

        fields: {
          ud_no:'' ,
          ud_date:'' ,
          remarks:'' ,
          garment_qty:'' ,
          lc:'',        
        },
        file_id: "",
        piData: [],
        btbMaster: [],
        btb_master_id: [],
    
      };
    },
  
    props: ["filesUd"],
  
    mounted() {
        
    },
    created() {},
    computed: {},
    methods: {
        slectFileNo() {

            axios.get(`/commercial/import/ud/filter/${this.file_id}`)
            .then((response) => {
                
                this.btbMaster = response.data;
                this.fields.file_no = this.file_id;    
                console.log(this.btbMaster);                                                                             
                        
            })
            .catch((error) => {
            console.log(error);
            this.errors = true;
            });

        },
        slectLcNo() {
        this.btb_master_id = this.fields.lc; 
        },
        searchPiForUd(){
            this.$emit('sendBtbId',this.btb_master_id)
        }
        
        
  
    },
  };
  </script>
  
  <style scoped>

  
  </style>
  