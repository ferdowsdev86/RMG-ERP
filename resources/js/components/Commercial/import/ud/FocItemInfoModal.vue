<template>
    <div class="row">
      <!--Pi Info Start -->
    <div
      class="modal right fade"
      id="FocInfoModal"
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
                @click="$emit('hideFocInfoModal')"
              >
                <i class="las la-chevron-left"></i>
              </a>
            <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            >Foc Info</h5>
            <div class="form-group has-float-label select-search-group">
              <!-- search code will be added here-->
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
          <div class="modal-body">
            <div
              class="modal-content-result content-result"
              id="body_result_section"
            >
            <table
                class="table table-responsive table-bordered table-striped"
                width="50%"
                cellpadding="0"
                cellspacing="0"
                border="0"
              >
                <thead>
                    <th style="vertical-align: middle" width="10%">Contract No</th>
                    <th style="vertical-align: middle" width="10%">Po NO</th>
                    <th style="vertical-align: middle" width="10%">Style</th>
                    <th style="vertical-align: middle" width="10%">Supplier</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                    <th style="vertical-align: middle" width="2%">
                      &nbsp; &nbsp;
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, k) in focInfo" v-bind:key="k">
                    <td>{{item.lc_contract_no}}</td>
                    <td>
                        {{ item.po_no }}
                    </td>
                    <td>{{ item.stl_no }}</td>
                    <td>{{ item.sup_name }}</td>
                    <td>{{item.order_delivery_date}}</td>
                    <td>{{item.measurement_name}}</td>
                    <td> 
                        {{item.quantity}}
                    </td> 
                    <td class="">
                      <div
                        class="
                          custom-control custom-checkbox custom-control-inline
                          move-checkbox
                        "
                      >
                        <input
                          type="checkbox"
                          class="custom-control-input"
                          :id="'item-check-' + item.import_foc_child_id + k"
                          v-model="checkedItemsFoc"
                          :value="item"
                        />
                        <label
                          class="custom-control-label"
                          :for="'item-check-' + item.import_foc_child_id + k"
                        ></label>
                      </div>
                    </td>
                  </tr>
                  
                </tbody>
                
              </table>
            </div>
          </div>
          <div class="modal-footer">
           
              <button
                class="btn btn-sm btn-outline-success confirm-disbursed"
                @click="selectFocItem()"
                tabindex="0"
              >
                <i class="las la-check"></i> Done
              </button>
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
    <!-- Pi Info Modal End-->
    </div>
  </template>
  
  <script>
  export default {
    name: "FocInfoModal",
    data() {
      return {
        base_url: window.location.origin,
        
        checkedItemsFoc: [],
        
      };
    },
  
    props: ["focInfo"],
  
    mounted() {
      
      $("#FocInfoModal").modal("show");
    },
    created() {},
    computed: {},
    methods: {

      selectFocItem() {
        if (this.checkedItemsFoc.length > 0) {
          this.$emit('sendFocItems',this.checkedItemsFoc)
          this.$emit('hideFocInfoModal');
          this.uniqueItemsOnChange();
          
        }
      
      },
      uniqueItemsOnChange () {
            var checkque_items = [...new Set(this.checkedItemsFoc.map(x => x.foc_import_id))];

            var checkque_items = checkque_items.map(foc_import_id => this.checkedItemsFoc.find(x => x.foc_import_id === foc_import_id));
            var unique_items = checkque_items.map(function (item) {
                return {
                foc_id: item.foc_import_id,
                foc_qty: item.quantity
                }; 
            })

            this.calculateGarmentQty(unique_items );


        },
        calculateGarmentQty(unique_items){
            var totalFocQty = unique_items.reduce((acc, ele) => {
            return acc + parseInt(ele.foc_qty);
            }, 0);
            this.$emit('totalFocQty',totalFocQty)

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
  