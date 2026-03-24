<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VueAuthController;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth-protected routes (Blade)
Route::middleware(['auth', 'verified'])->group(function () {

    // === Dashboard ===
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/analytics', [DashboardController::class, 'analytics'])->name('dashboard.analytics');
    Route::get('/dashboard/crm', [DashboardController::class, 'crm'])->name('dashboard.crm');
    Route::get('/dashboard/marketing', [DashboardController::class, 'marketing'])->name('dashboard.marketing');
    Route::get('/dashboard/saas', [DashboardController::class, 'saas'])->name('dashboard.saas');
    Route::get('/dashboard/stocks', [DashboardController::class, 'stocks'])->name('dashboard.stocks');
    Route::get('/dashboard/logistics', [DashboardController::class, 'logistics'])->name('dashboard.logistics');

    // === Profile (Breeze) ===
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // === Calendar ===
    Route::get('/calendar', [PageController::class, 'calendar'])->name('calendar');

    // === E-commerce ===
    Route::get('/ecommerce/products', [PageController::class, 'products'])->name('ecommerce.products');
    Route::get('/ecommerce/add-product', [PageController::class, 'addProduct'])->name('ecommerce.add-product');
    Route::get('/ecommerce/billing', [PageController::class, 'billing'])->name('ecommerce.billing');
    Route::get('/ecommerce/invoices', [PageController::class, 'invoices'])->name('ecommerce.invoices');
    Route::get('/ecommerce/invoices/single', [PageController::class, 'singleInvoice'])->name('ecommerce.single-invoice');
    Route::get('/ecommerce/invoices/create', [PageController::class, 'createInvoice'])->name('ecommerce.create-invoice');
    Route::get('/ecommerce/transactions', [PageController::class, 'transactions'])->name('ecommerce.transactions');
    Route::get('/ecommerce/transactions/single', [PageController::class, 'singleTransaction'])->name('ecommerce.single-transaction');

    // === Tasks ===
    Route::get('/tasks/list', [PageController::class, 'taskList'])->name('task.list');
    Route::get('/tasks/kanban', [PageController::class, 'taskKanban'])->name('task.kanban');

    // === Forms ===
    Route::get('/forms/elements', [PageController::class, 'formElements'])->name('form.elements');
    Route::get('/forms/layout', [PageController::class, 'formLayout'])->name('form.layout');

    // === Tables ===
    Route::get('/tables/basic', [PageController::class, 'basicTables'])->name('tables.basic');
    Route::get('/tables/data', [PageController::class, 'dataTables'])->name('tables.data');

    // === Charts ===
    Route::get('/charts/line', [PageController::class, 'lineChart'])->name('charts.line');
    Route::get('/charts/bar', [PageController::class, 'barChart'])->name('charts.bar');
    Route::get('/charts/pie', [PageController::class, 'pieChart'])->name('charts.pie');

    // === UI Elements ===
    Route::get('/ui/alerts', [PageController::class, 'alerts'])->name('ui.alerts');
    Route::get('/ui/avatars', [PageController::class, 'avatars'])->name('ui.avatars');
    Route::get('/ui/badge', [PageController::class, 'badge'])->name('ui.badge');
    Route::get('/ui/breadcrumb', [PageController::class, 'breadcrumb'])->name('ui.breadcrumb');
    Route::get('/ui/buttons', [PageController::class, 'buttons'])->name('ui.buttons');
    Route::get('/ui/buttons-group', [PageController::class, 'buttonsGroup'])->name('ui.buttons-group');
    Route::get('/ui/cards', [PageController::class, 'cards'])->name('ui.cards');
    Route::get('/ui/carousel', [PageController::class, 'carousel'])->name('ui.carousel');
    Route::get('/ui/dropdowns', [PageController::class, 'dropdowns'])->name('ui.dropdowns');
    Route::get('/ui/images', [PageController::class, 'images'])->name('ui.images');
    Route::get('/ui/list', [PageController::class, 'list_'])->name('ui.list');
    Route::get('/ui/modals', [PageController::class, 'modals'])->name('ui.modals');
    Route::get('/ui/notifications', [PageController::class, 'uiNotifications'])->name('ui.notifications');
    Route::get('/ui/pagination', [PageController::class, 'pagination'])->name('ui.pagination');
    Route::get('/ui/popovers', [PageController::class, 'popovers'])->name('ui.popovers');
    Route::get('/ui/progress', [PageController::class, 'progress'])->name('ui.progress');
    Route::get('/ui/ribbons', [PageController::class, 'ribbons'])->name('ui.ribbons');
    Route::get('/ui/spinners', [PageController::class, 'spinners'])->name('ui.spinners');
    Route::get('/ui/tabs', [PageController::class, 'tabs'])->name('ui.tabs');
    Route::get('/ui/tooltips', [PageController::class, 'tooltips'])->name('ui.tooltips');
    Route::get('/ui/videos', [PageController::class, 'videos'])->name('ui.videos');

    // === Pages ===
    Route::get('/pages/chat', [PageController::class, 'chat'])->name('pages.chat');
    Route::get('/pages/inbox', [PageController::class, 'inbox'])->name('pages.inbox');
    Route::get('/pages/inbox/{id}', [PageController::class, 'inboxDetails'])->name('pages.inbox-details');
    Route::get('/pages/blank', [PageController::class, 'blank'])->name('pages.blank');
    Route::get('/pages/faq', [PageController::class, 'faq'])->name('pages.faq');
    Route::get('/pages/pricing', [PageController::class, 'pricing'])->name('pages.pricing');
    Route::get('/pages/file-manager', [PageController::class, 'fileManager'])->name('pages.file-manager');
    Route::get('/pages/notifications', [PageController::class, 'notifications'])->name('pages.notifications');
    Route::get('/pages/integrations', [PageController::class, 'integrations'])->name('pages.integrations');
    Route::get('/pages/api-keys', [PageController::class, 'apiKeys'])->name('pages.api-keys');

    // === Support ===
    Route::get('/support/tickets', [PageController::class, 'supportTickets'])->name('support.tickets');
    Route::get('/support/tickets/{id}', [PageController::class, 'supportTicketReply'])->name('support.ticket-reply');

    // === AI ===
    Route::get('/ai/text-generator', [PageController::class, 'textGenerator'])->name('ai.text-generator');
    Route::get('/ai/image-generator', [PageController::class, 'imageGenerator'])->name('ai.image-generator');
    Route::get('/ai/code-generator', [PageController::class, 'codeGenerator'])->name('ai.code-generator');
    Route::get('/ai/video-generator', [PageController::class, 'videoGenerator'])->name('ai.video-generator');
});

// ─────────────────────────────────────────────────────────────
// Vue / Inertia guest routes (login, register)
// ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/vue/login',    [VueAuthController::class, 'loginView'])->name('vue.login');
    Route::post('/vue/login',   [VueAuthController::class, 'login'])->name('vue.login.post');
    Route::get('/vue/register', [VueAuthController::class, 'registerView'])->name('vue.register');
    Route::post('/vue/register',[VueAuthController::class, 'register'])->name('vue.register.post');
});

// ─────────────────────────────────────────────────────────────
// Vue / Inertia authenticated routes
// ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->prefix('vue')->name('vue.')->group(function () {

    // Dashboard
    Route::get('/',           [DashboardController::class, 'vueIndex'])->name('dashboard');
    Route::get('/analytics',  [DashboardController::class, 'vueAnalytics'])->name('dashboard.analytics');
    Route::get('/crm',        [DashboardController::class, 'vueCrm'])->name('dashboard.crm');
    Route::get('/marketing',  [DashboardController::class, 'vueMarketing'])->name('dashboard.marketing');
    Route::get('/saas',       [DashboardController::class, 'vueSaas'])->name('dashboard.saas');
    Route::get('/stocks',     [DashboardController::class, 'vueStocks'])->name('dashboard.stocks');
    Route::get('/logistics',  [DashboardController::class, 'vueLogistics'])->name('dashboard.logistics');

    // Profile
    Route::get('/profile', [PageController::class, 'vueProfile'])->name('profile');

    // Calendar
    Route::get('/calendar', [PageController::class, 'vueCalendar'])->name('calendar');

    // E-commerce
    Route::get('/ecommerce/products',            [PageController::class, 'vueProducts'])->name('ecommerce.products');
    Route::get('/ecommerce/add-product',         [PageController::class, 'vueAddProduct'])->name('ecommerce.add-product');
    Route::get('/ecommerce/billing',             [PageController::class, 'vueBilling'])->name('ecommerce.billing');
    Route::get('/ecommerce/invoices',            [PageController::class, 'vueInvoices'])->name('ecommerce.invoices');
    Route::get('/ecommerce/invoices/single',     [PageController::class, 'vueSingleInvoice'])->name('ecommerce.single-invoice');
    Route::get('/ecommerce/invoices/create',     [PageController::class, 'vueCreateInvoice'])->name('ecommerce.create-invoice');
    Route::get('/ecommerce/transactions',        [PageController::class, 'vueTransactions'])->name('ecommerce.transactions');
    Route::get('/ecommerce/transactions/single', [PageController::class, 'vueSingleTransaction'])->name('ecommerce.single-transaction');

    // Tasks
    Route::get('/tasks/list',   [PageController::class, 'vueTaskList'])->name('task.list');
    Route::get('/tasks/kanban', [PageController::class, 'vueTaskKanban'])->name('task.kanban');

    // Forms
    Route::get('/forms/elements', [PageController::class, 'vueFormElements'])->name('form.elements');
    Route::get('/forms/layout',   [PageController::class, 'vueFormLayout'])->name('form.layout');

    // Tables
    Route::get('/tables/basic', [PageController::class, 'vueBasicTables'])->name('tables.basic');
    Route::get('/tables/data',  [PageController::class, 'vueDataTables'])->name('tables.data');

    // Charts
    Route::get('/charts/line', [PageController::class, 'vueLineChart'])->name('charts.line');
    Route::get('/charts/bar',  [PageController::class, 'vueBarChart'])->name('charts.bar');
    Route::get('/charts/pie',  [PageController::class, 'vuePieChart'])->name('charts.pie');

    // UI Elements
    Route::get('/ui/alerts',        [PageController::class, 'vueAlerts'])->name('ui.alerts');
    Route::get('/ui/avatars',       [PageController::class, 'vueAvatars'])->name('ui.avatars');
    Route::get('/ui/badge',         [PageController::class, 'vueBadge'])->name('ui.badge');
    Route::get('/ui/breadcrumb',    [PageController::class, 'vueBreadcrumb'])->name('ui.breadcrumb');
    Route::get('/ui/buttons',       [PageController::class, 'vueButtons'])->name('ui.buttons');
    Route::get('/ui/buttons-group', [PageController::class, 'vueButtonsGroup'])->name('ui.buttons-group');
    Route::get('/ui/cards',         [PageController::class, 'vueCards'])->name('ui.cards');
    Route::get('/ui/carousel',      [PageController::class, 'vueCarousel'])->name('ui.carousel');
    Route::get('/ui/dropdowns',     [PageController::class, 'vueDropdowns'])->name('ui.dropdowns');
    Route::get('/ui/images',        [PageController::class, 'vueImages'])->name('ui.images');
    Route::get('/ui/list',          [PageController::class, 'vueList'])->name('ui.list');
    Route::get('/ui/modals',        [PageController::class, 'vueModals'])->name('ui.modals');
    Route::get('/ui/notifications', [PageController::class, 'vueUiNotifications'])->name('ui.notifications');
    Route::get('/ui/pagination',    [PageController::class, 'vuePagination'])->name('ui.pagination');
    Route::get('/ui/popovers',      [PageController::class, 'vuePopovers'])->name('ui.popovers');
    Route::get('/ui/progress',      [PageController::class, 'vueProgress'])->name('ui.progress');
    Route::get('/ui/ribbons',       [PageController::class, 'vueRibbons'])->name('ui.ribbons');
    Route::get('/ui/spinners',      [PageController::class, 'vueSpinners'])->name('ui.spinners');
    Route::get('/ui/tabs',          [PageController::class, 'vueTabs'])->name('ui.tabs');
    Route::get('/ui/tooltips',      [PageController::class, 'vueTooltips'])->name('ui.tooltips');
    Route::get('/ui/videos',        [PageController::class, 'vueVideos'])->name('ui.videos');

    // Pages
    Route::get('/pages/chat',            [PageController::class, 'vueChat'])->name('pages.chat');
    Route::get('/pages/inbox',           [PageController::class, 'vueInbox'])->name('pages.inbox');
    Route::get('/pages/inbox/{id}',      [PageController::class, 'vueInboxDetails'])->name('pages.inbox-details');
    Route::get('/pages/blank',           [PageController::class, 'vueBlank'])->name('pages.blank');
    Route::get('/pages/faq',             [PageController::class, 'vueFaq'])->name('pages.faq');
    Route::get('/pages/pricing',         [PageController::class, 'vuePricing'])->name('pages.pricing');
    Route::get('/pages/file-manager',    [PageController::class, 'vueFileManager'])->name('pages.file-manager');
    Route::get('/pages/notifications',   [PageController::class, 'vueNotifications'])->name('pages.notifications');
    Route::get('/pages/integrations',    [PageController::class, 'vueIntegrations'])->name('pages.integrations');
    Route::get('/pages/api-keys',        [PageController::class, 'vueApiKeys'])->name('pages.api-keys');

    // Support
    Route::get('/support/tickets',      [PageController::class, 'vueSupportTickets'])->name('support.tickets');
    Route::get('/support/tickets/{id}', [PageController::class, 'vueSupportTicketReply'])->name('support.ticket-reply');

    // AI
    Route::get('/ai/text-generator',  [PageController::class, 'vueTextGenerator'])->name('ai.text-generator');
    Route::get('/ai/image-generator', [PageController::class, 'vueImageGenerator'])->name('ai.image-generator');
    Route::get('/ai/code-generator',  [PageController::class, 'vueCodeGenerator'])->name('ai.code-generator');
    Route::get('/ai/video-generator', [PageController::class, 'vueVideoGenerator'])->name('ai.video-generator');
});

require __DIR__ . '/auth.php';


