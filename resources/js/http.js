import axios from "axios";

const uri = window.location.origin;

const setNextRoutePath = function () {
    localStorage.setItem("_next", router.currentRoute.value.path);
};

const http = axios.create({
    baseURL: uri,
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
    },
});

http.interceptors.response.use(
    function (response) {
        if (response.data.download) {
            window.open(response.data.download, '_blank');
        } else {
            return response;
        }
    },
    function (error) {
        if (error.response && error.response.status == 400) {
            if (error.response.data.message != undefined) {
                $.notify(error.response.data.message, 'error');
            } else {
                $.notify('Something went wrong! Please contact with ERP Team.', 'error');
            }
        }
        if (error.response && error.response.status == 403) {
            if (error.response.data.message != undefined) {
                $.notify(error.response.data.message, 'error');
            } else {
                $.notify('Unauthorized Action!', 'error');
            }
        }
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
        if (error.response && error.response.status == 500) {
            $.notify(error.response.data.message, 'error');
        }
        return Promise.reject(error);
    }
);

export { http, uri };