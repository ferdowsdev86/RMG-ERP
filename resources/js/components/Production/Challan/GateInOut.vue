<template>
  <div>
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
        </div>
      </div>
    </div>
    <div class="iq-card">
      <div class="iq-card-body">
        <div class="msg">
          <h4 class="text-center" :class="msgClass">{{ msg }}</h4>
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
                                <template v-if="key == 'sent_list'">Sent</template> 
                                <template v-else>Received</template>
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
                            <tr v-if="lists.length == 0">
                                <td colspan="5" class="text-center">No challan found!</td>
                            </tr>
                            <tr v-for="list in lists">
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
          gate_data:{
            sent_list:[],
            received_list:[]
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
        loadData() {
            axios.get(`${this.url}/production/challan/gate-in-out-list`, {
                params: {unit_id: this.attributes.unit_id}
            })
            .then((response) => {
                if(response.data.type == 'success') {
                    this.gate_data = response.data.values;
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
</style>
