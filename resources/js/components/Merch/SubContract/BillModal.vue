<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
          class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
          <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
              <div class="modal-content">
                  <div class="modal-header bg-primary text-white text-left">
                      <div class="col-md-5 d-flex">
                          <a class="view prev_btn-job text-white" @click="hideModal" title="Hide Modal">
                              <i class="las la-chevron-left text-white" style="border: 1px solid #ffffff;"></i>
                          </a>
                          <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">Sub Contract {{ item.contract_no }} Bill Submit Form</h5>
                      </div>
                  </div>
                  <div class="modal-body" style="padding: 0px 15px;">
                      <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                          <template v-if="loader">
                              <div class="row">
                                  <div class="col">
                                      <div class="panel">
                                          <div class="panel-body pt-5">
                                              <div class="pageload report-section-fixed">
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
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </template>
                          <template v-else>
                              <div class="row">
                                <table class="table table-borderless table-sm" style="width: 100%;">
                                    <tbody>
                                        <tr>
                                            <td colspan="8" style="text-align: center;">
                                                <h3>{{ item.unit_id ? $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.unit_id)).hr_unit_name : null }}</h3>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><b>Contract No.</b></td>
                                            <td><b>:</b> {{ item.contract_no }}</td>
                                            <td><b>Type</b></td>
                                            <td><b>:</b> {{ item.type === 1 ? 'Official' : 'Unofficial' }}</td>
                                            <td><b>Supplier</b></td>
                                            <td><b>:</b> {{ item.supplier_id ? Object.values($parent.attributes.suppliers).find(sup => parseInt(sup.id) === parseInt(item.supplier_id)).sup_name : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Contract Date</b></td>
                                            <td><b>:</b> {{ $parent.dateFormat(item.contract_date) }}</td>
                                            <td><b>Expiry Date</b></td>
                                            <td><b>:</b> {{ item.expiry_date ? $parent.dateFormat(item.expiry_date) : null }}</td>
                                            <td></td>
                                            <td></td>
                                            <!-- <template v-if="item.type === 2">
                                                <td v-if="item.type === 2"><b>Line</b></td>
                                                <td v-if="item.type === 2"><b>:</b> {{ Object.values($parent.attributes.unit_wise_lines).find(line => parseInt(line.hr_line_id) === parseInt(item.hr_line_id)).hr_line_name }}</td>
                                            </template>
                                            <template v-else><td colspan="2"></td></template> -->
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <div class="row mt-3">
                                                    <div class="col-md-2">
                                                        <div class="form-group has-float-label has-required">
                                                            <input type="text" class="form-control" v-model="item.invoice_no" id="invoice_no">
                                                            <label for="invoice_no">Invoice No.</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group has-float-label has-required">
                                                            <input type="date" class="form-control" v-model="item.invoice_date" id="invoice_date">
                                                            <label for="invoice_date">Invoice Date</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group has-float-label">
                                                            <input type="file" class="form-control"  @change="onFileChange($event)" id="files" ref="files" multiple="multiple"/>
                                                            <label :for="'file_path'">File</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" class="form-control"  @change="item.remarks" id="remarks" />
                                                            <label :for="'remarks'">Remarks</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                 </table>
                                 <table class="table table-bordered table-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th class="text-center">Buyer</th>
                                            <th class="text-center">Style</th>
                                            <th class="text-center">Order</th>
                                            <th class="text-center">Delivery Date</th>
                                            <th class="text-center">Order Qty</th>
                                            <th class="text-center">Billed Qty</th>
                                            <th class="text-center">Input Qty</th>
                                            <th class="text-center">CM</th>
                                            <th class="text-center">Value</th>
                                            <th class="text-center">Bill Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="item.order_list.length > 0">
                                            <tr v-for="(data,i) in item.order_list" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ data.b_shortname }}</td>
                                                <td class="text-center">{{ data.stl_no }}</td>
                                                <td class="text-center">{{ data.order_code }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ $parent.dateFormat(data.order_delivery_date) }}</td>
                                                <td class="text-center">{{ data.order_qty }} </td>
                                                <td class="text-center">{{ data.currentShippedQty }} </td>
                                                <td class="text-center" width="125">
                                                    <input type="number" class="form-control text-center" v-model="data.shipped_qty" @input="rowCalculate(data)">
                                                </td>
                                                <td class="text-center">{{ data.order_cm }}</td>
                                                <td class="text-right">{{ numberFormat(data.value,2) }}</td>
                                                <td class="text-right">{{ numberFormat(parseFloat(data.received_value||0),2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(item.total_qty,0) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(item.total_shipped_qty) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(parseFloat(item.total_rcvd_qty||0),0) }}</b></td>                                                
                                                <td style="text-align: center;"><b>{{ numberFormat(item.total_cm) }}</b></td>
                                                <td style="text-align: right;"><b>{{ numberFormat(item.total_value,2) }}</b></td>
                                                <td style="text-align: right;"><b>{{ numberFormat(parseFloat(item.total_rcvd_value||0),2) }}</b></td>
                                            </tr>
                                        </template> 
                                    </tbody>
                                </table>
                              </div>
                          </template>
                      </div>
                  </div>
                  <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                          @click="hideModal"><i class="las la-times"></i> Close</button>
                        <button type="button" class="btn btn-sm btn-primary" :disabled="billBtnDisable" @click="saveData()"><i
                            v-if="billBtnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Submit</button>
                  </div>
              </div>
          </div>
      </div>
  </template>

  <script>
  export default {
      name:'BillModal',
      data() {
        return {
            loader:true,
            billBtnLoader:false,
            billBtnDisable:false,
        }
      },
      props:['item'],
      created() {
        this.item.invoice_no = '';
        this.item.invoice_date = this.currentDate();
        this.item.files = [];
        this.item.remarks = '';
        this.item.shipped_qty = [];
        this.item.order_id = [];
        console.log(this.item);
      },
      mounted() {
        this.loader = false;
      },
      methods: {
        onFileChange(event) {
            this.item.files = event.target.files;
        },
        currentDate()
        {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0'); // Months are zero-indexed
            const day = String(today.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        },
        hideModal()
        {
            this.$emit('hideModal');
        },
        numberFormat(value,decimal)
        {
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
        },
        rowCalculate(data)
        {
            if(data.shipped_qty > (data.order_qty - data.currentShippedQty)){
                data.shipped_qty = data.order_qty - data.currentShippedQty;
            }
            
            data.received_value = (parseInt(data.shipped_qty||0) * data.order_cm).toFixed(2);
            this.item.total_rcvd_qty = this.item.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.received_qty||0),0);
            this.item.total_rcvd_value = this.item.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.received_value||0),0);
        },
        async saveData()
        {
            console.log(this.item);
            if(this.billBtnDisable)
            {
                return;
            }
            let flag = false;
            if(parseFloat(this.item.total_rcvd_value) <= 0)
            {
                flag = true;
                $.notify('Bill value must be greater than 0','error');
            }
            if(!this.item.invoice_no)
            {
                flag = true;
                $.notify('Please enter invoice no','error');
            }
            if(!this.item.invoice_date)
            {
                flag = true;
                $.notify('Please enter invoice date','error');
            }

            if(!flag)
            {
                
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };
                let formData = new FormData();
                if(this.item.files)
                {
                    for(var i = 0; i < this.item.files.length; i++) {
                        let file = this.item.files[i];
                        formData.append("files[" + i + "]", file);
                    }
                }

                formData.append("item", JSON.stringify(this.item));
                this.errors = {};
                this.billBtnDisable = true;
                this.billBtnLoader = true;
                await axios.post('/merch/sub-contract-bill-submit',formData, config)
                .then((res) => {
                    this.billBtnLoader = false;
                    this.billBtnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.$parent.getListData();
                        this.hideModal();
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }
            }
        },
  }
  </script>

  <style scoped>
  table th{
      text-transform: capitalize;
      white-space: nowrap;
      text-align: center;
  }
  table td{
      white-space: nowrap;
  }
  </style>
