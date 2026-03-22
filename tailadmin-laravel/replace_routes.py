import sys

replacements = {
    'href="index.html"': 'href="{{ route(\'dashboard\') }}"',
    'href="analytics.html"': 'href="{{ route(\'dashboard.analytics\') }}"',
    'href="marketing.html"': 'href="{{ route(\'dashboard.marketing\') }}"',
    'href="crm.html"': 'href="{{ route(\'dashboard.crm\') }}"',
    'href="stocks.html"': 'href="{{ route(\'dashboard.stocks\') }}"',
    'href="saas.html"': 'href="{{ route(\'dashboard.saas\') }}"',
    'href="logistics.html"': 'href="{{ route(\'dashboard.logistics\') }}"',

    'href="text-generator.html"': 'href="{{ route(\'ai.text-generator\') }}"',
    'href="image-generator.html"': 'href="{{ route(\'ai.image-generator\') }}"',
    'href="code-generator.html"': 'href="{{ route(\'ai.code-generator\') }}"',
    'href="video-generator.html"': 'href="{{ route(\'ai.video-generator\') }}"',

    'href="products-list.html"': 'href="{{ route(\'ecommerce.products\') }}"',
    'href="add-product.html"': 'href="{{ route(\'ecommerce.add-product\') }}"',
    'href="billing.html"': 'href="{{ route(\'ecommerce.billing\') }}"',
    'href="invoices.html"': 'href="{{ route(\'ecommerce.invoices\') }}"',
    'href="single-invoice.html"': 'href="{{ route(\'ecommerce.single-invoice\') }}"',
    'href="create-invoice.html"': 'href="{{ route(\'ecommerce.create-invoice\') }}"',
    'href="transactions.html"': 'href="{{ route(\'ecommerce.transactions\') }}"',
    'href="single-transaction.html"': 'href="{{ route(\'ecommerce.single-transaction\') }}"',

    'href="calendar.html"': 'href="{{ route(\'calendar\') }}"',
    'href="profile.html"': 'href="{{ route(\'profile\') }}"',

    'href="task-list.html"': 'href="{{ route(\'task.list\') }}"',
    'href="task-kanban.html"': 'href="{{ route(\'task.kanban\') }}"',

    'href="form-elements.html"': 'href="{{ route(\'form.elements\') }}"',
    'href="form-layout.html"': 'href="{{ route(\'form.layout\') }}"',

    'href="basic-tables.html"': 'href="{{ route(\'tables.basic\') }}"',
    'href="data-tables.html"': 'href="{{ route(\'tables.data\') }}"',

    'href="file-manager.html"': 'href="{{ route(\'pages.file-manager\') }}"',
    'href="pricing-tables.html"': 'href="{{ route(\'pages.pricing\') }}"',
    'href="faq.html"': 'href="{{ route(\'pages.faq\') }}"',
    'href="api-keys.html"': 'href="{{ route(\'pages.api-keys\') }}"',
    'href="integrations.html"': 'href="{{ route(\'pages.integrations\') }}"',
    'href="blank.html"': 'href="{{ route(\'pages.blank\') }}"',
    'href="404.html"': 'href="#"',
    'href="500.html"': 'href="#"',
    'href="503.html"': 'href="#"',
    'href="coming-soon.html"': 'href="#"',
    'href="maintenance.html"': 'href="#"',
    'href="success.html"': 'href="#"',

    'href="chat.html"': 'href="{{ route(\'pages.chat\') }}"',

    'href="support-tickets.html"': 'href="{{ route(\'support.tickets\') }}"',
    'href="support-ticket-reply.html"': 'href="{{ route(\'support.ticket-reply\', 1) }}"',

    'href="inbox.html"': 'href="{{ route(\'pages.inbox\') }}"',
    'href="inbox-details.html"': 'href="{{ route(\'pages.inbox-details\', 1) }}"',

    'href="line-chart.html"': 'href="{{ route(\'charts.line\') }}"',
    'href="bar-chart.html"': 'href="{{ route(\'charts.bar\') }}"',
    'href="pie-chart.html"': 'href="{{ route(\'charts.pie\') }}"',

    'href="alerts.html"': 'href="{{ route(\'ui.alerts\') }}"',
    'href="avatars.html"': 'href="{{ route(\'ui.avatars\') }}"',
    'href="badge.html"': 'href="{{ route(\'ui.badge\') }}"',
    'href="breadcrumb.html"': 'href="{{ route(\'ui.breadcrumb\') }}"',
    'href="buttons.html"': 'href="{{ route(\'ui.buttons\') }}"',
    'href="buttons-group.html"': 'href="{{ route(\'ui.buttons-group\') }}"',
    'href="cards.html"': 'href="{{ route(\'ui.cards\') }}"',
    'href="carousel.html"': 'href="{{ route(\'ui.carousel\') }}"',
    'href="dropdowns.html"': 'href="{{ route(\'ui.dropdowns\') }}"',
    'href="images.html"': 'href="{{ route(\'ui.images\') }}"',
    'href="links.html"': 'href="#"',
    'href="list.html"': 'href="{{ route(\'ui.list\') }}"',
    'href="modals.html"': 'href="{{ route(\'ui.modals\') }}"',
    'href="notifications.html"': 'href="{{ route(\'ui.notifications\') }}"',
    'href="pagination.html"': 'href="{{ route(\'ui.pagination\') }}"',
    'href="popovers.html"': 'href="{{ route(\'ui.popovers\') }}"',
    'href="progress-bar.html"': 'href="{{ route(\'ui.progress\') }}"',
    'href="ribbons.html"': 'href="{{ route(\'ui.ribbons\') }}"',
    'href="spinners.html"': 'href="{{ route(\'ui.spinners\') }}"',
    'href="tabs.html"': 'href="{{ route(\'ui.tabs\') }}"',
    'href="tooltips.html"': 'href="{{ route(\'ui.tooltips\') }}"',
    'href="videos.html"': 'href="{{ route(\'ui.videos\') }}"',

    'href="signin.html"': 'href="{{ route(\'login\') }}"',
    'href="signup.html"': 'href="{{ route(\'register\') }}"',
    'href="reset-password.html"': 'href="{{ route(\'password.request\') }}"',
    'href="two-step-verification.html"': 'href="#"'
}

file_path = r"c:\Users\Asus\Downloads\demo.tailadmin.com\tailadmin-laravel\resources\views\components\sidebar.blade.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

for old, new in replacements.items():
    content = content.replace(old, new)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Replacement successful")
