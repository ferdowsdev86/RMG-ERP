<template>
    <div>
        <transition name="slide">
            
            <div class="custom-offcanvas">
                <!-- Header -->
                <div class="offcanvas-header d-flex justify-between items-center p-3 border-bottom">
                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="$emit('close-modal')">
                    <i class="las la-chevron-left"></i>
                    </a>
                    <h5 style="margin-top: 6px;margin-left: 12px;" class="offcanvas-title">PO View
                    </h5>
                    <button v-if="is_approval" type="button" class="btn btn-sm btn-success" style="margin:0 auto;" @click="approvedPO()">
                        <i class="las la-check-circle"></i> Approved
                    </button>
                    <button type="button"
                          class="btn btn-sm btn-primary hidden-print pull-right"
                          @click="printReport()"
                          data-toggle="tooltip"
                          data-placement="top"
                          title=""
                          data-original-title="Print Report"
                          style="font-size: 14px;margin-left: 10px;margin-right: 10px;position:absolute; right:0;">
                          <i class="las la-print"></i>
                      </button>
                </div>
                <!-- Body -->
                <!-- Header -->
                <div v-if="pageLoader" class="panel">
                    <div class="panel-body">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
                <div v-else class="container bg-white pt-0" id="printArea">
                    <div class="container-fluid py-3" style="margin-bottom:10px;">
                        
                        <div class="row align-items-start">
                            <!-- Left: Logo and Purchase Order -->
                            <div class="col-sm-6 " style="width:49%; float: left;">
                                <div>
                                    <img :src="base_url+'/images/mconlogo.png'" alt="MCon Logo" style="height: 48px;" class="mb-1" />
                                    
                                </div>
                            </div>
                            <!-- Right: Company Info -->
                            <div class="col-sm-6" style="width:50%; float: left;">
                                <div class="">
                                    <!-- Vertical line using Bootstrap utility (or use a border) -->
                                    <div>
                                        <div class="fw-bold">MCon Trading Ltd.</div>
                                        <div class="small">
                                            <div><span class="text-muted">&#128222;</span> +88 096 7841 1412 (Ext. –
                                                1131)</div>
                                            <div><span class="text-primary">&#128231;</span> info@mconbd.com</div>
                                            <div><span class="text-primary">&#128279;</span> www.mconbd.com</div>
                                            <div><span class="text-primary">&#128205;</span> M-19 & M-14, Section–14,
                                                Mirpur, Dhaka–1216, Bangladesh.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4 style="marging-top:10px; text-align:center; font-weight:600">Purchase Order</h4>
                    </div>
                    
                    <div class="mx-auto">
                        <table class="table table-bordered align-middle mb-0 w-100" style="width:100%;">
                            <tbody>
                                <tr>
                                    <td colspan="2" class="w-50" style="padding: 0px 10px;">
                                        <strong>Customer Name:</strong> {{ po.customer_name }}
                                    </td>
                                    <td colspan="2" class="text-right" style="text-align:right;padding: 0px 5px;">
                                        <div>
                                            <barcode :value="po.po_code" tag="svg"
                                                :options="{ height: 25, displayValue: false, }">
                                            </barcode>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding: 0px 5px;">
                                        <strong>PO Info:</strong>
                                    </td>
                                    <td colspan="2" class="text-right" style="padding: 0px 5px;">
                                        <strong>PO Ref. No:</strong> PO-{{ po.po_code }}<br />
                                        <strong>PO Date:</strong> {{ po.po_date }}<br />
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding: 0px 5px;">
                                        <strong>Attention:</strong>
                                    </td>
                                    <td colspan="2" class="text-right" style="padding: 0px 5px;">
                                        <strong>Delivery Location:</strong> MCON TRADING LTD House-1358,<br />
                                        Road-50 (old), 9 (New), Avenue-11, Mirpur-DOHS,<br />
                                        Dhaka-1216
                                    </td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <table class="table table-bordered align-middle mt-3 w-100" style="width:100%; margin-top: 10px;">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%; background: #e4e4e4; border: 1px solid #ccc;padding: 0px 5px;">SL</th>
                                <th class="text-center" style="width: 10%; background: #e4e4e4; border: 1px solid #ccc; padding: 0px 5px;">Category</th>
                                <th style="width: 35%; background: #e4e4e4; border: 1px solid #ccc; padding: 0px 5px;">Item Description</th>
                                <th class="text-center" style="width: 10%; background: #e4e4e4; border: 1px solid #ccc; padding: 0px 5px;">Unit</th>
                                <th class="text-center" style="width: 20%; background: #e4e4e4; border: 1px solid #ccc; padding: 0px 5px;">Unit Price</th>
                                <th class="text-center" style="width: 10%; background: #e4e4e4; border: 1px solid #ccc; padding: 0px 5px;">Qty</th>
                                <th class="text-center" style="width: 20%; background: #e4e4e4; border: 1px solid #ccc;padding: 0px 5px; white-space: nowrap;">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, k) in po_details">
                                <td class="text-center" style="padding: 0px 5px;">{{ ++k }}</td>
                                <td class="text-center"  style="padding: 0px 5px;">{{ item.category_name }}</td>
                                <td  style="padding: 0px 5px;">{{ item.product_name }}</td>
                                <td class="text-center"  style="padding: 0px 5px;">{{ item.unit_name }}</td>
                                <td class="text-center"  style="padding: 0px 5px;">
                                    <input v-if="is_approval" type="text" v-model="item.unit_price" @change="amountCalculation(item)" class="form-control text-right" />
                                    <p v-else>{{ item.unit_price }}</p>
                                </td>
                                <td class="text-right"  style="padding: 0px 5px;">
                                    <input v-if="is_approval" type="text" v-model="item.po_qty" @change="amountCalculation(item)" class="form-control text-center" />
                                    <p v-else>{{ item.po_qty }}</p>
                                </td>
                                <td class="text-right"  style="padding: 0px 5px;">{{ item.total_price }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr> 
                                <th colspan="5" class="text-right"  style="padding: 0px 5px;">Sub Total</th>
                                <th class="text-right fw-bold"  style="padding: 0px 5px;">{{ po.total_po_qty }}</th>
                                <th class="text-right fw-bold"  style="padding: 0px 5px;">{{ po.total_amount }}</th>
                            </tr>
                            <tr>
                                <th colspan="6" class="text-right"  style="padding: 0px 5px;">Discount (-)</th>
                                <th class="text-right fw-bold"  style="padding: 0px 5px;">{{ po.discount_amount }}</th>
                            </tr>
                            <tr>
                                <th colspan="6" class="text-right"  style="padding: 0px 5px;">Vat (+)</th>
                                <th class="text-right fw-bold"  style="padding: 0px 5px;">{{ po.vat_amount }}</th>
                            </tr>
                            <tr>
                                <th colspan="6" class="text-right"  style="padding: 0px 5px;">Total</th>
                                <th class="text-right fw-bold"  style="padding: 0px 5px;">{{ po.net_amount }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    <div><strong>In word: {{ convertNumberToWords(po.net_amount,'BDT')}} Taka only </strong></div>
                    <div class="mt-3"><strong>Remarks:</strong> </div>
                    <div class="mt-4">
                        <div><strong>Terms & Conditions</strong></div>
                        <ol>
                            <li>N/A</li>
                        </ol>
                    </div>
                    <div class="text-right mt-5">
                        <strong>PO Issued by {{ po.created_by }}</strong>
                    </div>
                </div>

            </div>
        </transition>
    </div>
</template>
<script>
import { http } from "@/http";
export default {
    name: "PoSingleView",
    components: {
        
    },
    data() {
        return {
            base_url: window.location.origin,
            pageLoader: false,
            po_details:[],
            poinfo:{},
            fields: {
                warehouse_id:null,
                category_id:null,
                customer_id:null,
                product_id:null,
                unit_id:null,
                opr_id:null,
                po_date:null,
                total_amount:0,
                discount_amount:0,
                discount:0,
                vat_amount:0,
                vat:0,
                net_amount:0,
                products: []
            }
        };
    },
    props:['po', 'is_approval'],
    created() {
        this.previewPoData();
        this.poinfo = this.po;
    },
    computed: {},
    methods: {
        previewPoData() {
            this.pageLoader = true;
            axios.get(this.base_url+'/mcontrading/sales/sales-po/'+this.po.id)
                .then(res => {
                    if(res.data.type == 'success'){
                        this.po_details = res.data.values.poDetails;
                        this.poinfo = res.data.values.poInfo;
                        this.pageLoader = false;
                    }else{
                        $.notify(res.data.message, res.data.type);
                    } 
                })
                .catch(err => {
                    console.log(err);
                });
        },

        amountCalculation(p) {
            p.total_price = p.unit_price * p.po_qty;
            this.totalAmountCalculation();
        },
        totalAmountCalculation() {
            this.po.total_amount = 0;
            // po.total_amount
            this.po_details.forEach(p => {
                this.po.total_amount += parseFloat(p.total_price) || 0;
            });
            this.po.total_po_qty = 0;
            this.po_details.forEach(p => {
                this.po.total_po_qty += parseFloat(p.po_qty) || 0;
            })
            this.po.discount = 0;
            this.po.vat = 0;
            this.po.discount = (this.poinfo.discount_amount / this.poinfo.total_amount)*100;
            this.po.vat = (this.poinfo.vat_amount / this.poinfo.total_amount)*100;
            this.po.discount_amount = 0;
             this.po.vat_amount = 0;
            this.po.discount_amount = ((this.po.total_amount * (this.po.discount || 0)) / 100).toFixed(2);
            this.po.vat_amount = ((this.po.total_amount * (this.po.vat || 0)) / 100).toFixed(2);
            this.po.net_amount = parseFloat(this.po.total_amount - this.po.discount_amount + this.po.vat_amount).toFixed(2);
        },
        printReport(){
            var base_url = window.location.origin;
            var print = new SimplePrint({
              styles: [
                  base_url + "/assets/css/print/production/bundle_slip2.css",
              ],
            });
            print.render(document.getElementById("printArea"));
        },
        approvedPO() {
            if (confirm('Are you sure you want to approve this po?')) {
                $('.app-loader').show();
                //  axios.post('/mcontrading/sales/sales-po', this.fields)
                let data = {po_id: this.po, po_details: this.po_details,};
                axios.post(this.base_url+'/mcontrading/sales/po-approved', data)
                    .then(res => {
                        $.notify(res.data.message, res.data.type);
                        if(res.data.type == 'success'){
                            location.reload();
                            $('.app-loader').hide();
                        } 
                    })
                    .catch(err => {
                        console.log(err);
                    });
            }
        },
        isNumeric(value) {
            return !isNaN(parseFloat(value)) && isFinite(value);
        },
        convertNumberToWords(number, currency) {
            const hyphen = ' ';
            const conjunction = ' and ';
            const separator = ' ';
            const negative = 'negative ';
            const decimal = ' point ';

            let cents;
            switch (currency) {
                case "USD":
                case "GBP":
                case "EUR":
                cents = ' cent';
                break;
                case "TK":
                case "BDT":
                cents = ' poysha';
                break;
                default:
                cents = ' cent';
            }

            const dictionary = {
                0: 'zero',
                1: 'one',
                2: 'two',
                3: 'three',
                4: 'four',
                5: 'five',
                6: 'six',
                7: 'seven',
                8: 'eight',
                9: 'nine',
                10: 'ten',
                11: 'eleven',
                12: 'twelve',
                13: 'thirteen',
                14: 'fourteen',
                15: 'fifteen',
                16: 'sixteen',
                17: 'seventeen',
                18: 'eighteen',
                19: 'nineteen',
                20: 'twenty',
                30: 'thirty',
                40: 'forty', // Corrected the spelling error from 'fourty' to 'forty'
                50: 'fifty',
                60: 'sixty',
                70: 'seventy',
                80: 'eighty',
                90: 'ninety',
                100: 'hundred',
                1000: 'thousand',
                1000000: 'million',
                1000000000: 'billion',
                1000000000000: 'trillion',
                1000000000000000: 'quadrillion',
                1000000000000000000: 'quintillion'
            };

            if (!this.isNumeric(number)) {
                return false;
            }

            if ((number >= 0 && parseInt(number) < 0) || parseInt(number) < 0 - Number.MAX_SAFE_INTEGER) {
                // overflow
                console.error('convertNumberToWords only accepts numbers between -' + Number.MAX_SAFE_INTEGER + ' and ' + Number.MAX_SAFE_INTEGER);
                return false;
            }

            if (number < 0) {
                return negative + this.convertNumberToWords(Math.abs(number), currency);
            }

            // Format number with 2 decimal places
            number = parseFloat(number).toFixed(2);

            let string = '';
            let fraction = null;

            if (number.toString().includes('.')) {
                [number, fraction] = number.toString().split('.');
            }

            switch (true) {
                case number < 21:
                string = dictionary[number];
                break;
                case number < 100:
                const tens = Math.floor(number / 10) * 10;
                const units = number % 10;
                string = dictionary[tens];
                if (units) {
                    string += hyphen + dictionary[units];
                }
                break;
                case number < 1000:
                const hundreds = Math.floor(number / 100);
                const remainder1 = number % 100;
                string = dictionary[hundreds] + ' ' + dictionary[100];
                if (remainder1) {
                    string += ' ' + this.convertNumberToWords(remainder1, currency);
                }
                break;
                default:
                const baseUnit = Math.pow(1000, Math.floor(Math.log(number) / Math.log(1000)));
                const numBaseUnits = Math.floor(number / baseUnit);
                const remainder2 = number % baseUnit;
                string = this.convertNumberToWords(numBaseUnits, currency) + ' ' + dictionary[baseUnit];
                if (remainder2) {
                    string += separator + this.convertNumberToWords(remainder2, currency);
                }
            }

            if (fraction !== null && this.isNumeric(fraction)) {
                // Check if the decimal part is .00 and exclude it
                if (fraction === '00' || fraction === '0') {
                // Do nothing
                } else {
                string += conjunction;

                const isZero = fraction.toString().charAt(0) === '0';

                if (isZero) {
                    const words = Array.from(fraction.toString()).map(number => dictionary[number]);
                    string += words.join(' ');
                } else {
                    switch (true) {
                    case fraction < 21:
                        string += dictionary[fraction];
                        break;
                    case fraction < 100:
                        const tens = Math.floor(fraction / 10) * 10;
                        const units = fraction % 10;
                        string += dictionary[tens];
                        if (units) {
                        string += hyphen + dictionary[units];
                        }
                        break;
                    }
                }

                if (currency !== 'BDT' && currency !== 'TK') {
                    if (fraction < 10) {
                    string += cents;
                    } else {
                    string += cents + 's';
                    }
                } else {
                    string += cents;
                }
                }
            }

            return string;
        },
    }
};
</script>
<style scoped>
    @media print {
        table.purchase-order {
            width: 100%;
            border-collapse: collapse;
        }

        table.purchase-order th,
        table.purchase-order td {
            padding: 8px 12px;
            border: 1px solid #000;    
            vertical-align: top;     
        }

        table.purchase-order thead th {
            padding-top: 12px;
            padding-bottom: 12px;
            background: #f2f2f2;     
        }
    }
    .color-list .col-sm-12.col-md-12 {
        padding-top: 0px;
    }
    /* Slide from right */
.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}
.slide-enter-to, .slide-leave-from {
  transform: translateX(0);
}

/* Optional styling for offcanvas */
.custom-offcanvas {
  position: fixed;
  top: 0;
  right: 0;
  height: 100%;
  width: 70%;
  background: #fff;
  z-index: 1050;
  box-shadow: -2px 0 5px rgba(0,0,0,0.3);
  overflow-y: auto;
}


</style>
