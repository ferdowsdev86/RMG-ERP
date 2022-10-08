<template>
    
</template>
  
  <script>
  export default {
    name: "FocModal",
    data() {
      return {
        base_url: window.location.origin,
        
        fields: {
                
                ud_no: "",
                remarks: "",
                ud_date: "",
                garment_qty: "",
                items: [],
                foc_id:'',
                file_id:'',
            },
        
      };
    },
  
    props: ["piInfo"],
  
    mounted() {
      
      $("#focModal").modal("show");
    },
    created() {},
    computed: {},
    methods: {
  
    },
  };
  </script>
  
  <style scoped>

  .modal-footer{
          position: sticky;
          bottom: 0;
          background-color: inherit; /* [1] */
          z-index: 1055; /* [2] */
      }
  </style>
  