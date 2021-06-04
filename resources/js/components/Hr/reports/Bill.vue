<template>
    <div>
      <div class="row">
          <div class="col">
            <form role="form" method="get" action="" id="formReport">
              <div class="iq-card" id="result-section">
                <div class="iq-card-header d-flex mb-0">
                   <div class="iq-header-title w-100">
                      <report-menu :data="data"></report-menu>
                      
                   </div>
                </div>
                <div class="iq-card-body no-padding">
                  <div class="result-data" id="result-data">
                    
                  </div>
                </div>
              </div>
            </form>
          </div>
      </div>
    </div>
</template>
<script>
    import ReportMenu from './../common/ReportMenu';
    export default {
        name: "Report-Bill",
        data() {

            return {
                fields: {
                  month_year:'',
                },
                errors: {},
            }
        },
        props:['data'],
        components:{
          'report-menu':ReportMenu
        },
        methods:{
            
        },
        mounted(){
            
        }
    }
</script>