<template>
  <div>
    <div class="page-content">
      <div class="table-responsive">
        <div class="card card-info">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fa fa-users"></i> Local Suppliers</h3>
            <div class="card-tools">
              <a class="btn btn-sm btn-primary" @click="add_edit()"
                ><i class="fa fa-plus-circle"></i
              ></a>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-lg-12">
                <table class="table table-bordered table-hover table-striped mb-0">
                  <thead>
                    <tr class="text-center">
                      <th>Sl</th>
                      <th></th>
                      <th>Name</th>
                      <th>Contact Person</th>
                      <th>Mobile</th>
                      <th>Category</th>
                      <th>Teritory</th>
                      <th>Status</th>
                      <th>Address</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-if="data_loading" class="text-center">
                      <th colspan="9">Data Loading. Please wait...</th>
                    </tr>
                    <template v-else>
                      <tr v-for="(dt, i) in rsp_data" :key="i">
                        <td class="text-center">{{ i + 1 }}</td>
                        <td class="text-center">
                          <a class="btn btn-sm btn-primary" @click="add_edit(dt)"
                            ><i class="fa fa-edit"></i
                          ></a>
                        </td>
                        <td>{{ dt.name }}</td>
                        <td>{{ dt.contact_person }}</td>
                        <td class="text-center">{{ dt.contact_no }}</td>
                        <td class="text-center">{{ dt.category }}</td>
                        <td class="text-center">{{ dt.teritory }}</td>
                        <td class="text-center">
                          <label class="label lable-success" v-if="dt.status == 1"
                            >Active</label
                          >
                          <label class="label lable-danger" v-else>Inactive</label>
                        </td>
                        <td>{{ dt.address }}</td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  name: "LocalSupplier",
  components: {},
  data() {
    return {
      btn_loader: false,
      data_loading: false,
      rsp_data: [],
      categories: [],
      teritories: [],
      checkPerPage: "",
      showPerPage: [100, 300, 800, 1500, 3500, "All"],
      options: {
        meta: {},
        links: {},
        request: {
          per_page: 100,
          search: "",
        },
      },
    };
  },
  props: ["attr"],
  created() {
    this.get_rsp_data();
  },
  methods: {
    add_edit(dt) {
      console.log(dt);
    },
    async get_rsp_data(url) {
      this.data_loading = true;
      this.rsp_data = [];
      await axios
        .get(url ? url : "/pms/local-suppliers-data", {
          params: Object.assign(this.options.request),
        })
        .then((rsp) => {
          console.log(rsp);
          this.data_loading = false;
          this.rsp_data = rsp.data.data;
          this.options.links = rsp.data.links;
          this.options.meta = rsp.data.meta;
          console.log(this.rsp_data);
        });
    },
  },
};
</script>
