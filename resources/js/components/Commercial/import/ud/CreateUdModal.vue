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
          <FocContent v-if="FocContent" :catItemInfo="itemData" :uomInfo="uomData" :invoiceNo="invoiceNo"  :focInfo="checkedFocInfo" :focQty="focQty" @sendFocId="searchFoc"/>
          
          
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
    
      <!--Add Ud Modal End -->
      <FocInfoModal v-if="FocInfoModal"   @hideFocInfoModal="FocInfoModal = false"   :focInfo="focData" @totalFocQty="setFocQty" @sendFocItems="setFocItems"/>
    </div>
    
  </template>
  
  <script>
    import FocContent from './CreateFocContent';
    import UdContent from './CreateUdContent';
    import FocInfoModal from './FocItemInfoModal';

  export default {
    name: "CreateUdModal",
    components: {
      UdContent,
      FocContent,
      FocInfoModal
    },
    data() {
      return {
        base_url: window.location.origin,
        change_ud_to_foc:true,
        UdContent:true,
        FocContent:false,
        FocInfoModal:false,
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
        invoiceNo:[],
        itemData:[],
        uomData:[],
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
                
                this.invoiceNo = response.data.foc_info;
                this.itemData = response.data.item_info;
                this.uomData = response.data.uom;
                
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

        searchFoc(focId) {        
        this.FocInfoModal = true;
        axios.get(`/commercial/import/ud/get_child_foc_info/${focId}`)
          .then((response) => {
            this.focData = response.data.foc_child_info;
          })
          .catch((error) => {
            console.log(error);
            this.errors = true;
          });


        },
        
        setFocItems(foc_info){
          this.checkedFocInfo = foc_info;
        },
        setFocQty(foc_qty){
          this.focQty = foc_qty;
        },
        hideUdInfoModal(){
          this.$emit('hideCreateUdModal');
          this.FocContent = false;
          this.UdContent= false;
          this.FocInfoModal= false;
          this.change_ud_to_foc = false;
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
  