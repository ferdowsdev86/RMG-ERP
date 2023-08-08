import axios from "axios";

const commercialUri = window.location.origin;

const commercialXHR = axios.create({
    baseURL: commercialUri,
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
    },
  });
  
  commercialXHR.interceptors.response.use(
    function (response) {
      return response;
    },
    function (error) {
      if (error.response && error.response.status === 401) {
        $.notify("Your session has expired! Redirecting to login in 3 sec.", "error");
        setTimeout(function () {
            window.location.href = commercialUri;
        }, 3000);
      }

      if (error.response && error.response.status === 403) {
        $.notify(error.response.data.message, "error");
      }

      if (error.response && error.response.status === 500) {
        $.notify(error.response.data.message, "error");
      }
      return Promise.reject(error);
    }
  );
  
  export { commercialXHR };