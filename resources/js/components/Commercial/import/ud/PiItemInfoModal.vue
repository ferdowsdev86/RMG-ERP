<template>
    <div class="row">
      <!--Pi Info Start -->
    <div
      class="modal right fade"
      id="piItemInfoModal"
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
                @click="$emit('hidePiInfoModal')"
              >
                <i class="las la-chevron-left"></i>
              </a>
            <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            >Pi Info</h5>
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
                  <tr>
                    <th style="vertical-align: middle" width="10%">Order No</th>
                    <th style="vertical-align: middle" width="10%">PI No</th>
                    <th style="vertical-align: middle" width="10%">Category</th>
                    <th style="vertical-align: middle" width="10%">Item</th>
                    <th style="vertical-align: middle" width="10%">Supplier</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                    <th style="vertical-align: middle" width="10%">Consumption</th>
                    <th style="vertical-align: middle" width="10%">Unit Price</th>
                    <th style="vertical-align: middle" width="10%">Value</th>
                    <th style="vertical-align: middle" width="2%">
                      &nbsp; &nbsp;
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, k) in piInfo" v-bind:key="k">
                    <td>{{item.order_code}}</td>
                    <td>{{item.pi_no}}</td>
                  <td>
                    {{ item.mcat_name }}
                  </td>
                  <td>{{ item.item_name }}</td>
                  <td>{{ item.sup_name }}</td>
                  <td>{{item.order_delivery_date}}</td>
                  <td>{{item.measurement_name}}</td>
                  <td>{{ item.req_garment_qty }}</td>
                  <td>{{ item.total_pi_qty }}</td>
                  <td>{{item.consumption }}</td>
                  <td>{{ item.pi_unit_price }}</td>
                  <td>{{ item.total_pi_value }}</td>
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
                          :id="'item-check-' + item.item_id + item.pi_id + k"
                          v-model="checkedItems"
                          :value="item"
                        />
                        <label
                          class="custom-control-label"
                          :for="'item-check-' + item.item_id + item.pi_id + k"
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
                @click="selectItem()"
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
    name: "PiItemInfoModal",
    data() {
      return {
        base_url: window.location.origin,
        
        checkedItems: [],
        
      };
    },
  
    props: ["piInfo"],
  
    mounted() {
      
      $("#piItemInfoModal").modal("show");
    },
    created() {},
    computed: {},
    methods: {

      selectItem() {
        if (this.checkedItems.length > 0) {
          this.$emit('sendPiItems',this.checkedItems)
          this.$emit('hidePiInfoModal');
          this.uniqueItemsOnChange();
          
        }
      
      },
      uniqueItemsOnChange () {
            var checkque_items = [...new Set(this.checkedItems.map(x => x.order_id))];
            var checkque_items = checkque_items.map(order_id => this.checkedItems.find(x => x.order_id === order_id));
            var unique_items = checkque_items.map(function (item) {
                return {
                order_id: item.order_id,
                order_qty: item.req_garment_qty
                }; 
            })

            this.calculateGarmentQty(unique_items );


        },
        calculateGarmentQty(unique_items){
            var totalGermentQty = unique_items.reduce((acc, ele) => {
            return acc + parseInt(ele.order_qty);
            }, 0);
            this.$emit('totalGmtQty',totalGermentQty)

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
  