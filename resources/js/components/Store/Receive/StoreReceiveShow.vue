<template>
  <div class="row">
    <div class="col-sm-12">
      <div class="panel">
        <div class="panel-body">
          <!-- custom invoice -->
          <div id="printExcell" class="page-content container">
            <div class="page-header text-blue-d2">
              <h1 class="page-title text-secondary-d1">
                Invoice
                <small class="page-info">
                  <i class="fa fa-angle-double-right text-80"></i>
                  ID: {{ tableData.invoice_no }}
                </small>
              </h1>

              <div class="page-tools">
                <div class="action-buttons">
                  <a
                    onclick="printDiv('printExcell')"
                    class="btn bg-white btn-light mx-1px text-95"
                    data-title=""
                    data-toggle="tooltip"
                    data-placement="top"
                    data-original-title="Print Invoice"
                    style="font-size: 14px"
                  >
                    <i
                      class="mr-1 fa fa-print text-primary-m1 text-120 w-2"
                    ></i>
                  </a>
                  <a
                    class="btn bg-white btn-light mx-1px text-95"
                    onclick="printDiv('printBarcode')"
                    data-title=""
                    data-toggle="tooltip"
                    data-placement="top"
                    data-original-title="Print Barcode"
                    style="font-size: 14px"
                  >
                    <i
                      class="mr-1 fa fa fa-print text-success text-120 w-2"
                    ></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="container px-0">
              <div class="row">
                <div class="col-12 col-lg-12">
                  <div class="row">
                    <div class="col-sm-6">
                      <div>
                        
                        <span
                          class="text-150 align-middle"
                          >{{ tableData.supplier.sup_name }}</span
                        >
                      </div>
                      
                        <div class="my-1">
                          <span class="text-600 text-110  align-middle"
                            ><i class="fa fa-regular fa-address-card"></i></span
                          >
                          <span
                            class=" align-middle"
                            >{{ tableData.supplier.sup_address }}</span
                          >
                        </div>
                        <div class="my-1">
                          <span class="text-600 text-110  align-middle"
                            ><i class="fa fa-light fa-globe"></i></span
                          >
                          <span
                            class=" align-middle"
                            >{{ tableData.supplier.sup_type }}</span
                          >
                        </div>
                        <div class="my-1">
                          <span class="text-600 text-110  align-middle"
                            >Phone:</span
                          >
                          <span
                            class=" align-middle"
                            >{{ tableData.supplier.phone }}</span
                          >
                        </div>
                        <div class="my-1">
                          <span class="text-600 text-110  align-middle"
                            >Email:</span
                          >
                          <span
                            class=" align-middle"
                            >{{ tableData.supplier.email }}</span
                          >
                        </div>
                      
                    </div>
                    <!-- /.col -->

                    <div
                      class="
                        col-sm-6
                        align-self-start
                        d-sm-flex
                        justify-content-end
                      "
                    >
                      <hr class="d-sm-none" />
                      <div class="">
                        <div class="my-2">
                          <span class="text-150 text-600 ">Unit: {{ tableData.unit_name }}</span>
                          <!-- <span class="text-150 "> {{ tableData.unit_name }}</span> -->
                          
                        </div>

                        <div class="my-2">
                          <span class="text-600 ">Challan No: {{ tableData.challan_no }}</span>
                          <!-- {{ tableData.challan_no }} -->
                        </div>
                        <div class="my-2">
                          <span class="text-600 ">GRN No:</span>
                          {{ tableData.grn_no }}
                        </div>
                        <div class="my-2">
                          <span class="text-600 ">Invoice Date:</span>
                          {{ tableData.invoice_date }}
                        </div>
                      </div>
                    </div>
                    <!-- /.col -->
                  </div>

                  <div class="mt-4">
                    <div class="table-responsive">
                      <table class="table table-bordered brc-default-l1">
                        <thead class="bg-none table-dark">
                          <tr class="">
                            <th class="text-110">SL No</th>
                            <th class="text-110">Description</th>
                            <th class="text-110">Rack No</th>
                            <th class="text-110">UOM</th>
                            <th class="text-110">Qty</th>
                            <th class="text-110">Unit Price</th>
                            <th class="text-110" width="140">Amount</th>
                          </tr>
                        </thead>

                        <tbody class="text-95 text-secondary-d3">
                          <tr v-if="table_length < 1">
                            <td colspan="7">
                              <h4 class="text-center">No Data Found</h4>
                            </td>
                          </tr>
                          <tr v-for="(data, k) in items" :key="k" v-else>
                            <td>
                              {{ items.indexOf(data) + 1 }}
                            </td>
                            <td>
                              {{ data.item_name }}
                            </td>
                            <td>
                              {{ data.rack_name }}
                            </td>
                            <td>
                              {{ data.uom_name }}
                            </td>
                            <td>{{ data.qty }}</td>
                            <td>
                              {{ data.price }}
                            </td>
                            <td>
                              {{ data.qty * data.price }}
                            </td>
                            <!-- <td class="text-95">$10</td>
                                            <td class="text-secondary-d2">$20</td> -->
                          </tr>
                          <tr>
                            <td colspan="5" class="border-none text-600 text-110">Extra note such as company or payment information...</td>
                            <td class="text-150 text-600 ">TOTAL</td>
                            <td class="text-150 text-600 ">{{
                              this.fields.total
                            }}</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <!-- <div class="row mt-2">
                      <div
                        class="
                          col-12 col-sm-7
                          text-grey-d2 text-95
                          mt-2 mt-lg-0
                        "
                      >
                        Extra note such as company or payment information...
                      </div>

                      <div
                        class="
                          col-12 col-sm-5
                          text-grey
                          order-first order-sm-last
                        "
                      >
                        

                        <div
                          class="row align-items-center bgc-primary-l3 p-2"
                        >
                          <div class="col-8 text-right">Total Amount</div>
                          <div class="col-4">
                            <span class="text-150 text-success-d3 opacity-2">{{
                              this.fields.total
                            }}</span>
                          </div>
                        </div>
                      </div>
                    </div> -->


                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- custom invoice -->
          <!-- end row -->

          <div
            v-if="fields.isHidden"
            id="printBarcode"
            class="row"
            style="display: none"
          >
            <div class="col-md-12">
              <!-- Basic Information -->
              <div class="panel panel-default printArea">
                <div class="panel-collapse" style="">
                  <div class="table-responsive">
                    <div style="border-radius: 5px; width: 100%">
                      <table class="custom-font-table table table-bordered">
                        <tbody>
                          <tr>
                            <td>
                              <barcode
                                v-for="(data, k) in items"
                                :key="k"
                                :value="data.item_code"
                                tag="svg"
                              ></barcode>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <!-- /.col -->
                  </div>
                </div>
              </div>

              <!-- Advance Information -->
            </div>
            <!-- END col md 12 -->
          </div>
          <!-- end row -->
        </div>
        <!-- panel body  -->
      </div>
      <!-- panel  -->
    </div>
  </div>
  <!-- /.page-content -->
</template>

<script>
export default {
  name: "StoreReceiveShow",
  data() {
    return {
      fields: {
        total: 0,
        isHidden: true,
      },
      table_length: "",
      tableData: "",
    };
  },
  props: ["dbdata"],
  mounted() {
    console.log(this.dbdata);
  },
  created() {
    this.tableData = this.dbdata;
    this.table_length = this.tableData.details.length;
    this.items = this.tableData.details;
    let total = 0;
    $.each(this.items, function (index, val) {
      if (val.value !== "") {
        total += val.qty * val.price;
      }
    });

    this.fields.total = total;
  },
  computed: {},
  methods: {
    printBarcode() {
      let prtContent = document.getElementById("printBarcode");
    },
  },
};
</script>

<style>
.text-secondary-d1 {
  color: #728299 !important;
}
.page-header {
  margin: 0 0 1rem;
  padding-bottom: 1rem;
  padding-top: 0.5rem;
  border-bottom: 1px dotted #e2e2e2;
  display: -ms-flexbox;
  display: flex;
  -ms-flex-pack: justify;
  justify-content: space-between;
  -ms-flex-align: center;
  align-items: center;
}
.page-title {
  padding: 0;
  margin: 0;
  font-size: 1.75rem;
  font-weight: 300;
}
.brc-default-l1 {
  border-color: #dce9f0 !important;
}

.ml-n1,
.mx-n1 {
  margin-left: -0.25rem !important;
}
.mr-n1,
.mx-n1 {
  margin-right: -0.25rem !important;
}
.mb-4,
.my-4 {
  margin-bottom: 1.5rem !important;
}

hr {
  margin-top: 1rem;
  margin-bottom: 1rem;
  border: 0;
  border-top: 1px solid rgba(0, 0, 0, 0.1);
}

.text-grey-m2 {
  color: #888a8d !important;
}

.text-success-m2 {
  color: #86bd68 !important;
}

.font-bolder,
.text-600 {
  font-weight: 600 !important;
}

.text-110 {
  font-size: 110% !important;
}
.text-blue {
  color: #478fcc !important;
}
.pb-25,
.py-25 {
  padding-bottom: 0.75rem !important;
}

.pt-25,
.py-25 {
  padding-top: 0.75rem !important;
}
.bgc-default-tp1 {
  /* background-color: rgba(121, 169, 197, 0.92) !important; */
  background-color: #15aebf !important;
}
.bgc-default-l4,
.bgc-h-default-l4:hover {
  /* background-color: #f3f8fa !important; */
  background-color: #edfbfd !important;
}
.page-header .page-tools {
  -ms-flex-item-align: end;
  align-self: flex-end;
}

.btn-light {
  color: #757984;
  background-color: #f5f6f9;
  border-color: #dddfe4;
}
.w-2 {
  width: 1rem;
}

.text-120 {
  font-size: 120% !important;
}
.text-primary-m1 {
  color: #4087d4 !important;
}

.text-danger-m1 {
  color: #dd4949 !important;
}
.text-blue-m2 {
  color: #68a3d5 !important;
}
.text-150 {
  font-size: 150% !important;
}
.text-60 {
  font-size: 60% !important;
}
.text-grey-m1 {
  color: #7b7d81 !important;
}
.align-bottom {
  vertical-align: bottom !important;
}
.border-none{
  border: none !important;
}
</style>
