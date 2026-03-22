<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
}
