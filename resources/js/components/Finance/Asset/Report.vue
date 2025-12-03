<template>
  <div>
    <div class="card">
      <div class="card-header">Asset Report</div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-lg-2">
            <div class="form-group has-float-label has-required mb-0">
              <v-select
                multiple
                v-model="filter.unit_id"
                :options="units"
                label="hr_unit_short_name"
                :reduce="(hr_unit_short_name) => hr_unit_short_name.hr_unit_id"
                placeholder="Choose Unit..."
                id="unit"
              >
              </v-select>
              <label for="unit">Unit </label>
            </div>
          </div>
          <div class="col-lg-2">
            <button class="btn btn-primary btn-sm" @click="getData">
              <i class="fa fa-search"></i>
            </button>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <table class="table table-bordered">
              <thead>
                <tr class="text-center">
                  <th>Sl</th>
                  <th>Major Category</th>
                  <th>Minor Category</th>
                  <th>Item</th>
                  <th>Dep. Rate</th>
                  <th>Qty</th>
                  <th>Value</th>
                  <th>Depreciation</th>
                  <th>WDV</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(dt, i) in rspData" :key="i">
                  <td class="text-center">{{ i + 1 }}</td>
                  <td>
                    [{{ dt.batch.split("-")[1].substring(0, 2) }}]
                    {{ major_cats[dt.batch.split("-")[1].substring(0, 2)]?.name }}
                  </td>
                  <td>
                    [{{ dt.batch.split("-")[1].substring(2, 4) }}]
                    {{
                      minor_cats[dt.batch.split("-")[1].substring(2, 4)]
                        ? minor_cats[dt.batch.split("-")[1].substring(2, 4)]?.name
                        : minor_cats[dt.batch.split("-")[1].substring(2, 5)]?.name
                    }}
                  </td>
                  <td>{{ dt.name }}</td>
                  <td class="text-center">{{ dt.rate }}</td>
                  <td class="text-center">{{ dt.qty }}</td>
                  <td class="text-right">{{ parseFloat(dt.value).toFixed(2) }}</td>
                  <td class="text-right">
                    {{ dt.dep_amount ? parseFloat(dt.dep_amount).toFixed(2) : 0 }}
                  </td>
                  <td class="text-right">
                    {{ dt.wdv ? parseFloat(dt.wdv).toFixed(2) : 0 }}
                  </td>
                </tr>
                <tr>
                  <td colspan="5" class="text-center font-weight-bold">Total</td>
                  <td class="text-center font-weight-bold">{{ total_qty }}</td>
                  <td class="text-right font-weight-bold">{{ total_value }}</td>
                  <td class="text-right font-weight-bold">{{ total_depreciation }}</td>
                  <td class="text-right font-weight-bold">{{ total_wdv }}</td>
                </tr>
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
  name: "AssetReport",
  components: {},
  data() {
    return {
      searchBtnLoader: false,
      btnDisable: false,
      btnLoader: false,
      inventory_account_id: null,
      cwip_asset_account_id: null,
      product_list: [],
      filter: {
        from_date: null,
        to_date: null,
        unit_id: [],
      },
      search_params: {
        unit_name: null,
        grn_no: null,
        po_no: null,
        name: null,
      },
      rspData: [],
      units: [],
      major_cats: [],
      minor_cats: [],
      total_page: 0,
      current_page: 0,
      total_products: 0,
      showing_per_page: [100, 200, 500],
      per_page: 100,
      cost_centers: [],
      departments: [],
      lines: [],
      coa_list: [],
      employees: [],
      assign_types: ["Department", "Employee", "Line"],
      selected_products: [],
      journalModal: false,
      journal_data: {},
      locations: [],
      projects: [],
    };
  },
  props: ["attrs"],
  created() {
    this.getData();
    this.units = Object.values(this.attrs.units);
    this.major_cats = this.attrs.major_cats;
    this.minor_cats = this.attrs.minor_cats;
    console.log(this.major_cats);
  },
  mounted() {},
  computed: {
    total_qty() {
      return this.rspData.reduce((sum, item) => sum + Number(item.qty), 0);
    },
    total_value() {
      return this.rspData.reduce((sum, item) => sum + Number(item.value), 0).toFixed(2);
    },
    total_depreciation() {
      return this.rspData
        .reduce((sum, item) => sum + Number(item.dep_amount), 0)
        .toFixed(2);
    },
    total_wdv() {
      return this.rspData.reduce((sum, item) => sum + Number(item.wdv), 0).toFixed(2);
    },
  },

  watch: {
    // "filter.unit_id": function () {
    //   this.getData();
    // },
  },
  methods: {
    async getData() {
      this.rspData = [];
      await axios
        .get(`/accounting/asset-report-data`, {
          params: this.filter,
        })
        .then((res) => {
          this.rspData = res.data;
          console.log(this.rspData);
        })
        .catch((error) => {
          this.errors = true;
        });
    },
    resetSerach() {
      this.search_params = {
        unit_name: null,
        grn_no: null,
        po_no: null,
        name: null,
      };
    },
  },
};
</script>
