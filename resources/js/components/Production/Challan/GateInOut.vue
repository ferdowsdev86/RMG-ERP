<template>
  <div>
    <div class="row">
        <div class="col-6" v-for="(uData, uk) in unit_data">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="row">
                        <div class="col-3 pr-0">
                            <h2 class="fwb uppercase" style="line-height: 38px;">
                                {{ uk }} 
                                Forklift
                            </h2>
                        </div>
                        <div class="col-9 p-0">
                            <div class="row">
                                <div class="col-6 pr-1 pb-2">
                                    <div class="btn btn-outline-primary w-100">
                                        <div class="row">
                                            <div class="col p-1 margin-head">
                                                <h4 class="text-primary fwb font-size-head"> IN </h4>
                                            </div>
                                            <i class="fa fa-ellipsis-v" style="line-height: 110px;"></i>
                                            <div class="col p-0">
                                                <div class="text-end">
                                                    <h3 class="mb-0 text-primary fwb" style="font-size:70px">{{ numberFormat(uData.receive_count) }}</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="d-flex align-items-center justify-content-between">
                                            <div class="rounded-circle card-icon bg-primary mr-3">
                                                <i class="las la-chevron-right"></i>
                                            </div>
                                            <div class="text-end">
                                                <h3 class="mb-0 text-primary fwb" style="font-size:70px">{{ numberFormat(uData.receive_count) }}</h3>
                                            </div>
                                        </div>
                                        <h4 class="text-primary fwb"> Forklift IN </h4> -->
                                    </div>
                                </div>
                                <div class="col-6 pl-1 pb-2">
                                    <div class="btn btn-outline-danger w-100">
                                        <div class="row">
                                            <div class="col p-1 margin-head">
                                                <h4 class="text-danger fwb font-size-head"> OUT </h4>
                                            </div>
                                            <i class="fa fa-ellipsis-v" style="line-height: 110px;"></i>
                                            <div class="col p-0">
                                                <div class="text-end">
                                                    <h3 class="mb-0 text-danger fwb" style="font-size:70px">{{ numberFormat(uData.sent_count) }}</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="d-flex align-items-center justify-content-between">
                                            <div class="rounded-circle card-icon bg-danger mr-3">
                                                <i class="las la-chevron-left"></i>
                                            </div>
                                            <div class="text-end">
                                                <h3 class="mb-0 text-danger fwb" style="font-size:70px">{{ numberFormat(uData.sent_count) }}</h3>
                                            </div>
                                        </div>
                                        <h4 class="text-danger fwb text-left"> Forklift Out</h4> -->
                                    </div>
                                </div>
                                <!-- <div class="col-6 pl-1 pb-2">
                                    <div class="card bg-danger-subtle ">
                                        <div class="card-body  ">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="rounded-circle card-icon bg-danger"><i class="las la-chevron-left"></i>
                                                </div>
                                                <div class="text-end text-danger">
                                                    <h3 class="mb-0 text-danger">100</h3>
                                                    <h4 class="text-danger fwb"> Total Gate Out</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  
    <div class="iq-accordion career-style mat-style">
      <div class="overlay"></div>
      <div class="iq-card iq-accordion-block mb-3 accordion-active job-card-accordion">
        <div class="active-mat clearfix">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <a class="accordion-title">
                  <span class="header-title" style="line-height:1.8;">Gate - {{ attributes.unit_name }}</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="accordion-details p-4" style="margin-left: 14%;">
          <div class="row">
            <div class="col-10 pr-0 pb-0">
              <div class="form-group has-float-label">
                <input
                  type="text"
                  class="form-control qrcode-box"
                  id="barcode"
                  v-model="barcode"
                  @keyup.enter="fetchData"
                  placeholder="Scan/Type Barcode"
                  autocomplete="off"
                  ref="barcodeInput"
                />
                <label for="barcode">Barcode</label>
              </div>
            </div>
            <div class="col-2">
              <h4>{{ barcode }}</h4>
            </div>
          </div>
          <div class="row">
              <div class="col">
                    <div class="msg">
                      <h4 class="text-center" :class="msgClass">{{ msg }}</h4>
                    </div>
              </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="row">
        <div class="col pr-0" v-for="(lists, key) in gate_data">
            <div class="iq-card">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col">
                            <div class="accordion-title"><h4>Today Gate 
                                <template v-if="key == 'sent_list'">Sent -  <b class="f-18">{{ numberFormat(lists?.summary?.total_sent_qty) || 0 }} / {{ numberFormat(lists?.summary?.total_sent) || 0 }}</b></template> 
                                <template v-else>Received -  <b class="f-18">{{ numberFormat(lists?.summary?.total_received_qty) || 0 }} / {{ numberFormat(lists?.summary?.total_received) || 0 }}</b></template>
                            </h4></div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="iq-card-body p-1">
                    <table class="table table-bordered table-head table-striped">
                        <thead>
                            <tr class="table-success">
                                <th>Challan No</th>
                                <th>Challan Date</th>
                                <th>Challan Qty</th>
                                <th>
                                    <template v-if="key == 'sent_list'">Receive</template> 
                                    <template v-else>Sent</template> 
                                    Unit
                                </th>
                                <th>
                                    <template v-if="key != 'sent_list'">Receive</template> 
                                    <template v-else>Sent</template> 
                                    At
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="lists?.data?.length == 0">
                                <td colspan="5" class="text-center">No challan found!</td>
                            </tr>
                            <tr v-for="list in lists.data">
                                <td>{{ list.challan_no }}</td>
                                <td>{{ list.challan_date }}</td>
                                <td class="text-right">{{ list.challan_qty }}</td>
                                <td>
                                    <template v-if="key == 'sent_list'">
                                        {{ attributes.unit_list[list.to_unit_id] || null}}
                                    </template> 
                                    <template v-else>
                                        {{ attributes.unit_list[list.unit_id] || null}}
                                    </template> 
                                </td>
                                <td>
                                    <template v-if="key == 'sent_list'">
                                        {{ list.gate_sent_at }}
                                    </template> 
                                    <template v-else>
                                        {{ list.gate_receive_at }}
                                    </template> 
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
  </div>
</template>

<script>
export default {
    name: "ChallanGateInOut",
    props: ["attributes"],
    data() {
        return {
          url: window.location.origin,
          barcode: "",
          scan_data: {},
          msg: "",
          msgClass: "",
          unit_data:{},
          gate_data:{
            sent_list:[],
            received_list:[],
          }
        };
    },
    watch: {
        barcode(newVal) {
            if (!this.$refs.barcodeInput || document.activeElement !== this.$refs.barcodeInput) {
              this.focusInput();
            }
        },
    },
    created() {
        this.loadData();
    },
    mounted() {
        this.focusInput();
        // Re-focus automatically if user clicks outside
        document.addEventListener("click", this.focusInput);
        document.addEventListener("keydown", this.globalKeyHandler);
    },
    beforeDestroy() {
        document.removeEventListener("click", this.focusInput);
        document.removeEventListener("keydown", this.globalKeyHandler);
    },
    methods: {
        numberFormat (number, decimals, decPoint, thousandsSep) { 
            number = (number + '').replace(/[^0-9+\-Ee.]/g, '')
            const n = !isFinite(+number) ? 0 : +number
            const prec = !isFinite(+decimals) ? 0 : Math.abs(decimals)
            const sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep
            const dec = (typeof decPoint === 'undefined') ? '.' : decPoint
            let s = ''
            const toFixedFix = function (n, prec) {
              if (('' + n).indexOf('e') === -1) {
                return +(Math.round(n + 'e+' + prec) + 'e-' + prec)
              } else {
                const arr = ('' + n).split('e')
                let sig = ''
                if (+arr[1] + prec > 0) {
                  sig = '+'
                }
                return (+(Math.round(+arr[0] + 'e' + sig + (+arr[1] + prec)) + 'e-' + prec)).toFixed(prec)
              }
            }
            // @todo: for IE parseFloat(0.55).toFixed(0) = 0;
            s = (prec ? toFixedFix(n, prec).toString() : '' + Math.round(n)).split('.')
            if (s[0].length > 3) {
              s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep)
            }
            if ((s[1] || '').length < prec) {
              s[1] = s[1] || ''
              s[1] += new Array(prec - s[1].length + 1).join('0')
            }
            return s.join(dec)
        },
        loadData() {
            axios.get(`${this.url}/production/challan/gate-in-out-list`, {
                params: {unit_id: this.attributes.unit_id}
            })
            .then((response) => {
                if(response.data.type == 'success') {
                    this.gate_data = response.data.values;
                    this.unit_data = response.data.unit_data;
                }
            });
        },
        focusInput() {
          this.$nextTick(() => {
            if (this.$refs.barcodeInput) {
              this.$refs.barcodeInput.focus();
            }
          });
        },
        globalKeyHandler(e) {
            if (["Enter"].includes(e.code)) {
                setTimeout(() => {
                  this.barcode = "";
                  this.focusInput();
                }, 200); // wait for fetchData() to finish
            } else if (["Escape", "Tab"].includes(e.code)) {
                this.barcode = "";
                this.focusInput();
            }
        },
        async fetchData() {
            if (!this.barcode) return;

            try {
                $('.app-loader').show();
                const response = await axios.post(`${this.url}/production/challan/gate-in-out-challan`, {
                  id: this.barcode,
                  unit_id: this.attributes.unit_id
                });
                $.notify(response.data.message, response.data.type);
                if (response.data.type == 'success') {
                    this.msg = " Scan OK, "+response.data.message;
                    this.msgClass = "text-success";
                    this.loadData();
                } else {
                    this.msg = response.data.message;
                    this.msgClass = "text-danger";
                }
            } catch (err) {
                this.msg = " Server Error!";
                this.msgClass = "text-warning";
            } finally {
                $('.app-loader').hide();
                this.barcode = "";
                this.focusInput();
            }
        },
    },
};
</script>

<style scoped>
    .msg h4.text-success {
      color: #28a745;
    }
    .msg h4.text-danger {
      color: #dc3545;
    }
    .msg h4.text-warning {
      color: #ffc107;
    }
    .qrcode-box:focus{
        outline: none !important;
        border: 2px solid #3ae702;
        box-shadow: 0 0 30px #53c823;
    }
    .iq-card {
        border-radius: 10px;
    }


    .bg-primary-subtle {
        background-color: #ceebee !important;
        color: #089bab;
    }
    .bg-warning-subtle {
        background-color: #fce1d1 !important;
        color: #765b1a !important;
    }
    .bg-danger-subtle {
        background-color: #fbdddd !important;
        color: #eb5757;
    }
    .bg-info-subtle {
        background-color: #9eeaf9 !important;
        color: #089bab;
    }
    .bg-success-subtle {
        background-color: #20c997 !important;
        color: #089bab;
    }
    .bg-dark-subtle {
        background-color: #4dd2e1 !important;
        color: #fff;
    }
    .bg-light-subtle {
        background-color: #70afee !important;
        color: #fff;
    }
    .bg-dark1{
        background-color: #089bab !important;
    }
    .bg-light1 {
        background-color: #05519d !important;
    }
    .card-body {
        padding: 1rem;
    }
    .card-icon i{
        font-size: 40px;
        padding: 7px;
    }
    
    .bg-custom1 {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
        text-align: center;
    }
    .text-primary::hover, .text-danger::hover {
        color: white !important;
    }
    .mw-215 {
        min-width: 215px;
    }
    .font-size-head {
        font-size: 48px;
    }
    .margin-head {
        margin: 12px 0px;
    }
</style>
