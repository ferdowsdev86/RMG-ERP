<template>
	<div class="row">
		<!--Add Ud Modal Start -->
		<div class="modal right fade" id="billOfDraftModal" tabindex="-1" role="dialog"
			aria-labelledby="right_modal_lg-group">
			<div class="modal-dialog modal-lg right-modal-width" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
							data-original-title="Back to Report" @click="$emit('hideModal')">
							<i class="las la-chevron-left"></i>
						</a>
						<h6 class="modal-title right-modal-title text-center" id="modal-title-right-group">
							Export Document
						</h6>
						<div class="form-group has-float-label select-search-group">
							<!-- search code will be added here-->
						</div>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close"
							@click="$emit('hideModal')">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="modal-content-result content-result" id="body_result_section">
							<div class="panel" id="printArea">
								<!-- <div v-if="item.b_id == 47" class="row">
									<div class="col">
										<img :src="shipping_logo" alt="" style="height:50px; width: 300px;">
									</div>
								</div> -->
								<div class="panel-body">
									<div class="row" style="margin-top: 120px;">
										<div class="col">
											<p style="text-transform: uppercase; font-size: 13px !important;"><strong style="text-transform: uppercase; font-size: 13px !important;">Date: {{ now }}</strong></p>
										</div>
									</div>
								
									<div class="row" style="width: 768px; margin: 0 auto;">
										<div class="col" style="text-align: center; margin: 50px 0;">
											<h3 style="text-decoration: underline; font-weight: 600; font-size: 20px; text-transform: uppercase;">Beneficiary's Attestation</h3>
										</div>
									</div>
									<div class="row">
										<div class="col">
											<table class="table table-borderless">
												<tbody>
													<tr>
														<td style="vertical-align: top; text-transform: uppercase; font-size: 13px !important;">Buyer's Name & Address</td>
														<td></td>
														<td style="vertical-align: top; text-transform: uppercase; font-size: 13px !important;">:</td>
														<td colspan="2">
															<!-- {{ data.buyer_name }}<br /> -->
															<span v-html="data.buyer_address" style="text-transform: uppercase; font-size: 13px !important;"></span><br />
														</td>
													</tr>
													<tr>
														<td style="text-transform: uppercase; font-size: 13px !important;">L/C No. & Date</td>
														<td></td>
														<td style="text-transform: uppercase; font-size: 13px !important;">:</td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ data.elc_no }}</td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ data.elc_date }}</td>
													</tr>
													<tr>
														<td style="text-transform: uppercase; font-size: 13px !important;">Invoice No. & Date</td>
														<td></td>
														<td style="text-transform: uppercase; font-size: 13px !important;">:</td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ data.invoice_no }}</td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ data.invoice_date }}</td>
													</tr>
													<tr>
														<td></td>
														<td></td>
														<td></td>
														<td style="text-decoration: underline; text-transform: uppercase; font-size: 13px !important;">Order No</td>
														<td style="text-decoration: underline; text-transform: uppercase; font-size: 13px !important;">Style No</td>
													</tr>
													<tr v-for="(po, p) in data.po_no" :key="p">
														<td></td>
														<td></td>
														<td></td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ po }}</td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ data.stl_no[p] }}</td>
													</tr>
													<tr>
														<td style="text-transform: uppercase; font-size: 13px !important;">HS Code</td>
														<td></td>
														<td style="text-transform: uppercase; font-size: 13px !important;">:</td>
														<td colspan="2" style="text-transform: uppercase; font-size: 13px !important;">{{ data.hs_code }}</td>
													</tr>
													<tr>
														<td style="text-transform: uppercase; font-size: 13px !important;">Description of Goods</td>
														<td></td>
														<td style="text-transform: uppercase; font-size: 13px !important;">:</td>
														<td colspan="2" style="text-transform: uppercase; font-size: 13px !important;">{{ data.garment_description }}</td>
													</tr>
													<tr>
														<td style="text-transform: uppercase; font-size: 13px !important;">Quantity</td>
														<td></td>
														<td style="text-transform: uppercase; font-size: 13px !important;">:</td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ data.total_invoice_qty }} Pcs</td>
														<td style="text-transform: uppercase; font-size: 13px !important;">{{ data.total_carton_qty }} Ctns</td>
													</tr>
													<tr>
														<td style="text-transform: uppercase; font-size: 13px !important;">Country of Origin</td>
														<td></td>
														<td style="text-transform: uppercase; font-size: 13px !important;">:</td>
														<td colspan="2" style="text-transform: uppercase; font-size: 13px !important;">{{ data.origin_country }}</td>
													</tr>
													<tr>
														<td colspan="5">&nbsp;</td>
													</tr>
													<tr>
														<td colspan="5">&nbsp;</td>
													</tr>
													<tr>
														<td colspan="5" style="text-transform: uppercase; font-size: 13px !important;">Stating that above mentioned information is accurate.</td>
													</tr>
													<tr>
														<td colspan="5" style="text-transform: uppercase; font-size: 13px !important;">We have shipped the goods as per lc terms & conditions.</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
								<!-- /.end panel body -->
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
							@click="$emit('hideModal')"><i class="las la-times"></i> Cancel
						</a>
						<button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0">
							<i class="fa fa-print"></i> Print
						</button>
					</div>
				</div>
			</div>
		</div>
		<!--Add Ud Modal End -->
	</div>
</template>

<script>
import moment from 'moment'
export default {
	name: "BenificiaryAttestationModal",
	data() {
		return {
		// 	base_url: window.location.origin,
		// 	filterFileNo: "",
		// 	total_carton: "",
		// 	gross_weight: "",
		// 	shipping_logo: "",
		// 	cbm: "",
		// 	total_qty: "",
		// 	search: "",
		now: moment().format('DD.MM.YYYY')
		};
	},

	props: ["data"],

	mounted() {
		// this.shipping_logo =
		//   window.location.origin +
		//   "/assets/commercial/images/shipping_logo/maersk_line_cropped.jpg";
		// setTimeout(() => {
		//   this.calculateTotalCartons();
		// }, 1000);
		$("#billOfDraftModal").modal("show");
	},
	// created() { },
	// computed: {},
	methods: {
		printFunction() {
			var base_url = window.location.origin;
			var print = new SimplePrint({
				styles: [
					base_url + "/assets/css/bootstrap-5-2-0.css",
					base_url + "/assets/css/print/commercial/bill-of-draft.css",
				],
			});

			print.render(document.getElementById("printArea"));

			// window.print(document.getElementById("printArea"));
		},
	},
};
</script>

<style scoped>
/* #body_result_section {
	text-transform: uppercase;
	font-size: 14px;
} */
.b-1 {
	border: 1px solid #000;
}

.b-left-1 {
	border-left: 1px solid #000;
}

.b-right-1 {
	border-right: 1px solid #000 !important;
}

.b-bottom-1 {
	border-bottom: 1px solid #000 !important;
}

.b-right-bottom-1 {
	border-right: 1px solid #000 !important;
	border-bottom: 1px solid #000 !important;
}

.b-left-right-bottom-1 {
	border-left: 1px solid #000 !important;
	border-right: 1px solid #000 !important;
	border-bottom: 1px solid #000 !important;
}

.height-18-px {
	height: 18px !important;
}

.modal-footer {
	position: sticky;
	bottom: 0;
	background-color: inherit;
	/* [1] */
	z-index: 1055;
	/* [2] */
}
</style>
