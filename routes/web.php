<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;
use App\Controllers\EmployeeController;
use App\Controllers\ProductController;
use App\Controllers\CustomerController;
use App\Controllers\OrderController;
use App\Controllers\ShipmentController;
use App\Controllers\DeliveryCompanyController;
use App\Controllers\InventoryController;
use App\Controllers\CampaignController;
use App\Controllers\PayrollController;
use App\Controllers\ExpenseController;
use App\Controllers\ReportController;
use App\Controllers\LocationController;
use App\Controllers\NotificationController;
use App\Controllers\SettingController;

return [

    'login' => [
        'GET:index'         => [AuthController::class, 'index'],
        'POST:authenticate' => [AuthController::class, 'authenticate'],
    ],
    'logout' => [
        'GET:index' => [AuthController::class, 'logout'],
    ],
    'forgot' => [
        'GET:index' => [AuthController::class, 'forgot'],
    ],

    'dashboard' => [
        'GET:index' => [DashboardController::class, 'index'],
    ],

    'users' => [
        'GET:index'   => [UserController::class, 'index'],
        'GET:create'  => [UserController::class, 'create'],
        'POST:store'  => [UserController::class, 'store'],
        'GET:show'    => [UserController::class, 'show'],
        'GET:edit'    => [UserController::class, 'edit'],
        'POST:update' => [UserController::class, 'update'],
        'POST:delete' => [UserController::class, 'delete'],
    ],

    'employees' => [
        'GET:index'   => [EmployeeController::class, 'index'],
        'GET:create'  => [EmployeeController::class, 'create'],
        'POST:store'  => [EmployeeController::class, 'store'],
        'GET:show'    => [EmployeeController::class, 'show'],
        'GET:edit'    => [EmployeeController::class, 'edit'],
        'POST:update' => [EmployeeController::class, 'update'],
        'POST:delete' => [EmployeeController::class, 'delete'],
        'POST:salary' => [EmployeeController::class, 'saveSalary'],
    ],

    'products' => [
        'GET:index'   => [ProductController::class, 'index'],
        'GET:create'  => [ProductController::class, 'create'],
        'POST:store'  => [ProductController::class, 'store'],
        'GET:show'    => [ProductController::class, 'show'],
        'GET:edit'    => [ProductController::class, 'edit'],
        'POST:update' => [ProductController::class, 'update'],
        'POST:delete' => [ProductController::class, 'delete'],
    ],

    'customers' => [
        'GET:index'   => [CustomerController::class, 'index'],
        'GET:create'  => [CustomerController::class, 'create'],
        'POST:store'  => [CustomerController::class, 'store'],
        'GET:show'    => [CustomerController::class, 'show'],
        'GET:edit'    => [CustomerController::class, 'edit'],
        'POST:update' => [CustomerController::class, 'update'],
        'POST:delete' => [CustomerController::class, 'delete'],
    ],

    'orders' => [
        'GET:index'        => [OrderController::class, 'index'],
        'GET:create'       => [OrderController::class, 'create'],
        'POST:store'       => [OrderController::class, 'store'],
        'GET:show'         => [OrderController::class, 'show'],
        'GET:edit'         => [OrderController::class, 'edit'],
        'POST:update'      => [OrderController::class, 'update'],
        'POST:updateStatus'=> [OrderController::class, 'updateStatus'],
        'GET:invoice'      => [OrderController::class, 'invoice'],
    ],

    'shipments' => [
        'GET:index'  => [ShipmentController::class, 'index'],
        'POST:update'=> [ShipmentController::class, 'update'],
    ],

    'delivery-companies' => [
        'GET:index'   => [DeliveryCompanyController::class, 'index'],
        'GET:create'  => [DeliveryCompanyController::class, 'create'],
        'POST:store'  => [DeliveryCompanyController::class, 'store'],
        'GET:show'    => [DeliveryCompanyController::class, 'show'],
        'GET:edit'    => [DeliveryCompanyController::class, 'edit'],
        'POST:update' => [DeliveryCompanyController::class, 'update'],
        'POST:addRate'=> [DeliveryCompanyController::class, 'addRate'],
    ],

    'inventory' => [
        'GET:index'  => [InventoryController::class, 'index'],
        'POST:adjust'=> [InventoryController::class, 'adjust'],
    ],

    'campaigns' => [
        'GET:index'      => [CampaignController::class, 'index'],
        'GET:create'     => [CampaignController::class, 'create'],
        'POST:store'     => [CampaignController::class, 'store'],
        'GET:show'       => [CampaignController::class, 'show'],
        'GET:edit'       => [CampaignController::class, 'edit'],
        'POST:update'    => [CampaignController::class, 'update'],
        'POST:addExpense'=> [CampaignController::class, 'addExpense'],
    ],

    'payroll' => [
        'GET:index'    => [PayrollController::class, 'index'],
        'POST:generate'=> [PayrollController::class, 'generate'],
    ],

    'expenses' => [
        'GET:index'  => [ExpenseController::class, 'index'],
        'POST:store' => [ExpenseController::class, 'store'],
    ],

    'reports' => [
        'GET:index' => [ReportController::class, 'index'],
    ],

    'locations' => [
        'GET:provinces' => [LocationController::class, 'provinces'],
        'GET:districts' => [LocationController::class, 'districts'],
    ],

    'notifications' => [
        'GET:index'    => [NotificationController::class, 'index'],
        'POST:markRead'=> [NotificationController::class, 'markRead'],
        'POST:markAll' => [NotificationController::class, 'markAllRead'],
    ],

    'settings' => [
        'GET:index'                => [SettingController::class, 'index'],
        'POST:update'              => [SettingController::class, 'update'],
        'GET:profile'              => [SettingController::class, 'profile'],
        
        'GET:general'              => [SettingController::class, 'businessInfo'],
        'POST:updateBusinessInfo'  => [SettingController::class, 'updateBusinessInfo'],
        
        'GET:delivery-rates'       => [SettingController::class, 'deliveryRates'],
        'POST:updateDeliveryRates' => [SettingController::class, 'updateDeliveryRates'],

        'GET:appearance'            => [SettingController::class, 'comingSoon'],
        'GET:currency'              => [SettingController::class, 'comingSoon'],
        'GET:tax'                   => [SettingController::class, 'comingSoon'],
        'GET:notifications-settings'=> [SettingController::class, 'comingSoon'],
        'GET:localization'          => [SettingController::class, 'comingSoon'],
        'GET:backup'                => [SettingController::class, 'comingSoon'],
        'GET:security'              => [SettingController::class, 'comingSoon'],
        'GET:about'                 => [SettingController::class, 'comingSoon'],
    ],
];
