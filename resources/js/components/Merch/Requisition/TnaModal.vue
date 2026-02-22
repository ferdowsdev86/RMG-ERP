<template>
	<div>
		<div id="right_modal_item" v-if="tnaModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
	            <div class="modal-content">
	                <div class="modal-header">
	                    <h3 class="font-weight-bold">
	                        <strong>TNA <span v-html="req_no"></span> </strong>
	                    </h3>
	                    <i class="fa fa-times-circle text-danger fa-2x" @click="tnaModal = false; $emit('hideModal')"></i>
	                </div>
	                <div class="modal-body">
	                    <div v-if="tnaLoader" class="panel">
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
	                    <template v-else>
	                      <div class="row">
	                        <div class="col-2"></div>
	                        <div class="col-8">
	                          <div class="row">
	                            <div class="col-lg-12 text-center" v-if="stagesArray.length">
	                                
	                              <h3  class="font-weight-bold text-center">{{ req_no }} - TNA</h3>
	                              <h4 class="font-weight-bold text-center">Quantity - {{ tna_data?.quantity }}</h4>
	                              <table class="table table-bordered table-sm w-100">
	                                <thead class="bg-primary">
	                                  <tr class="text-center">
	                                    <!-- <th>SL</th> -->
	                                    <th>Stage</th>
	                                    <th>Last Updated</th>
	                                    <th>Prod Qty</th>
	                                    <th>Reject Qty</th>
	                                    <th>Action By</th>
	                                    <th>Details</th>
	                                  </tr>
	                                </thead>
	                                <tbody>
	                                  <template  v-for="(stage, idx) in stagesArray">
	                                  <tr :key="stage.key"  class="text-center">
	                                    <!-- <td class="font-weight-bold text-center">{{ idx+1 }}</td> -->
	                                    <td class="font-weight-bold text-left">{{ stage.name === 'Goods Collection' ? 'Material Collection' : stage.name }}</td>
	                                    <td class="font-weight-bold text-center">{{ stage.date || '-' }}</td>
	                                    <td class="font-weight-bold text-center">
	                                      <a class="text-primary" v-if="parseInt(stage.qty) > 0 && stage.name != 'Invoice'" @click="showHistory(stage)">{{ stage.qty || 0 }}</a>
	                                      <span v-else>{{ stage.qty || 0 }}</span>
	                                    </td>
	                                    <td class="font-weight-bold text-center">
	                                      <a class="text-primary" v-if="parseInt(stage.reject_qty) > 0 && stage.name != 'Invoice'" @click="showHistory(stage)">{{ stage.reject_qty || 0 }}</a>
	                                      <span v-else>{{ stage.reject_qty || null }}</span>
	                                    </td>
	                                    <td class="font-weight-bold text-center">{{ stage.created_by ? stage.created_by : (stage?.created_by || '-') }}</td>
	                                    <td class="font-weight-bold text-center">
	                                      <template v-if="stage.value !== null && stage.value !== undefined" class="row">
	                                        {{stage.name === 'Invoice' ? 'Invoice No.'+':'+stage.value : (stage.qty > 0 ? 'Quantity:'+stage.qty : '-')}}
	                                      </template>
	                                    </td>
	                                  </tr>
	                                  </template>
	                                </tbody>
	                              </table>
	                            </div>
	                            
	                            <div class="timeline">
	                              <div
	                                v-for="(row,i) in tna_data.logs"
	                                :key="i"
	                                class="timeline-item"
	                                :class="i % 2 === 0 ? 'left' : 'right'"
	                              >

	                                <div class="card-box">

	                                  <div class="top">
	                                    <h4>{{ row.name }}</h4>

	                                    <span
	                                      class="badge"
	                                      :class="getStatusClass(row)"
	                                    >
	                                      {{ (row.created_at) }}
	                                    </span>
	                                  </div>
	                                  <div class="row">
	                                    <div v-if="row.remarks" class="col mt-1 br-1">
	                                      <p v-if="row.name !== 'Sample Start' && row.remarks != null">
	                                        <!-- <b>Remark:</b> {{ row.remarks || null }} -->
	                                        <q class="remark text-red fwb"
	                                          :class="i % 2 === 0 ? 'remark-left' : 'remark-right'"
	                                        >
	                                          {{ row.remarks }}
	                                        </q>
	                                      </p>
	                                    </div>
	                                    <div class="col">
	                                      <p><b>Date:</b> {{ formatDate(row.date) }}</p>

	                                      <p v-if="shouldShowQty(row)">
																				  <b>Production Qty:</b> {{ row.qty || 0 }}
																				</p>
																				<p v-if="shouldShowQty(row)">
																				  <b>Reject Qty:</b> {{ row.reject_qty || 0 }}
																				</p>
	                                      
	                                      <p><b>By:</b> {{ row.created_by || '-' }}</p>

	                                      <p v-if="row.value">
	                                        <b>Invoice:</b> {{ row.value }}
	                                      </p>
	                                    </div>
	                                  </div>

	                                </div>

	                              </div>
	                            </div>

	                          </div>
	                        </div>
	                        <div class="col-2"></div>
	                      </div>
	                    </template>
	                </div>
	            </div>
	        </div>
	    </div>
	    <!-- tna history -->
	    <div
	      v-if="logModalView"
	      class="modal fade show d-block"
	      tabindex="-1"
	      aria-labelledby="right_modal_item"
	      aria-modal="true"
	    >
	      <div class="modal-dialog" style="max-width: 550px;">
	        <div class="modal-content">
	          <div class="modal-header">
	            <h3 class="font-weight-bold"><strong> {{ log_history.label }} Logs</strong></h3>
	            <i
	              class="fa fa-times-circle text-danger fa-2x"
	              @click="logModalView = false"
	            ></i>
	          </div>
	          <div class="modal-body">
	            <table class="table table-bordered table-sm w-100">
	              <thead class="bg-success">
	                <tr class="text-center">
	                  <th>Stage</th>
	                  <th>Date</th>
	                  <th nowrap>Prod Qty</th>
	                  <th nowrap>Reject Qty</th>
	                  <th>Remark</th>
	                  <th>Action By</th>
	                </tr>
	              </thead>
	              <tbody>
	                <template  v-for="(stage, idx) in log_history.data">
	                <tr :key="stage.key"  class="text-center">
	                  <!-- <td class="font-weight-bold text-center">{{ idx+1 }}</td> -->
	                  <td class="font-weight-bold text-left">{{ stage.name }}</td>
	                  <td class="font-weight-bold text-center" nowrap>{{ stage.date || '-' }}</td>
	                  <td class="font-weight-bold text-center">
	                    <span >{{ stage.qty || 0 }}</span>
	                  </td>
	                  <td class="font-weight-bold text-center">
	                    <span >{{ stage.reject_qty || null }}</span>
	                  </td>
	                  <td class="font-weight-bold text-left">{{ stage.remarks }}</td>
	                  <td class="font-weight-bold text-center" nowrap>{{ stage.created_by ? stage.created_by : (stage?.created_by || '-') }}</td>
	                </tr>
	                </template>
	              </tbody>
	            </table>
	          </div>
	        </div>
	      </div>
	    </div>
	</div>
</template>
<script>

export default {
  name: "SampleTNA",
  props: ["req"],
  data() {
    return {
      url: window.location.origin,
      logModalView: false,
      tna_data:{},
      tnaModal:false,
      tnaLoader:false,
      log_history:{
        label: null,
        data: []
      },
      req_no: "",
      
    };
  },
  components: {
    //
  },
  created() {
    this.tnaData();
  },
  computed: {
    // convert  object to ordered array with key preserved
   stagesArray() {
      let obj = this.tna_data.history;
      if (typeof obj === 'string') {
        try { obj = JSON.parse(obj); } catch (e) { obj = {}; }
      }
      // if array already, map to objects preserving order/index
      if (Array.isArray(obj)) {
        return obj.map((s, i) => Object.assign({ key: s.key || i }, s));
      }
      // object: preserve insertion order of keys
      return Object.keys(obj || {}).map((k, i) => Object.assign({ key: k }, obj[k] || {}));
    }
  },

  methods: {
    requiredQty() {
      return Number(this.tna_data?.quantity || 0);
    },

    getStatusClass(row){
      if(row.name === 'Sample Start') return 'success';
      if(['Sample Cancel', 'Sample Close'].includes(row.name)) return 'badge-danger';

      return Number(row.qty) >= this.requiredQty()
        ? 'success'
        : 'pending';
    },

    getStatusLabel(row){
      if(row.name === 'Sample Start') return 'Completed';
      if(['Sample Cancel', 'Sample Close'].includes(row.name)) return 'Completed';

      return Number(row.qty) >= this.requiredQty()
        ? 'Completed'
        : 'Pending';
    },

    formatDate(date){
      if(!date) return '-';
      return new Date(date).toLocaleDateString();
    },
    
    tnaData() {
      this.req_no = this.req.req_no;
      this.tnaModal = this.tnaLoader = true;
      this.tna_data = {};
      axios.get(`/merch/sample/tna_data/` + this.req.req_id).then((rsp) => {
        // console.log(rsp);
        this.tna_data = rsp.data;
        this.tnaLoader = false;
      });
    },
    
    showHistory(stage) {
      this.log_history.label = stage.name;
      this.log_history.data = stage.history;
      this.logModalView = true;
    },
    shouldShowQty(row) {
	    const excludedNames = [
	      'Sample Start',
	      'PCD Failed',
	      'Sample Cancel',
	      'Sample Close'
	    ];
	    return !excludedNames.includes(row.name);
	  }
    
  },
};
</script>

<style scoped>
.modal-header {
  align-items: center;
}
.timeline{
  position:relative;
  width:900px;
  margin:40px auto;
}

/* Center Line */
.timeline::before{
  content:"";
  position:absolute;
  left:50%;
  top:0;
  bottom:0;
  width:3px;
  background:#ddd;
  transform:translateX(-50%);
}

/* Item Block */
.timeline-item{
  position:relative;
  width:50%;
  padding:5px 0;
}

/* Left Side */
.timeline-item.left{
  left:0;
  text-align:right;
}

/* Right Side */
.timeline-item.right{
  left:50%;
}

/* Dot */
.timeline-item::before{
  content:"";
  position:absolute;
  top:38px;
  width:14px;
  height:14px;
  border-radius:50%;
  background:#28a745;
  border:3px solid white;
  box-shadow:0 0 0 3px #28a745;
}

.timeline-item.left::before{ right:-9px; }
.timeline-item.right::before{ left:-9px; }

/* Card */
.card-box{
  width:340px;
  background:white;
  border:1px solid #ddd;
  border-radius:10px;
  padding:12px 16px;
  box-shadow:0 5px 18px rgba(0,0,0,0.12);
}

.timeline-item.left .card-box{
  margin-left:auto;
}

/* Header row */
.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.badge{
  padding:4px 10px;
  border-radius:20px;
  font-size:11px;
}

.success{background:#28a745;color:#fff;}
.pending{background:#ffc107;color:#000;}
</style>