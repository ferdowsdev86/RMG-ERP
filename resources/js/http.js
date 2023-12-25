import axios from "axios";

const uri = window.location.origin;

const setNextRoutePath = function () {
    localStorage.setItem("_next", router.currentRoute.value.path);
};

const xhrReq = axios.create({
    baseURL: uri,
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
    },
});

xhrReq.interceptors.response.use(
    function (response) {
        return response;
    },
    function (error) {
        if (error.response && error.response.status === 401) {
            $.notify("Your session has expired! Redirecting to login in 3 sec.", "error");
            setTimeout(function () {
                window.location.href = uri;
            }, 3000);

        }
        if (error.response && error.response.status == 419) {
            $.notify("Reloading in 3 sec.", "error");
            setTimeout(function () {
                window.location.reload();
            }, 3000);
        }
        return Promise.reject(error);
    }
);

export { xhrReq, uri };