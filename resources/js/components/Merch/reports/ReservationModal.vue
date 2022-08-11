<template>
  <div>
    <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
      <div class="modal-dialog modal-lg right-modal-width" role="document" > 
        <div class="modal-content">
            <div class="modal-header">
                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="$emit('hideModal', '')">
                  <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Reservation List </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="$emit('hideModal', '')">
                  <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding-top: 0;">
                <div class="col-12 h-min-400">
                  <div class="modal-content-result" id="content-result-common">
                    <div v-if="loader" class="animationLoading">
                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                    <div v-else class="item_section">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="head text-center">
                                  <h4>Capacity Reservation Report</h4>
                                  <h5>Total Reservation Qty: {{ total_res }}</h5>
                                </div>
                                <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                    <thead>
                                        <tr class="text-center active">
                                            <th class="vertical-align">SL </th>
                                            <th class="vertical-align">Unit </th>
                                            <th class="vertical-align">Buyer </th>
                                            <th class="vertical-align">Month-Year </th>
                                            <th class="vertical-align">Product Type</th>
                                            <th class="vertical-align">SAH</th>
                                            <th class="vertical-align">Projection</th>
                                            <th class="vertical-align">Confirmed</th>
                                            <th class="vertical-align">Balance</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody class="xyz-body">
                                      <tr v-if="parseFloat(total_res) > 0" v-for="(item, f) in resultData" :key="f" class="">
                                        <td class="text-center"> {{ f+1 }} </td>
                                        <td class="text-center"> {{ item.unit_name }} </td>
                                        <td class="text-center"> {{ item.buyer_name }} </td>
                                        <td class="text-center"> {{ item.month_year }} </td>
                                        <td class="text-center"> {{ item.prod_type_name }} </td>
                                        <td class="text-center"> {{ item.res_sah }} </td>
                                        <td class="text-center"> {{ item.res_quantity }} </td>
                                        <td class="text-center"> {{ item.ordered }} </td>
                                        <td class="text-center"> {{ item.balance }} </td>
                                      </tr>
                                      <tr v-else>
                                        <td colspan="9" class="text-center"> No data found! </td>
                                      </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>  
                  </div>
                </div>
            </div>
            <div class="modal-footer">
              <div class="inner_buttons">
                <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="$emit('hideModal', '')"><i class="las la-times"></i> Close </a>
              </div>
            </div>
        </div>
      </div>
    </div>    
  </div>
</template>

<script>
import moment from "moment";
export default {
  name: "ReservationModal",
  props: ["params"],
  data() {
    return {
      url: window.location.origin,
      loader: true,
      resultData: [],
      searchValue: "",
      total_res: 0,
      buyer: "",
      yearmonth: "",
      fields: {
        buyer: [],
        unit: "",
        month_year: "",
        excel: "",
      },
      urldata: "",
    };
  },
  methods: {
    loadResponse(){
      axios.get(this.url+'/merch/filter-wise-reservation', {
          params: this.params
      })
      .then(response => {
        if(response.data.type === 'success'){
          this.resultData = response.data.value;
          this.total_res = response.data.totalResQty;
        }else{
          $.notify(response.data.message, response.data.type);
        }
        setTimeout(() => this.loader = false, 200);
      })
      .catch(error => {
          console.log(error)
          this.errors = true;
      })
    }
  },
  mounted() {
    $("#right_modal_common").modal('show')
    this.loadResponse();
  },
};
</script>

<style scoped>
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}

.icon-input {
  margin-bottom: 10px;
  position: relative;
  top: 0px;
  left: 574px;
}
.icon-input i {
  position: absolute;
  top: 0;
  right: 0px;
  width: 30px;
  height: 35px;
  background: #0796a5;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 0 6px 6px 0;
  color: white;
}
</style>