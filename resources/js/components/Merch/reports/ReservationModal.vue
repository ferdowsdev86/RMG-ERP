<template>
  <div>
    <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
      <div class="modal-dialog modal-lg right-modal-width" role="document" > 
        <div class="modal-content">
               <div class="modal-header">
                 <div class="row w-100">
            <div class="col-md-8">
              <a style="float:left;"
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Back"
                class="view prev_btn"
                @click="$emit('hideModal', '')"
                ><i class="las la-chevron-left"></i
              ></a>
              <h5  style="float:left;"
                id="modal-title-right"
                class="modal-title right-modal-title text-center"
              >
                Reservation Report
              </h5>
            </div>
            <div class="col-md-4">
              <div class="icon-input">
                <input
                  class="form-control float-right"
                  style="width: 250px"
                  type="text"
                  v-model="searchValue"
                 
                />
                <i class="fa fa-search"></i>
              </div>
            </div>
          </div>
            </div>
            <div class="modal-body" style="padding-top: 0;">
                <div class="col-12 h-min-400">
                  <div class="modal-content-result" id="content-result-common">
                    <div v-if="loader" class="animationLoading">
                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                    <div v-else class="item_section">
                        <div class="panel">
                            <div class="panel-body" id="printArea">
                                <div class="head text-center">
                                 
                      <div class="row">
                      <div class="col-4 text-left">
                      <button
                        type="button"
                        class="btn btn-sm btn-primary hidden-print mr-3"
                        @click="printReport"
                        data-toggle="tooltip"
                        data-placement="top"
                        title=""
                        data-original-title="Print Report"
                        style="font-size: 14px;"
                      >
                        <i class="las la-print"></i>
                      </button>

                      <a
                        :href="urldata"
                        target="_blank"
                        class="btn btn-sm btn-info hidden-print"
                        id="excel"
                        data-toggle="tooltip"
                        data-placement="top"
                        title=""
                        data-original-title="Excel Download"
                        
                        ><i class="fa fa-file-excel-o"></i
                      ></a>
                                </div>

                                <div class="col-4 text-center">
                                   <h4>Capacity Reservation Report</h4>
                                  <h5>Total Reservation Qty: {{ total_res }}</h5>
                                </div>

                                <div class="col-4 text-left">
                               
                                </div>
                            
                                </div>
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
                                      <tr v-if="parseFloat(total_res) > 0" v-for="(item, f) in resultData1" :key="f" class="">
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
      totalResultData: [],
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
      download_excel() {
      this.fields.excel = "download";
      // this.report_preview();
      let self = this;
      var query = $.param(self.fields);
      self.urldata =
        "/merch/filter-wise-reservation-report?" +
        query+'excel';
    },
      printReport() {
      var base_url = window.location.origin;
      var print = new SimplePrint({
        styles: [
          base_url + "/assets/css/bootstrap-5-2-0.css",
          base_url + "/assets/css/print/merch/reservation-report.css",
        ],
      });
      print.render(document.getElementById("printArea"));
    },
    loadResponse(){
      axios.get(this.url+'/merch/filter-wise-reservation', {
          params: this.params
      })
      .then(response => {
        if(response.data.type === 'success'){
          console.log(response.data.url_data);
          this.resultData = response.data.value;
          this.totalResultData = response.data.value;
          this.total_res = response.data.totalResQty;
          this.urldata = response.data.url_data;
        }else{
          $.notify(response.data.message, response.data.type);
        }
        setTimeout(() => this.loader = false, 200);
      })
      .catch(error => {
          console.log(error)
          this.errors = true;
      })
    },
 

  },
   computed: {
        resultData1: function () {
            let filteredPo = this.totalResultData;
            if (this.searchValue && this.searchValue.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                  
              return (value.unit_name
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.buyer_name
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.prod_type_name
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.month_year
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.res_sah
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.res_quantity
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) || value.ordered
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) 
                );
              
                });
            }
            return filteredPo;
        },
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