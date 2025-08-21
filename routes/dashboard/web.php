<?php
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Dashboard\ReportController;
// use App\Http\Controllers\Dashboard\CashTransactionController;
// use App\Http\Controllers\Dashboard\ExpenseController;
// use App\Http\Controllers\Dashboard\PurchaseInvoiceController;




// Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']],
//     function () {

//         Route::prefix('dashboard')->name('dashboard.')->middleware(['auth'])->group(function () {

//             Route::get('/', 'WelcomeController@index')->name('welcome');

//             //category routes
//             Route::resource('categories', 'CategoryController')->except(['show']);

//             //product routes
//             Route::resource('products', 'ProductController')->except(['show']);

//             //client routes
//             Route::resource('clients', 'ClientController')->except(['show']);
//             Route::resource('clients.orders', 'Client\OrderController')->except(['show']);

//             //order routes
//             Route::resource('orders', 'OrderController');
//             Route::get('/orders/{order}/products', 'OrderController@products')->name('orders.products');


//             //user routes
//             Route::resource('users', 'UserController')->except(['show']);

//             Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profitLoss');

// Route::get('/cash-transactions', ['CashTransactionController', 'index'])->name('cash.transactions');
// Route::resource('expenses', ExpenseController::class)->except(['show']);



// // تقارير المبيعات
// Route::get('/dashboard/reports/sales', [ReportController::class, 'salesReport'])
//     ->name('reports.sales');

// // الأرباح والخسائر
// Route::get('/dashboard/reports/profit', [ReportController::class, 'profitLoss'])
//     ->name('reports.profit');

// // تقرير العملاء
// Route::get('/dashboard/reports/clients', [ReportController::class, 'clientsReport'])
//     ->name('reports.clients');

// // حركة النقدية
// Route::get('/cash-transactions', [CashTransactionController::class, 'index'])->name('cash.transactions');



// Route::resource('purchase-invoices', PurchaseInvoiceController::class)->except(['show']);
// Route::get('purchase-invoices/{purchaseInvoice}/print', [PurchaseInvoiceController::class, 'print'])->name('purchase-invoices.print');



//         });//end of dashboard routes
//     });



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\ReportController;
use App\Http\Controllers\Dashboard\CashTransactionController;
use App\Http\Controllers\Dashboard\ExpenseController;
use App\Http\Controllers\Dashboard\PurchaseInvoiceController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\SaleInvoiceController;
  use App\Http\Controllers\Dashboard\CashController;
use app\Http\Controllers\Auth;

use App\Http\Controllers\Dashboard\Client\OrderController as ClientOrderController;

Route::group(
    ['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']],
    function () {

        Route::prefix('dashboard')->name('dashboard.')->middleware(['auth'])->group(function () {

            Route::get('/', [\App\Http\Controllers\Dashboard\WelcomeController::class, 'index'])->name('welcome');

            //category routes
            Route::resource('categories', CategoryController::class)->except(['show']);

            //product routes
            Route::resource('products', ProductController::class)->except(['show']);

            //client routes
            Route::resource('clients', ClientController::class)->except(['show']);
            Route::resource('clients.orders', ClientOrderController::class)->except(['show']);

            //order routes
            Route::resource('orders', OrderController::class);
            Route::get('/orders/{order}/products', [OrderController::class, 'products'])->name('orders.products');

            //user routes
            Route::resource('users', UserController::class)->except(['show']);

            // reports
            Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profitLoss');
            Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
            Route::get('/reports/profit', [ReportController::class, 'profitLoss'])->name('reports.profit');
            Route::get('/reports/clients', [ReportController::class, 'clientsReport'])->name('reports.clients');

            // cash transactions
            Route::get('/cash-transactions', [CashTransactionController::class, 'index'])->name('cash.transactions');

            // expenses
            Route::resource('expenses', ExpenseController::class)->except(['show']);

            // purchase invoices
            Route::resource('purchase-invoices', PurchaseInvoiceController::class);
            Route::get('purchase-invoices/{purchaseInvoice}/print', [PurchaseInvoiceController::class, 'print'])->name('purchase-invoices.print');




            Route::resource('sale_invoices', SaleInvoiceController::class);
            Route::get('sale_invoices/{sale_invoice}/print', [SaleInvoiceController::class, 'print'])->name('sale_invoices.print');
            Route::resource('suppliers', \App\Http\Controllers\Dashboard\SupplierController::class);

            Route::get('/reports', [App\Http\Controllers\Dashboard\DashboardController::class, 'index'])
                ->name('reports.overview');




            Route::get('/cash', [CashController::class, 'index'])->name('cash.index');
            Route::post('/cash/store', [CashController::class, 'storeTransaction'])->name('cash.store');
            Route::get('/cash/settings', [CashController::class, 'settings'])->name('cash.settings');
            Route::post('/cash/settings', [CashController::class, 'updateSettings'])->name('cash.update.settings');
            Route::get('/cash/filter', [CashController::class, 'filterTransactions'])->name('cash.filter');
        }); //end of dashboard routes


    }
);
// routes/web.php
Route::prefix('dashboard')->name('dashboard.')->middleware(['auth'])->group(function () {

    Route::prefix('reports')->name('reports.')->group(function () {
        // المبيعات
        Route::get('sales/detail', [DashboardController::class, 'salesDetail'])->name('sales.detail');
        Route::get('sales/detail', [DashboardController::class, 'salesDetail'])->name('sales_detail');
        Route::get('sales/summary', [DashboardController::class, 'salesSummary'])->name('sales.summary');
        Route::get('sales/by_category', [DashboardController::class, 'salesByCategory'])->name('sales.by_category');
        Route::get('sales/unpaid_invoices', [DashboardController::class, 'salesUnpaidInvoices'])->name('sales.unpaid_invoices');
        Route::get('sales/all_invoices', [DashboardController::class, 'salesAllInvoices'])->name('sales.all_invoices');

        // الأرباح
        Route::get('profits/detail', [DashboardController::class, 'profitsDetail'])->name('profits');
        Route::get('profits/summary', [DashboardController::class, 'profitsSummary'])->name('profits.summary');
        Route::get('profits/by_products', [DashboardController::class, 'profitsByProducts'])->name('profits.by_products');

        // العملاء
        Route::get('clients/remaining', [DashboardController::class, 'clientsRemaining'])->name('clients.remaining');
        Route::get('clients/invoices', [DashboardController::class, 'clientsInvoices'])->name('clients.invoices');
        Route::get('clients/products', [DashboardController::class, 'clientsProducts'])->name('clients.products');
        Route::get('clients/statement', [DashboardController::class, 'clientsStatement'])->name('clients.statement');

        // الموردين
        Route::get('suppliers/remaining', [DashboardController::class, 'suppliersRemaining'])->name('suppliers');
        Route::get('suppliers/remaining', [DashboardController::class, 'suppliersRemaining'])->name('suppliers_remaining');
        Route::get('suppliers/invoices', [DashboardController::class, 'suppliersInvoices'])->name('suppliers.invoices');
        Route::get('suppliers/products', [DashboardController::class, 'suppliersProducts'])->name('suppliers.products');
        Route::get('suppliers/statement', [DashboardController::class, 'suppliersStatement'])->name('suppliers.statement');

        // المشتريات
        Route::get('purchases/detail', [DashboardController::class, 'purchasesDetail'])->name('purchases');
        Route::get('purchases/detail', [DashboardController::class, 'purchasesDetail'])->name('purchases_detail');
        Route::get('purchases/summary', [DashboardController::class, 'purchasesSummary'])->name('purchases.summary');
        Route::get('purchases/by_category', [DashboardController::class, 'purchasesByCategory'])->name('purchases.by_category');
        Route::get('purchases/unpaid_invoices', [DashboardController::class, 'purchasesUnpaidInvoices'])->name('purchases.unpaid_invoices');
        Route::get('purchases/all_invoices', [DashboardController::class, 'purchasesAllInvoices'])->name('purchases.all_invoices');

        // المخزن
        Route::get('stock/detail', [DashboardController::class, 'stockDetail'])->name('stock.detail');
        Route::get('stock/summary', [DashboardController::class, 'stockSummary'])->name('stock.summary');
        Route::get('stock/price_changes', [DashboardController::class, 'stockPriceChanges'])->name('stock.price_changes');

        // المصروفات
        Route::get('expenses/detail', [DashboardController::class, 'expensesDetail'])->name('expenses_detail');
        Route::get('expenses/summary', [DashboardController::class, 'expensesSummary'])->name('expenses.summary');

        // الخزينة
        Route::get('cash', [DashboardController::class, 'cashFlow'])->name('cash');
    });
});
