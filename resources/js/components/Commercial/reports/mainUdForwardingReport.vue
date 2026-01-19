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
                        <h4 class="text-center">Main UD Forwarding Report</h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea" :style="`background: url('https://erp.mbm.group/assets/letterheads/${data.unit.hr_unit_short_name.toLowerCase()}-letterhead.svg') repeat-y center top; width: 210mm; margin: 0 auto; border: 1px solid #efefef; padding-left: 5mm; padding-right: 5mm;`">
                            <div class="col" id="brac-bank-first-page" style="padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height" id="firstPageOnly">
                                    <div class="col">
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px; margin-top: 100px;">{{ data.file.file_no }}/{{ data.sales_contract[0].b_shortname }}/{{ data.sales_contract[0].short_code }}/{{ getYearSuffixForRef }}</p>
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
                                        <p style="font-weight: 600;"><b>Subject: </b><span style="text-decoration: underline;">Issuance of Utilization Declaration against Special Bonded Warehouse License No. {{ getLicenseNo() }}</span></p>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            We would like to inform you that, we have got {{ getSalesContractInfo() }}. We have opened the following Back-to-Back L/C for procurement the Raw Materials:
                                        </p>
                                        <br/>
                                        <div class="w-100">
                                            <table
                                                class="table table-sm table-bordered "
                                                style="display: table"
                                            >
                                                <thead>
                                                    <tr style="border-color: black;">
                                                        <th scope="col" style="text-align:center; border-color: black; font-size: 12px; padding: 3px 10px;">SL.NO</th>
                                                        <th scope="col" style="text-align:center; border-color: black; font-size: 12px; padding: 3px 10px;">BBK NO.</th>
                                                        <th scope="col" style="text-align:center; border-color: black; font-size: 12px; padding: 3px 10px;">DATE</th>
                                                        <!-- <th scope="col" style="text-align:center; border-color: black; font-size: 12px; padding: 3px 10px;">ITEMS</th> -->
                                                        <th scope="col" style="text-align:center; border-color: black; font-size: 12px; padding: 3px 10px;">VALUE</th>                                                        
                                                        <th scope="col" style="text-align:center; border-color: black; font-size: 12px; padding: 3px 10px;">SUPPLIER</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="data.btb.length == 0">
                                                        <td
                                                            colspan="5"
                                                            style="text-align: center; font-size: 12px;">
                                                            No L/C Found
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        v-for="(
                                                            btb_item, index
                                                        ) in data.btb"
                                                        :key="index"
                                                    >
                                                        <td style="font-size: 12px;text-align:center;">{{ index + 1 }}</td>
                                                        <td style="font-size: 12px;text-align:center;">{{ btb_item.bbk_reference_no }}</td>
                                                        <td style="font-size: 12px;text-align:center;">{{ btb_item.lc_date }}</td>
                                                        <!-- <td style="font-size: 12px;">{{ btb_item.btb_item_name }}</td> -->
                                                        <td style="font-size: 12px; text-align: right;">
                                                            {{ btb_item.currency_symbol }}
                                                            {{ numberFormat(btb_item.total_amend_amount, 2, '.', ',') }}
                                                        </td>                                                        
                                                        <td style="font-size: 12px;text-align:center;">{{ btb_item.sup_name }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            We request you issue Utilization Declaration agains subject Special Bonded Warehouse License.
                                        </p>
                                        <br/>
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

export default {
    name: "MainUDForwardingReport",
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
            const givenDateString = this.data.sales_contract[0].contract_issue_date;

            // Create a Date object from the string
            const givenDate = new Date(givenDateString);

            // Get the year, month, day, etc., from the created Date object
            const year = givenDate.getFullYear();

            return year;
        }
    },

    methods: {
        getSalesContractInfo: function() {
            let string = '';

            if (parseInt(this.data.sales_contract.length) === 1) {
                string += "an ";
            }

            string += this.data.sales_contract.map(contract => {
                let currencyName = (contract.currency_name === null || contract.currency_name === undefined) ? 'US' : (contract.currency_name === 'USD' ? 'US' : contract.currency_name);
                let currencySymbol = (contract.currency_symbol === null || contract.currency_symbol === undefined) ? '$' : contract.currency_symbol;

                return (
                    contract.total_invoice_sum + " Pcs " + 
                    contract.unique_items + " for export to " + 
                    contract.b_country + " against Contract No. " + 
                    (contract.lsa_status == 1 ? contract.ref_contract_no : contract.lc_contract_no) + " dated " + 
                    (contract.lsa_status == 1 ? contract.apparel_issue_date : contract.contract_issue_date) + " Value " + 
                    currencyName + currencySymbol + " " + 
                    this.numberFormat(contract.contract_value, 2, '.', '`') + 
                    " Utilizing Amount " + 
                    currencyName + currencySymbol + " " + 
                    this.numberFormat(contract.contract_value, 2, '.', '`')
                );
            }).join(", ");

            return string.replaceAll(",", ", ").replaceAll("`", ",");
        },
        getLicenseNo: function () {
            let licenseNo = null;
            switch(parseInt(this.data.unit.hr_unit_id)) {
                case 1:
                    licenseNo = '11/CUS-SBW/83 dated 1983-05-30';
                    break;

                case 2:
                    licenseNo = '806/CUS-SBW/2007 dated 14-11-2007';
                    break;

                case 3:
                    licenseNo = '2230/CUS-SBW/97 dated 1997-05-04 ';
                    break;
            }

            return licenseNo;
        },
        onScroll: function (event) {},
        printMainUdForwarding() {
            var base_url = window.location.origin;
            let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/btb-cirtificate-report-${this.data.unit.hr_unit_short_name.toLowerCase()}.css`;

            // Store the original title
            const originalTitle = document.title;

            // Set new title for printing
            document.title = `btb-certificate-${this.data.file.file_no}-${this.data.sales_contract[0].b_shortname}-${this.data.sales_contract[0].short_code}-${this.date.getFullYear()}`;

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
        downloadMainUdForwardingDoc(bank = 'others') {
            let filename = `main-ud-forwarding-${this.data.file.file_no}-${this.data.sales_contract[0].b_shortname}-${this.data.sales_contract[0].short_code}-${this.getYearSuffixForRef}.docx`;

            let formData = new FormData();
            formData.append('filename', filename);
            formData.append('data', JSON.stringify(this.data)); // Convert object to JSON string

            axios.post('/commercial/import/ud/generate-main-ud-forwarding-docx', formData, { responseType: 'blob' })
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
        this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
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
</style>
