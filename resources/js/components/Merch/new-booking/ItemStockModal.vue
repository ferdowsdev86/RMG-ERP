<template>
  <div class="modal fade show" style="display: block; z-index: 2000;">
      <div class="modal-dialog modal-lg custom-modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header bg-primary text-white">
                  <h5 class="modal-title text-white font-weight-bold">Stock On Item : {{ select_item }}, Article : {{ select_article }}</h5>
                  <button type="button" class="close text-white" @click="$emit('hideModal')">
                      <span>&times;</span>
                  </button>
              </div>

              <div class="modal-body">
                <div class="content-area">
                    <div v-if="search_flag" class="animationLoading">
                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                    <div v-else class="item_section quick-bom-table">
                        <table  class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                            <thead>
                                <tr class="text-center active">
                                    <th width="15" class="vertical-align">SL</th>
                                    <th width="80" class="vertical-align">Style</th>
                                    <th width="80" class="vertical-align">Order No</th>
                                    <th width="100" class="vertical-align">PCD</th>
                                    <th width="100" class="vertical-align">ODD</th>
                                    <th width="250" class="vertical-align">Color</th>
                                    <!-- <th width="80" class="vertical-align">Consumption </th> -->
                                    <th width="80" class="vertical-align">Inventory</th>
                                    <th width="80" class="vertical-align">Stock</th>
                                    <th width="80" class="vertical-align">LeftOver</th>
                                </tr>

                            </thead>

                            <tbody class="xyz-body">
                                <tr v-for="(item, k) in getStock.data" :key="k" class="text-center active">
                                    <td>{{ k+1 }}</td>
                                    <td> {{ item.stl_no }}</td>
                                    <td> {{ item.order_code }}</td>
                                    <td nowrap> {{ item.pcd }}</td>
                                    <td nowrap> {{ item.odd }}</td>
                                    <td> {{ item.clr_name }}</td>
                                    <!-- <td> {{ item.consumption }}</td> -->
                                    <td> {{ item.total_inv }}</td>
                                    <td> {{ item.total_stock }}</td>
                                    <td> {{ item.total_leftover }}</td>
                                </tr>
                                <tr v-if="getStock.data.length > 0">
                                    <td colspan="6" class="text-right"><h4>Total</h4></td>
                                    <td class="text-center"><h4>{{ getStock.total_inv }}</h4></td>
                                    <td class="text-center"><h4>{{ getStock.total_qty }}</h4></td>
                                    <td class="text-center"><h4>{{ getStock.total_leftover }}</h4></td>
                                </tr>
                                <tr v-else>
                                    <td colspan="9" class="text-center"><h4>No stock found!</h4></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>    
              </div>

              <div class="modal-footer">
                  <button type="button" class="btn btn-danger btn-sm" @click="$emit('hideModal')">Close</button>
              </div>
          </div>
      </div>
  </div>
</template>

<script>
export default {
  name: "ItemStockModal",
  props: ['items'],
  data() {
    return {
      url: window.location.origin,
      select_item: '',
      select_article: '',
      search_flag: false,
      getStock: {
        data: [],
        total_qty: 0,
        total_leftover: 0,
      },
    };
  },
  created() {
    this.select_item = this.items.item;
    this.select_article = this.items.art_name;
    this.previewStock()
  },
  methods: {
    previewStock() {
      this.getStock = [];
      this.search_flag = true;
      axios.get(this.url+'/merch/buyer-article-wise-inventory-stock', {
          params: {
              item_id: this.items.mr_cat_item_id,
              art_id: this.items.mr_article_id,
              buyer_id: this.$parent.fields.mr_buyer_b_id,
              unit_id: this.$parent.fields.unit_id,
          },
      })
      .then(response => {
          // console.log(response.data)
          if(response.data.type === 'success'){
              this.getStock = response.data.value;
              setTimeout(() => this.search_flag = false, 500);
          }else{
              $.notify(response.data.message, response.data.type);
          }
      })
      .catch(error => {
          console.log(error)
          this.errors = true;
      })
    }
  }
};
</script>

<style scoped>
.border-dashed {
  border: 2px dashed #cfd8dc !important;
}
.modal {
  background: rgba(0, 0, 0, 0.4);
}
.custom-modal-lg {
  max-width: 80%;
}

</style>
