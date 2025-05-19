<template>
  <div class="panel">
    <div class="panel-body">
      <div class="row">
        <div class="col-sm-9">
          <div class="form-group has-required has-float-label">
            <v-select
              multiple
              v-model="item"
              :options="items"
              label="item_name"
              :reduce="(item_name) => item_name.item_code"
              placeholder="Choose Items..."
            >
              <template slot="option.id" slot-scope="option">
                <div style="display: flex; align-items: baseline">
                  <p>{{ option.item_name }}</p>
                </div>
              </template>
            </v-select>
            <label for="Item"> Item </label>
          </div>
        </div>
        <div class="col-sm-3">
          <input type="hidden" id="item_code" placeholder="No of Copy" class="form-control" v-model="barcodeGenerate" autocomplete="off" required />
          <div class="form-group">
            <button class="btn btn-sm btn-outline-success" @click="generate">
              <i class="fa fa-cogs"></i> Generate
            </button>
            <button v-if="itemCode.length > 0" type="button" class="btn btn-sm btn-primary hidden-print" onclick="printDiv('printView')" data-toggle="tooltip" data-placement="top" title=""
            data-original-title="Print Barcode" style="font-size: 14px;"><i
            class="las la-print"></i></button>
          </div>
        </div>
      </div>
    </div>
    <div class="panel" id="printView">
      <div class="panel-body">
        <span v-for="code in itemCode">
          <template v-for="n in parseInt(noOfCopy)">
            <barcode :value="code" tag="svg"></barcode>
          </template>
        </span>
      </div>
      <!-- panel body  -->
    </div>
  </div>
  <!-- /.page-content -->
</template>

<script>
export default {
  name: "mcontrading-product-barcode",
  data() {
    return {
      item: [],
      barcodeGenerate: "1",
      noOfCopy: "",
      itemCode: "",
    };
  },
  props: ["items"],
  mounted() {},
  created() {
    // console.log(this.items);
  },
  computed: {},
  methods: {
    generate() {
      this.itemCode = this.item;
      this.noOfCopy = this.barcodeGenerate;
    },
  },
};
</script>
