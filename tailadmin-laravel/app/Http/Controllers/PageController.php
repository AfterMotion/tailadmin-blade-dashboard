<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    // Profile & Pages
    public function profile()
    {
        return view('pages.profile');
    }
    public function calendar()
    {
        return view('pages.calendar');
    }
    public function chat()
    {
        return view('pages.chat');
    }
    public function inbox()
    {
        return view('pages.inbox');
    }
    public function inboxDetails()
    {
        return view('pages.inbox-details');
    }
    public function blank()
    {
        return view('pages.blank');
    }
    public function faq()
    {
        return view('pages.faq');
    }
    public function pricing()
    {
        return view('pages.pricing-tables');
    }
    public function fileManager()
    {
        return view('pages.file-manager');
    }
    public function notifications()
    {
        return view('pages.notifications');
    }
    public function integrations()
    {
        return view('pages.integrations');
    }
    public function apiKeys()
    {
        return view('pages.api-keys');
    }

    // E-commerce
    public function products()
    {
        return view('ecommerce.products-list');
    }
    public function addProduct()
    {
        return view('ecommerce.add-product');
    }
    public function billing()
    {
        return view('ecommerce.billing');
    }
    public function invoices()
    {
        return view('ecommerce.invoices');
    }
    public function singleInvoice()
    {
        return view('ecommerce.single-invoice');
    }
    public function createInvoice()
    {
        return view('ecommerce.create-invoice');
    }
    public function transactions()
    {
        return view('ecommerce.transactions');
    }
    public function singleTransaction()
    {
        return view('ecommerce.single-transaction');
    }

    // Tasks
    public function taskList()
    {
        return view('tasks.task-list');
    }
    public function taskKanban()
    {
        return view('tasks.task-kanban');
    }

    // Forms
    public function formElements()
    {
        return view('forms.form-elements');
    }
    public function formLayout()
    {
        return view('forms.form-layout');
    }

    // Tables
    public function basicTables()
    {
        return view('tables.basic-tables');
    }
    public function dataTables()
    {
        return view('tables.data-tables');
    }

    // Charts
    public function lineChart()
    {
        return view('charts.line-chart');
    }
    public function barChart()
    {
        return view('charts.bar-chart');
    }
    public function pieChart()
    {
        return view('charts.pie-chart');
    }

    // UI Elements
    public function alerts()
    {
        return view('ui.alerts');
    }
    public function avatars()
    {
        return view('ui.avatars');
    }
    public function badge()
    {
        return view('ui.badge');
    }
    public function breadcrumb()
    {
        return view('ui.breadcrumb');
    }
    public function buttons()
    {
        return view('ui.buttons');
    }
    public function buttonsGroup()
    {
        return view('ui.buttons-group');
    }
    public function cards()
    {
        return view('ui.cards');
    }
    public function carousel()
    {
        return view('ui.carousel');
    }
    public function dropdowns()
    {
        return view('ui.dropdowns');
    }
    public function images()
    {
        return view('ui.images');
    }
    public function list_()
    {
        return view('ui.list');
    }
    public function modals()
    {
        return view('ui.modals');
    }
    public function uiNotifications()
    {
        return view('ui.notifications');
    }
    public function pagination()
    {
        return view('ui.pagination');
    }
    public function popovers()
    {
        return view('ui.popovers');
    }
    public function progress()
    {
        return view('ui.progress-bar');
    }
    public function ribbons()
    {
        return view('ui.ribbons');
    }
    public function spinners()
    {
        return view('ui.spinners');
    }
    public function tabs()
    {
        return view('ui.tabs');
    }
    public function tooltips()
    {
        return view('ui.tooltips');
    }
    public function videos()
    {
        return view('ui.videos');
    }

    // Support
    public function supportTickets()
    {
        return view('support.support-tickets');
    }
    public function supportTicketReply()
    {
        return view('support.support-ticket-reply');
    }

    // AI Pages
    public function textGenerator()
    {
        return view('ai.text-generator');
    }
    public function imageGenerator()
    {
        return view('ai.image-generator');
    }
    public function codeGenerator()
    {
        return view('ai.code-generator');
    }
    public function videoGenerator()
    {
        return view('ai.video-generator');
    }

    // ─────────────────────────────────────────────────────
    // Inertia/Vue methods — mirror of all Blade methods above
    // ─────────────────────────────────────────────────────

    public function vueCalendar()          { return Inertia::render('Vue/Calendar'); }
    public function vueProfile()           { return Inertia::render('Vue/Profile'); }
    public function vueChat()              { return Inertia::render('Vue/PagesGroup/Chat'); }
    public function vueInbox()             { return Inertia::render('Vue/PagesGroup/Inbox'); }
    public function vueInboxDetails()      { return Inertia::render('Vue/PagesGroup/InboxDetails'); }
    public function vueBlank()             { return Inertia::render('Vue/PagesGroup/Blank'); }
    public function vueFaq()               { return Inertia::render('Vue/PagesGroup/FAQ'); }
    public function vuePricing()           { return Inertia::render('Vue/PagesGroup/Pricing'); }
    public function vueFileManager()       { return Inertia::render('Vue/PagesGroup/FileManager'); }
    public function vueNotifications()     { return Inertia::render('Vue/PagesGroup/PageNotifications'); }
    public function vueIntegrations()      { return Inertia::render('Vue/PagesGroup/Integrations'); }
    public function vueApiKeys()           { return Inertia::render('Vue/PagesGroup/ApiKeys'); }

    // E-commerce
    public function vueProducts()          { return Inertia::render('Vue/Ecommerce/Products'); }
    public function vueAddProduct()        { return Inertia::render('Vue/Ecommerce/AddProduct'); }
    public function vueBilling()           { return Inertia::render('Vue/Ecommerce/Billing'); }
    public function vueInvoices()          { return Inertia::render('Vue/Ecommerce/Invoices'); }
    public function vueSingleInvoice()     { return Inertia::render('Vue/Ecommerce/SingleInvoice'); }
    public function vueCreateInvoice()     { return Inertia::render('Vue/Ecommerce/CreateInvoice'); }
    public function vueTransactions()      { return Inertia::render('Vue/Ecommerce/Transactions'); }
    public function vueSingleTransaction() { return Inertia::render('Vue/Ecommerce/SingleTransaction'); }

    // Tasks
    public function vueTaskList()          { return Inertia::render('Vue/Tasks/TaskList'); }
    public function vueTaskKanban()        { return Inertia::render('Vue/Tasks/TaskKanban'); }

    // Forms
    public function vueFormElements()      { return Inertia::render('Vue/Forms/FormElements'); }
    public function vueFormLayout()        { return Inertia::render('Vue/Forms/FormLayout'); }

    // Tables
    public function vueBasicTables()       { return Inertia::render('Vue/Tables/BasicTables'); }
    public function vueDataTables()        { return Inertia::render('Vue/Tables/DataTables'); }

    // Charts
    public function vueLineChart()         { return Inertia::render('Vue/Charts/LineChart'); }
    public function vueBarChart()          { return Inertia::render('Vue/Charts/BarChart'); }
    public function vuePieChart()          { return Inertia::render('Vue/Charts/PieChart'); }

    // UI Elements
    public function vueAlerts()           { return Inertia::render('Vue/UI/Alerts'); }
    public function vueAvatars()          { return Inertia::render('Vue/UI/Avatars'); }
    public function vueBadge()            { return Inertia::render('Vue/UI/Badge'); }
    public function vueBreadcrumb()       { return Inertia::render('Vue/UI/Breadcrumb'); }
    public function vueButtons()          { return Inertia::render('Vue/UI/Buttons'); }
    public function vueButtonsGroup()     { return Inertia::render('Vue/UI/ButtonsGroup'); }
    public function vueCards()            { return Inertia::render('Vue/UI/Cards'); }
    public function vueCarousel()         { return Inertia::render('Vue/UI/Carousel'); }
    public function vueDropdowns()        { return Inertia::render('Vue/UI/Dropdowns'); }
    public function vueImages()           { return Inertia::render('Vue/UI/Images'); }
    public function vueList()             { return Inertia::render('Vue/UI/List'); }
    public function vueModals()           { return Inertia::render('Vue/UI/Modals'); }
    public function vueUiNotifications()  { return Inertia::render('Vue/UI/Notifications'); }
    public function vuePagination()       { return Inertia::render('Vue/UI/Pagination'); }
    public function vuePopovers()         { return Inertia::render('Vue/UI/Popovers'); }
    public function vueProgress()         { return Inertia::render('Vue/UI/Progress'); }
    public function vueRibbons()          { return Inertia::render('Vue/UI/Ribbons'); }
    public function vueSpinners()         { return Inertia::render('Vue/UI/Spinners'); }
    public function vueTabs()             { return Inertia::render('Vue/UI/Tabs'); }
    public function vueTooltips()         { return Inertia::render('Vue/UI/Tooltips'); }
    public function vueVideos()           { return Inertia::render('Vue/UI/Videos'); }

    // Support
    public function vueSupportTickets()      { return Inertia::render('Vue/Support/SupportTickets'); }
    public function vueSupportTicketReply()  { return Inertia::render('Vue/Support/SupportTicketReply'); }

    // AI
    public function vueTextGenerator()    { return Inertia::render('Vue/AI/TextGenerator'); }
    public function vueImageGenerator()   { return Inertia::render('Vue/AI/ImageGenerator'); }
    public function vueCodeGenerator()    { return Inertia::render('Vue/AI/CodeGenerator'); }
    public function vueVideoGenerator()   { return Inertia::render('Vue/AI/VideoGenerator'); }
}
