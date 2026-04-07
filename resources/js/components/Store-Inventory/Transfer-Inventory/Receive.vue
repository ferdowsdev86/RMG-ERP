<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Back to List"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Challan Receive
                    </h5>
                    <v-spacer></v-spacer>

                    <button
                        type="button"
                        data-dismiss="modal"
                        aria-label="Close"
                        class="close"
                        @click="$emit('hideModal', '')"
                    >
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px">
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
                    <div v-else>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>
                                        <input
                                            type="checkbox"
                                            @click="checkAll"
                                        />
                                    </th>
                                    <th>Serial</th>
                                    <th>Roll No</th>
                                    <th>Order</th>
                                    <th>Color</th>
                                    <th>Article</th>
                                    <th>Warehouse</th>
                                    <th>Bin</th>
                                    <th>Yards</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, k) in resultData" :key="k">
                                    <td>
                                        <input
                                            type="checkbox"
											v-model="item.checked"
                                            :checked="item.checked"
                                        />
                                    </td>
                                    <td>{{ k + 1 }}</td>
                                    <td>{{ item.roll_no }}</td>
                                    <td>{{ item.order_code }}</td>
                                    <td>
                                        {{ item.clr_name }}
                                        {{ item.clr_addt_name }}
                                    </td>
                                    <td>{{ item.art_name }}</td>
                                    <td>{{ item.warehouse_name }}</td>
                                    <td>{{ item.bin_name }}</td>
                                    <td>{{ item.yds }}</td>
                                </tr>
                            </tbody>
							<tfoot>
								<tr>
									<th colspan="6">&nbsp;</th>
									<th>
										<div class="form-group has-required has-float-label mb-0">
											<v-select id="warehouse" class="select-data" v-model="fields.warehouse_id"
												@input="fetchBin"
												:options="warehouses" label="label"
												:reduce="(item) => item.value"
												placeholder="Select a Warehouse..."></v-select>
											<label for="warehouse">Warehouse</label>
										</div>
									</th>
									<th>
										<div class="form-group has-required has-float-label mb-0">
											<v-select id="bin" class="select-data" v-model="fields.bin_id"
												:options="bins" label="label"
												:reduce="(item) => item.value"
												placeholder="Select a Bin..."></v-select>
											<label for="bin">Bin</label>
										</div>
									</th>
									<th><button type="button" class="btn btn-success btn-sm" @click="receive">Receive</button></th>
								</tr>
							</tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>
</template>
<script>
    import { http } from '@/http';
	
	export default {
		name: "ChallanReceive",
		props: {
			receiving_id: {
				type: [String, Number],
				required: true,
			},
			receiving_unit_id: {
				type: [String, Number],
				required: true,
			},
			challan_key: {
				type: [String, Number],
				required: true,
			},
		},

		data() {
			return {
				loader: true,
				warehouses: [],
				bins: [],
				resultData: [],
				fields: {
					fcrs: [],
					warehouse_id: null,
					bin_id: null,
				},
			};
		},

		async mounted() {
			await this.fetchChallanRolls();
			await this.fetchWarehouse();
		},

		computed: {
			checkedRows() {
				return this.resultData.filter((item) => item.checked === true);
			},
			checkedCount() {
				return this.checkedRows.length;
			},
		},

		watch: {
			'fields.warehouse_id': function(p, n) {
				this.resultData = this.resultData.map((item) => {
					item.warehouse_id = this.fields.warehouse_id
					let idx = this.warehouses.findIndex(itm => itm.value === this.fields.warehouse_id);
					if (idx != -1) {
						item.warehouse_name = this.warehouses[idx].label
					}
					
					console.log(item.warehouse_name);

					return item;
				});
			},
			'fields.bin_id': function(p, n) {
				this.resultData = this.resultData.map((item) => {
					item.bin_id = this.fields.bin_id
					let idx = this.bins.findIndex(itm => itm.value === this.fields.bin_id);
					if (idx != -1) {
						item.bin_name = this.bins[idx].label
					}

					return item;
				});
			}
		},

		methods: {
			async fetchWarehouse() {
				await http
					.get(`/store_inventory/get-warehouses`, {
						params: {
							unit_id: this.receiving_unit_id,
						},
					})
					.then((res) => {
						this.warehouses = res.data.data;
					})
					.catch((err) => {
						console.error("Error fetching warehouse:", err);
						$.notify({
							type: "error",
							text:
								err.response?.data?.message ||
								"Failed to load data",
						});
					});
			},
			async fetchBin() {
				await http
					.get(`/store_inventory/get-bins`, {
						params: {
							warehouse_id: this.fields.warehouse_id,
						},
					})
					.then((res) => {
						this.bins = res.data.data;
					})
					.catch((err) => {
						console.error("Error fetching bin:", err);
						$.notify({
							type: "error",
							text:
								err.response?.data?.message ||
								"Failed to load data",
						});
					});
			},
			async fetchChallanRolls() {
				try {
					this.loader = true;

					const res = await http.get(
						`/store_inventory/challan-rolls/${this.receiving_id}`
					);

					if (res.status === 200) {
						this.resultData = res.data.data || [];

						// Better to use Vue-friendly notification if possible
						if (res.data.message) {
							$.notify({
								type: res.data.status || "success",
								text: res.data.message,
							});
						}
					}
				} catch (error) {
					console.error("Error fetching challan rolls:", error);
					$.notify({
						type: "error",
						text:
							error.response?.data?.message || "Failed to load data",
					});
				} finally {
					this.loader = false;
				}
			},
			checkAll() {
				if (!this.resultData.length) return;

				const newCheckedState = !this.resultData[0].checked;

				this.resultData = this.resultData.map((item) => ({
					...item,
					checked: newCheckedState,
				}));
			},
			async receive() {
				if (confirm("Are you sure you want to receive the transfer challan?")) {
					await http.patch(`/store_inventory/receive-store-challan/${this.receiving_id}`, {
						receiving_unit: this.resultData[0].inp_to_unit_id,
						data: this.resultData,
						fields: this.fields
					})
						.then(res => {
							if (res.status == 200) {
								this.$parent.tableData[this.challan_key].is_floating = "0";
								this.$parent.tableData[this.challan_key].is_received = "1";

								$.notify(res.data.message, res.data.status);
							}
						})
				}
			},
		},
	};
</script>
