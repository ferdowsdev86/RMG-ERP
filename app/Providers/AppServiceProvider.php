<?php

namespace App\Providers;

use Illuminate\Support\Collection;
use App\Models\PmsModels\Menu\Menu;
use App\Packages\PoClosing\PoClose;
use App\View\Composers\RoleComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\MyProject\Menu\ProjectMenu;
use App\View\Composers\PermissionComposer;
use App\Packages\ActivityLog\ActivityLogger;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\PmsModels\Accounts\Menu\AccountsMenu;
use App\Packages\ActivityLog\RollTracker;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('activitylog',function(){
            return new ActivityLogger();
        });

        $this->app->bind('poclosing', function () {
            return new PoClose();
        });

        $this->app->bind('rolltracker',function(){
            return new RollTracker();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        /**
         * Paginate a standard Laravel Collection.
         *
         * @param int $perPage
         * @param int $total
         * @param int $page
         * @param string $pageName
         * @return array
         */
        Collection::macro('paginate', function ($perPage, $total = null, $page = null, $pageName = 'page') {
            $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

            return new LengthAwarePaginator(
                $this->forPage($page, $perPage),
                $total ?: $this->count(),
                $perPage,
                $page,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => $pageName,
                ]
            );
        });

        View::composer( // for admin menu --------------
            [
                'pms.backend.menus.left-menu',
            ],
            function ($view) {
                // if( Cache::has('menus')) {
                //     $menus = Cache::get('menus');
                // }else{
                $menus = Menu::with(['subMenu', 'activeSubMenu'])->where(['menu_for' => Menu::ADMIN_MENU, 'status' => Menu::ACTIVE])->orderBy('serial_num', 'ASC')->get();
                // Cache::forever('menus',$menus);
                /*Cache::put('menus',$menus,'60');
                    $menus = Cache::get('menus');*/
                //  }

                $view->with(['menus' => $menus]);
            }
        );
        View::composer( // for admin menu --------------
            [
                'my_project.backend.menus.left-menu',
            ],
            function ($view) {

                // if( Cache::has('ProjectMenus')) {
                //     $menus = Cache::get('ProjectMenus');
                // }else{
                $menus = ProjectMenu::with(['subMenu', 'activeSubMenu'])->where(['menu_for' => ProjectMenu::ADMIN_MENU, 'status' => ProjectMenu::ACTIVE])->orderBy('serial_num', 'ASC')->get();
                //  Cache::forever('ProjectMenus',$menus);
                /*Cache::put('ProjectMenus',$menus,'60');
                    $menus = Cache::get('ProjectMenus');*/
                // }

                $view->with(['menus' => $menus]);
            }
        );
        View::composer( // for admin menu --------------
            [
                'accounting.backend.menus.left-menu',
            ],
            function ($view) {

                // if( Cache::has('AccMenus')) {
                //     $menus = Cache::get('AccMenus');
                // }else{
                $menus = AccountsMenu::with(['subMenu', 'activeSubMenu'])->where(['menu_for' => AccountsMenu::ADMIN_MENU, 'status' => AccountsMenu::ACTIVE])->orderBy('serial_num', 'ASC')->get();
                //  Cache::forever('AccMenus',$menus);

                /*Cache::put('AccMenus',$menus,'60');
                    $menus = Cache::get('AccMenus');*/
                // }

                $view->with(['menus' => $menus]);
            }
        );

        View::composer(
            ['store_inventory.transfer-inventory.index'],
            RoleComposer::class
        );
        View::composer(
            ['store_inventory.transfer-inventory.index'],
            PermissionComposer::class
        );
        View::composer(
            ['store_inventory.index'],
            RoleComposer::class
        );
        View::composer(
            ['store_inventory.index'],
            PermissionComposer::class
        );
        View::composer(
            ['merch.index'],
            RoleComposer::class
        );
        View::composer(
            ['merch.index'],
            PermissionComposer::class
        );
        View::composer(
            ['os.index'],
            RoleComposer::class
        );
        View::composer(
            ['os.index'],
            PermissionComposer::class
        );
        View::composer(
            ['commercial.import.pi.pi_forwarding_list'],
            RoleComposer::class
        );
        View::composer(
            ['commercial.import.pi.pi_forwarding_list'],
            PermissionComposer::class
        );

        // View::composer(
        //     ['store_inventory.index'],
        //     RoleComposer::class
        // );
        // View::composer(
        //     ['store_inventory.index'],
        //     PermissionComposer::class
        // );
        View::composer(
            ['store_inventory.*'],
            RoleComposer::class
        );
        View::composer(
            ['store_inventory.*'],
            PermissionComposer::class
        );
        View::composer(
            ['store_inventory.inspection.fabric.shade_shrinkage_create'],
            RoleComposer::class
        );
        View::composer(
            ['store_inventory.inspection.fabric.shade_shrinkage_create'],
            PermissionComposer::class
        );
        View::composer(
            ['commercial.import.local_chalan.local_chalan_list'],
            RoleComposer::class
        );
        View::composer(
            ['commercial.import.local_chalan.local_chalan_list'],
            PermissionComposer::class
        );

        View::composer(
            ['production.hourly-production-report.index-for-tv'],
            RoleComposer::class
        );
        View::composer(
            ['production.hourly-production-report.index-for-tv'],
            PermissionComposer::class
        );

        View::composer(
            ['machine_inventory.day_efficiency.index'],
            RoleComposer::class
        );
        View::composer(
            ['machine_inventory.day_efficiency.index'],
            PermissionComposer::class
        );

        View::composer(
            ['production.challan.newlist'],
            RoleComposer::class
        );
        View::composer(
            ['production.challan.newlist'],
            PermissionComposer::class
        );
    }
}
