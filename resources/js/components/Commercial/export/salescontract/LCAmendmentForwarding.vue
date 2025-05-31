<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">

                    
                        <div class="col-md-6 d-flex">
                            <a
                                class="view prev_btn-job"
                                @click="$emit('hideModal')"
                                data-toggle="tooltip"
                                data-dismiss="modal"
                                data-placement="top"
                                title=""
                                data-original-title="FOC Certificate"
                            >
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5
                                class="modal-title right-modal-title text-center capitalize"
                                id="modal-title-right"
                            >Sales Contract Forwarding</h5>
                        </div>
                        <div class="col-md-6 text-right">
                            <a
                            class="prev_btn btn btn-danger btn-sm"
                            data-toggle="tooltip"
                            data-dismiss="modal"
                            @click="$emit('hideModal')"
                            ><i class="las la-times"></i> Cancel
                        </a>
                        <button
                            type="button"
                            class="btn btn-primary btn-sm"
                            @click="printFunction()"
                            tabindex="0"
                        >
                            <i class="fa fa-print"></i> Print
                        </button>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div
                        class="modal-content-result content-result"
                        id="body_result_section"
                    >
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row" v-if="loader">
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
                                <div v-else class="container-fluid">
                                    <div class="row mb-4">

                                        <div class="col-md-3">
                                            <div class="form-group has-requierd has-float-label">
                                                <input type="text" v-model="fields.lc_contract_no" id="sc_contract_no" class="form-control" readonly>
                                                <label for="lc_bank_branch_id">Sales Contract No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group has-requierd has-float-label">
                                                <v-select
                                                    class="select-data"
                                                    id="lc_bank_branch_id"
                                                    v-model="fields.amend_list"
                                                    :options="amendList" multiple
                                                    label="amend_no"
                                                    :reduce="(amend) => amend.amend_no" placeholder="Select Amend No. ..."
                                                ></v-select>
                                                <label for="lc_bank_branch_id">Amend No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group has-requierd has-float-label">
                                                <v-select
                                                    class="select-data"
                                                    id="reason"
                                                    v-model="fields.reason"
                                                    :options="reasonList"
                                                    label="value"
                                                    :reduce="(amend) => amend.key" placeholder="Select Please ..."
                                                ></v-select>
                                                <label for="reason">Alternate Option</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3" v-if="fields.reason === 'remarks'">
                                            <div class="form-group has-requierd has-float-label">
                                                <input type="text" v-model="fields.remarks" id="remarks" class="form-control">
                                                <label for="remarks">Description</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group has-requierd has-float-label">
                                                <button
                                                    type="button"
                                                    @click="generateReport"
                                                    class="btn btn-success"
                                                >
                                                    <i class="fa fa-search"></i> Generate
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="printAreaOdc"  style="margin: 0;padding: 0;">
                                        <div class="row" v-if="report_loader">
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
                                        <div class="row" v-else>
                                            <div class="col-md-12 letter-container border" v-if="showReport" :style="`background-image: url(${url}/assets/images/letterheads/${report_data.hr_unit_short_name}.png);background-repeat: no-repeat;background-position: top center;background-size: cover;height: 100vh;padding-top: 150px;margin-top: 0px;`">
                                                <div class="fixed-a4-height" style="width:90%;margin: 0 auto;">

                                                    <p>{{ report_data.code }}</p><br>
                                                    <p>
                                                    {{ report_data.current_date }}
                                                    </p>
                                                    <br />
                                                    <p>The Manager,</p>
                                                    <p>{{report_data.bank_name}}</p>
                                                    <p>{{ report_data.bank_address}}</p>
                                                    <br />

                                                    <p>Dear Sir,</p>
                                                    <br />
                                                    <table class="table table-borderless subject">
                                                        <tbody>
                                                            <tr>
                                                                <td width="60px;padding:0;vertical-align: top;"><b>Subject: </b></td>
                                                                <td style="vertical-align: top;text-decoration:underline;">
                                                                    <template v-if="report_data.lc_contract_type === 'Contract'">
                                                                        <b v-if="report_data.main_amend">Submission of Original Export Sales Contract.</b>
                                                                        <b v-else>Submission of Original Export Sales Contract (AM-{{ report_data.amend_list.length > 1 ? (report_data.sales_contract_amend.map(amend => amend.amend_no.toString().length === 1 ? '0'+amend.amend_no : amend.amend_no).join(', ')) : (report_data.amend_no.toString().length === 1 ? '0'+report_data.amend_no : report_data.amend_no) }})          </b>
                                                                    </template>
                                                                    <template v-else>
                                                                        <b>Submission of Original Export LC.</b>
                                                                    </template>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                    <p style="text-align:justify;">
                                                        <template v-if="report_data.lc_contract_type === 'ELC'">
                                                            We are submitting herewith the following original LC to your Good Bank for lien purpose.
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="report_data.amend_no === '0'">
                                                                We are submitting herewith the following Original Sales Contract to your Good Bank for lien purpose.
                                                            </template>
                                                            <template v-else>
                                                                We are submitting herewith the following Original Sales Contract to your Good Bank for lien purpose.
                                                            </template>
                                                        </template>
                                                        <br>
                                                        Details as below:
                                                    </p>

                                                    <table class="table table-bordered border-black amend" style="width:100%;">
                                                            <tbody>
                                                                <template v-if="report_data.amend_list.length === 1">
                                                                    <tr>
                                                                        <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'Export LC No.' : 'Sales Contract No' }}</td>
                                                                        <td style="text-align:center;font-weight: bold;" v-if="report_data.main_amend">Date</td>
                                                                        <td style="text-align:center;font-weight: bold;" v-if="!report_data.main_amend">AM No</td>
                                                                        <td style="text-align:center;font-weight: bold;">Buyer Name</td>
                                                                        <td style="text-align:center;font-weight: bold;" v-if="!report_data.main_amend">
                                                                        <template v-if="fields.reason === 'lsd'">Last Shipment Date</template>
                                                                        <template v-else-if="fields.reason === 'expiry_date'">Expiry Date</template>
                                                                        <template v-else-if="fields.reason === 'remarks'">Description</template>
                                                                        <template v-else>{{ report_data.inc_dec }}</template>
                                                                        </td>
                                                                        <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'LC Value' : 'Total Amount' }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="text-align:center;">{{ report_data.lc_contract_no }}</td>
                                                                        <td style="text-align:center;" v-if="report_data.main_amend">{{ report_data.contract_date }}</td>
                                                                        <td style="text-align:center;" v-if="!report_data.main_amend">{{  report_data.amend_no.toString().length === 1 ? '0'+report_data.amend_no : report_data.amend_no }}                     </td>
                                                                        <td style="text-align:center;">{{ report_data.b_name }}</td>
                                                                        <td style="text-align:center;" v-if="!report_data.main_amend">
                                                                        <template v-if="fields.reason === 'lsd'">
                                                                            {{report_data.lsd}}
                                                                        </template>
                                                                        <template v-else-if="fields.reason === 'expiry_date'">
                                                                            {{report_data.expiry_date}}
                                                                        </template>
                                                                        <template v-else-if="fields.reason === 'remarks'">
                                                                            {{fields.remarks}}
                                                                        </template>
                                                                        <template v-else>
                                                                            USD {{numberFormat(report_data.amend_value)}}
                                                                        </template>
                                                                        </td>
                                                                        <td style="text-align:center;">USD {{numberFormat(report_data.contract_value)}}</td>
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr>
                                                                        <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'Export LC No.' : 'Sales Contract No' }}</td>
                                                                        <td style="text-align:center;font-weight: bold;">AM No</td>
                                                                        <td style="text-align:center;font-weight: bold;">Buyer Name</td>
                                                                        <td style="text-align:center;font-weight: bold;" v-if="report_data.amend_no !== '0'">
                                                                        <template v-if="fields.reason === 'lsd'">Last Shipment Date</template>
                                                                        <template v-else-if="fields.reason === 'expiry_date'">Expiry Date</template>
                                                                        <template v-else-if="fields.reason === 'remarks'">Description</template>
                                                                        <template v-else>Increase/Decrease</template>
                                                                        </td>
                                                                        <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'LC Value' : 'Total Amount' }}</td>
                                                                    </tr>
                                                                    <tr v-for="(amend,i) in report_data.sales_contract_amend" :key="i">
                                                                        <td style="text-align:center;">{{ report_data.lc_contract_no }}</td>
                                                                        <td style="text-align:center;">{{ amend.amend_no === '0' ? 'MAIN' : (amend.amend_no.toString().length === 1 ? '0'+amend.amend_no : amend.amend_no) }}</td>
                                                                        <td style="text-align:center;">{{ report_data.b_name }}</td>
                                                                        <td style="text-align:center;" v-if="report_data.amend_no !== '0'">
                                                                        <template v-if="fields.reason === 'lsd'">
                                                                            {{report_data.lsd}}
                                                                        </template>
                                                                        <template v-else-if="fields.reason === 'expiry_date'">
                                                                            {{report_data.expiry_date}}
                                                                        </template>
                                                                        <template v-else-if="fields.reason === 'remarks'">
                                                                            {{fields.remarks}}
                                                                        </template>
                                                                        <template v-else-if="amend.amend_no !== '0'">
                                                                                USD {{numberFormat(amend.amend_value)}}
                                                                        </template>
                                                                        </td>
                                                                        <td style="text-align:center;">USD {{numberFormat(amend.contract_value)}}</td>
                                                                    </tr>
                                                                </template>

                                                            </tbody>
                                                    </table>
                                                    <p>Kindly acknowledge receipt & update the same to BBOEMS Portal. </p>
                                                    <template v-if="report_data.file_previous_all_sales_contracts.length > 0">
                                                            <p>Also include the previous update Sales Contract as below: File No. {{ report_data.file_no }}</p>
                                                            <table class="table table-bordered table-sm" style="width: 100%;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="text-align: center;font-weight: bold;">Sales Contract No</td>
                                                                        <td style="text-align: center;font-weight: bold;">AM No</td>
                                                                        <td style="text-align: center;font-weight: bold;">Buyer Name</td>
                                                                        <td style="text-align: center;font-weight: bold;">Total Amound</td>
                                                                    </tr>
                                                                    <tr v-for="(sc,i) in report_data.file_previous_all_sales_contracts" :key="i">
                                                                        <td style="text-align: center;">{{ sc.lc_contract_no }}</td>
                                                                        <td style="text-align: center;">{{ sc.amend_no }}</td>
                                                                        <td style="text-align: center;">{{ sc.b_name }}</td>
                                                                        <td style="text-align: center;">USD {{ numberFormat(sc.contract_value) }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                    </template>
                                                    <br />
                                                    <p>Thanking you,</p>
                                                    <p style="margin: 0;">Yours Truly,</p>
                                                    <p>
                                                        For {{ report_data.hr_unit_name }}
                                                    </p>
                                                    <br />
                                                    <br />
                                                    <br />
                                                    <br />

                                                    <p class="bt-1">
                                                        (Authorized Signature)<br>
                                                    </p>
                                                    <br/>
                                                    <p>Encls: <span style="text-decoration:underline;">As Stated</span></p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div  class="col letter-container" :style="`background-image: url(${url}/assets/images/letterheads/${report_data.hr_unit_short_name}.png);background-repeat: no-repeat;background-position: top center;background-size: cover;height: 100vh;padding: 0px;margin-top: 0px;`" v-else>
                                            <div class="row fixed-a4-height">
                                                <div class="col">
                                                <p>{{ report_data.code }}</p><br>
                                                <p>
                                                {{ report_data.current_date }}
                                                </p>
                                                <br />
                                                <p>The Manager,</p>
                                                <p>{{report_data.bank_name}}</p>
                                                <p>{{ report_data.bank_address}}</p>
                                                <br />

                                                <p>Dear Sir,</p>
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="60px;padding:0;vertical-align: top;"><b>Subject: </b></td>
                                                            <td style="vertical-align: top;text-decoration:underline;">
                                                                <template v-if="report_data.lc_contract_type === 'Contract'">
                                                                    <b v-if="report_data.main_amend">Submission of Original Export Sales Contract.</b>
                                                                    <b v-else>Submission of Original Export Sales Contract (AM-{{ report_data.amend_list.length > 1 ? (report_data.sales_contract_amend.map(amend => amend.amend_no.toString().length === 1 ? '0'+amend.amend_no : amend.amend_no).join(', ')) : (report_data.amend_no.toString().length === 1 ? '0'+report_data.amend_no : report_data.amend_no) }})          </b>
                                                                </template>
                                                                <template v-else>
                                                                    <b>Submission of Original Export LC.</b>
                                                                </template>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <p style="text-align:justify;">
                                                    <template v-if="report_data.lc_contract_type === 'ELC'">
                                                        We are submitting herewith the following original LC to your Good Bank for lien purpose.
                                                    </template>
                                                    <template v-else>
                                                        <template v-if="report_data.amend_no === '0'">
                                                            We are submitting herewith the following Original Sales Contract to your Good Bank for lien purpose.
                                                        </template>
                                                        <template v-else>
                                                            We are submitting herewith the following Original Sales Contract to your Good Bank for lien purpose.
                                                        </template>
                                                    </template>
                                                    <br>
                                                    Details as below:
                                                </p>

                                               <table class="table table-bordered border-black amend" style="width:100%;">
                                                    <tbody>
                                                        <template v-if="report_data.amend_list.length === 1">
                                                            <tr>
                                                                <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'Export LC No.' : 'Sales Contract No' }}</td>
                                                                <td style="text-align:center;font-weight: bold;" v-if="report_data.main_amend">Date</td>
                                                                <td style="text-align:center;font-weight: bold;" v-if="!report_data.main_amend">AM No</td>
                                                                <td style="text-align:center;font-weight: bold;">Buyer Name</td>
                                                                <td style="text-align:center;font-weight: bold;" v-if="!report_data.main_amend">
                                                                <template v-if="fields.reason === 'lsd'">Last Shipment Date</template>
                                                                <template v-else-if="fields.reason === 'expiry_date'">Expiry Date</template>
                                                                <template v-else-if="fields.reason === 'remarks'">Description</template>
                                                                <template v-else>{{ report_data.inc_dec }}</template>
                                                                </td>
                                                                <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'LC Value' : 'Total Amount' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align:center;">{{ report_data.lc_contract_no }}</td>
                                                                <td style="text-align:center;" v-if="report_data.main_amend">{{ report_data.contract_date }}</td>
                                                                <td style="text-align:center;" v-if="!report_data.main_amend">{{  report_data.amend_no.toString().length === 1 ? '0'+report_data.amend_no : report_data.amend_no }}                     </td>
                                                                <td style="text-align:center;">{{ report_data.b_name }}</td>
                                                                <td style="text-align:center;" v-if="!report_data.main_amend">
                                                                <template v-if="fields.reason === 'lsd'">
                                                                    {{report_data.lsd}}
                                                                </template>
                                                                <template v-else-if="fields.reason === 'expiry_date'">
                                                                    {{report_data.expiry_date}}
                                                                </template>
                                                                <template v-else-if="fields.reason === 'remarks'">
                                                                    {{fields.remarks}}
                                                                </template>
                                                                <template v-else>
                                                                    USD {{numberFormat(report_data.amend_value)}}
                                                                </template>
                                                                </td>
                                                                <td style="text-align:center;">USD {{numberFormat(report_data.contract_value)}}</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'Export LC No.' : 'Sales Contract No' }}</td>
                                                                <td style="text-align:center;font-weight: bold;">AM No</td>
                                                                <td style="text-align:center;font-weight: bold;">Buyer Name</td>
                                                                <td style="text-align:center;font-weight: bold;" v-if="report_data.amend_no !== '0'">
                                                                <template v-if="fields.reason === 'lsd'">Last Shipment Date</template>
                                                                <template v-else-if="fields.reason === 'expiry_date'">Expiry Date</template>
                                                                <template v-else-if="fields.reason === 'remarks'">Description</template>
                                                                <template v-else>Increase/Decrease</template>
                                                                </td>
                                                                <td style="text-align:center;font-weight: bold;">{{ report_data.lc_contract_type === 'ELC' ? 'LC Value' : 'Total Amount' }}</td>
                                                            </tr>
                                                            <tr v-for="(amend,i) in report_data.sales_contract_amend" :key="i">
                                                                <td style="text-align:center;">{{ report_data.lc_contract_no }}</td>
                                                                <td style="text-align:center;">{{ amend.amend_no === '0' ? 'MAIN' : (amend.amend_no.toString().length === 1 ? '0'+amend.amend_no : amend.amend_no) }}</td>
                                                                <td style="text-align:center;">{{ report_data.b_name }}</td>
                                                                <td style="text-align:center;" v-if="report_data.amend_no !== '0'">
                                                                <template v-if="fields.reason === 'lsd'">
                                                                    {{report_data.lsd}}
                                                                </template>
                                                                <template v-else-if="fields.reason === 'expiry_date'">
                                                                    {{report_data.expiry_date}}
                                                                </template>
                                                                <template v-else-if="fields.reason === 'remarks'">
                                                                    {{fields.remarks}}
                                                                </template>
                                                                <template v-else-if="amend.amend_no !== '0'">
                                                                        USD {{numberFormat(amend.amend_value)}}
                                                                </template>
                                                                </td>
                                                                <td style="text-align:center;">USD {{numberFormat(amend.contract_value)}}</td>
                                                            </tr>
                                                        </template>

                                                    </tbody>
                                               </table>
                                               <p>Kindly acknowledge receipt & update the same to BBOEMS Portal. </p>
                                               <template v-if="report_data.file_previous_all_sales_contracts.length > 0">
                                                <p>Also include the previous update Sales Contract as below: File No. {{ report_data.file_no }}</p>
                                                    <table class="table table-bordered table-sm" style="width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;font-weight: bold;">Sales Contract No</td>
                                                                <td style="text-align: center;font-weight: bold;">AM No</td>
                                                                <td style="text-align: center;font-weight: bold;">Buyer Name</td>
                                                                <td style="text-align: center;font-weight: bold;">Total Amound</td>
                                                            </tr>
                                                            <tr v-for="(sc,i) in report_data.file_previous_all_sales_contracts" :key="i">
                                                                <td style="text-align: center;">{{ sc.lc_contract_no }}</td>
                                                                <td style="text-align: center;">{{ sc.amend_no }}</td>
                                                                <td style="text-align: center;">{{ sc.b_name }}</td>
                                                                <td style="text-align: center;">USD {{ numberFormat(sc.contract_value) }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                               </template>
                                                <br />
                                                <p>Thanking you,</p>
                                                <p style="margin: 0;">Yours Truly,</p>
                                                <p>
                                                    For {{ report_data.hr_unit_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)<br>
                                                </p>
                                                <br/>
                                                <p>Encls: <span style="text-decoration:underline;">As Stated</span></p>
                                            </div>
                                            </div>
                                           
                                        </div> -->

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
    name: "LCAmendmentForwarding",
    data() {
        return {
            url: window.location.origin,
            loader:false,
            btnLoader:false,
            image_src: "",
            amendList:[],
            fields:{
                sc_id:'',
                lc_contract_no:'',
                amend_list:[],
                reason:'',
                remarks:'',
            },
            report_data:{},
            showReport:false,
            bgImg:false,
            loader:false,
            report_loader:false,
            reasonList:[{key:'lsd',value:'Last Shipment Date'},{key:'expiry_date',value:'Expiry Date'},{key:'remarks',value:'Remarks'}]
        };
    },
    props: ["item"],
    created() {
        this.fields.sc_id = this.item.id;

        this.fields.lc_contract_no = this.item.lc_contract_no;
        this.amendListData();

    },
    methods: {
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-US',{ minimumFractionDigits: 2 }).format(value);
        },
        amendListData(){
            this.loader = true;
            this.amendList = [];
            this.fields.amend_list = [];
            try {
                axios
                    .get("/commercial/export/sales_contract/amend_list/" + this.item.id)
                    .then((response) => {
                        this.amendList = response.data;
                        this.loader = false;
                        if(this.amendList.length === 1)
                        {
                            this.fields.amend_list.push(this.amendList[0].amend_no);
                            this.generateReport();
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        generateReport() {
            if(this.fields.amend_list.length)
            {
                this.report_loader = true;
                this.report_data = {};
                try {
                    axios
                        .post("/commercial/export/sales_contract/lc_amendment_forwarding", this.fields)
                        .then((response) => {
                            this.report_data = response.data;
                            this.image_src = window.location.origin + response.data.hr_unit_logo;
                            this.showReport = true;
                            this.report_loader = false;
                        });
                } catch (e) {
                    console.log(e);
                }
            }else{
                $.notify('Please select amend no.','error');
            }

        },
        printFunction() {
            const base_url = window.location.origin;
            const print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/letterpad.css",
                ],
            });

            // Render content
            print.render(document.getElementById("printAreaOdc"));

        },
    },
};
</script>

<style scoped>
.modal-header {
  border-bottom: 1px solid #dee2e6;
}
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > th,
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
    margin-top: 150px !important;
}

.letter-container{min-height: 1200px !important;}
.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit; /* [1] */
    z-index: 1055; /* [2] */
}
span {
    font-size: 12px;
}
table.subject td{padding: 0px !important;}
</style>
