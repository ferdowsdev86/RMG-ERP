<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Bill {{ item.subject.invoice_no }} Journal</h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="sampleModal">
                        <div class="modal-content-result content-result" id="body_result_section">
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
                                <div class="container-fluid table-responsive">
                                    <template v-if="journal.length > 0">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">

                                            <li class="nav-item" v-for="(entry,i) in journal" :key="i">
                                                <a class="nav-link" :class="i == 0 ? 'active' : ''" :id="`journal${i}-tab`" data-toggle="tab"
                                                :href="`#journal${i}`" role="tab" :aria-controls="`journal${i}`" aria-selected="true">{{ types[entry.entry_type_id] }} Voucher</a>
                                            </li>

                                        </ul>

                                        <!-- Tab panes -->
                                        <div class="tab-content" id="myTabContent">
                                            <template v-for="(entry,i) in journal">
                                                <div class="tab-pane fade" :key="i" :class="i == 0 ? 'show active' : ''" :id="`journal${i}`" role="tabpanel" :aria-labelledby="`journal${i}-tab`">
                                                    <table class="table table-borderless" :key="i+'_1'">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 15%;border-top: none !important">Code:</td>
                                                                <td style="width: 10%;border-top: none !important">Date:</td>
                                                                <td style="width: 15%;border-top: none !important">Unit:</td>
                                                                <td style="width: 30%;border-top: none !important">Fiscal Year:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 15%;border-top: none !important">
                                                                    <strong>{{ entry.code }}</strong>
                                                                </td>
                                                                <td style="width: 10%;border-top: none !important">
                                                                    <strong>{{ dateFormat(entry.date) }}</strong>
                                                                </td>
                                                                <td style="width: 15%;border-top: none !important">
                                                                    <strong>{{ entry.items[0].cost_centre.unit.hr_unit_name }}</strong>
                                                                </td>
                                                                <td style="width: 30%;border-top: none !important">
                                                                    <strong>{{ entry.fiscal_year.title ? entry.fiscal_year.title : '' }}&nbsp;|&nbsp;{{ dateFormat(entry.fiscal_year.start)+' To '+dateFormat(entry.fiscal_year.end) }}</strong>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-bordered" :key="i+'_2'">
                                                        <thead>
                                                            <tr>
                                                                <th style="text-align: center;">Cost Centre</th>
                                                                <th style="text-align: center;">Group</th>
                                                                <th style="text-align: center;">Ledger</th>
                                                                <th style="text-align: center;">Currency</th>
                                                                <th style="text-align: center;">Debit</th>
                                                                <th style="text-align: center;">Credit</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="entry.items.length > 0">
                                                                <tr v-for="(item,j) in entry.items" :key="i+'_'+j+'_3'">
                                                                    <td>{{ item.cost_centre ? '['+item.cost_centre.code+'] '+item.cost_centre.name : '' }}</td>
                                                                    <td>{{ item.chart_of_account ? '['+item.chart_of_account.account_group.code+'] '+item.chart_of_account.account_group.name : '' }}</td>
                                                                    <td>
                                                                        <a class="text-primary" style="cursor: pointer">
                                                                            {{ item.chart_of_account ? '['+item.chart_of_account.code+'] '+item.chart_of_account.name : '' }}
                                                                        </a>
                                                                        <br>{{item.narration}}
                                                                    </td>
                                                                    <td class="text-center">BDT</td>
                                                                    <td class="text-right">{{ item.debit_credit == "D" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.amount) : '' }}</td>
                                                                    <td class="text-right">{{ item.debit_credit == "C" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.amount) : '' }}</td>
                                                                </tr>
                                                            </template>

                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td colspan="4">
                                                                    <h5><strong>Total</strong></h5>
                                                                </td>
                                                                <td style="font-weight: bold;" class="text-right total-debit" :class="diffCheck(entry) == true ? 'bg-danger' : 'bg-success'">
                                                                    {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry.items.filter(item =>
                                                                    item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0)) }}
                                                                </td>
                                                                <td style="font-weight: bold;" class="text-right total-credit" :class="diffCheck(entry) == true ? 'bg-danger' : 'bg-success'">
                                                                    {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry.items.filter(item =>
                                                                    item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0)) }}
                                                                </td>
                                                            </tr>

                                                            <tr v-if="diffCheck(entry) == true">
                                                                <td colspan="4">
                                                                    <h5><strong>Difference</strong></h5>
                                                                </td>

                                                                <td style="font-weight: bold;" class="text-right debit-difference">
                                                                    {{ diffAmount(entry,'D') }}
                                                                </td>
                                                                <td style="font-weight: bold;" class="text-right credit-difference">
                                                                    {{ diffAmount(entry,'C') }}
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>

                                                    <p class="mb-2" :key="i+'_3'">In words (BDT): <strong style="text-transform: capitalize;">{{ convertNumberToWords(entry.debit,'BDT') }} only.</strong></p>
                                                    <h6 :key="i+'_4'"><strong>Narration</strong></h6>
                                                    <p :key="i+'_5'">{{ entry.notes }}</p>
                                                </div>
                                            </template>

                                        </div>
                                            <!-- <table class="table mt-5">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 33%;border-top: none !important" class="text-center pl-4 pr-4">
                                                            <strong>{!! entry->preparedBy ? entry->preparedBy->name : '&nbsp;' !!}</strong>
                                                            <hr class="mt-0 pt-0 mb-0 pb-0" style="border-top: 2px solid black">
                                                            Prepared by
                                                        </td>
                                                        <td style="width: 33%;border-top: none !important" class="text-center pl-4 pr-4">
                                                            <strong>{!! entry->reviewedBy ? entry->reviewedBy->name : '&nbsp;' !!}</strong>
                                                            <hr class="mt-0 pt-0 mb-0 pb-0" style="border-top: 2px solid black">
                                                            Reviewed by
                                                        </td>

                                                        <td style="width: 33%;border-top: none !important" class="text-center pl-4 pr-4">
                                                            <strong>{!! entry->approvedBy ? entry->approvedBy->name : '&nbsp;' !!}</strong>
                                                            <hr class="mt-0 pt-0 mb-0 pb-0" style="border-top: 2px solid black">
                                                            Approved by
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table> -->
                                    </template>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BillJournal",
    data() {
        return {
            loader:false,
            journal:[],
            types:{ 3: 'Receipt', 4: 'Payment', 5: 'Journal' }
        };
    },
    props: ["item","units"],
    created() {
        this.loader = true;
        this.getJournal();
    },
    methods: {
        async getJournal() {
            await axios.get(`/accounting/bill-finance-journals/${this.item.subject_id}`)
                .then(response => {
                    if(response.data.status == 'success')
                    {
                        this.journal = Object.values(response.data.entries);
                    }else{
                        $.notify(response.data.message,response.data.status);
                    }

                    this.loader = false;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        diffCheck(entry)
        {
            const debit = entry.items.filter(item => item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            const credit = entry.items.filter(item => item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            if(parseFloat(debit).toFixed(2) !== parseFloat(credit).toFixed(2))
            {
                return true;
            }
            return false;
        },
        diffAmount(entry,type)
        {
            const debit = entry.items.filter(item => item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            const credit = entry.items.filter(item => item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            if(type == 'D' && parseFloat(debit).toFixed(2) > parseFloat(credit).toFixed(2))
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(parseFloat(debit) - parseFloat(credit));
            }else if(type == 'C' && parseFloat(debit).toFixed(2) < parseFloat(credit).toFixed(2)){
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(parseFloat(credit) - parseFloat(debit));
            }
            return null;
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

    },
};
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}


/* This bridges the gap so you can mouse into the tooltip without it disappearing */



/* CSS Triangles - see Trevor's post */


#invoice_table td b {
    font-size: 10px;
}

#invoice_table th,
#invoice_table th {
    white-space: nowrap;
}

.input_size {
    font-size: 10px;
    height: 30px !important;
}

.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
    margin: 0;
    vertical-align: middle;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #101010;
    -webkit-transition: 0.4s;
    transition: 0.4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #089bab;
}

input:focus+.slider {
    box-shadow: 0 0 1px #101010;
}

input:checked+.slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
</style>
