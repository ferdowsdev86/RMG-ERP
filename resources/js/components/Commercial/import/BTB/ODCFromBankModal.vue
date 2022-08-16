<template>
  <div
    id="right_modal_item"
    role="dialog"
    aria-labelledby="right_modal_item"
    class="modal right fade show"
    aria-modal="true"
    style="display: block"
  >
    <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <a
            class="view prev_btn-job"
            @click="$emit('hideModal')"
            data-toggle="tooltip"
            data-dismiss="modal"
            data-placement="top"
            title=""
            data-original-title="Back to BTB List"
          >
            <i class="las la-chevron-left"></i>
          </a>
          <h5
            class="modal-title right-modal-title text-center capitalize"
            id="modal-title-right"
          ></h5>
          <button
            type="button"
            class="close"
            @click="$emit('hideModal')"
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
            <div class="panel" id="printAreaOdc">
              <div class="panel-body">
                <div class="row">
                  <div class="col">
                    <div class="row">
                      <div class="col">
                        <div style="text-align:right !important">
                        <img class="" :src="image_src" alt="Image Not Found" style="max-height: 70px;"/>
                        </div>
                      </div>
                    </div>
                    <div class="row fixed-a4-height">
                      <div class="col">
                        <p>REf# {{item.file.file_no}}/I-/LVI</p>
                        <p>Date: 18-05-2022</p>
                        <br>
                        <br>
                        <p>The Manager,</p>
                        <p>{{item.bank.bank_name}}</p>
                        <p>Laila Tower, 1st floor</p>
                        <p>8,Gulshan Avenue</p>
                        <p>8,Gulshan-1, Dhaka-1212</p>
                        <br>
                        <br>
                        <p style="font-weight:600!important;">Subject: <span style="border-bottom:1px solid black !important;font-size:9pt !important;">Endorsement fo document against L/C # {{item.lc_number}}</span></p>
                        <br>
                        <br>
                        <p>Dear Sir,</p>
                        <br>
                        <p>Kindly endorse the following original document and deliver to us. Also note that we will accept the discrepancy arising on it.</p>
                        <br>
                        <table class="table table-bordered" style="width:100%;">
                            <tbody>
                                <tr>
                                    <td width="25%">Under BB L/C No</td>
                                    <td width="25%">Draft Value</td>
                                    <td width="50%">Drawn By</td>
                                </tr>
                                <tr>
                                    <td>{{item.lc_number}}</td>
                                    <td style="font-weight:600 !important;">USD$ {{item.total_amend_amount | currency}}</td>
                                    <td>{{item.supplier.sup_name}}</td>
                                </tr>
                            </tbody>
                        </table>
                        <br>
                        <br>
                        <p>Thanking you,</p>
                        <br>
                        <p>Yours faithfully,</p>
                        <p>For {{item.unit.hr_unit_name}}</p>
                        <br>
                        <br>
                        <br>
                        <br>

                        <p class="bt-1">(Authorized Signature)</p>
                      </div>
                    </div>
                    <div class="row bb-2">
                      
                        <p>{{item.unit.hr_unit_name}}</p>
                      
                    </div>
                    <div class="row footer-address-section">
                      <div class="col br-2">
                        <p>Factory:{{item.unit.hr_unit_address}}</p>
                        <p>{{item.unit.hr_unit_telephone}}</p>
                        <p>Email:mbmcomm@mbmdhaka.com</p>
                      </div>
                      <div class="col">
                        <p>Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)</p>
                        <p>Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411</p>
                        <p>Email:info@mbmdhaka.com</p>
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
          <a
            class="prev_btn btn btn-danger btn-sm"
            data-toggle="tooltip"
            data-dismiss="modal"
            @click="$emit('hideModal')"
            ><i class="las la-times"></i> Cancel
          </a>
          <button
            type="button"
            class="btn btn-primary btn-sm"
            @click="printFunction()"
            tabindex="0"
          >
            <i class="fa fa-print"></i> Print
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "CustomInfoForm",
  data() {
    return {
      image_src: "",      
    };
  },
filters:{
      currency(value) {
      return new Intl.NumberFormat(
        "en-US",{ style: "currency", currency: "USD" }
      ).format(value);
      }
    },
  props: ["item"],

  mounted() {
    console.log(this.item)
    this.image_src = window.location.origin+this.item.unit.hr_unit_logo;
  },
  created() {},
  computed: {},
  methods: {
    printFunction() {
      var base_url = window.location.origin;
      var print = new SimplePrint({
        styles: [
          base_url + "/assets/css/bootstrap-5-2-0.css",
          base_url + "/assets/css/print/commercial/odc-from-bank.css",
        ],
      });

      print.render(document.getElementById("printAreaOdc"));

    }

  },
};
</script>

<style scoped>

.bt-1 {
  border-top: 1px solid #000;
  width:137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td{
    border:1px solid #000;
}

.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p{
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height{
  height:800px !important;
  min-height:800px !important;
}




.modal-footer{
        position: sticky;
        bottom: 0;
        background-color: inherit; /* [1] */
        z-index: 1055; /* [2] */
    }
</style>
