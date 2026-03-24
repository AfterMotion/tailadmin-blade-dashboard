<template>
  <aside
    :class="sidebarToggle ? 'translate-x-0 xl:w-[90px]' : '-translate-x-full'"
    class="sidebar fixed top-0 left-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-auto border-r border-gray-200 bg-white px-5 transition-all duration-300 xl:static xl:translate-x-0 dark:border-gray-800 dark:bg-black"
  >
    <!-- Sidebar Header -->
    <div :class="sidebarToggle ? 'justify-center' : 'justify-between'" class="sidebar-header flex items-center gap-2 pt-8 pb-7">
      <Link :href="route('vue.dashboard')">
        <span class="logo" :class="sidebarToggle ? 'hidden' : ''">
          <img class="dark:hidden" src="/src/images/logo/logo.svg" alt="Logo" />
          <img class="hidden dark:block" src="/src/images/logo/logo-dark.svg" alt="Logo" />
        </span>
        <img class="logo-icon" :class="sidebarToggle ? 'xl:block' : 'hidden'" src="/src/images/logo/logo-icon.svg" alt="Logo" />
      </Link>
    </div>

    <div class="no-scrollbar flex flex-col overflow-y-auto duration-300 ease-linear">
      <nav>
        <!-- MENU Group -->
        <div>
          <h3 class="mb-4 text-xs leading-[20px] text-gray-400 uppercase">
            <span class="menu-group-title" :class="sidebarToggle ? 'xl:hidden' : ''">MENU</span>
            <svg :class="sidebarToggle ? 'xl:block hidden' : 'hidden'" class="menu-group-icon mx-auto fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill="currentColor"/>
            </svg>
          </h3>

          <ul class="mb-6 flex flex-col gap-1">
            <!-- Dashboard -->
            <SidebarItem label="Dashboard" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Dashboard"
              :active-pages="['ecommerce','analytics','marketing','crm','stocks','saas','logistics']"
              :current-page="currentPage" @select="toggleGroup('Dashboard')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.dashboard')" class="menu-dropdown-item group" :class="currentPage==='ecommerce'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">eCommerce</Link></li>
                <li><Link :href="route('vue.dashboard.analytics')" class="menu-dropdown-item group" :class="currentPage==='analytics'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Analytics</Link></li>
                <li><Link :href="route('vue.dashboard.marketing')" class="menu-dropdown-item group" :class="currentPage==='marketing'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Marketing</Link></li>
                <li><Link :href="route('vue.dashboard.crm')" class="menu-dropdown-item group" :class="currentPage==='crm'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">CRM</Link></li>
                <li><Link :href="route('vue.dashboard.stocks')" class="menu-dropdown-item group" :class="currentPage==='stocks'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Stocks</Link></li>
                <li><Link :href="route('vue.dashboard.saas')" class="menu-dropdown-item group" :class="currentPage==='saas'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">SaaS <span class="absolute right-3 flex items-center gap-1"><span class="menu-dropdown-badge" :class="currentPage==='saas'?'menu-dropdown-badge-active':'menu-dropdown-badge-inactive'">New</span></span></Link></li>
                <li><Link :href="route('vue.dashboard.logistics')" class="menu-dropdown-item group" :class="currentPage==='logistics'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Logistics <span class="absolute right-3 flex items-center gap-1"><span class="menu-dropdown-badge" :class="currentPage==='logistics'?'menu-dropdown-badge-active':'menu-dropdown-badge-inactive'">New</span></span></Link></li>
              </template>
            </SidebarItem>

            <!-- AI Assistant -->
            <SidebarItem label="AI Assistant" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="AI"
              :active-pages="['textGenerator','imageGenerator','codeGenerator','videoGenerator']"
              :current-page="currentPage" badge="New" @select="toggleGroup('AI')">
              <template #icon>
                <path d="M18.75 2.42969V7.70424M9.42261 13.673C10.0259 14.4307 10.9562 14.9164 12 14.9164C13.0438 14.9164 13.9742 14.4307 14.5775 13.673M20 12V18.5C20 19.3284 19.3284 20 18.5 20H5.5C4.67157 20 4 19.3284 4 18.5V12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M18.75 2.42969V2.43969M9.50391 9.875L9.50391 9.885M14.4961 9.875V9.885" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.ai.text-generator')" class="menu-dropdown-item group" :class="currentPage==='textGenerator'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Text Generator</Link></li>
                <li><Link :href="route('vue.ai.image-generator')" class="menu-dropdown-item group" :class="currentPage==='imageGenerator'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Image Generator</Link></li>
                <li><Link :href="route('vue.ai.code-generator')" class="menu-dropdown-item group" :class="currentPage==='codeGenerator'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Code Generator</Link></li>
                <li><Link :href="route('vue.ai.video-generator')" class="menu-dropdown-item group" :class="currentPage==='videoGenerator'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Video Generator</Link></li>
              </template>
            </SidebarItem>

            <!-- E-commerce -->
            <SidebarItem label="E-commerce" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="E-commerce"
              :active-pages="['products','addProduct','billing','invoices','singleInvoice','createInvoice','transactions','singleTransaction']"
              :current-page="currentPage" badge="New" @select="toggleGroup('E-commerce')">
              <template #icon>
                <path d="M2.31641 4H3.49696C4.24468 4 4.87822 4.55068 4.98234 5.29112L5.13429 6.37161M5.13429 6.37161L6.23641 14.2089C6.34053 14.9493 6.97407 15.5 7.72179 15.5L17.0833 15.5C17.6803 15.5 18.2205 15.146 18.4587 14.5986L21.126 8.47023C21.5572 7.4795 20.8312 6.37161 19.7507 6.37161H5.13429Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M7.7832 19.5H7.7932M16.3203 19.5H16.3303" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.ecommerce.products')" class="menu-dropdown-item group" :class="currentPage==='products'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Products</Link></li>
                <li><Link :href="route('vue.ecommerce.add-product')" class="menu-dropdown-item group" :class="currentPage==='addProduct'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Add Product</Link></li>
                <li><Link :href="route('vue.ecommerce.billing')" class="menu-dropdown-item group" :class="currentPage==='billing'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Billing</Link></li>
                <li><Link :href="route('vue.ecommerce.invoices')" class="menu-dropdown-item group" :class="currentPage==='invoices'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Invoices</Link></li>
                <li><Link :href="route('vue.ecommerce.single-invoice')" class="menu-dropdown-item group" :class="currentPage==='singleInvoice'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Single Invoice</Link></li>
                <li><Link :href="route('vue.ecommerce.create-invoice')" class="menu-dropdown-item group" :class="currentPage==='createInvoice'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Create Invoice</Link></li>
                <li><Link :href="route('vue.ecommerce.transactions')" class="menu-dropdown-item group" :class="currentPage==='transactions'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Transactions</Link></li>
                <li><Link :href="route('vue.ecommerce.single-transaction')" class="menu-dropdown-item group" :class="currentPage==='singleTransaction'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Single Transaction</Link></li>
              </template>
            </SidebarItem>

            <!-- Calendar (no dropdown) -->
            <li>
              <Link :href="route('vue.calendar')" @click="selected = 'Calendar'"
                class="menu-item group"
                :class="currentPage==='calendar' ? 'menu-item-active' : 'menu-item-inactive'">
                <svg :class="currentPage==='calendar' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M8 2C8.41421 2 8.75 2.33579 8.75 2.75V3.75H15.25V2.75C15.25 2.33579 15.5858 2 16 2C16.4142 2 16.75 2.33579 16.75 2.75V3.75H18.5C19.7426 3.75 20.75 4.75736 20.75 6V9V19C20.75 20.2426 19.7426 21.25 18.5 21.25H5.5C4.25736 21.25 3.25 20.2426 3.25 19V9V6C3.25 4.75736 4.25736 3.75 5.5 3.75H7.25V2.75C7.25 2.33579 7.58579 2 8 2ZM8 5.25H5.5C5.08579 5.25 4.75 5.58579 4.75 6V8.25H19.25V6C19.25 5.58579 18.9142 5.25 18.5 5.25H16H8ZM19.25 9.75H4.75V19C4.75 19.4142 5.08579 19.75 5.5 19.75H18.5C18.9142 19.75 19.25 19.4142 19.25 19V9.75Z" fill="currentColor"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'xl:hidden' : ''">Calendar</span>
              </Link>
            </li>

            <!-- User Profile (no dropdown) -->
            <li>
              <Link :href="route('vue.profile')" @click="selected = 'Profile'"
                class="menu-item group"
                :class="currentPage==='profile' ? 'menu-item-active' : 'menu-item-inactive'">
                <svg :class="currentPage==='profile' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z" fill="currentColor"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'xl:hidden' : ''">User Profile</span>
              </Link>
            </li>

            <!-- Task -->
            <SidebarItem label="Task" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Task"
              :active-pages="['taskList','taskKanban']" :current-page="currentPage" @select="toggleGroup('Task')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.75586 5.50098C7.75586 5.08676 8.09165 4.75098 8.50586 4.75098H18.4985C18.9127 4.75098 19.2485 5.08676 19.2485 5.50098L19.2485 15.4956C19.2485 15.9098 18.9127 16.2456 18.4985 16.2456H8.50586C8.09165 16.2456 7.75586 15.9098 7.75586 15.4956V5.50098ZM8.50586 3.25098C7.26322 3.25098 6.25586 4.25834 6.25586 5.50098V6.26318H5.50195C4.25931 6.26318 3.25195 7.27054 3.25195 8.51318V18.4995C3.25195 19.7422 4.25931 20.7495 5.50195 20.7495H15.4883C16.7309 20.7495 17.7383 19.7421 17.7383 18.4995L17.7383 17.7456H18.4985C19.7411 17.7456 20.7485 16.7382 20.7485 15.4956L20.7485 5.50097C20.7485 4.25833 19.7411 3.25098 18.4985 3.25098H8.50586ZM16.2383 17.7456H8.50586C7.26322 17.7456 6.25586 16.7382 6.25586 15.4956V7.76318H5.50195C5.08774 7.76318 4.75195 8.09897 4.75195 8.51318V18.4995C4.75195 18.9137 5.08774 19.2495 5.50195 19.2495H15.4883C15.9025 19.2495 16.2383 18.9137 16.2383 18.4995L16.2383 17.7456Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.task.list')" class="menu-dropdown-item group" :class="currentPage==='taskList'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">List</Link></li>
                <li><Link :href="route('vue.task.kanban')" class="menu-dropdown-item group" :class="currentPage==='taskKanban'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Kanban</Link></li>
              </template>
            </SidebarItem>

            <!-- Forms -->
            <SidebarItem label="Forms" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Forms"
              :active-pages="['formElements','formLayout']" :current-page="currentPage" @select="toggleGroup('Forms')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H18.5001C19.7427 20.75 20.7501 19.7426 20.7501 18.5V5.5C20.7501 4.25736 19.7427 3.25 18.5001 3.25H5.5ZM6.25005 9.7143C6.25005 9.30008 6.58583 8.9643 7.00005 8.9643L17 8.96429C17.4143 8.96429 17.75 9.30008 17.75 9.71429C17.75 10.1285 17.4143 10.4643 17 10.4643L7.00005 10.4643C6.58583 10.4643 6.25005 10.1285 6.25005 9.7143ZM6.25005 14.2857C6.25005 13.8715 6.58583 13.5357 7.00005 13.5357H17C17.4143 13.5357 17.75 13.8715 17.75 14.2857C17.75 14.6999 17.4143 15.0357 17 15.0357H7.00005C6.58583 15.0357 6.25005 14.6999 6.25005 14.2857Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.form.elements')" class="menu-dropdown-item group" :class="currentPage==='formElements'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Form Elements</Link></li>
                <li><Link :href="route('vue.form.layout')" class="menu-dropdown-item group" :class="currentPage==='formLayout'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Form Layout</Link></li>
              </template>
            </SidebarItem>

            <!-- Tables -->
            <SidebarItem label="Tables" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Tables"
              :active-pages="['basicTables','dataTables']" :current-page="currentPage" @select="toggleGroup('Tables')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.25 5.5C3.25 4.25736 4.25736 3.25 5.5 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V18.5C20.75 19.7426 19.7426 20.75 18.5 20.75H5.5C4.25736 20.75 3.25 19.7426 3.25 18.5V5.5ZM5.5 4.75C5.08579 4.75 4.75 5.08579 4.75 5.5V8.58325L19.25 8.58325V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H5.5ZM19.25 10.0833H15.416V13.9165H19.25V10.0833ZM13.916 10.0833L10.083 10.0833V13.9165L13.916 13.9165V10.0833ZM8.58301 10.0833H4.75V13.9165H8.58301V10.0833ZM4.75 18.5V15.4165H8.58301V19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5ZM10.083 19.25V15.4165L13.916 15.4165V19.25H10.083ZM15.416 19.25V15.4165H19.25V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15.416Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.tables.basic')" class="menu-dropdown-item group" :class="currentPage==='basicTables'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Basic Tables</Link></li>
                <li><Link :href="route('vue.tables.data')" class="menu-dropdown-item group" :class="currentPage==='dataTables'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Data Tables</Link></li>
              </template>
            </SidebarItem>

            <!-- Pages -->
            <SidebarItem label="Pages" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Pages"
              :active-pages="['fileManager','pricingTables','blank','faq','api','integrations']"
              :current-page="currentPage" @select="toggleGroup('Pages')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.50391 4.25C8.50391 3.83579 8.83969 3.5 9.25391 3.5H15.2777C15.4766 3.5 15.6674 3.57902 15.8081 3.71967L18.2807 6.19234C18.4214 6.333 18.5004 6.52376 18.5004 6.72268V16.75C18.5004 17.1642 18.1646 17.5 17.7504 17.5H16.248V17.4993H14.748V17.5H9.25391C8.83969 17.5 8.50391 17.1642 8.50391 16.75V4.25ZM14.748 19H9.25391C8.01126 19 7.00391 17.9926 7.00391 16.75V6.49854H6.24805C5.83383 6.49854 5.49805 6.83432 5.49805 7.24854V19.75C5.49805 20.1642 5.83383 20.5 6.24805 20.5H13.998C14.4123 20.5 14.748 20.1642 14.748 19.75L14.748 19Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.pages.file-manager')" class="menu-dropdown-item group" :class="currentPage==='fileManager'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">File Manager</Link></li>
                <li><Link :href="route('vue.pages.pricing')" class="menu-dropdown-item group" :class="currentPage==='pricingTables'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Pricing Tables</Link></li>
                <li><Link :href="route('vue.pages.faq')" class="menu-dropdown-item group" :class="currentPage==='faq'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">FAQ</Link></li>
                <li><Link :href="route('vue.pages.api-keys')" class="menu-dropdown-item group" :class="currentPage==='api'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">API Keys <span class="absolute right-3 flex items-center gap-1"><span class="menu-dropdown-badge" :class="currentPage==='api'?'menu-dropdown-badge-active':'menu-dropdown-badge-inactive'">New</span></span></Link></li>
                <li><Link :href="route('vue.pages.integrations')" class="menu-dropdown-item group" :class="currentPage==='integrations'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Integrations <span class="absolute right-3 flex items-center gap-1"><span class="menu-dropdown-badge" :class="currentPage==='integrations'?'menu-dropdown-badge-active':'menu-dropdown-badge-inactive'">New</span></span></Link></li>
                <li><Link :href="route('vue.pages.blank')" class="menu-dropdown-item group" :class="currentPage==='blank'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Blank Page</Link></li>
                <li><a href="#" class="menu-dropdown-item group menu-dropdown-item-inactive">404 Error</a></li>
                <li><a href="#" class="menu-dropdown-item group menu-dropdown-item-inactive">500 Error</a></li>
                <li><a href="#" class="menu-dropdown-item group menu-dropdown-item-inactive">Coming Soon</a></li>
                <li><a href="#" class="menu-dropdown-item group menu-dropdown-item-inactive">Maintenance</a></li>
              </template>
            </SidebarItem>
          </ul>
        </div>

        <!-- Support Group -->
        <div>
          <h3 class="mb-4 text-xs leading-[20px] text-gray-400 uppercase">
            <span class="menu-group-title" :class="sidebarToggle ? 'xl:hidden' : ''">Support</span>
            <svg :class="sidebarToggle ? 'xl:block hidden' : 'hidden'" class="menu-group-icon mx-auto fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill="currentColor"/>
            </svg>
          </h3>

          <ul class="mb-6 flex flex-col gap-1">
            <!-- Chat -->
            <li>
              <Link :href="route('vue.pages.chat')" @click="selected = 'Chat'"
                class="menu-item group" :class="currentPage==='chat' ? 'menu-item-active' : 'menu-item-inactive'">
                <svg :class="currentPage==='chat' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M4.00002 12.0957C4.00002 7.67742 7.58174 4.0957 12 4.0957C16.4183 4.0957 20 7.67742 20 12.0957C20 16.514 16.4183 20.0957 12 20.0957H5.06068L6.34317 18.8132C6.48382 18.6726 6.56284 18.4818 6.56284 18.2829C6.56284 18.084 6.48382 17.8932 6.34317 17.7526C4.89463 16.304 4.00002 14.305 4.00002 12.0957ZM12 2.5957C6.75332 2.5957 2.50002 6.849 2.50002 12.0957C2.50002 14.4488 3.35633 16.603 4.77303 18.262L2.71969 20.3154C2.50519 20.5299 2.44103 20.8525 2.55711 21.1327C2.6732 21.413 2.94668 21.5957 3.25002 21.5957H12C17.2467 21.5957 21.5 17.3424 21.5 12.0957C21.5 6.849 17.2467 2.5957 12 2.5957Z" fill="currentColor"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'xl:hidden' : ''">Chat</span>
              </Link>
            </li>

            <!-- Support Ticket -->
            <SidebarItem label="Support Ticket" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Support"
              :active-pages="['ticketLists','ticketReply']" :current-page="currentPage" badge="New" @select="toggleGroup('Support')">
              <template #icon>
                <path d="M20 17.0518V12C20 7.58172 16.4183 4 12 4C7.58168 4 3.99994 7.58174 3.99994 12V17.0518M6.5 18.75H5.5C4.67157 18.75 4 18.0784 4 17.25V13.75C4 12.9216 4.67157 12.25 5.5 12.25H6.5C7.32843 12.25 8 12.9216 8 13.75V17.25C8 18.0784 7.32843 18.75 6.5 18.75ZM17.4999 18.75H18.4999C19.3284 18.75 19.9999 18.0784 19.9999 17.25V13.75C19.9999 12.9216 19.3284 12.25 18.4999 12.25H17.4999C16.6715 12.25 15.9999 12.9216 15.9999 13.75V17.25C15.9999 18.0784 16.6715 18.75 17.4999 18.75Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.support.tickets')" class="menu-dropdown-item group" :class="currentPage==='ticketLists'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Ticket List</Link></li>
                <li><Link :href="route('vue.support.ticket-reply', 1)" class="menu-dropdown-item group" :class="currentPage==='ticketReply'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Ticket Reply</Link></li>
              </template>
            </SidebarItem>

            <!-- Email/Inbox -->
            <SidebarItem label="Email" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Email"
              :active-pages="['inbox','inboxDetails']" :current-page="currentPage" @select="toggleGroup('Email')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.5 8.187V17.25C3.5 17.6642 3.83579 18 4.25 18H19.75C20.1642 18 20.5 17.6642 20.5 17.25V8.18747L13.2873 13.2171C12.5141 13.7563 11.4866 13.7563 10.7134 13.2171L3.5 8.187ZM20.5 6.2286L12.4293 11.9867C12.1716 12.1664 11.8291 12.1664 11.5713 11.9867L3.60116 6.42885C3.538 6.38481 3.50035 6.31268 3.50032 6.23568C3.50028 6.10553 3.60577 6 3.73592 6H20.2644C20.3922 6 20.4963 6.10171 20.5 6.2286ZM22 6.25648V17.25C22 18.4926 20.9926 19.5 19.75 19.5H4.25C3.00736 19.5 2 18.4926 2 17.25V6.23398C2 5.25971 2.78812 4.5 3.73592 4.5H20.2644C21.2229 4.5 22 5.27697 22.0001 6.23549C22.0001 6.24249 22.0001 6.24949 22 6.25648Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.pages.inbox')" class="menu-dropdown-item group" :class="currentPage==='inbox'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Inbox</Link></li>
                <li><Link :href="route('vue.pages.inbox-details', 1)" class="menu-dropdown-item group" :class="currentPage==='inboxDetails'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Details</Link></li>
              </template>
            </SidebarItem>
          </ul>
        </div>

        <!-- Others Group -->
        <div>
          <h3 class="mb-4 text-xs leading-[20px] text-gray-400 uppercase">
            <span class="menu-group-title" :class="sidebarToggle ? 'xl:hidden' : ''">Others</span>
            <svg :class="sidebarToggle ? 'xl:block hidden' : 'hidden'" class="menu-group-icon mx-auto fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill="currentColor"/>
            </svg>
          </h3>

          <ul class="mb-6 flex flex-col gap-1">
            <!-- Charts -->
            <SidebarItem label="Charts" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="Charts"
              :active-pages="['lineChart','barChart','pieChart']" :current-page="currentPage" @select="toggleGroup('Charts')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C11.5858 2 11.25 2.33579 11.25 2.75V12C11.25 12.4142 11.5858 12.75 12 12.75H21.25C21.6642 12.75 22 12.4142 22 12C22 6.47715 17.5228 2 12 2ZM12.75 11.25V3.53263C17.1042 4.09622 20.4038 7.69274 20.4038 12H12.75ZM2 12C2 7.25083 5.31065 3.27489 9.75 2.25415V3.80099C6.14748 4.78734 3.5 8.0845 3.5 12C3.5 16.6944 7.30558 20.5 12 20.5C15.9155 20.5 19.2127 17.8525 20.199 14.25H21.7459C20.7251 18.6894 16.7492 22 12 22C6.47715 22 2 17.5229 2 12Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.charts.line')" class="menu-dropdown-item group" :class="currentPage==='lineChart'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Line Chart</Link></li>
                <li><Link :href="route('vue.charts.bar')" class="menu-dropdown-item group" :class="currentPage==='barChart'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Bar Chart</Link></li>
                <li><Link :href="route('vue.charts.pie')" class="menu-dropdown-item group" :class="currentPage==='pieChart'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Pie Chart</Link></li>
              </template>
            </SidebarItem>

            <!-- UI Elements -->
            <SidebarItem label="UI Elements" :sidebar-toggle="sidebarToggle" :selected="selected" group-key="UiElements"
              :active-pages="['alerts','avatars','badge','breadcrumb','buttons','buttonsGroup','cards','carousel','dropdowns','images','list','modals','notifications','pagination','popovers','progress','ribbons','spinners','tabs','tooltips','videos']"
              :current-page="currentPage" @select="toggleGroup('UiElements')">
              <template #icon>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.665 3.75618C11.8762 3.65061 12.1247 3.65061 12.3358 3.75618L18.7807 6.97853L12.3358 10.2009C12.1247 10.3064 11.8762 10.3064 11.665 10.2009L5.22014 6.97853L11.665 3.75618ZM4.29297 8.19199V16.0946C4.29297 16.3787 4.45347 16.6384 4.70757 16.7654L11.25 20.0365V11.6512C11.1631 11.6205 11.0777 11.5843 10.9942 11.5425L4.29297 8.19199ZM12.75 20.037L19.2933 16.7654C19.5474 16.6384 19.7079 16.3787 19.7079 16.0946V8.19199L13.0066 11.5425C12.9229 11.5844 12.8372 11.6207 12.75 11.6515V20.037ZM13.0066 2.41453C12.3732 2.09783 11.6277 2.09783 10.9942 2.41453L4.03676 5.89316C3.27449 6.27429 2.79297 7.05339 2.79297 7.90563V16.0946C2.79297 16.9468 3.27448 17.7259 4.03676 18.1071L10.9942 21.5857L11.3296 20.9149L10.9942 21.5857C11.6277 21.9024 12.3732 21.9024 13.0066 21.5857L19.9641 18.1071C20.7264 17.7259 21.2079 16.9468 21.2079 16.0946V7.90563C21.2079 7.05339 20.7264 6.27429 19.9641 5.89316L13.0066 2.41453Z" fill="currentColor"/>
              </template>
              <template #dropdown>
                <li><Link :href="route('vue.ui.alerts')" class="menu-dropdown-item group" :class="currentPage==='alerts'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Alerts</Link></li>
                <li><Link :href="route('vue.ui.avatars')" class="menu-dropdown-item group" :class="currentPage==='avatars'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Avatars</Link></li>
                <li><Link :href="route('vue.ui.badge')" class="menu-dropdown-item group" :class="currentPage==='badge'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Badge</Link></li>
                <li><Link :href="route('vue.ui.breadcrumb')" class="menu-dropdown-item group" :class="currentPage==='breadcrumb'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Breadcrumb</Link></li>
                <li><Link :href="route('vue.ui.buttons')" class="menu-dropdown-item group" :class="currentPage==='buttons'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Buttons</Link></li>
                <li><Link :href="route('vue.ui.buttons-group')" class="menu-dropdown-item group" :class="currentPage==='buttonsGroup'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Buttons Group</Link></li>
                <li><Link :href="route('vue.ui.cards')" class="menu-dropdown-item group" :class="currentPage==='cards'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Cards</Link></li>
                <li><Link :href="route('vue.ui.carousel')" class="menu-dropdown-item group" :class="currentPage==='carousel'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Carousel</Link></li>
                <li><Link :href="route('vue.ui.dropdowns')" class="menu-dropdown-item group" :class="currentPage==='dropdowns'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Dropdowns</Link></li>
                <li><Link :href="route('vue.ui.images')" class="menu-dropdown-item group" :class="currentPage==='images'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Images</Link></li>
                <li><Link :href="route('vue.ui.list')" class="menu-dropdown-item group" :class="currentPage==='list'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">List</Link></li>
                <li><Link :href="route('vue.ui.modals')" class="menu-dropdown-item group" :class="currentPage==='modals'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Modals</Link></li>
                <li><Link :href="route('vue.ui.notifications')" class="menu-dropdown-item group" :class="currentPage==='notifications'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Notifications</Link></li>
                <li><Link :href="route('vue.ui.pagination')" class="menu-dropdown-item group" :class="currentPage==='pagination'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Pagination</Link></li>
                <li><Link :href="route('vue.ui.popovers')" class="menu-dropdown-item group" :class="currentPage==='popovers'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Popovers</Link></li>
                <li><Link :href="route('vue.ui.progress')" class="menu-dropdown-item group" :class="currentPage==='progress'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Progress</Link></li>
                <li><Link :href="route('vue.ui.ribbons')" class="menu-dropdown-item group" :class="currentPage==='ribbons'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Ribbons</Link></li>
                <li><Link :href="route('vue.ui.spinners')" class="menu-dropdown-item group" :class="currentPage==='spinners'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Spinners</Link></li>
                <li><Link :href="route('vue.ui.tabs')" class="menu-dropdown-item group" :class="currentPage==='tabs'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Tabs</Link></li>
                <li><Link :href="route('vue.ui.tooltips')" class="menu-dropdown-item group" :class="currentPage==='tooltips'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Tooltips</Link></li>
                <li><Link :href="route('vue.ui.videos')" class="menu-dropdown-item group" :class="currentPage==='videos'?'menu-dropdown-item-active':'menu-dropdown-item-inactive'">Videos</Link></li>
              </template>
            </SidebarItem>
          </ul>
        </div>
      </nav>
    </div>
  </aside>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import SidebarItem from './SidebarItem.vue'

const props = defineProps({
  sidebarToggle: Boolean,
})

const page = usePage()
const currentPage = computed(() => page.props.page ?? '')
const selected = ref('')

function toggleGroup(group) {
  selected.value = selected.value === group ? '' : group
}
</script>
