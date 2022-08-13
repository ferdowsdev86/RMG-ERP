<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" :class="
                                        fields.units.length > 0
                                            ? 'btn-outline-success'
                                            : 'btn-outline-primary'
                                    " @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')"
                                    @mouseleave="openNav('unit', 'mouseleave')">
                                    Unit
                                </button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">
                                    <div class="row pt-4" style="padding-left: 15px" v-if="showAttributes.unit.show">
                                        <div class="col p-0 pr-1" v-for="(
                                                unit, key
                                            ) in attributes.units" :key="key">
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                                <input type="checkbox" class="custom-control-input bg-primary unit"
                                                    :id="'unit-' + key" v-model="fields.units" :value="unit" />
                                                <label class="custom-control-label" :for="'unit-' + key">
                                                    <p>{{ unit }}</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group has-float-label select-search-group">
                          <v-select v-model="fields.sub_categories" multiple :options="sub_categories" label="sub_category_name"
                              :reduce="(sub_category) => sub_category.id" placeholder="Choose Category..."></v-select>
                          <label for="category">Category</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group has-float-label select-search-group">
                          <v-select v-model="fields.items" multiple :options="items" label="name"
                              :reduce="(item) => item.id" placeholder="Choose Document Type..."></v-select>
                          <label for="document_type">Document Type</label>
                      </div>
                    </div>
                    <div class="col-md-3" id="range-form">
                        <div class="row">
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="fields.from_renewal_date" @change="setFromRenewalDate"
                                        class="report_date datepicker form-control" id="from_renewal_date"
                                        placeholder="Y-m-d"  autocomplete="off" />
                                        <label for="from_renewal_date">From Issue Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="fields.to_renewal_date"  @change="setToRenewalDate"
                                        class="report_date datepicker form-control" id="to_renewal_date"
                                        placeholder="Y-m-d" autocomplete="off" />
                                    <label for="to_renewal_date">To Issue Date</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" id="range-form">
                        <div class="row">
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="fields.from_expiry_date" @change="setFromExpiryDate"
                                        class="report_date datepicker form-control" id="from_expiry_date"
                                        placeholder="Y-m-d"  autocomplete="off" />
                                        <label for="from_expiry_date">From Expiry Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="fields.to_expiry_date"  @change="setToExpiryDate"
                                        class="report_date datepicker form-control" id="to_expiry_date"
                                        placeholder="Y-m-d" autocomplete="off" />
                                    <label for="to_expiry_date">To Expiry Date</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group d-flex justify-content-end pull-right col-md-6 pt-2">
                        <button type="button" class="btn btn-success mr-2" @click="filter(2)" style="font-size:12px;">
                            <i class="fa fa-search"></i> Generate Report
                        </button>
                        <button type="button" class="btn btn-danger mr-2" @click="filter(1)" style="font-size:12px;">
                            <i class="fa fa-search"></i> Generate Expire Report 
                        </button>
                        <button type="button" class="btn btn-primary" @click="filter(3)" style="font-size:12px;">
                            <i class="fa fa-search"></i> Documents For New Entity
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view :key="$route.path" :attributes="attributes" :fields="fields" v-if="reportShow">
            </router-view>
        </div>

    </div>

</template>
<script>
import VueRouter from "vue-router";
import Report from "./Report";
const router = new VueRouter({
  mode: "history",
  routes: [
    {
      path: "?:report_type",
      name: "filterComplianceReport",
      component: Report,
      props: true,
    },
  ],
  linkActiveClass: "active",
});
const originalPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(location) {
  return originalPush.call(this, location).catch((err) => err);
};
export default {
  name: "ComplianceReport",
  data() {
    return {
        base_url: window.location.origin,
        errors: [],
        reportShow: true,
        units:[],
        sub_categories:[],
        items:[],
        showAttributes: {
                unit: { show: false },
        },
        fields: {
            units:[],
            sub_categories: [],
            items: [],
            from_renewal_date: "",
            to_renewal_date: "",
            from_expiry_date: "",
            to_expiry_date: "",
            show_expired:false,
            report_type:1
        },
        
    };
  },
  props: ["attributes"],
  router,

  methods: {
     openNav(type, category) {
        let flag = 0;
        let set = 0;
        if (category === "click") {
            flag = 1;
        }
        if (this.showAttributes[type].flag === 1) {
            set = 1;
        }
        if (flag === 1 || set === 0) {
            if (flag === 1 && set === 0) {
                this.showAttributes[type].show = true;
            } else {
                if (category === "mouseover") {
                    this.showAttributes[type].show = true;
                } else if (category === "mouseleave") {
                    this.showAttributes[type].show = false;
                } else {
                    this.showAttributes[type].show = this.showAttributes[
                        type
                    ].show
                        ? false
                        : true;
                }
            }

            if (category === "click") {
                this.showAttributes[type].flag = this.showAttributes[type]
                    .show
                    ? 1
                    : 0;
            }
        }
    },

    filter(flag) {
        
        if(flag === 1)
        {
            this.fields.show_expired = true;
            this.fields.report_type = 1;
        }else if (flag === 2)
        {
            this.fields.show_expired = false;
            this.fields.report_type = 1;
        }else{
            this.fields.show_expired = false;
            this.fields.report_type = 2;
        }
        let data = $.param(this.fields);
        this.reportShow = true;
        this.$router.push({
            name: "filterComplianceReport",
            params: { report_type: data },
        });
      
    },

    setFromRenewalDate()
    {
      if(this.fields.from_renewal_date)
      {
          this.fields.to_renewal_date = this.fields.from_renewal_date;
      }
    },
    setToRenewalDate()
    {
        if(this.fields.from_renewal_date && this.fields.to_renewal_date){
            if(Date.parse(this.fields.to_renewal_date) < Date.parse(this.fields.from_renewal_date))
            {
                $.notify('To renewal date must be greater than or equal from renewal date','error');
            }
        }
    },
    setFromExpiryDate()
    {
      if(this.fields.from_expiry_date)
      {
          this.fields.to_expiry_date = this.fields.from_expiry_date;
      }
    },
    setToExpiryDate()
    {
        if(this.fields.from_expiry_date && this.fields.to_expiry_date){
            if(Date.parse(this.fields.to_expiry_date) < Date.parse(this.fields.from_expiry_date))
            {
                $.notify('To expiry date must be greater than or equal from expiry date','error');
            }
        }
    },

    formatDate(input) {
      var datePart = input.match(/\d+/g),
      year = datePart[0], // get only two digits
      month = datePart[1], day = datePart[2];
      console.log(month+'/'+day+'/'+year);
      return month+'/'+day+'/'+year;
    }
  },
  created() {
    this.units = this.attributes.units;
    this.sub_categories = this.attributes.sub_categories;
    this.items = this.attributes.items;
  },

};
</script>
<style scoped>
.custom-control-label {
  min-width: 45px;
}
.sidepanel {
  width: auto;
  position: absolute;
  z-index: 1;
  height: auto;
  top: 0;
  left: 0;
  display: inline-block;
}
.form-control {
  height: 28px;
}
.custom-control {
  padding-top: 4px;
}
.report-top-section {
  border-right: 1px solid #ccc;
}
.input-col {
  z-index: 0;
}
.z-index-1 {
  z-index: 1;
}
.z-index-2 {
  z-index: 2;
}
.z-index-3 {
  z-index: 3;
}
.column_section_content {
  height: 355px;
  overflow: auto;
  width: auto;
}
.scolumn_section_content {
  height: 278px;
  overflow: auto;
  width: auto;
}
.v-expansion-panel-header {
  background: white;
  border: 1px solid #ccc;
  width: 100%;
  display: flex;
  justify-content: space-between;
  padding: 10px;
}
.form-group.required label::after {
  content: "*";
  color: red;
}
</style>
