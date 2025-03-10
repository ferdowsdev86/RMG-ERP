<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printMainUdForwarding()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="downloadMainUdForwardingDoc()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Word File Download"
                                        style="font-size: 14px"
                                    >
                                        <i class="fa fa-file-word-o"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center">Main UD Forwarding Report<span class="type-name">{{ fields.ud_report_type.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ') }}</span></h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea" :style="`background: url('https://erp.mbm.group/assets/letterheads/${data.file.unit.hr_unit_short_name.toLowerCase()}-letterhead.svg') repeat-y center top; width: 210mm; margin: 0 auto; border: 1px solid #efefef; padding-left: 5mm; padding-right: 5mm;`">
                            <div class="col" id="brac-bank-first-page" style="padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height" id="firstPageOnly">
                                    <div class="col" v-if="fields.ud_report_type == 'erp_amend'">
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px; margin-top: 100px;">{{ data.file.file_no }}/{{ data.file.unit.hr_unit_short_name }}/{{ data.file.bank != null ? data.file.bank.short_code + '/' : '/' }}{{ getYearSuffixForRef }}</p>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">{{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}</p>
                                        <br>
                                        <br>
                                        <!-- <br>
                                        <br>
                                        <br/>
                                        <br/> -->
                                        <p style="font-weight: 600 !important; font-size: 12px; text-align: left;">
                                            To <br />
                                            The Chairman <br />
                                            Utilization Declaration Committee <br />
                                            BGMEA Complex, 7/7 A, Sector-17 <br />
                                            Block-H1, Uttara <br />
                                            Dhaka.
                                        </p>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px">
                                            Dear Sir,
                                        </p>
                                        <br>
                                        <p><b>Subject: </b><span style="text-decoration: underline;">Amendment of UD No. {{ data.ud_no }} dated {{ data.ud_date }} against Contract no. {{ getSalesContractInfo() }} Value {{ data.currency }} {{ this.numberFormat(data.sales_contract_value, 2, '.', ',') }} of {{ data.buyer.b_name }}, {{ data.buyer.country.cnt_name }}</span></p>
                                        <br/>
                                        <p>Back-to-Back {{ data.btb_info_in_string }}</p>
                                        <br />
                                        <p>These L/C are against form contract No. {{ getSalesContractInfo() }} Value {{ data.currency }} {{ this.numberFormat(data.sales_contract_value, 2, '.', ',') }} of {{ data.buyer.b_name }}, {{ data.buyer.country.cnt_name }}. We request you incorporate the aforesaid change in the subject UD.</p>
                                        <br />
                                        <p style="font-weight: 600; font-size: 12px;">
                                            Thanking you, <br />
                                            Yours truly,
                                        </p>
                                    </div>

                                    <div class="col" v-if="fields.ud_report_type == 'custom_amend'">
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px; margin-top: 100px;">{{ data.sales_contracts[0].file_no }}/{{ data.sales_contracts[0].b_shortname }}/{{ data.sales_contracts[0].short_code }}/{{ data.sales_contracts[0].contract_yr }}</p>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">{{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}</p>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600 !important; font-size: 12px; text-align: left;">
                                            To <br />
                                            The Chairman <br />
                                            Utilization Declaration Committee <br />
                                            BGMEA Complex, 7/7 A, Sector-17 <br />
                                            Block-H1, Uttara <br />
                                            Dhaka.
                                        </p>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px">
                                            Dear Sir,
                                        </p>
                                        <br>
                                        <p><b>Subject: </b><span style="text-decoration: underline;">Amendment of UD No. {{ fields.custom_ud_no }} dated {{ fields.custom_ud_date }} against {{ data.sales_contracts_in_string }} Value {{ data.currency_symbol }} {{ this.numberFormat(data.total_sales_contract_value, 2, '.', ',') }} of {{ data.sales_contracts[0].b_name }}, {{ data.sales_contracts[0].b_country }}</span></p>
                                        <br/>
                                        <p>Back-to-Back {{ data.btb_info_in_string }}</p>
                                        <br />
                                        <p>These L/C are against form {{ data.sales_contracts_in_string }} Value {{ data.currency_symbol }} {{ this.numberFormat(data.total_sales_contract_value, 2, '.', ',') }} of {{ data.sales_contracts[0].b_name }}, {{ data.sales_contracts[0].b_country }}. We request you incorporate the aforesaid change in the subject UD.</p>
                                        <br />
                                        <p style="font-weight: 600; font-size: 12px;">
                                            Thanking you, <br />
                                            Yours truly,
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { data } from 'jquery';


export default {
    name: "UDAmendmentCertificate",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            image_src: "",
            month: [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ],
        };
    },
    props: ["data", "fields"],

    created() {
        $(".app-loader").hide();
    },

    computed: {
        getYearSuffixForRef() {
            const givenDateString = this.data.sales_contracts[0].contract_issue_date;

            // Create a Date object from the string
            const givenDate = new Date(givenDateString);

            // Get the year, month, day, etc., from the created Date object
            const year = givenDate.getFullYear();

            return year % 100;
        }
    },

    methods: {
        getSalesContractInfo: function() {
            let string = '';

            string += this.data.sales_contracts.map(item => item.lc_contract_no + ' dated: ' + item.lsd + ', ')

            return string;
        },
        
        onScroll: function (event) {},
        printMainUdForwarding() {
            var base_url = window.location.origin;
            let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/btb-cirtificate-report-${this.data.file.unit.hr_unit_short_name.toLowerCase()}.css`;

            // Store the original title
            const originalTitle = document.title;

            // Set new title for printing
            if (this.fields.ud_report_type == 'erp_amend') {
                document.title = `ud-amendment-certificate-${this.data.file.file_no}_${this.data.file.unit.hr_unit_short_name}_${this.data.file.bank != null ? this.data.file.bank.short_code + '_' : ''}${new Date().getFullYear()}`;
            }
            
            if (this.fields.ud_report_type == 'custom_amend') {
                document.title = `ud-amendment-certificate-${this.data.sales_contracts[0].file_no}_${this.data.sales_contracts[0].unit}_${this.data.sales_contracts[0].short_code}_${this.data.sales_contracts[0].contract_yr}`;
            }

            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    unitSpecificLetterheadCss,
                ],
            });

            print.render(document.getElementById("printArea"));

            // Restore original title after a short delay
            setTimeout(() => {
                document.title = originalTitle;
            }, 1000);
        },
        downloadMainUdForwardingDoc() {
            let filename = '';
            if (this.fields.ud_report_type == 'erp_amend') {
                filename = `ud-amendment-certificate-${this.data.file.file_no}_${this.data.file.unit.hr_unit_short_name}_${this.data.file.bank != null ? this.data.file.bank.short_code + '_' : ''}${this.getYearSuffixForRef}.docx`;
            }
            
            if (this.fields.ud_report_type == 'custom_amend') {
                filename = `ud-amendment-certificate-${this.data.sales_contracts[0].file_no}_${this.data.sales_contracts[0].unit}_${this.data.sales_contracts[0].short_code}_${this.data.sales_contracts[0].contract_yr}.docx`;;
            }
            

            let formData = new FormData();
            formData.append('filename', filename);
            formData.append('data', JSON.stringify(this.data)); // Convert object to JSON string
            formData.append('fields', JSON.stringify(this.fields)); // Convert object to JSON string

            axios.post('/commercial/import/ud/generate-ud-amendment-certificate-docx', formData, { responseType: 'blob' })
            .then(response => {
                // Create a download link
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;

                // Extract filename if available
                const contentDisposition = response.headers['content-disposition'];
                if (contentDisposition) {
                    const matches = contentDisposition.match(/filename="(.+)"/);
                    if (matches && matches.length > 1) {
                        filename = matches[1];
                    }
                }

                link.setAttribute('download', filename);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            })
            .catch(error => {
                console.error('Error generating Word file:', error);
            });
        },
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
};
</script>
<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}
.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit; /* [1] */
    z-index: 1055; /* [2] */
}
span {
    font-size: 12px;
}

#brac-bank-first-page, #mtb-first-page, #others-first-page {
    min-height: 298mm; 
    max-height: 298mm;
    line-height: 15px;
}

.type-name {
    color: #137400; 
    font-size: 16px;
}

.type-name::before {
    content: " | ";
}
</style>
