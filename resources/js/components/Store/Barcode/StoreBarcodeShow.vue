<template>
  <div class="row">
    <div class="col-sm-12">
      <div class="panel">
        <div class="panel-body">
          <div class="col-md-12">
            <div class="row">
              <div class="col">
                <div class="row">
                  <div class="col-10">
                    <div class="form-group has-required has-float-label">
                      <input
                        type="number"
                        id="item_code"
                        placeholder="No of Copy"
                        class="form-control"
                        v-model="barcodeGenerate"
                        autocomplete="off"
                        required
                      />
                      <label for="item_code"> No. Copy </label>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group text-right">
                      <button
                        class="btn btn-sm btn-outline-success w-100p"
                        @click="generate"
                      >
                        Generate
                      </button>
                    </div>
                  </div>
                </div>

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
            </div>
          </div>
        </div>
        <!-- panel body  -->
      </div>
      <!-- panel  -->
      <div class="panel">
        <div class="panel-body" v-for="code in itemCode">
          <template v-for="n in parseInt(noOfCopy)">
            <barcode :value="code"></barcode>
    
          </template>
        </div>
        <!-- panel body  -->
      </div>
    </div>
  </div>
  <!-- /.page-content -->
</template>

<script>
export default {
  name: "StoreBarcodeShow",
  data() {
    return {
      item: [],
      barcodeGenerate: "",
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
