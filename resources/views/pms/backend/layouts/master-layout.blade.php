<!DOCTYPE html>
<html lang="en">
@include('pms.backend.layouts.head')
<body>
    <!------------------------------------------------------------------------------------------------>
    @include('pms.backend.layouts.pre-loader')
    <!-- WRAPPER ------------------------------------------------------------------------------------->
    <div id="app">
        <!-- Wrapper Start -->
        <div class="wrapper">
            <!------------------------------------------------------------------------------------------------>
            @include('pms.backend.menus.left-menu')
            <!------------------------------------------------------------------------------------------------>
            <!-- Page Content  -->
            <div id="content-page" class="content-page">
                @include('pms.backend.menus.header-menu')
                <!------------------------------------------------------------------------------------------------>
                <main class="">
                  <div id="main-body" class="container-fluid">
                    @yield('main-content')
                  </div>
                </main>
                <!------------------------------------------------------------------------------------------------>
                @include('pms.backend.layouts.footer')
            </div>
            <div class="app-loader">
                <i class="fa fa-spinner fa-spin"></i>
            </div>
        </div>
        <!-- END WRAPPER --------------------------------------------------------------------------------->
    </div>
    <!------------------------------------------------------------------------------------------------>
    @include('pms.backend.layouts.script')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    {{-- @include('contextmenu') --}}

    @yield('page-script')
    @include('pms.backend.layouts.toster-script')
    @include('pms.backend.layouts.tools')
    
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script>
        function html_table_to_excel(filename){
            var data = document.getElementById('dataTable');
            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});
            XLSX.write(file, { bookType: 'xlsx', bookSST: true, type: 'base64' });
            XLSX.writeFile(file, filename+'.xlsx');
        }
    </script>
</body>

</html>
