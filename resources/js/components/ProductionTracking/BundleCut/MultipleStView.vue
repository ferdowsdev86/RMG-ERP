<template>
  <div>
    <div id="right_modal_item" role="dialog" class="modal right fade show" aria-modal="true"
      style="display: block;background:rgba(0,0,0,0.5);">
      <div class="modal-dialog modal-xl right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <div class="row w-100">
              <div class="col-md-8 text-left d-flex">
                <a class="view prev_btn-job" @click="$emit('hideModal')">
                  <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center capitalize">
                  Multiple Statement View
                </h5>
              </div>
              <div class="col-md-4 text-right d-flex justify-content-end align-items-center">
                <span type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport">
                  <i class="las la-print"></i> Print
                </span>
                <a target="_blank" class="btn btn-sm btn-danger ml-3" :href="pdfUrl"><i
                    class="fa fa-file-pdf-o text-white"></i></a>
              </div>
            </div>
          </div>

          <div class="modal-body" id="printArea">
            <div v-if="pageloader" class="pageload report-section-fixed">
              <div class="animationLoading">
                <div id="container-loader">
                  <div id="one"></div>
                  <div id="two"></div>
                  <div id="three"></div>
                </div>
                <div id="four"></div>
                <div id="five"></div>
                <div id="six"></div>
              </div>
            </div>


            <div v-else>
              <!-- Header row with title center + logo right -->
              <div class="d-flex justify-content-between align-items-center my-2">
                <!-- Left side empty -->
                <div style="flex:1;"></div>

                <!-- Center Cutting Statement -->
                <div style="flex:1; text-align:center;">
                  <h3 style="text-decoration: underline; margin:0;">
                    Cutting Statement
                  </h3>
                </div>

                <!-- Right side logo or unit name -->
                <div style="flex:1; text-align:right; margin-bottom:10px;">
                  <img v-if="statement.length && statement[0].hr_unit_logo"
                      :src="statement[0].hr_unit_logo"
                      :alt="statement[0].unit_name"
                      style="max-width:100px; height:auto;">
                  <h5 v-else style="margin:0;">
                    Unit - {{ statement[0]?.unit_name }}
                  </h5>
                </div>
              </div>

              <!-- Loop through each statement -->
              <div v-for="(group, lineId) in groupedStatements" :key="lineId" class="mt-2 mb-2">

                <!-- Summary: show only once using first item -->
                <table class="table table-bordered table-sm mt-2 mb-2" style="width:100%;">
                  <tbody>
                    <tr>
                      <td><b>Buyer</b></td>
                      <td>{{ group[0].buyer_name }}</td>
                      <td><b>Order</b></td>
                      <td>
                        <span v-for="(order, i) in JSON.parse(group[0].order_data)" :key="i">
                          {{ order.order_code }}
                        </span>
                      </td>
                      <td><b>Description</b></td>
                      <td colspan="3">{{ group[0].stl_description }}</td>
                    </tr>
                    <tr>
                      <td><b>Gmt. Qty</b></td>
                      <td>{{ group[0].order_qty }}</td>
                      <td><b>Color</b></td>
                      <td>
                        <span v-for="(clr, i) in JSON.parse(group[0].clr_data)" :key="i">
                          {{ clr.clr_name }} - {{ clr.clr_addt_name }}
                        </span>
                      </td>
                      <td><b>Color Qty</b></td>
                      <td colspan="3">{{ group[0].clr_qty }}, <b>Excess Cut - {{ group[0].excess_cut_prctg }}%</b></td>
                    </tr>
                    <tr>                      
                      <td><b>Line</b></td>
                      <td>{{ group[0].hr_line_name }}</td>
                      <td><b>Input Date</b></td>
                      <td>{{ group[0].statement_date }}</td>
                      <td><b>Style</b></td>
                      <td>{{ group[0].style_name }}</td>
                      <td><b>Season</b></td>
                      <td>{{ group[0].se_name }}</td>
                    </tr>
                  </tbody>
                </table>

                <!-- PO + Sizes table for each statement inside the group -->
                <div v-for="(st, idx) in group" :key="idx">

                  <h4 class="my-2">
                    <span style="text-decoration: underline; font-weight: bold; font-size:15px;">ST-{{ st.statement_id }}</span>
                    <!-- <span v-if="st.st_sg">(Shrinkage - {{ st.st_sg }})</span> -->
                  </h4>


                  <table class="table table-bordered table-sm mt-2 mb-2" style="width:100%;">
                    <thead>
                      <tr>
                        <th>{{ st.cut_no }}</th>
                        <th style="text-align:center;">PO</th>
                        <th v-for="size in st.sizes" :key="size.size_no" style="text-align:center;">
                          {{ size.size_no }}
                        </th>
                        <th style="text-align:center;">Total</th>
                        <th style="text-align:center;">Delivery Date</th>
                        <th style="text-align:center;">Country</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(po, pidx) in st.po_data" :key="pidx">
                        <td style="text-align:center;">{{ pidx + 1 }}</td>
                        <td style="text-align:center;">
                          {{ po.po_no }}
                          <span v-if="po.split_po_no" class="text-danger">
                            <br>Split-{{ po.split_po_no }}
                          </span>
                        </td>
                        <td v-for="size in st.sizes" :key="size.size_no" style="text-align:center;">
                          {{ po.size[size.size_no] ?? 0 }}
                        </td>
                        <td style="text-align:center;">{{ po.total_qty }}</td>
                        <td style="text-align:center;">{{ po.delivery_dt }}</td>
                        <td style="text-align:center;">{{ po.country }}</td>
                      </tr>
                      <!-- total row -->
                      <tr>
                        <td colspan="2" style="text-align:center;"><b>Total</b></td>
                        <td v-for="size in st.sizes" :key="'total-' + size.size_no" style="text-align:center;">
                          <b>{{ size.size_qty }}</b>
                        </td>
                        <td style="text-align:center;"><b>{{ st.total_qty }}</b></td>
                        <td colspan="2"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <br/>
              </div>

            </div>
            <!-- footer -->
            <div class="footer-content" style="margin-top:20px; overflow:hidden;">
              <!-- Issued -->
              <div style="width:33%; float:left; text-align:center;">
                <div>{{ statement.length ? statement[0].name : '' }}</div>
                <hr style="margin:1px;">
                <div>Issued</div>
              </div>

              <!-- Spacer -->
              <!-- <div style="width:33%; float:left;">&nbsp;</div> -->
              <div style="width:33%; float:left; text-align:center;">
                <div>Grand Total Qty : {{ grandTotal }}</div>
              </div>

              <!-- Received -->
              <div style="width:33%; float:left; text-align:center;">
                <div>&nbsp;</div>
                <hr style="margin:1px;">
                <div>Received</div>
              </div>
            </div>

          </div> <!-- modal-body -->
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "MultipleStView",
  props: {
    statement: {
      type: Array,
      required: true
    }
  },
  data() {
    return {
      pageloader: false
    }
  },
  computed: {
    pdfUrl() {
      const ids = this.statement.map(st => st.statement_id).join(",");
      return `/production/bundle-cut/multiple-statement?ids=${ids}`;
    },
    groupedStatements() {
      const groups = {};

      this.statement.forEach(st => {
        // console.log("st", st);
        // check line_id same or not if same push in one array and not match anotehr array push
        if (groups[st.line_id]) {
          groups[st.line_id].push(st);
        } else {
          groups[st.line_id] = [st];
        }

      });

      console.log("groups1", Object.values(groups));

      return groups;
    },
     statementWithSum() {
      return this.statement.map(st => {
        const sumQty = st.po_data.reduce((sum, po) => sum + Number(po.total_qty || 0), 0);
        return {
          ...st,
          po_total_qty: sumQty
        };
      });
    },
    // grand total of all po_data total_qty
    grandTotal() {
      return this.statement.reduce((grand, st) => {
        const sumQty = st.po_data.reduce((sum, po) => sum + Number(po.total_qty || 0), 0);
        return grand + sumQty;
      }, 0);
    }
  },
  methods: {
    printReport() {
      const base_url = window.location.origin;
      const print = new SimplePrint({
        styles: [base_url + "/assets/css/print/production/multi-bundle-st.css"],
      });
      print.render(document.getElementById("printArea"));
    },
  }
}
</script>

<style scoped>
@media print {
  .heading-table {
    margin-bottom: 20px !important;
    border: 1px solid black;
    padding: 5px !important;
    margin-top: 20px;
  }

  table {
    margin-top: 10px;
  }
}

.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}

.right-modal-width {
  width: 95% !important;
}
</style>
