<template>
    <div>
        <div id="modify_modal" class="modal fade show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000090;">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" style="background-color: white;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">PO Modifying...</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th class="py-1">Style</th>
                                    <td nowrap colspan="2" class="py-1">: {{ data.style_no }}</td>
                                </tr>
                                <tr>
                                    <th class="py-1">Order Code</th>
                                    <td nowrap colspan="2" class="py-1">: {{ data.order_code }}</td>
                                </tr>
                                <tr>
                                    <th class="py-1">Color</th>
                                    <td nowrap colspan="2" class="py-1">: {{ data.order_code }}</td>
                                </tr>
                                <tr>
                                    <th class="py-1">Prod Date</th>
                                    <td nowrap colspan="2" class="py-1">:</td>
                                </tr>
                                <tr>
                                    <th class="py-1">Line</th>
                                    <td nowrap colspan="2" class="py-1">:</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-bordered" style="font-size: 22px;"> 
                            <thead>
                                <tr>
                                    <th nowrap class="py-1 text-center">PO No.</th>
                                    <th nowrap class="py-1 text-center">Clr Qty</th>
                                    <th nowrap class="py-1 text-center">Prod Qty</th>
                                </tr>
                            </thead>
                            <tbody>                                
                                <tr v-for="(dt, i) in data" :key="'v' + i">
                                    <td nowrap>{{ dt.po_no }}</td>
                                    <td class="text-center">{{ dt.clr_qty }}</td>
                                    <td class="text-center" width="135">
                                        <input type="number" class="form-control text-center" style="width: 125px;" v-model="dt.prod_qty">
                                    </td>
                                </tr>
                            </tbody>
                            <thead>
                                <tr>
                                    <th nowrap class="py-1 text-right">Total</th>
                                    <th nowrap class="py-1 text-center">{{ totalClrQty }}</th>
                                    <th nowrap class="py-1 text-center">{{ totalProdQty }}</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="modal-footer" style="position: relative;">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" @click="$emit('closeModal')">Close</button>
                        <button type="button" class="btn btn-success" @click="savePoModifyRecord" :disabled="btnDisabled">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    'name': 'PoModifyModal',
    props: ['data'],
    data() {
        return {
            checkedAll: false,
            btnLoader: false,
            btnDisabled: false,
            total_prod_qty: 0,
        }
    },
    computed: {
        allChecked() {
            return this.data.values.length > 0 && this.data.values.every(item => item.is_close === true);
        },
        allUnchecked() {
            return this.data.values.length > 0 && this.data.values.every(item => !item.is_close);
        },
        partiallyChecked() {
            return !this.allChecked && !this.allUnchecked;
        },
        totalClrQty() {
            return this.data.reduce((sum, item) => {
                return sum + Number(item.clr_qty || 0);
            }, 0);
        },
        totalProdQty() {
            return this.data.reduce((sum, item) => {
                return sum + Number(item.prod_qty || 0);
            }, 0);
        }
    },
    watch: {
        'checkedAll': function (n, p) {
            this.$emit('checkAll', this.checkedAll);
        }
    },
    mounted() {
        this.total_prod_qty = this.data.reduce((sum, item) => {
            return sum + Number(item.prod_qty || 0);
        }, 0);
    },
    methods: {
        async savePoModifyRecord() {
            if(parseInt(this.totalProdQty) > parseInt(this.total_prod_qty)){
                $.notify('Total Prod Qty cannot greater than '+this.total_prod_qty, 'error');
                return;
            }

            try {
                const payload = {
                    data: this.data,
                };

                this.btnLoader = this.btnDisabled = true;                
                const rsp = await axios.post('/production-tracking/save-po-modifying-record', payload);
                console.log(rsp);
                if (rsp.data.error == false) {
                    this.$emit('closeModal');
                    $.notify('PO successfully updated', 'success');
                    this.btnLoader = this.btnDisabled = false;
                    $('#modify_modal').modal('hide');
                } else {
                    $.notify(rsp.data.msg || 'Something went wrong', 'error');
                    this.btnLoader = this.btnDisabled = false;
                }
            } catch (error) {
                console.error(error);
                $.notify('Failed to close po from production', 'error');
                this.btnLoader = this.btnDisabled = false;
            }
        }
    }
}
</script>

<style scoped>
th {
    vertical-align: middle;
}
.custom-checkbox {
  position: relative;
  margin-top: 8px;
  margin-right: -10px;
  width: 24px;
  height: 24px;
  border: 2px solid #444;
  cursor: pointer;
  display: inline-block;
  vertical-align: middle;
}

.custom-checkbox input {
  opacity: 0;
  width: 0;
  height: 0;
  position: absolute;
}

.checkmark {
  width: 100%;
  height: 100%;
  position: relative;
}

.checkmark::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: none;
}

.checkmark.checked {
    font-family: 'Line Awesome Free';
    font-weight: 900;
}

.checkmark.checked::after {
  content: "\f00d";
  font-size: 20px;
  color: red;
  display: block;
  line-height: 21px;
  top: 10px;
  right: 10px;
}

.custom-checkbox-partial {
  position: relative;
  margin-top: 8px;
  margin-right: -10px;
  width: 24px;
  height: 24px;
  border: 2px solid #444;
  cursor: pointer;
  display: inline-block;
  vertical-align: middle;
}

.custom-checkbox-partial input {
  opacity: 0;
  width: 0;
  height: 0;
  position: absolute;
}

.checkmark-partial {
  width: 100%;
  height: 100%;
  position: relative;
}

/* .checkmark-partial::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: none;
} */

.checkmark-partial {
    font-family: 'Line Awesome Free';
    font-weight: 900;
}

.checkmark-partial::after {
  content: "\f45c";
  font-size: 20px;
  color: #645a0c;
  display: block;
  line-height: 21px;
  top: 10px;
  right: 10px;
}
</style>
