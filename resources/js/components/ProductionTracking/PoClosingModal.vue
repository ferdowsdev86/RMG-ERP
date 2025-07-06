<template>
    <div>
        <div class="modal fade show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000090;">
            <div class="modal-dialog modal-xl modal-dialog-scrollable" style="background-color: white;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">PO Closing...</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered" style="font-size: 22px;">
                            <thead>
                                <tr>
                                    <th colspan="7" style="font-size: 22px;">Style</th>
                                    <td nowrap colspan="2" style="font-size: 22px;">: {{ data.style_no }}</td>
                                </tr>
                                <tr>
                                    <th colspan="7" style="font-size: 22px;">Order Code</th>
                                    <td nowrap colspan="2" style="font-size: 22px;">: {{ data.order_code }}</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td style="vertical-align: middle; padding: 8px 17px 8px 8px;">
                                        <div v-if="partiallyChecked == false" style="display: flex; justify-content: center; align-items: center;">
                                            <label class="custom-checkbox">
                                                <input type="checkbox" v-model="checkedAll">
                                                <span class="checkmark" :class="{ checked: checkedAll }"></span>
                                            </label>
                                        </div>
                                        <div v-if="partiallyChecked == true" style="display: flex; justify-content: center; align-items: center;">
                                            <label class="custom-checkbox-partial">
                                                <input type="checkbox" v-model="checkedAll">
                                                <span class="checkmark-partial" :class="{ checked: checkedAll }"></span>
                                            </label>
                                        </div>
                                    </td>
                                    <th nowrap style="font-size: 20px;">PO No.</th>
                                    <th nowrap style="font-size: 20px;">PO Qty</th>
                                    <th nowrap style="font-size: 20px;">Sewing In</th>
                                    <th nowrap style="font-size: 20px;">Sewing Out</th>
                                    <th nowrap style="font-size: 20px;">Total Reject</th>
                                    <th nowrap style="font-size: 20px;">WIP</th>
                                    <th nowrap style="font-size: 20px;">Reject Qty</th>
                                    <th nowrap style="font-size: 20px;">PO Ex Fty Date</th>
                                </tr>
                                <!-- <tr>
                                    <th style="font-size: 22px;" v-for="n in 12" :key="'h' + n">{{ n }}{{ n == 1 ? 'st' : n == 2 ? 'nd' : n == 3 ? 'rd' : 'th' }}</th>
                                </tr> -->
                                <tr v-for="(_data, _d) in values" :key="'v' + _d" class="fs-15">
                                    <td style="vertical-align: middle; padding: 8px 17px 8px 8px;">
                                        <div style="display: flex; justify-content: center; align-items: center;">
                                            <label class="custom-checkbox">
                                                <input type="checkbox" v-model="_data.is_close">
                                                <span class="checkmark" :class="{ checked: _data.is_close }"></span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>{{ _data.po_no }}</td>
                                    <td class="text-center">{{ _data.po_qty }}</td>
                                    <td class="text-center">{{ groupedByPo[_data.po_id]?.total_clr_qty }}</td>
                                    <td class="text-center">{{ groupedByPo[_data.po_id]?.total_prod_qty }}</td>
                                    <td class="text-center">{{ groupedByPo[_data.po_id]?.total_reject_qty }}</td>
                                    <td class="text-center">{{ groupedByPo[_data.po_id]?.total_wip }}</td>
                                    <td class="text-center" width="135">
                                        <input type="number" class="form-control text-center" style="width: 125px;" v-model="_data.reject_qty">
                                    </td>
                                    <td class="text-center">{{ _data.po_ex_fty }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer" style="position: relative;">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" @click="$emit('closeModal')">Close</button>
                        <button type="button" class="btn btn-success" @click="savePoClosingRecord">
                            <i v-if="saving" class="las la-spinner la-spin"></i>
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
    'name': 'PoClosingModal',
    props: ['data', 'opr_id', 'fields'],
    data() {
        return {
            saving: false,
            checkedAll: false,
            groupedByPo: [],
            values: [],
            // rejectAll: [],
        }
    },

    // computed: {
    computed: {
        allChecked() {
            return this.data.values.length > 0 && this.data.values.every(item => item.is_close === true);
        },
        allUnchecked() {
            return this.data.values.length > 0 && this.data.values.every(item => !item.is_close);
        },
        partiallyChecked() {
            return !this.allChecked && !this.allUnchecked;
        }
    },
    // },

    watch: {
        'checkedAll': function (n, p) {
            this.$emit('checkAll', this.checkedAll);
        },
        // 'allChecked': function (n, p) {
        //     this.$emit('checkAll', true);
        // },
        // 'allUnchecked': function (n, p) {
        //     this.$emit('checkAll', false);
        // }
    },

    mounted() {
        this.saving = false;
    },
    created(){
        this.groupedByPo = this.data.groupedByPo;
        console.log(this.groupedByPo);
        this.values = this.data.values;
    },
    methods: {
   
        async savePoClosingRecord() {
            try {
                // this.data.values.forEach(el => {
                //     if(el.reject_qty > 0){
                //         rejectAll
                //     }
                // });
                const payload = {
                    opr_id      : this.opr_id,
                    prod_date   : this.fields.production_date,
                    fields      : this.fields,
                    values      : this.values,
                    data        : this.data,
                };

                this.saving = true;
                const response = await axios.post('/production-tracking/save-po-closeing-record', payload);
                if (response.data.status === 'success') {
                    // console.log('closing');
                    this.$emit('closeModal');
                    // console.log('end closing');
                    this.saving = false;
                    // this.$emit('saveSuccess', response.data.data);
                    $.notify('PO closing status updated successfully!', 'success');
                } else {
                    $.notify(response.data.message || 'Something went wrong', 'error');
                }
            } catch (error) {
                this.saving = false;
                console.error(error);
                $.notify('Failed to close po from production', 'error');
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
.fs-15{
    font-size: 15px;
}
</style>
