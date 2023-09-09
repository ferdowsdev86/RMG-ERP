<template>
	<div class="row">
		<!--Add Ud Modal Start -->
		<div class="modal right fade" id="menaCocModal" tabindex="-1" role="dialog"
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
						
								<div class="panel-body">
									<div class="row">
										<div class="col"></div>
										<div class="col"></div>
										<div class="col">
											<img :src="image_src  + data.unit_logo" alt="Image Not Found" style="max-height: 90px; float: right;">
										</div>
									</div>
								
									<div class="row" style="width: 793.70px; margin: 0 auto;">
										<div class="col" style="text-align: center; margin: 50px 0;">
											<h3 style="font-weight: 600; font-size: 20px; text-transform: uppercase;">Certificate of Conformity</h3>
										</div>
									</div>

									<div class="row">
										<div class="col">
											<p style="text-transform: uppercase; font-size: 13px !important;">Shipment Order No.: {{ data.po_no.reduce((a, b) => a + ', ' + b, '' ).replace(/(^,)|(,$)/g, "") }}</p>
											<p style="text-transform: uppercase; font-size: 13px !important;">Commercial invoice no & dt: {{ data.invoice_no }} dt {{ data.invoice_date }}</p>
										</div>
									</div>

									<div class="row">
										<div class="col">
											<p style="text-transform: uppercase; font-size: 13px !important; margin-bottom: 50px;">We hereby declare that the following exported products/ Styles:</p>
											<table class="table table-bordered" style="width: 500px; margin: 0 auto;">
												<thead>
													<tr>
														<th class="text-center" width="250px" style="text-transform: uppercase; font-size: 13px !important;">Order No.</th>
														<th class="text-center" width="250px" style="text-transform: uppercase; font-size: 13px !important;">Material/ Products No.</th>
													</tr>
												</thead>
												<tbody>
													<template v-for="(po, p) in data.po_no">
														<tr :key="p">
															<td class="text-center" width="250px" style="text-transform: uppercase; font-size: 13px !important; font-weight: 600;">{{ po }}</td>
															<td class="text-center" width="250px" style="text-transform: uppercase; font-size: 13px !important; font-weight: 600;">{{ data.clr_name[p] }}</td>
														</tr>
													</template>
												</tbody>
											</table>
											<p style="text-transform: uppercase; font-size: 13px !important; margin-top: 50px;">Are manufactured according to the international norms in place.</p>
										</div>
									</div>

									<div class="row" style="margin-top: 100px; margin-bottom: 100px;">
										<div class="col">
											<p style="text-transform: uppercase; font-size: 13px !important;">Thanking you,</p>

											<p style="text-transform: uppercase; font-size: 13px !important;">Sincerely Yours,</p>
										</div>
										<div class="col"></div>
										<div class="col"></div>
									</div>

									<div class="footer" style="position: absolute; bottom: 33px; left: 40px; width: 90%;">
										<div class="row" style="border-bottom: 1px solid #ccc; margin-top: 5px; margin-bottom: 5px;">
											<div class="col">
												<h2 style="text-transform: uppercase; font-size: 24px !important;">{{ data.unit_name }}</h2>
											</div>
										</div>

										<div class="row footer-address-section">
											<div class="col">
												<p>
													Factory: {{ data.unit_address }}
												</p>
												<p>
													Phone: {{ data.unit_phone }}
												</p>
												<!-- <p>
													Email:mbmcomm@mbmdhaka.com
												</p> -->
											</div>
										</div>

										<div class="row footer-address-section">
											<div class="col">
												<p>
													Corporate Office: Plot: # 1358, Road # 50 (old),9 (new), Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411, Email:info@mbmdhaka.com
												</p>
											</div>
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
export default {
	name: "MenaCocModal",
	data() {
		return {
			image_src: window.location.origin,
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
		$("#menaCocModal").modal("show");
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
@page {
    size: 7in 9.25in;
    margin: 27mm 16mm 27mm 16mm;
}

@media print {
    body{
        width: 21cm;
        height: 29.7cm;
        margin: 30mm 45mm 30mm 45mm; 
        /* change the margins as you want them to be. */
   } 
}
</style>
