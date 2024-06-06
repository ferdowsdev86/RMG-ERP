<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-8 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">C&F Import Bill - {{ item.billData.bl_no }}</h5>
                              </div>
                              <div class="col-md-4 text-right">
                                   <button
                                      type="button"
                                      class="btn btn-sm btn-primary hidden-print"
                                      @click="printReport()"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="Print Report"
                                      style="font-size: 14px"
                                  >
                                      <i class="las la-print text-white"></i>
                                  </button>
                                 <!--<a :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel`"
                                      target="_blank"
                                      class="btn btn-sm btn-info hidden-print"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="Excel Download"
                                      style="font-size: 14px"
                                  >
                                      <i class="fa fa-file-excel-o"></i>
                                  </a>
                                  <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/pdf`"
                                      target="_blank"
                                      class="btn btn-sm btn-danger hidden-print"
                                      data-toggle="tooltip"
                                      data-placement="top"
                                      title=""
                                      data-original-title="PDF Download"
                                      style="font-size: 14px"
                                  >
                                      <i class="fa fa-file-pdf-o"></i>
                                  </a> -->
                              </div>
                          </div>

                      </div>
                      <div class="modal-body">
                          <div style="width: 65%; margin: 0 auto;"  id="printArea">
                              <table class="table table-borderless c-table" width="100%">
                                  <tbody>
                                      <tr>
                                          <td style="text-transform:uppercase;text-align:center;padding-bottom:10px;">
                                              <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 18px;border: 2px solid black;width: 300px;margin: 0 auto;">C&F Import Bill ({{ item.billData.type }})</h5>
                                              <p><b style="font-size: 13px;">Invoice Date : </b>{{ $parent.dateFormat(item.bill_of_date) }}</p>
                                          </td>
                                      </tr>
                                  </tbody>
                              </table>
                              <template v-if="item.billData.type === 'Internal'">


                                <table class="table table-bordered c-table" width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="9%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">File No.</b></td>
                                            <td width="42%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ item.billData.file_no }}</b></td>
                                            <td width="20%" style="text-align:right;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">BL No.:</b></td>
                                            <td width="30%" style="text-align:right;border-bottom: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">{{ item.billData.bl_no }}</b></td>
                                        </tr>
                                        <tr>
                                            <td style="border-top: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">B/E No.</b></td>
                                            <td style="border-top: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ item.billData.bill_no }}</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">Cartons:</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-bottom: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">{{ item.billData.package }}</b></td>
                                        </tr>
                                        <tr>
                                            <td style="border-top: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">Date</b></td>
                                            <td style="border-top: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ item.billData.bill_date }}</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">INV Value:</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">$ {{ item.billData.pkg_value }}</b></td>
                                        </tr>
                                    </tbody>
                                </table>
                                </br>
                                <table class="table table-bordered c-table" width="100%">
                                    <tbody>
                                        <tr>
                                            <td colspan="3" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"><b style="font-size: 16px;">Miscellaneous</b></td>
                                        </tr>
                                        <template v-for="(group,i) in groups">
                                            <template v-for="(category,j) in group">
                                                <tr :key="i+'_'+j">
                                                    <td style="font-weight:bold;border-bottom:1px solid white;" colspan="3"><span v-if="i === 0">{{ alphabets[j] }}) </span>{{ category.cat_name }}</td>
                                                </tr>
                                                <tr v-for="(type,k) in category.type_list" :key="i+'_'+j+'_'+k">
                                                    <td style="border-bottom:1px solid white;border-right:1px solid white;">{{ k+1 }}. {{ type.type_name }} </td>
                                                    <td style="text-align:right;border-bottom:1px solid white;border-left:1px solid white;border-right:1px solid white;" ><span v-if="parseInt(type.calculation) === 2">(Exc.) </span>TK</td>
                                                    <td style="text-align:right;border-bottom:1px solid white;border-left:1px solid white;">
                                                        {{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(type.amount)}}
                                                    </td>
                                                </tr>
                                            </template>
                                            <tr :key="i">
                                                <td  style="text-align:right;border-right:1px solid white;" ><b style="font-size: 14px;">SUB TOTAL</b></td>
                                                <td  style="text-align:right;border-left:1px solid white;border-right:1px solid white;" ><b style="font-size: 14px;">TK</b></td>
                                                <td  style="text-align:right;border-left:1px solid white;" v-if="i === 0" ><b style="font-size: 14px;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(total_micellaneous_cost) }}</b></td>
                                                <td  style="text-align:right;border-left:1px solid white;" v-if="i === 1" ><b style="font-size: 14px;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(total_charge) }}</b></td>
                                            </tr>
                                        </template>

                                        <tr>
                                            <td  style="text-align:right;border-right:1px solid white;"><b style="font-size: 14px;">GRAND TOTAL</b></td>
                                            <td  style="text-align:right;border-left:1px solid white;border-right:1px solid white;"><b style="font-size: 14px;">TK</b></td>
                                            <td  style="text-align:right;border-left:1px solid white;"><b style="font-size: 14px;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(grand_total) }}</b></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </template>
                            <template v-else>
                                <table class="table table-bordered c-table" width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="15%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">C&F Agent</b></td>
                                            <td width="35%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ item.billData.cnf_agent_name }}</b></td>
                                            <td width="20%" style="text-align:right;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">EPZ:</b></td>
                                            <td width="30%" style="text-align:right;border-bottom: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">{{ item.billData.epz_name }}</b></td>
                                        </tr>
                                        <tr>
                                            <td width="9%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">File No.</b></td>
                                            <td width="42%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ item.billData.file_no }}</b></td>
                                            <td width="20%" style="text-align:right;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">BL No.:</b></td>
                                            <td width="30%" style="text-align:right;border-bottom: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">{{ item.billData.bl_no }}</b></td>
                                        </tr>
                                        <tr>
                                            <td style="border-top: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">Bill/Invoice No.</b></td>
                                            <td style="border-top: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ item.billData.bill_no }}</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">Cartons:</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-bottom: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">{{ item.billData.package }}</b></td>
                                        </tr>
                                        <tr>
                                            <td style="border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"><b style="font-size: 13px;">BL Date</b></td>
                                            <td style="border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"><b style="font-size: 13px;">: {{ item.billData.bill_date }}</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;"><b style="font-size: 13px;">INV Value:</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-left: 1px solid white;border-bottom: 1px solid white;"><b style="font-size: 13px;">$ {{ item.billData.pkg_value }}</b></td>
                                        </tr>
                                        <tr>
                                            <td style="border-top: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">Exchange Rate</b></td>
                                            <td style="border-top: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ item.exchange_rate }}</b></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-right: 1px solid white;"></td>
                                            <td style="text-align:right;border-top: 1px solid white;border-left: 1px solid white;"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                </br>
                                <table class="table table-bordered table-sm" width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;font-weight: bold;text-transform: uppercase;">Particulars of Charges</td>
                                            <td style="text-align: center;font-weight: bold;text-transform: uppercase;" colspan="2">Amount</td>
                                        </tr>
                                        <tr v-for="(type, i) in groups" :key="i">
                                            <td width="75%" style="border-right: 1px solid white;"><span>{{ i+1 }}. </span>{{ type.type_name }}</td>
                                            <td style="text-align: right;border-left: 1px solid white; border-right: 1px solid white;">Tk</td>
                                            <td style="text-align: right; border-left: 1px solid white;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(type.amount)}}</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <template v-if="parseFloat(discount_amount) > 0">
                                            <tr>
                                                <td style="text-align: right;font-weight: bold;border-right: 1px solid white;">TOTAL</td>
                                                <td style="text-align: right;font-weight: bold;border-left: 1px solid white; border-right: 1px solid white;" >Tk </td>
                                                <td style="text-align: right;font-weight: bold;border-left: 1px solid white;" >{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(sub_total) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: right;font-weight: bold;border-right: 1px solid white;">ITC LESS (-)</td>
                                                <td style="text-align: right;font-weight: bold;border-left: 1px solid white; border-right: 1px solid white;" >Tk </td>
                                                <td style="text-align: right;font-weight: bold;border-left: 1px solid white;" >{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(discount_amount) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: right;font-weight: bold;border-right: 1px solid white;">GRAND TOTAL</td>
                                                <td style="text-align: right;font-weight: bold;border-left: 1px solid white; border-right: 1px solid white;" >Tk </td>
                                                <td style="text-align: right;font-weight: bold;border-left: 1px solid white;" >{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(grand_total) }}</td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                            <td style="text-align: right;font-weight: bold;border-right: 1px solid white;">GRAND TOTAL</td>
                                            <td style="text-align: right;font-weight: bold;border-left: 1px solid white; border-right: 1px solid white;" >Tk </td>
                                            <td style="text-align: right;font-weight: bold;border-left: 1px solid white;" >{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(grand_total) }}</td>
                                        </tr>
                                        </template>

                                    </tfoot>
                                </table>
                                <div class="col-md-12">
                                    <b>Remarks:</b>
                                    <p>{{ item.remarks }}</p>
                                </div>
                            </template>
                          </div>

                      </div>
                  </div>
              </div>
          </div>
  </template>

  <script>
  export default {
      name:"CNFChargeImportReport",
      props:['item'],
      data() {
          return {
              total_micellaneous_cost: 0,
              total_charge: 0,
              grand_total: 0,
              sub_total: 0,
              discount_amount: 0,
              alphabets:['A','B','C','D','E','F','G','H','I'],
              groups:[]
          };
      },
      created(){
         this.getCategories();
      },
      methods: {
        sortExternalCategories(category)
        {
            return category.sort(function(a, b) {
                // Convert both type_names to lowercase for case-insensitive sorting
                let typeA = a.type_name.toLowerCase();
                let typeB = b.type_name.toLowerCase();

                // Compare type names
                if (typeA < typeB) {
                    return -1;
                } else if (typeA > typeB) {
                    return 1;
                } else {
                    return 0;
                }
            });
        },
        async getCategories() {
            await axios.get('/accounting/bill_tracking/bill_receive/getCategories')
                .then(response => {
                    this.groups = this.item.billData.type === 'Internal' ? response.data.internal_categories : this.sortExternalCategories(response.data.external_categories);
                    this.calculateTotal();
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },
          calculateTotal() {
              let total_micellaneous_cost = 0;
              let total_charge = 0;
              let grand_total = 0;

            if(this.item.billData.type === 'Internal')
            {
                Object.values(this.groups).forEach((group,key) => {
                    Object.values(group).forEach((category) => {
                        Object.values(category.type_list).forEach((type) => {
                            let bill_child = this.item.billData.childs[parseInt(type.type_id)];
                            type.amount = bill_child ? parseFloat(bill_child.amount) : 0;
                            type.calculation = bill_child ? bill_child.calculation : type.calculation;
                            if(parseFloat(type.amount) > 0)
                            {
                                if(key === 0)
                                {
                                    total_micellaneous_cost += parseFloat(type.amount);
                                }else{
                                    total_charge += parseFloat(type.amount);
                                }
                                grand_total += parseFloat(type.amount);
                                if(parseInt(type.calculation) === 2)
                                {
                                    grand_total -= parseFloat(type.amount);
                                }
                            }
                        });
                    });
                });
                this.total_micellaneous_cost = parseFloat(total_micellaneous_cost).toFixed(2);
                this.total_charge = parseFloat(total_charge).toFixed(2);
                this.grand_total = parseFloat(grand_total).toFixed(2);
            }else{
                Object.values(this.groups).forEach((type) => {
                    let bill_child = this.item.billData.childs[parseInt(type.id)];
                    type.amount = bill_child ? parseFloat(bill_child.amount) : 0;
                    if(parseFloat(type.amount) > 0)
                    {
                        grand_total += parseFloat(type.amount);
                    }
                });
                this.sub_total = parseFloat(grand_total).toFixed(2);
                this.discount_amount = parseFloat(this.item.billData.discount_amount || 0).toFixed(2);
                this.grand_total = (parseFloat(this.sub_total) - parseFloat(this.discount_amount || 0)).toFixed(2);
            }

          },
          printReport(){
               var base_url = window.location.origin;
              // console.log(base_url + "/assets/css/your.css");
              var print = new SimplePrint({
                  styles: [
                      // base_url + "/assets/css/bootstrap-5-2-0.css",
                      base_url + "/assets/css/print/commercial/cf-import-bill.css",
                  ],
              });
              print.render(document.getElementById("printArea"));
          },
          excelDownloadReport(){
              var url =
                      "data:application/vnd.ms-excel," +
                      encodeURIComponent($("#printArea").html());
                  location.href = url;
                  return false;
          },

      },


  }
  </script>

  <style scoped>
  .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
  }
  #invoice_table th,
  #invoice_table th{
      white-space: nowrap;
  }
  </style>
