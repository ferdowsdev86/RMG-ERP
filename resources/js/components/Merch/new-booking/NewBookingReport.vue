<template>
	<div class="row">
		<div class="col-12">
			<div class="panel">
				<div class="panel-body" id="PrintArea">
					<div class="row">
						<div class="col-sm-12 text-center page-header" style="margin-bottom: 15px; position: relative;">
							<img :src="booking_master[0]?.hr_unit_logo"
								:alt="booking_master[0]?.hr_unit_name || 'Company Logo'"
								style="max-height: 70px; position: absolute; left: 20px; top: 20px;">
						</div>

						<table class="table table-borderless">
							<tr>
								<td style="text-align: center; padding-top: 0px; padding-bottom: 0px;">
									<h3 style="margin: 0; text-align: center; font-weight: 600;">
										{{ booking_master[0]?.hr_unit_name }}
									</h3>
								</td>
							</tr>
							<tr>
								<td style="text-align: center; padding-top: 0px; padding-bottom: 0px;">
									<h6
										style="margin: 0; text-align: center; font-weight: 600; padding-top: 0px; padding-bottom: 0px;">
										{{ booking_master[0]?.hr_unit_address }}
									</h6>
								</td>
							</tr>
							<tr>
								<td style="text-align: center; padding-top: 0px; padding-bottom: 0px;">
									<h6
										style="margin: 0; text-align: center; font-weight: 600; padding-top: 0px; padding-bottom: 0px;">
										Email: support@mbmdhaka.com; Tel: {{ booking_master[0]?.hr_unit_telephone }}
									</h6>
								</td>
							</tr>
						</table>
					</div>

					<div class="row">
						<div class="col-12">
							<div class="row fs-10">
								<div class="col-md-12" style="padding: 0px 40px;">
									<table class="table table-bordered" style="width:100%;">
										<!-- Conditional Table Rows based on buyerId != 47 -->
										<template v-if="buyer_id != 47">
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">To:</b></td>
												<td>{{ booking_master[0]?.sup_name || '' }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Booking Date:</b>
												</td>
												<td>{{ formatDate(booking_master[0]?.created_at) }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Attn:</b></td>
												<td>{{ booking_master[0]?.scp_details || '' }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Ex-Mil Date:</b>
												</td>
												<td>{{ formatDate(booking_master[0]?.delivery_date) }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">From:</b></td>
												<td>{{ capitalize(user_name) }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Ref No:</b></td>
												<td>{{ booking_master[0]?.mr_booking_id || '' }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Subject:</b></td>
												<td>{{ item_name }} booking information</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Buyer:</b></td>
												<td>{{ booking_master[0]?.b_name || '' }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Order Ref No:</b>
												</td>
												<td>{{ order_ref_no }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Garment
														Exfactory:</b>
												</td>
												<td>{{ formatDate(garment_exfactory_date) }}</td>
											</tr>
											<tr v-if="po_numbers">
												<td><b style="padding-top: 0px; padding-bottom: 0px;">PO No:</b></td>
												<td colspan="3">{{ po_numbers }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Wash:</b></td>
												<td :colspan="notify_unit ? 1 : 3">{{ style_wash }}</td>
												<td v-if="notify_unit"><b
														style="padding-top: 0px; padding-bottom: 0px;">Notify Unit:</b>
												</td>
												<td v-if="notify_unit">{{ notify_unit?.hr_unit_name || '' }}</td>
											</tr>
										</template>

										<!-- Else block: buyerId == 47 -->
										<template v-else>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">To:</b></td>
												<td>{{ booking_master[0]?.sup_name || '' }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Booking Date:</b>
												</td>
												<td>{{ formatDate(booking_master[0]?.created_at) }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Attn:</b></td>
												<td>{{ booking_master[0]?.scp_details || '' }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Season:</b></td>
												<td>{{ season || '' }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">From:</b></td>
												<td>{{ capitalize(user_name) }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Style:</b></td>
												<td>{{ stl_no || '' }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Buyer:</b></td>
												<td>{{ booking_master[0]?.b_name || '' }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Order No:</b></td>
												<td>{{ po_no }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Booking Ref
														No:</b>
												</td>
												<td>{{ booking_master[0]?.mr_booking_id || '' }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Order Ref No:</b>
												</td>
												<td>{{ order_ref_no }}</td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Product No:</b>
												</td>
												<td>{{ product_no }}</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Ex-Mill Date:</b>
												</td>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">{{
													formatDate(booking_master[0]?.delivery_date) }}</b></td>
											</tr>
											<tr>
												<td><b style="padding-top: 0px; padding-bottom: 0px;">Wash:</b></td>
												<td colspan="3"><b style="padding-top: 0px; padding-bottom: 0px;">{{
													style_wash }}</b></td>
											</tr>
										</template>
									</table>
								</div>
							</div>
						</div>

						<div class="col-12" style="padding: 0px 40px;">
							<!-- Total Garments Qty Start -->
							<table class="table table-bordered">
								<thead>
									<tr>
										<th colspan="8" class="text-right">Total Garment Qty:</th>
										<th class="text-right">{{ totalGarmentsQty }}</th>
									</tr>
								</thead>
							</table>
							<!-- Total Garments Qty End -->
						</div>
						

						<ZipperBookingItem 
							v-if="data.zipper_data.length > 0" 
							:data="data.zipper_data" />
						<ThreadBookingItem 
						 	v-if="data.thread_data.length > 0" 
							:data="data.thread_data" />
						<CustomBookingItem 
							v-if="data.custom_data.length > 0" 
							:data="data.custom_data" />
						<OthersBookingItem 
							v-if="data.other_data.length > 0" 
							:data="data.other_data" />
					</div>

					<!-- Remarks Start -->
					<div class="row" v-if="booking_master[0].remarks != ''" style="padding: 0px 30px;">
						<h6 class="p-3" style="font-size: 14px !important; font-weight:700 !important;">Remarks: {{
							booking_master[0].remarks }}</h6>
					</div>
					<!-- Remarks End -->

					<!-- Terms & Conditions Start -->
					<div class="row fs-10 terms_conditions">
						<div v-if="booking_terms" class="col-sm-12 pl-custom px-3">
							<h5 style="padding-left: 30px;">Terms & Conditions:</h5>
							<div class="booking-terms-wrapper" v-html="booking_terms"></div>
						</div>
						<!-- <div v-if="booking_terms" class="col-sm-12 pl-custom px-3 booking-terms-wrapper" v-html="booking_terms"></div> -->
						<div class="col-sm-12" style="padding: 0px 40px;" v-else>
							<table>
								<tr>
									<td class="font-style-red" style="font-size: 14px !important;">
										No terms & conditions added for supplier {{ $booking_master[0].sup_name ?? ''
										}}. To
										add booking
										terms; browse setup->Supplier.
									</td>
								</tr>
							</table>
						</div>
					</div>
					<!-- Terms & Conditions End -->

					<br />

					<!-- Signature Start -->
					<div class="row fs-10">
						<div class="col-sm-12" style="padding: 0px 40px 20px;">
							<h6><span class="font-bold">
									Authorized Signature</span><br> {{ user_name }}</h6>
						</div>
					</div>
					<!-- Signature End -->
				</div>


			</div>
		</div>
	</div>
</template>

<script>
import ZipperBookingItem from './ZipperBookingItem.vue';
import ThreadBookingItem from './ThreadBookingItem.vue';
import CustomBookingItem from './CustomBookingItem.vue';
import OthersBookingItem from './OthersBookingItem.vue';
import { data } from 'jquery';

export default {
	name: 'NewBookingReport',

	props: ['data', 'booking_master', 'buyer_id', 'user_name', 'item_name', 'order_ref_no', 'garment_exfactory_date', 'po_numbers', 'notify_unit', 'style_wash', 'season', 'stl_no', 'po_no', 'product_no', 'booking_terms'],

	components: { ZipperBookingItem, ThreadBookingItem, CustomBookingItem, OthersBookingItem },

	data() {
		return {
			// 
		}
	},
	computed: {
		totalGarmentsQty() {
			return (
				this.sumGarments(this.data.zipper_data) +
				this.sumGarments(this.data.thread_data) +
				this.sumGarments(this.data.custom_data) +
				this.sumGarments(this.data.other_data)
			);
		}
	},
	methods: {
		sumGarments(items) {
			console.log(items)
			return (items || []).reduce((sum, item) => {
				return sum + (parseFloat(item.garment_qty) || 0);
			}, 0);
		},
		// Format date like PHP  date('d-M-y')
		formatDate(dateString) {
			if (!dateString) return ''
			const date = new Date(dateString)
			if (isNaN(date.getTime())) return ''

			const day = String(date.getDate()).padStart(2, '0')
			const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
				'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
			const month = monthNames[date.getMonth()]
			const year = String(date.getFullYear()).slice(-2)

			return `${day}-${month}-${year}`
		},

		// ucfirst equivalent
		capitalize(str) {
			if (!str) return ''
			return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase()
		}
	}
}
</script>

<style scoped>
.booking-terms-wrapper {
	font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
	font-size: 15px;
	line-height: 1.7;
	color: #333;
	/* background-color: #f9f9f9; */
	/* padding: 24px; */
	border-radius: 8px;
	/* border: 1px solid #e0e0e0; */
	/* margin-top: 16px; */
}

/* Vue 2 deep selector for v-html content */
.booking-terms-wrapper>>>p {
	margin: 0 0 16px 0;
	text-align: justify;
}

.booking-terms-wrapper>>>strong {
	color: #d32f2f;
	font-weight: 600;
}

.booking-terms-wrapper>>>br {
	display: block;
	content: "";
	margin-bottom: 8px;
}

/* Optional: Add numbering style if you want it to look like a proper list */
.booking-terms-wrapper>>>p {
	position: relative;
	padding-left: 30px;
	margin-bottom: 18px;
}

.booking-terms-wrapper>>>p::before {
	content: attr(data-number) ".";
	position: absolute;
	left: 0;
	font-weight: 600;
	color: #d32f2f;
}
</style>