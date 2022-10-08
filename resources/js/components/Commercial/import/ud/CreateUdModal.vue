<template>
    <div class="row">
      <!--Add Ud Modal Start -->
      <div
      class="modal right fade"
      id="addUdInfoModal"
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
                @click="hideUdInfoModal"
              >
                <i class="las la-chevron-left"></i>
              </a>
            <!-- <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            >{{fields.change_ud_to_foc_label}}</h5> -->
            <div style="margin-left:15px !important;" class="custom-control custom-switch">
              <input 
                type="checkbox" 
                class="custom-control-input "
                v-model="change_ud_to_foc"
                id="switch_for_ud_to_foc" >
              <label
                class="custom-control-label"
                :for="'switch_for_ud_to_foc'"
                @click="switchContentUdToFoc"
                >{{fields.change_ud_to_foc_label}} Entry</label>
            </div>

            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <UdContent v-if="UdContent" :filesUd="UdData" @sendBtbId="sendBtbIdToUdlist"  :piInfo="detailsInfo" :gmtQty="gmt_qty"/>
          <FocContent v-if="FocContent" :invoiceNo="focData" @sendFocId="sendFocIdToFocInfo" :focInfo="checkedFocInfo" :focQty="focQty"/>
          
          <div class="modal-footer">
            
              
              <a
                class="prev_btn btn btn-outline-danger btn-sm"
                data-toggle="tooltip"
                data-dismiss="modal"
                ><i class="las la-times"></i> Cancel
              </a>
            
          </div>
        </div>
      </div>
    </div>
    <FocItemInfoModal v-if="FocItemInfoModal" :focInfo="focInfo" @hideFocInfoModal="FocItemInfoModal = false" @sendFocItems="setFocItem" @totalFocQty="setFocQty"/>
      <!--Add Ud Modal End -->
    </div>
  </template>
  
  <script>
    import FocContent from './CreateFocContent';
    import UdContent from './CreateUdContent';
    import FocItemInfoModal from './FocItemInfoModal';
  export default {
    name: "CreateUdModal",
    components: {
      UdContent,
      FocContent,
      FocItemInfoModal
    },
    data() {
      return {
        base_url: window.location.origin,
        change_ud_to_foc:true,
        UdContent:true,
        FocContent:false,
        FocItemInfoModal:false,
        fields: {
          ud_no:'' ,
          ud_date:'' ,
          remarks:'' ,
          garment_qty:'' ,
          lc:'',     
          change_ud_to_foc_label:'Ud',     
        },
        foc_id: "",
        focQty: "",
        file_id: "",
        UdData:[],
        focData:[],
        focInfo:[],
        checkedFocInfo:[]
    
      };
    },
  
    props: ["item","detailsInfo",'gmt_qty'],
  
    mounted() {

      this.UdData = this.item;
      $("#addUdInfoModal").modal("show");
    },
    
    created() {},
    computed: {},
    methods: {

      
      switchContentUdToFoc(){
          if(this.change_ud_to_foc){
              this.fields.change_ud_to_foc_label = 'Foc';
              this.FocContent = true;
              this.UdContent= false;

                axios({
                  url: '/commercial/import/ud/get_foc_info',
                  method: 'post',
              
                })
              .then((response) => {
                
                this.focData = response.data.foc_info;
                
              })
              .catch((error) => {
                console.log(error);
                this.errors = true;
              });

          }else{
            this.fields.change_ud_to_foc_label = 'Ud';
            this.UdContent= true;
            this.FocContent = false;
            this.UdData = this.item;
          }
        },
        sendBtbIdToUdlist(btbMasterId){
          this.$emit('getBtbId',btbMasterId)
        },
        sendFocIdToFocInfo(focId){
          axios.get(`/commercial/import/ud/get_child_foc_info/${focId}`)
          .then((response) => {

              this.focInfo = response.data.foc_child_info;
              console.log(this.focInfo)
              this.FocItemInfoModal = true;
              
          })
          .catch((error) => {
          console.log(error);
          this.errors = true;
          });
        },
        setFocItem(foc_info){
          this.checkedFocInfo = foc_info;
        },
        setFocQty(foc_qty){
          this.focQty = foc_qty;
        },
        hideUdInfoModal(){
          this.$emit('hideCreateUdModal');
          $("#addUdInfoModal").modal("hide");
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
  