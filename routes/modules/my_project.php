<?php
Route::prefix('pms')->namespace('Myproject')->as('my_project.')->group(function () {

    Route::resource('my-project', 'ProjectController')
        ->middleware('permission:project-manage|project-manage-create|project-manage-edit|project-manage-delete|project-manage-pending-list');

    Route::post('my-project-validations', 'ProjectController@validations');
    Route::put('my-project-validations', 'ProjectController@validations');

    Route::get('dashboard-grid', 'ProjectController@grid')
        ->name('grid')
        ->middleware('permission:project-manage');

    Route::get('draft-list', 'ProjectController@projectDraftList')
        ->name('draft-list')
        ->middleware('permission:project-manage-draft-list');

    Route::get('ongoing-list', 'ProjectController@projectOngoingList')
        ->name('ongoing-list')
        ->middleware('permission:project-manage-ongoing-list');

    Route::get('halt-list', 'ProjectController@projectHoldList')
        ->name('halt-list')
        ->middleware('permission:project-manage-halt-list');

    Route::get('planned-list', 'ProjectController@projectPlannedList')
        ->name('planned-list')
        ->middleware('permission:project-manage-planned-list');

    Route::get('reapproval-list', 'ProjectController@projectReapprovalList')
        ->name('reapproval-list')
        ->middleware('permission:project-manage-reapproval-list');

    Route::get('close-list', 'ProjectController@closeList')
        ->middleware('permission:project-manage-close-list');

    Route::get('status/{id}', 'ProjectController@projectStatus')
        ->name('status')
        ->middleware('permission:project-manage-show');

    Route::get('timeline/{project}', 'ProjectController@timeline')
        ->name('timeline')
        ->middleware('permission:project-manage-gantt-chart');

    Route::get('gantt-chart/{project}', 'ProjectController@ganttChart')
        ->name('gantt-chart')
        ->middleware('permission:project-manage-gantt-chart');

    Route::get('gantt-chart-data/{project}', 'ProjectController@ganttChartsDatas')
        ->name('gantt-chart-data');

    Route::get('gantt-chart-details/{type}/{id}', 'ProjectController@ganttChartDetails')
        ->name('gantt-chart-details');

    Route::get('project-conditions/{id}', 'ProjectController@projectConditions')
        ->name('gantt-chart-details');

    Route::get('status-wise-project-chart', 'ProjectController@statusWiseProjectChart')
        ->name('status-wise-project-chart');

    Route::post('my-project-step-one/{project?}', 'ProjectController@saveStepOne')
        ->name("save-step-one");

    Route::post('my-project-step-two/{project}', 'ProjectController@saveStepTwo')
        ->name("save-step-two");

    Route::post('my-project-step-three/{project}', 'ProjectController@saveStepThree')
        ->name("save-step-three");

    Route::get('my-project-department/{project}', 'ProjectController@projectDepartment')
        ->name('departments');

    Route::get('my-project-boards/{project}', 'ProjectController@projectBoards')
        ->name('boards');

    Route::delete('my-project-deliverable/{deliverable}', 'ProjectController@deliverableDestroy')
        ->name('deliverable-destroy');

    Route::get('project-submit/{project}', 'ProjectController@projectSubmit')
        ->name('project-submit')
        ->middleware('permission:project-manage-create');

    Route::get('project-view/{project}', 'ProjectController@projectView')->name('my-project.view');

    Route::prefix('/step')->group(function () {
        Route::get('{step}', 'ProjectController@fromStepControl');
    });

    Route::get('project-detail/{project}', 'ProjectController@showProjectTable')
        ->name('detail');

    Route::get('project-preview/{project}', 'ProjectController@projectPreview')
        ->name('project-preview');

    Route::get('deliverable/{deliverable}', 'ProjectController@showDeliverable')
        ->name('deliverable.show')
        ->middleware('permission:project-manage');

    Route::put('deliverable/{deliverable}', 'ProjectController@updateDeliverable')->name('deliverable.update');

    Route::get('modal-show/{deliverable}', 'ProjectController@subDeliverableModalShow')
        ->name('modal-show')
        ->middleware('permission:milestone-manage-store|project-manage');

    Route::post('sub-deliverable/{deliverable}', 'ProjectController@storeSubDeliverable')
        ->name('sub-deliverable.store')
        ->middleware('permission:milestone-manage-store');

    Route::get('sub-deliverable/{subDeliverable}', 'ProjectController@showSubDeliverable')
        ->name('sub-deliverable.show')
        ->middleware('permission:milestone-manage-store');

    Route::put('sub-deliverable/{subDeliverable}', 'ProjectController@updateSubDeliverable')->name('sub-deliverable.update');

    Route::delete('sub-deliverable/{subDeliverable}', 'ProjectController@destroySubDeliverable')->name('sub-deliverable.destroy')
        ->middleware('permission:milestone-manage-delete');

    Route::get('modal-show-task/{subDeliverable}', 'ProjectController@taskModalShow')
        ->name('modal-show-task')
        ->middleware('permission:task-manage-store');

    Route::post('task/{subDeliverable}', 'ProjectController@storeTask')
        ->name('task.store')
        ->middleware('permission:task-manage-store');

    Route::get('task/{task}', 'ProjectController@showTask')
        ->name('task.show')
        ->middleware('permission:task-manage-store');

    Route::put('task/{task}', 'ProjectController@updateTask')->name('task.update');

    Route::delete('task/{task}', 'ProjectController@destroyTask')
        ->name('task.destroy')
        ->middleware('permission:task-manage-delete');

    Route::get('task/view/{task}', 'ProjectController@showTaskOnModal')->name('task.view');

    //task change request
    Route::get('modal-show-task-change-request/{projectTask}','ProjectTaskChangeRequestController@modalShow')
        ->name('task.change.request')
        ->middleware('permission:project-task-change-request-action');

    Route::post('task-change-request-store', 'ProjectTaskChangeRequestController@store')
        ->name('task.change.request.store');

    Route::resource('task-change-requests', 'ProjectTaskChangeRequestController')
        ->middleware('permission:project-task-change-request-list|
            project-task-change-request-approved-deny');

    Route::post('task-change-request-update/{id}', 'ProjectController@updateChangeRequest')
        ->name('task-change-request-update');

    //task redo request
    Route::get('modal-show-task-redo/{projectTask}', 'ProjectController@taskRedoModalShow')
         ->name('task.redo.action')
         ->middleware('permission:project-task-redo-action');

    Route::post('task-redo-store', 'ProjectController@taskRedoStoreAndUpdate')
        ->name('task.redo.store')
        ->middleware('permission:project-task-redo-store');

    Route::get('sub-tasks/{projectTask}', 'ProjectController@subTasks')
         ->name('subtask.index')
         ->middleware('permission:sub-tasks');
    //end

    Route::post('insert-action/{task}', 'ProjectController@taskUpdateAction')
        ->name('insert-action')
        ->middleware('permission:project-manage-task-action');

    Route::post('insert-action-project/{project}', 'ProjectController@projectUpdateAction')
        ->name('insert-project-action')
        ->middleware('permission:project-manage-approval');

    Route::post('assign-to/{project}', 'ProjectController@projectAssignTo')
        ->name('assign-to')
        ->middleware('permission:project-manage-assign-to');

    Route::get('project-details/{project_id}', 'ProjectController@projectDetails');

    Route::get('project-report/{project}', 'ProjectController@projectReport')
        ->name('project-report')
        ->middleware('permission:project-manage-report');

    //Project Excel Improts
    Route::get('project-import/{project_id}', 'ProjectImportController@projectImport')
        ->name('project.import')
        ->middleware('permission:project-manage-file-upload');

    Route::get('project-import/{project_id}/export', 'ProjectImportController@projectExport')
        ->name('project.export')
        ->middleware('permission:project-manage-file-manage|project-manage-file-upload');

    Route::post('project-import-store', 'ProjectImportController@projectImportStore')
        ->name('project.import.store')
        ->middleware('permission:project-manage-file-manage|project-manage-file-upload');

    //End Project Excel Imports
    Route::get('pmo', 'ProjectController@pmo')
        ->name('pmo')
        ->middleware('permission:pmo');

    Route::get('pmo/{id}', 'ProjectController@getUserAsDepartment');
    Route::post('pmo', 'ProjectController@assignUserWithPermission');

    Route::resource('tasks', 'ProjectTasksController')
        ->middleware('permission:task-attachment-show');

    Route::get('my-project/{project_id}/phases', 'ProjectController@phases')
        ->middleware('permission:project-manage-phase-list');

    Route::post('my-project/{phase_id}/phase-close', 'ProjectController@phaseClose')
        ->middleware('permission:project-manage-phase-close');

    Route::post('my-project/{phase_id}/phase-open', 'ProjectController@phaseOpen')
        ->middleware('permission:project-manage-phase-close');

    Route::post('my-project/{project_id}/pause', 'ProjectController@pause')
        ->middleware('permission:project-manage-action');

    Route::post('my-project/{project_id}/play', 'ProjectController@play')
        ->middleware('permission:project-manage-action');

    Route::get('my-project/{project_id}/close', 'ProjectController@close')
        ->middleware('permission:project-manage-close');
    Route::post('my-project/{project_id}/close', 'ProjectController@closeProject');

    Route::post('my-project/{project_board_id}/approve', 'ProjectController@approve');
    Route::post('my-project/{project_board_id}/deny', 'ProjectController@deny');


    Route::get('close-list/{project_id}/acknowledge', 'ProjectController@closedProjectAcknowledment')
        ->middleware('permission:project-manage-close-ack');

    Route::post('close-list/{project_id}/acknowledge', 'ProjectController@acknowledge')
        ->middleware('permission:project-manage-close-ack');

    Route::post('my-project/{project_id}/details', 'ProjectController@details');

    Route::post('my-project/{project_id}/gantt-chart-update-messages', 'ProjectController@ganttChartUpdateMessages');

    Route::post('my-project/{project_id}/gantt-chart-updates', 'ProjectController@ganttChartUpdates');

    Route::post('my-project/{project_id}/move', 'ProjectController@move');

    Route::get('my-project/{project_id}/dependency', 'ProjectController@dependency');

    Route::get('my-project-view/{project}', 'ProjectController@myProjectView')->name('my-project.my-project-view');

    //Settings group
    Route::as('day-setup.')->prefix('/day-setup')->group(function () {
        Route::get('/', 'WeekDayController@index')->name('index')
            ->middleware('permission:day-setup');
        Route::post('/', 'WeekDayController@store')->name('store');
    });

    Route::as('holiday-setup.')->prefix('/holiday-setup')->group(function () {
        Route::get('/', 'HolidayController@index')
            ->name('index')
            ->middleware('permission:holiday-setup');

        Route::get('holidays', 'HolidayController@getHolidays')
            ->name('holidays');

        Route::get('holiday', 'HolidayController@getHoliday')
            ->name('holiday');

        Route::post('holiday', 'HolidayController@storeHoliday')
            ->name('store-holiday')
            ->middleware('permission:holiday-setup-create');

        Route::delete('holiday', 'HolidayController@destroyHoliday')
            ->name('destroy-holiday')
            ->middleware('permission:holiday-setup-delete');
    });

    Route::resource('portfolio', 'PortfolioController')
        ->middleware('permission:portfolios|portfolio-add|portfolio-edit|portfolio-delete');

    Route::resource('program', 'ProgramsController')
        ->middleware('permission:programs|program-add|program-edit|program-delete');

    Route::resource('departments', 'DepartmentsController')
        ->middleware('permission:departments|department-add|department-edit|department-delete');

    Route::resource('project-type', 'ProjectTypeController')
        ->middleware('permission:project-type-list|project-type-create|project-type-edit|project-type-delete');

    Route::resource('project-objective', 'ProjectObjectiveController')
        ->middleware('permission:project-objectives|project-objective-add|project-objective-edit|
        project-objective-delete');

    Route::get('get-portfolio-date/{id}', 'ProgramsController@portfolio');

    Route::get('getProgram/{id?}', 'ProjectController@getProgram');
    Route::get('getTypes/{id?}', 'ProjectController@getTypes');

    Route::get('project-logs/{project_id}', 'ProjectController@projectLogs')
        ->name('project.logs');

    Route::get('my-project/{project_id}/project-status', 'ProjectController@projectStatusChart');
    Route::get('my-project/{project_id}/project-status-percentage', 'ProjectController@projectStatusPercentage');

    Route::resource('fund-reference','FundReferenceController');
    Route::post('fund-reference-data','FundReferenceController@dataTable');
});
