<!DOCTYPE html>
<html lang="en">
@include('accounting.backend.layouts.head')
<script src="{{ asset('assets/js/jquery.min.js') }}" type="text/javascript"></script> 
<body>
    <!------------------------------------------------------------------------------------------------>
    @include('accounting.backend.layouts.pre-loader')
    <!-- WRAPPER ------------------------------------------------------------------------------------->
    <div id="app">
        <!-- Wrapper Start -->
        <div class="wrapper">
            <!------------------------------------------------------------------------------------------------>
            @include('accounting.backend.menus.left-menu')
            <!------------------------------------------------------------------------------------------------>
            <!-- Page Content  -->
            <div id="content-page" class="content-page">
                @include('accounting.backend.menus.header-menu')
                <!------------------------------------------------------------------------------------------------>
                <main class="">
                  <div id="main-body" class="container-fluid">
                    @yield('main-content')
                </div>
            </main>
            <!------------------------------------------------------------------------------------------------>
            @include('accounting.backend.layouts.footer')
        </div>
        <div class="app-loader">
            <i class="fa fa-spinner fa-spin"></i>
        </div>
    </div>
    <!-- END WRAPPER --------------------------------------------------------------------------------->
</div>
<!------------------------------------------------------------------------------------------------>

<script src="{{ mix('js/finance_app.js') }}"></script>
<script>
    var count = 0;
    var refreshIntervalId =setInterval(function(){
        count++;
        jQuery(document).ready(function() {
            clearInterval(refreshIntervalId);
            jQuery("#load").fadeOut();
            jQuery("#loading").fadeOut("");

        });
        if( count == 5){
            clearInterval(refreshIntervalId);
            jQuery("#load").fadeOut();
            jQuery("#loading").fadeOut("");
        }
    }, 300);
</script>
</body>

</html>
