<template>
	<div>
		<div class="panel mb-1">
			<div class="panel-heading p-2" style="border: 1px solid #0aa4b5;">
				<div class="row">
					<div class="col-5">
						<h4 class="fwb">{{ opr.name }} Hourly Production</h4>
					</div>
					<div class="col-7">
						<div class="p-0 ">
                            <ul class="rp-color-bar m-0 p-0">
                                <li><span class="rp-color-label text-white bg-danger fwb"> < 90% </span><span class="lib-label">  </span></li>
                                <li><span class="rp-color-label text-black bg-yellow fwb"> >= 90% </span><span class="lib-label">  </span></li>
                                <li><span class="rp-color-label text-white bg-success fwb"> >= 100% </span><span class="lib-label"> </span></li>
                                <li><span class="rp-color-label text-white bg-blue fwb"> >= 105% </span><span class="lib-label">  </span></li>
                                <li><span class="rp-color-label text-white bg-indigo-border fwb"> Break </span><span class="lib-label">  </span></li>
                            </ul>
                             
                        </div>
					</div>
				</div>
	            
	        </div>
	        <div class="panel-body p-0">
	            <div class="table-responsive" style="min-height:190px;">
		            <table class="table table-sm table-bordered w-100 mb-1">
		                <thead class="prod-head">
		                    <tr class="hader-row">
		                        <th>Line<br>No</th>
		                        <th>Style</th>
		                        <th>Daily<br>Target</th>
		                        <th>Working<br>Hour</th>
		                        <th>Avg Target<br>Per Hour</th>
		                        <th>Required<br>Target</th>
		                        <template v-if="!prod_data.loading" v-for="head in prod_data.hour_head">
		                            <th>
		                                {{ headName(head.label) }}
		                            </th>
		                        </template>
		                        <th>Total<br>Prod</th>
		                        <th>Lags Behind<br>The Target</th>
		                        <th>Short<br>Dev.%</th>
		                        <th>Balance<br>Prod</th>
		                    </tr>
		                </thead>
		                <tbody class="prod-head">
		                    <template v-if="prod_data.loading">
		                        <td class="text-center" colspan="10">Loading ...</td>
		                    </template>
		                    <template v-else>
		                        <template v-for="(floorData) in sortedProdFloors">
		                            <tr v-for="(lData, lKey) in floorData.fData">
		                                <td>{{ prod_data.lines[lData.line_id] }}</td>
		                                <td>{{ lData.style_number }}</td>
		                                <td>{{ lData.target_quantity }}</td>
		                                <td>{{ lData.production_hours }}</td>
		                                <td>{{ lData.average_target }}</td>
		                                <td>{{ lData.current_target > 0?lData.current_target:0 }}</td>
		                                <template v-for="head in prod_data.hour_head">
		                                    <td :class="[
		                                          head.label === 'Break' ? 'bg-indigo-border' : '',
		                                          lData._hours?.[head.label]?.class || ''
		                                        ]">
		                                        {{ lData._hours?.[head.label]?.value || '' }}
		                                    </td>
		                                </template>
		                                <td>{{ lData.total_production }}</td>
		                                <td>
		                                    {{ lData.lags_target < 0?0:lData.lags_target }}
		                                </td>
		                                <td>
		                                    <b :class="lData.lags_target > 0?'text-red':''">{{ lData.short_dev }}%</b>
		                                </td>
		                                <td>{{ lData.target_quantity - lData.total_production }}</td>
		                            </tr>
		                            <tr class="table-active">
		                                <td colspan="2"><b>{{ prod_data?.floors?.[floorData.fKey] || '' }}</b></td>
		                                <td><b>{{ prod_data.summary.target_qty[floorData.fKey] }}</b></td>
		                                <td></td>
		                                <td></td>
		                                <td></td>
		                                <template v-for="head in prod_data.hour_head">
		                                    <td :class="[
		                                          head.label === 'Break' ? 'bg-indigo-border' : ''
		                                        ]">
		                                        <b>{{ prod_data.summary.hours[floorData.fKey][head.label] }}</b>
		                                    </td>
		                                </template>
		                                <td><b>{{ prod_data.summary.total_production[floorData.fKey] }}</b></td>
		                                <td><b>
		                                    {{ prod_data.summary.lags_target[floorData.fKey] }}</b>
		                                </td>
		                                <td>
		                                    <!-- <b :class="prod_data.summary.lags_target[floorData.fKey] > 0?'text-red':''">{{ prod_data.summary.short_dev[floorData.fKey] }}%</b> -->
		                                </td>
		                                <td><b>{{ prod_data.summary.target_qty[floorData.fKey] - prod_data.summary.total_production[floorData.fKey] }}</b></td>
		                            </tr>
		                        </template>
		                        <tr class="bg-dark text-white">
		                            <td colspan="2"><b>All Floors</b></td>
		                            <td><b>{{ prod_data.summary.total_target_qty }}</b></td>
		                            <td></td>
		                            <td></td>
		                            <td></td>
		                            <template v-for="head in prod_data.hour_head">
		                                <!-- <td :class="[
		                                          head.label === 'Break' ? 'bg-indigo-border' : ''
		                                        ]">
		                                    <b>{{ prod_data.summary.total_hours[head.label] }}</b>
		                                </td> -->
		                                <td>
		                                    <b>{{ prod_data.summary.total_hours[head.label] }}</b>
		                                </td>
		                            </template>
		                            <td><b>{{ prod_data.summary.total_total_production }}</b></td>
		                            <td>
		                                -
		                                <!-- {{ prod_data.summary.total_target_qty - prod_data.summary.total_total_production }} -->
		                            </td>
		                            <td></td>
		                            <td><b>{{ prod_data.summary.total_target_qty - prod_data.summary.total_total_production }}</b></td>
		                        </tr>  
		                    </template>
		                </tbody>
		            </table>
		        </div>
	        </div>
		</div>
	</div>	
</template>
<script>
import moment from 'moment';

export default {
    name: "HourlyProdData",
    components: {
        //
    },
    props: ["opr", "attributes"],
    data() {
        return {
            url: window.location.origin,
            prod_data:{
                hour_head: [],
                loading: true,
                lines: [],
                floors: [],
                data: [],
                summary: [],
                largest_nth_hour: null
            },
        };
    },
    created() {
    	this.prod_data.loading = true;
    	this.loadData();	    
    },

    computed: {
        sortedProdFloors() {
            const floorEntries = Object.entries(this.prod_data.data);

            // Sort based on min line_serial inside each floor group
            return floorEntries
              .map(([fKey, fData]) => {
                const lines = Object.values(fData);
                const minSerial = Math.min(...lines.map(l => l.line_serial));
                return { fKey, fData, minSerial }; // <-- keep fKey as string
              })
              .sort((a, b) => a.minSerial - b.minSerial);
        }
    },
    methods: {
        async loadData() {
            this.prod_data.loading = true;
            let data = {
                new: true,
                production_date: this.attributes.production_date,
                unit_id: this.attributes.unit_id,
                floor_id: 'all',
                opr_id: this.opr.id,
                shift: this.attributes.shift
            };
            axios
            .get(this.url + "/global-hourly-production-status", {
				params: data
			})
                .then((response) => {
                    if(response.data.type == 'success') {
                        this.prod_data.hour_head = response.data.hour_head;
                        this.prod_data.lines = response.data.lines;
                        this.prod_data.floors = response.data.floors;
                        this.prod_data.summary = response.data.summary;
                        this.prod_data.largest_nth_hour = response.data.largest_nth_hour;
                        this.prod_data.data = response.data.value;
                        this.prod_data.loading = false;
                    }
                })
                .catch((error) => {
                    console.log(error)
                });
        },
        headName(nthHr) {
            let key = '';
            if(nthHr > 0){
                key = nthHr == 1 ? 'st' : nthHr == 2 ? 'nd' : nthHr == 3? 'rd' : 'th';
            }
            return nthHr+key;
        },
    },
    mounted() {
    	// 
    },
};
</script>

<style scoped>
	.table-bordered th,
    .table-bordered td{
        font-family: Calibri, Candara, Segoe, Segoe UI, Optima, Arial, sans-serif;
        padding: 1px 2px !important;
    }
    .prod-head tr th, .prod-head tr td{
        vertical-align: middle;
        text-align: center;
    }
    .hader-row>th {
        background: #089bab;
        color: #fff;
        border: 1px solid #a79f9f;
    }
    ul.rp-color-bar {
	    list-style: none;
	    display: unset;
	    height: auto;
	    padding: 10px;
	    margin: 5px auto;
	    text-align: center;
	    justify-content: space-evenly;
	}
	span.rp-color-label {
	    width: 60px;
	    display: block;
	    height: 22px;
	    float: left;
	    margin: 0 5px;
	}
</style>
