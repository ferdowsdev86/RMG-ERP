<template>
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,.5);">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h5 class="modal-title">Slip Print</h5>
                    <button type="button" class="close" @click="$emit('hideModal')">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- STEP 1 -->
                    <div v-if="step === 1" class="text-center">
                        <h6 class="mb-3">Select Print Type</h6>

                        <button
                            type="button"
                            class="btn btn-primary mr-2"
                            @click="selectType('Cutting')"
                        >
                            Cutting
                        </button>

                        <button
                            type="button"
                            class="btn btn-success"
                            @click="selectType('Sewing')"
                        >
                            Sewing
                        </button>
                    </div>

                    <!-- STEP 2 -->
                    <div v-if="step === 2">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label><b>Type</b></label>
                                <input type="text" class="form-control" v-model="form.type" readonly>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label><b>Sample No</b></label>
                                <input type="text" class="form-control" v-model="form.req_no" readonly>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label><b>Order No</b></label>
                                <input type="text" class="form-control" v-model="form.order_code" readonly>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label><b>Style</b></label>
                                <input type="text" class="form-control" v-model="form.style">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label><b>Color</b></label>
                                <input type="text" class="form-control" v-model="form.color">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label><b>Qty</b></label>
                                <input type="number" class="form-control" v-model="form.quantity" readonly>
                            </div>
                        </div>

                        <hr>

                        <!-- PRINT AREA -->
                        <div id="printBatchArea" ref="printBatchArea" style="position: absolute; left: -99999px; top: 0; margin-top:-5px; margin-left:0px; page-break-after: always; border-bottom: 1px dashed #000; width:70px;">
                            <div
                                v-for="(item, index) in printItems"
                                :key="item.serial"
                                class="label-box"
                            >
                            <br>
                                <div class="label-line text-center">{{ form.buyer }}</div>
                                <div class="label-line text-center">{{ form.brand }}</div>
                                <div class="label-line text-center">{{ form.req_no }}</div>
                                <div class="label-line text-center">{{ form.style.length > 14?form.style.slice(0, 14):form.style }}</div>
                                <div class="label-line text-center">{{ form.color.length > 14?form.color.slice(0, 14)+'...':form.color }}</div>

                                <div class="qr-wrap">
                                    <qrcode-vue
                                        :value="item.qrValue"
                                        :size="50"
                                        level="H"
                                    />
                                </div>

                                <div class="serial">
                                    {{ index + 1 }} / {{ printItems.length }}<br>
                                    <!-- {{ item.serial }} -->
                                </div>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-2">
                    <button
                        v-if="step === 2"
                        type="button"
                        class="btn btn-secondary btn-sm"
                        @click="step = 1"
                    >
                        Back
                    </button>

                    <button
                        v-if="step === 2"
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="printSlip"
                    >
                        Print
                    </button>

                    <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        @click="$emit('hideModal')"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import QrcodeVue from 'qrcode.vue'
export default {
    name: 'QrSlipModal',
    props: {
        req: {
            type: Object,
            default: () => ({})
        },
        attributes: {
          type: Object,
          default: () => ({})
        }
    },
    components: {
        QrcodeVue
    },
    data() {
        return {
            step: 1,
            form: {
                id: '',
                buyer: '',
                brand: '',
                type: '',
                req_no: '',
                order_code: '',
                style: '',
                color: '',
                quantity: ''
            },
            printItems: []
        }
    },
    mounted() {
        this.resetForm();
    },
    methods: {
        resetForm() {
            this.form.id = this.req.id || '';
            this.form.buyer = this.attributes?.buyers?.[this.req?.buyer] || '';
            this.form.brand = this.attributes?.brands?.[this.req?.brand] || '';
            this.form.req_no = this.req.req_no || '';
            this.form.order_code = this.req.order_code || '';
            this.form.style = this.req.stl_no || '';
            this.form.color = this.req.color || '';
            this.form.quantity = this.req.quantity || '';
        },

        selectType(type) {
            this.form.type = type;
            this.step = 2;
            this.buildPrintItems();
        },

        buildPrintItems() {
            const qty = Math.max(1, parseInt(this.form.quantity) || 1);
            const now = Date.now();

            this.printItems = Array.from({ length: qty }, (_, index) => {
                // const serial = `${now}-${index + 1}`;
                const serial = `${index + 1}`;

                return {
                    serial,
                    qrValue: this.form.id+'-'+serial
                    /*qrValue: JSON.stringify({
                        id: this.form.id,
                        s: serial
                    })*/
                };
            });
        },

        printSlip() {
            this.buildPrintItems();

            this.$nextTick(() => {
                setTimeout(() => {
                    const source = this.$refs.printBatchArea;
                    if (!source) return;

                    // clone hidden print block
                    const clone = source.cloneNode(true);

                    // canvas -> image
                    const sourceCanvases = source.querySelectorAll('canvas');
                    const cloneCanvases = clone.querySelectorAll('canvas');

                    cloneCanvases.forEach((canvas, index) => {
                        const originalCanvas = sourceCanvases[index];
                        if (!originalCanvas) return;

                        const img = document.createElement('img');
                        img.src = originalCanvas.toDataURL('image/png');
                        img.style.width = originalCanvas.width + 'px';
                        img.style.height = originalCanvas.height + 'px';
                        img.style.display = 'block';
                        img.style.margin = '0 auto';

                        canvas.parentNode.replaceChild(img, canvas);
                    });

                    const printContents = clone.innerHTML;
                    const printWindow = window.open('', '', 'width=900,height=700');

                    printWindow.document.write(`
                        <html>
                            <head>
                                <title>Print Slip</title>
                                <style>
                                    @page {
                                        size: 1in 2in;
                                        margin: 0;
                                    }

                                    body {
                                        margin: 0;
                                        padding: 0;
                                        font-family: Arial, sans-serif;
                                    }

                                    .print-sheet {
                                        width: 1in;
                                    }

                                    .label-box {
                                        width: 1in;
                                        height: 2in;
                                        box-sizing: border-box;
                                        padding: 6px;
                                        padding-top: 0px;
                                        overflow: hidden;
                                        page-break-after: always;
                                        position: relative;
                                    }

                                    .label-box:last-child {
                                        page-break-after: auto;
                                    }

                                    .label-line {
                                        font-size: 9px;
                                        line-height: 1.2;
                                        margin-bottom: 2px;
                                        word-break: break-word;
                                        text-align: center
                                    }

                                    .qr-wrap {
                                        text-align: center;
                                        margin-top: 0px;
                                    }

                                    .serial {
                                        font-size: 9px;
                                        text-align: center;
                                        margin-top: 2px;
                                        margin-bottom: 2px;
                                        word-break: break-all;
                                    }

                                    img {
                                        max-width: 100%;
                                    }
                                </style>
                            </head>
                            <body onload="window.print(); window.close();">
                                <div class="print-sheet">
                                    ${printContents}
                                </div>
                            </body>
                        </html>
                    `);

                    printWindow.document.close();
                }, 100);
            });
        }
    }
}
</script>

<style scoped>
.print-label {
    display: flex;
    justify-content: center;
    margin-top: 10px;
}

.label-box {
    width: 2in;
    height: 2in;
    border: 1px solid #000;
    padding: 8px;
    box-sizing: border-box;
    font-size: 12px;
    background: #fff;
}

.label-title {
    text-align: center;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 8px;
}
</style>