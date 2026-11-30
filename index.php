<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta
        name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>InKost Dashboard</title>
    <link rel="icon" href="../../favicon.ico">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body
    x-data="{ page: 'ecommerce', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }"
    x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode')) ?? false;
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
    :class="{'dark bg-gray-900': darkMode === true}">
    <!-- ===== Preloader Start ===== -->
    <div
        x-show="loaded"
        x-init="window.addEventListener('DOMContentLoaded', () => {setTimeout(() => loaded = false, 500)})"
        class="fixed top-0 left-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black">
        <div
            class="h-16 w-16 animate-spin rounded-full border-4 border-solid border-brand-500 border-t-transparent"></div>
    </div>

    <!-- ===== Preloader End ===== -->

    <!-- ===== Page Wrapper Start ===== -->
    <div class="flex h-screen overflow-hidden">
        <!-- ===== Sidebar Start ===== -->
        <!-- This allows screen readers to skip the sidebar and go directly to the main content. -->
        <a class="sr-only" href="#main-content">skip to the main content</a>
        <!-- Sidebar Backdrop (Mobile) -->
        <div
            x-cloak
            x-show="sidebarToggle"
            class="fixed inset-0 z-99 bg-gray-900/50 backdrop-blur-xs xl:hidden"
            aria-hidden="true"
            @click="sidebarToggle = false"
            x-transition.opacity></div>

        <aside
            x-cloak
            :class="sidebarToggle ? 'translate-x-0 xl:w-22.5' : '-translate-x-full rtl:translate-x-full'"
            class="sidebar fixed top-0 left-0 z-9999 flex h-screen w-72.5 flex-col border-r border-gray-200 bg-white px-5 transition-all duration-300 xl:static xl:translate-x-0 rtl:right-0 rtl:left-auto rtl:border-r-0 rtl:border-l dark:border-gray-800 dark:bg-black"
            @click.outside="if (window.innerWidth < 1280) sidebarToggle = false"
            aria-label="sidebar navigation">
            <!-- Sidebar Header -->
            <!-- SIDEBAR HEADER -->
            <div
                :class="sidebarToggle ? 'xl:justify-center' : 'justify-between'"
                class="sidebar-header flex items-center gap-2 pt-5 pb-8">
                <a href="index.html">
                    <span class="sr-only">homepage</span>
                    <span class="logo" :class="sidebarToggle ? 'xl:hidden' : ''">
                        <img
                            class="h-10 w-37.5 dark:hidden"
                            src="./images/logo/logo.svg"
                            alt="Logo" />
                        <img
                            class="hidden h-10 w-37.5 dark:block"
                            src="./images/logo/logo-dark.svg"
                            alt="Logo" />
                    </span>

                    <img
                        class="logo-icon size-8"
                        :class="sidebarToggle ? 'xl:block hidden' : 'hidden'"
                        src="./images/logo/logo-icon.svg"
                        alt="Logo" />
                </a>
            </div>
            <!-- SIDEBAR HEADER -->
            <div
                class="no-scrollbar flex flex-1 flex-col overflow-y-auto duration-300 ease-linear">
                <!-- Sidebar Menu -->
                <nav
                    x-data="{selected: $persist('Dashboard')}"
                    aria-label="sidebar navigation">
                    <!-- Main Nav Group -->
                    <!-- Menu Group -->
                    <div>
                        <h3 class="mb-4 text-xs leading-5 text-gray-400 uppercase">
                            <span
                                class="menu-group-title"
                                :class="sidebarToggle ? 'xl:hidden' : ''"
                                x-text="$t('sidebar.groups.menu')">MENU</span>

                            <svg
                                :class="sidebarToggle ? 'xl:block hidden' : 'hidden'"
                                class="menu-group-icon mx-auto fill-current"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    fill-rule="evenodd"
                                    clip-rule="evenodd"
                                    d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                                    fill="currentColor" />
                            </svg>
                        </h3>

                        <ul class="mb-6 flex flex-col gap-1">
                            <!-- Menu Item Dashboard -->
                            <li>
                                <a
                                    href="#"
                                    @click.prevent="selected = (selected === 'Dashboard' ? '':'Dashboard')"
                                    id="menu-dashboard-btn"
                                    aria-controls="menu-dashboard"
                                    :aria-expanded="selected === 'Dashboard' ? 'true' : 'false'"
                                    class="group menu-item"
                                    :class=" (selected === 'Dashboard') || (page === 'ecommerce') ? 'menu-item-active' : 'menu-item-inactive'">
                                    <svg
                                        :class="(selected === 'Dashboard') || (page === 'ecommerce') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span
                                        class="menu-item-text"
                                        :class="sidebarToggle ? 'xl:hidden' : ''"
                                        x-text="$t('sidebar.items.dashboard')">
                                        Dashboard
                                    </span>

                                    <svg
                                        class="menu-item-arrow"
                                        :class="[(selected === 'Dashboard') ? 'menu-item-arrow-active' : 'menu-item-arrow-inactive', sidebarToggle ? 'xl:hidden' : '' ]"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </a>

                                <!-- Dropdown Menu Start -->
                                <div
                                    id="menu-dashboard"
                                    aria-labelledby="menu-dashboard-btn"
                                    x-cloak
                                    x-show="selected === 'Dashboard'"
                                    x-collapse>
                                    <ul
                                        :class="sidebarToggle ? 'xl:hidden' : 'flex'"
                                        class="menu-dropdown mt-2 flex animate-in flex-col gap-1 pl-9 duration-200 fade-in-0 slide-in-from-top-1 rtl:pr-9 rtl:pl-0">
                                        <li>
                                            <a
                                                href="index.html"
                                                class="group menu-dropdown-item"
                                                :class="page === 'ecommerce' ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'"
                                                x-text="$t('sidebar.items.ecommerceHome')">
                                                eCommerce
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Dropdown Menu End -->
                            </li>
                            <!-- Menu Item Dashboard -->

                            <!-- Menu Item Forms -->
                            <li>
                                <a
                                    href="#"
                                    @click.prevent="selected = (selected === 'Forms' ? '':'Forms')"
                                    id="menu-forms-btn"
                                    aria-controls="menu-forms"
                                    :aria-expanded="selected === 'Forms' ? 'true' : 'false'"
                                    class="group menu-item"
                                    :class=" (selected === 'Forms') || (page === 'formElements') ? 'menu-item-active' : 'menu-item-inactive'">
                                    <svg
                                        :class="(selected === 'Forms') || (page === 'formElements') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H18.5001C19.7427 20.75 20.7501 19.7426 20.7501 18.5V5.5C20.7501 4.25736 19.7427 3.25 18.5001 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H18.5001C18.9143 4.75 19.2501 5.08579 19.2501 5.5V18.5C19.2501 18.9142 18.9143 19.25 18.5001 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V5.5ZM6.25005 9.7143C6.25005 9.30008 6.58583 8.9643 7.00005 8.9643L17 8.96429C17.4143 8.96429 17.75 9.30008 17.75 9.71429C17.75 10.1285 17.4143 10.4643 17 10.4643L7.00005 10.4643C6.58583 10.4643 6.25005 10.1285 6.25005 9.7143ZM6.25005 14.2857C6.25005 13.8715 6.58583 13.5357 7.00005 13.5357H17C17.4143 13.5357 17.75 13.8715 17.75 14.2857C17.75 14.6999 17.4143 15.0357 17 15.0357H7.00005C6.58583 15.0357 6.25005 14.6999 6.25005 14.2857Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span
                                        class="menu-item-text"
                                        :class="sidebarToggle ? 'xl:hidden' : ''"
                                        x-text="$t('sidebar.items.forms')">
                                        Forms
                                    </span>

                                    <svg
                                        class="menu-item-arrow"
                                        :class="[(selected === 'Forms') ? 'menu-item-arrow-active' : 'menu-item-arrow-inactive', sidebarToggle ? 'xl:hidden' : '' ]"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </a>

                                <!-- Dropdown Menu Form Start -->
                                <div
                                    id="menu-forms"
                                    aria-labelledby="menu-forms-btn"
                                    x-cloak
                                    x-show="selected === 'Forms'"
                                    x-collapse>
                                    <ul
                                        :class="sidebarToggle ? 'xl:hidden' : 'flex'"
                                        class="menu-dropdown mt-2 flex animate-in flex-col gap-1 pl-9 duration-200 fade-in-0 slide-in-from-top-1 rtl:pr-9 rtl:pl-0">
                                        <li>
                                            <a
                                                href="form-elements.html"
                                                class="group menu-dropdown-item"
                                                :class="page === 'formElements' ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'"
                                                x-text="$t('sidebar.items.formElements')">
                                                Form Elements
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                href="#"
                                                class="group menu-dropdown-item"
                                                :class="page === 'formElements' ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                Data Penyewa
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                href="#"
                                                class="group menu-dropdown-item"
                                                :class="page === 'formElements' ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                Data Sewa
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                href="#"
                                                class="group menu-dropdown-item"
                                                :class="page === 'formElements' ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                Data Kamar dan Lantai
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                href="#"
                                                class="group menu-dropdown-item"
                                                :class="page === 'formElements' ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                Data Fasilitas
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Dropdown Menu End -->
                            </li>
                            <!-- Menu Item Forms -->
                        </ul>
                    </div>
                    <!-- Others Nav Group -->

                    <!-- Menu Group -->
                    <div>
                        <h3 class="mb-4 text-xs leading-5 text-gray-400 uppercase">
                            <span
                                class="menu-group-title"
                                :class="sidebarToggle ? 'xl:hidden' : ''">TRANSACTION</span>

                            <svg
                                :class="sidebarToggle ? 'xl:block hidden' : 'hidden'"
                                class="menu-group-icon mx-auto fill-current"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    fill-rule="evenodd"
                                    clip-rule="evenodd"
                                    d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                                    fill="currentColor" />
                            </svg>
                        </h3>

                        <ul class="mb-6 flex flex-col gap-1">
                            <!-- Menu Item Profile -->
                            <li>
                                <a
                                    href="#"
                                    @click="selected = (selected === 'Profile' ? '':'Profile')"
                                    class="group menu-item"
                                    :class=" (selected === 'Profile') && (page === 'profile') ? 'menu-item-active' : 'menu-item-inactive'">
                                    <svg
                                        :class="(selected === 'Profile') && (page === 'profile') ?  'menu-item-icon-active'  :'menu-item-icon-inactive'"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span
                                        class="menu-item-text"
                                        :class="sidebarToggle ? 'xl:hidden' : ''">
                                        Tagihan
                                    </span>
                                </a>
                            </li>
                            <!-- Menu Item Profile -->

                            <!-- Menu Item Profile -->
                            <li>
                                <a
                                    href="#"
                                    @click="selected = (selected === 'Profile' ? '':'Profile')"
                                    class="group menu-item"
                                    :class=" (selected === 'Profile') && (page === 'profile') ? 'menu-item-active' : 'menu-item-inactive'">
                                    <svg
                                        :class="(selected === 'Profile') && (page === 'profile') ?  'menu-item-icon-active'  :'menu-item-icon-inactive'"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span
                                        class="menu-item-text"
                                        :class="sidebarToggle ? 'xl:hidden' : ''">
                                        Pembayaran
                                    </span>
                                </a>
                            </li>
                            <!-- Menu Item Profile -->

                            <!-- Menu Item Profile -->
                            <li>
                                <a
                                    href="#"
                                    @click="selected = (selected === 'Profile' ? '':'Profile')"
                                    class="group menu-item"
                                    :class=" (selected === 'Profile') && (page === 'profile') ? 'menu-item-active' : 'menu-item-inactive'">
                                    <svg
                                        :class="(selected === 'Profile') && (page === 'profile') ?  'menu-item-icon-active'  :'menu-item-icon-inactive'"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span
                                        class="menu-item-text"
                                        :class="sidebarToggle ? 'xl:hidden' : ''">
                                        Pengeluaran
                                    </span>
                                </a>
                            </li>
                            <!-- Menu Item Profile -->

                            <!-- Menu Item Profile -->
                            <li>
                                <a
                                    href="#"
                                    @click="selected = (selected === 'Profile' ? '':'Profile')"
                                    class="group menu-item"
                                    :class=" (selected === 'Profile') && (page === 'profile') ? 'menu-item-active' : 'menu-item-inactive'">
                                    <svg
                                        :class="(selected === 'Profile') && (page === 'profile') ?  'menu-item-icon-active'  :'menu-item-icon-inactive'"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span
                                        class="menu-item-text"
                                        :class="sidebarToggle ? 'xl:hidden' : ''"
                                        x-text="$t('sidebar.items.userProfile')">
                                        User Profile
                                    </span>
                                </a>
                            </li>
                            <!-- Menu Item Profile -->
                        </ul>
                    </div>
                    <!-- Others Nav Group -->

                </nav>
                <!-- Sidebar Menu -->
            </div>

        </aside>

        <!-- ===== Sidebar End ===== -->

        <!-- ===== Content Area Start ===== -->
        <div
            class="relative flex flex-1 flex-col overflow-x-hidden overflow-y-auto">
            <!-- ===== Main Content Start ===== -->
            <main id="main-content">
                <!-- ===== Header Start ===== -->
                <!-- App Header -->
                <header
                    x-data="{ isApplicationMenuOpen: false }"
                    @keydown.window="(e) => { if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); $refs.searchInput?.focus(); } }"
                    class="sticky top-0 z-50 flex w-full shrink-0 border-gray-200 bg-white xl:border-b dark:border-gray-800 dark:bg-gray-900">
                    <div
                        class="flex grow flex-col items-center justify-between xl:flex-row xl:px-6">
                        <!-- Left side content -->
                        <div
                            class="flex w-full items-center justify-between gap-2 border-b border-gray-200 px-3 py-3 sm:gap-4 xl:justify-normal xl:border-b-0 xl:px-0 xl:py-4 dark:border-gray-800">
                            <!-- Sidebar Toggle Button -->
                            <button
                                type="button"
                                @click.stop="sidebarToggle = !sidebarToggle"
                                :aria-label="$t('header.toggleSidebar')"
                                aria-label="Toggle Sidebar"
                                class="group/button relative inline-flex size-10 shrink-0 items-center justify-center rounded-[10px] border border-gray-300 bg-transparent text-gray-500 shadow-theme-xs transition-all select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px lg:size-11 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700/50 dark:hover:text-white">
                                <!-- XIcon (shown when mobile sidebar is open) -->
                                <svg
                                    x-show="sidebarToggle && window.innerWidth < 1280"
                                    class="size-6"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M18 6L6 18M6 6l12 12" />
                                </svg>

                                <!-- MenuTwoIcon (shown by default / desktop) -->
                                <svg
                                    x-show="!sidebarToggle || window.innerWidth >= 1280"
                                    class="size-auto! rtl:-scale-x-100"
                                    width="16"
                                    height="12"
                                    viewBox="0 0 16 12"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        fill-rule="evenodd"
                                        clip-rule="evenodd"
                                        d="M0.583252 1C0.583252 0.585788 0.919038 0.25 1.33325 0.25H14.6666C15.0808 0.25 15.4166 0.585786 15.4166 1C15.4166 1.41421 15.0808 1.75 14.6666 1.75L1.33325 1.75C0.919038 1.75 0.583252 1.41422 0.583252 1ZM0.583252 11C0.583252 10.5858 0.919038 10.25 1.33325 10.25L14.6666 10.25C15.0808 10.25 15.4166 10.5858 15.4166 11C15.4166 11.4142 15.0808 11.75 14.6666 11.75L1.33325 11.75C0.919038 11.75 0.583252 11.4142 0.583252 11ZM1.33325 5.25C0.919038 5.25 0.583252 5.58579 0.583252 6C0.583252 6.41421 0.919038 6.75 1.33325 6.75L7.99992 6.75C8.41413 6.75 8.74992 6.41421 8.74992 6C8.74992 5.58579 8.41413 5.25 7.99992 5.25L1.33325 5.25Z"
                                        fill="currentColor" />
                                </svg>
                            </button>

                            <!-- Mobile Logo -->
                            <a href="index.html" class="xl:hidden">
                                <img
                                    class="h-8 w-38.5 dark:hidden"
                                    src="/images/logo/logo.svg"
                                    alt="Logo" />
                                <img
                                    class="hidden h-8 w-38.5 dark:block"
                                    src="/images/logo/logo-dark.svg"
                                    alt="Logo" />
                            </a>

                            <!-- Mobile Application Menu Toggle Button -->
                            <button
                                type="button"
                                @click="isApplicationMenuOpen = !isApplicationMenuOpen"
                                aria-label="Toggle application menu"
                                class="inline-flex size-10 shrink-0 items-center justify-center rounded-[10px] border-none bg-transparent text-gray-700 transition-all select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden xl:hidden dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700/50 dark:hover:text-white">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="1" />
                                    <circle cx="19" cy="12" r="1" />
                                    <circle cx="5" cy="12" r="1" />
                                </svg>
                            </button>

                            <!-- Search Input (Desktop) -->
                            <div class="hidden xl:block">
                                <form @submit.prevent>
                                    <div class="xl:w-107.5">
                                        <div
                                            data-slot="input-group"
                                            role="group"
                                            class="group/input-group relative flex h-11 w-full min-w-0 items-center rounded-[10px] border border-gray-200 bg-transparent shadow-theme-xs outline-hidden transition-colors has-[[data-slot=input-group-control]:focus]:border-brand-300 has-[[data-slot=input-group-control]:focus]:ring-3 has-[[data-slot=input-group-control]:focus]:ring-brand-500/20 has-[[data-slot=input-group-control]:focus-visible]:border-brand-300 has-[[data-slot=input-group-control]:focus-visible]:ring-3 has-[[data-slot=input-group-control]:focus-visible]:ring-brand-500/20 dark:border-gray-800 dark:bg-white/3 dark:has-[[data-slot=input-group-control]:focus]:border-brand-500/40 dark:has-[[data-slot=input-group-control]:focus-visible]:border-brand-500/40">
                                            <div
                                                role="group"
                                                data-slot="input-group-addon"
                                                data-align="inline-start"
                                                class="flex h-auto cursor-text items-center justify-center gap-2 py-1.5 ps-3.5 text-sm font-medium text-gray-500 select-none dark:text-gray-400">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="20"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    fill="none"
                                                    class="size-5 text-gray-500 dark:text-gray-400">
                                                    <path
                                                        d="M14.382 14.383l3.325 3.326m-1.249-8.334a7.082 7.082 0 01-7.083 7.081 7.082 7.082 0 110-14.163 7.082 7.082 0 017.083 7.082z"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>

                                            <input
                                                x-ref="searchInput"
                                                data-slot="input-group-control"
                                                type="text"
                                                :placeholder="$t('header.searchPlaceholder')"
                                                placeholder="Search or type command..."
                                                class="h-full flex-1 rounded-none border-0 bg-transparent px-2 text-sm text-gray-800 shadow-none ring-0 outline-hidden placeholder:text-gray-400 focus:border-transparent focus:ring-0 focus:outline-hidden focus-visible:border-transparent focus-visible:ring-0 dark:text-white/90 dark:placeholder:text-white/30" />

                                            <div
                                                role="group"
                                                data-slot="input-group-addon"
                                                data-align="inline-end"
                                                class="flex h-auto cursor-text items-center justify-center gap-2 py-1.5 pe-3.5 text-sm font-medium text-gray-500 select-none dark:text-gray-400">
                                                <span
                                                    data-slot="badge"
                                                    data-variant="light"
                                                    data-color="gray"
                                                    data-size="sm"
                                                    @click="$refs.searchInput.focus()"
                                                    class="group/badge inline-flex h-5.5 w-fit shrink-0 cursor-pointer items-center justify-center gap-0.5 rounded-lg border border-gray-200 bg-gray-50 px-1.75 py-[4.5px] text-xs font-medium tracking-[-0.2px] whitespace-nowrap text-gray-500 shadow-none transition-colors select-none [text-shadow:0_4px_4px_var(--color-gray-300)] dark:border-gray-800 dark:bg-white/3 dark:text-gray-400 dark:[text-shadow:0_4px_4px_rgba(255,255,255,0.10)] [&:has(>svg:first-child)]:ps-1.5 [&:has(>svg:last-child)]:pe-1.5 [&>svg]:pointer-events-none [&>svg]:size-3 [&>svg]:shrink-0">
                                                    <span>⌘</span>
                                                    <span>K</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Right side content -->
                        <div
                            class="w-full items-center justify-between gap-4 px-5 py-4 shadow-theme-md xl:flex xl:justify-end xl:px-0 xl:shadow-none"
                            :class="isApplicationMenuOpen ? 'flex' : 'hidden'">
                            <div class="flex items-center gap-2 2xsm:gap-3">
                                <!-- Theme Toggler -->
                                <!-- Theme Toggle Button -->
                                <button
                                    type="button"
                                    @click.prevent="darkMode = !darkMode; document.documentElement.classList.toggle('dark', darkMode); localStorage.setItem('darkMode', JSON.stringify(darkMode))"
                                    class="relative inline-flex size-11 shrink-0 items-center justify-center rounded-[10px] border border-gray-300 bg-transparent text-gray-700 shadow-theme-xs transition-all select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white"
                                    aria-label="Toggle theme">
                                    <!-- Sun Icon (Dark Mode) -->
                                    <svg
                                        x-cloak
                                        x-show="darkMode"
                                        class="size-auto!"
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 24 24"
                                        fill="none">
                                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5" />
                                        <path
                                            d="M12 2v2m0 16v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M2 12h2m16 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round" />
                                    </svg>

                                    <!-- Moon Icon (Light Mode) -->
                                    <svg
                                        x-cloak
                                        x-show="!darkMode"
                                        class="size-auto!"
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none">
                                        <path
                                            d="M6.247 6.668a6.668 6.668 0 0011.207 4.885A7.708 7.708 0 118.03 2.129a6.645 6.645 0 00-1.783 4.54z"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <!-- Notification Dropdown -->
                                <!-- Notification Dropdown -->
                                <div
                                    class="relative"
                                    x-data="dropdown({ placement: 'bottom-end', offset: 8, notifying: true })"
                                    @click.outside="open = false"
                                    @keydown.escape.window="open = false">
                                    <!-- Trigger Button -->
                                    <button
                                        x-ref="trigger"
                                        type="button"
                                        @click="toggle(); if (open) notifying = false"
                                        class="relative inline-flex size-11 shrink-0 items-center justify-center rounded-[10px] border border-gray-300 bg-transparent text-gray-700 shadow-theme-xs transition-all select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white"
                                        aria-label="Toggle notifications">
                                        <!-- Ping Indicator Dot -->
                                        <span
                                            class="absolute inset-e-0 -top-0.5 z-10 h-2 w-2 translate-x-1/2 rounded-full bg-orange-400 rtl:-inset-e-1.5"
                                            :class="!notifying ? 'hidden' : 'flex'">
                                            <span
                                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
                                        </span>

                                        <!-- Bell Icon -->
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="20"
                                            height="20"
                                            viewBox="0 0 20 20"
                                            fill="none"
                                            class="size-auto!">
                                            <path
                                                d="M9.861 1.876v1.25m0 0a5.625 5.625 0 015.625 5.625v6.041H4.236V8.751a5.625 5.625 0 015.625-5.625zm-1.25 14.166h2.5m-7.917-2.5h13.334"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </button>

                                    <!-- Dropdown Menu Content -->
                                    <div
                                        x-ref="dropdown"
                                        x-cloak
                                        x-show="open"
                                        x-transition:enter="animate-in fade-in-0 zoom-in-95 duration-100"
                                        x-transition:leave="animate-out fade-out-0 zoom-out-95 fill-mode-forwards duration-75"
                                        class="fixed z-50 flex w-87.5 max-w-[calc(100vw-1rem)] flex-col gap-1 overflow-hidden rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg outline-none sm:w-90.25 dark:border-gray-800 dark:bg-[#1E2635]">
                                        <!-- Dropdown Header -->
                                        <div class="flex items-center justify-between pb-3">
                                            <h5
                                                class="text-title-sm font-semibold text-gray-800 dark:text-gray-200"
                                                x-text="$t('header.notifications.title')">
                                                Notification
                                            </h5>
                                            <button
                                                type="button"
                                                @click="open = false"
                                                class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border-none bg-transparent text-gray-700 transition-all hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white"
                                                aria-label="Close notifications">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="24"
                                                    height="24"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    class="size-5">
                                                    <path d="M18 6L6 18M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="-mx-3 my-0 h-px bg-gray-100 dark:bg-gray-700"></div>

                                        <!-- Notification List (ScrollArea) -->
                                        <div class="flex custom-scrollbar h-96 flex-col overflow-y-auto pe-2">
                                            <!-- Item 1 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-02.jpg"
                                                        alt="Terry Franci"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-green-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Terry Franci</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.minAgo', { count: 5 })">5 min ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                            <div
                                                class="my-0.5 h-px bg-gray-100 last-of-type:hidden dark:bg-gray-700"></div>

                                            <!-- Item 2 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-03.jpg"
                                                        alt="Alena Franci"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-green-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Alena Franci</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.minAgo', { count: 8 })">8 min ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                            <div
                                                class="my-0.5 h-px bg-gray-100 last-of-type:hidden dark:bg-gray-700"></div>

                                            <!-- Item 3 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-04.jpg"
                                                        alt="Jocelyn Kenter"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-green-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Jocelyn Kenter</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.minAgo', { count: 15 })">15 min ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                            <div
                                                class="my-0.5 h-px bg-gray-100 last-of-type:hidden dark:bg-gray-700"></div>

                                            <!-- Item 4 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-05.jpg"
                                                        alt="Brandon Philips"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-red-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Brandon Philips</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.hrAgo', { count: 1 })">1 hr ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                            <div
                                                class="my-0.5 h-px bg-gray-100 last-of-type:hidden dark:bg-gray-700"></div>

                                            <!-- Item 5 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-02.jpg"
                                                        alt="Terry Franci"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-green-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Terry Franci</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.minAgo', { count: 5 })">5 min ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                            <div
                                                class="my-0.5 h-px bg-gray-100 last-of-type:hidden dark:bg-gray-700"></div>

                                            <!-- Item 6 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-03.jpg"
                                                        alt="Alena Franci"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-green-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Alena Franci</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.minAgo', { count: 8 })">8 min ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                            <div
                                                class="my-0.5 h-px bg-gray-100 last-of-type:hidden dark:bg-gray-700"></div>

                                            <!-- Item 7 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-04.jpg"
                                                        alt="Jocelyn Kenter"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-green-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Jocelyn Kenter</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.minAgo', { count: 15 })">15 min ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                            <div
                                                class="my-0.5 h-px bg-gray-100 last-of-type:hidden dark:bg-gray-700"></div>

                                            <!-- Item 8 -->
                                            <a
                                                href="javascript:void(0)"
                                                class="group/dropdown-menu-item flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5">
                                                <div class="relative flex size-10 shrink-0 select-none">
                                                    <img
                                                        src="/images/user/user-05.jpg"
                                                        alt="Brandon Philips"
                                                        class="aspect-square size-full rounded-full object-cover" />
                                                    <span
                                                        class="absolute top-0 right-0 z-10 size-2.5 rounded-full bg-red-500 ring-2 ring-white select-none dark:ring-black"></span>
                                                </div>
                                                <span class="block flex-1 text-start">
                                                    <span
                                                        class="mb-1.5 block space-x-1 text-sm text-gray-500 dark:text-gray-400">
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Brandon Philips</span>
                                                        <span x-text="$t('header.notifications.requestsPermission')">requests permission to change</span>
                                                        <span class="font-medium text-gray-800 dark:text-white/90">Project - Nganter App</span>
                                                    </span>
                                                    <span
                                                        class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                        <span x-text="$t('header.notifications.project')">Project</span>
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            width="24"
                                                            height="24"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="size-2 text-gray-400 dark:text-gray-500">
                                                            <circle cx="12" cy="12" r="1" />
                                                        </svg>
                                                        <span x-text="$t('header.notifications.hrAgo', { count: 1 })">1 hr ago</span>
                                                    </span>
                                                </span>
                                            </a>
                                        </div>

                                        <!-- View All Notifications Button -->
                                        <a
                                            href="index.html"
                                            @click="isOpen = false"
                                            class="mt-3 inline-flex h-10 w-full items-center justify-center rounded-[10px] border border-gray-300 bg-transparent px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs transition-all select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white"
                                            x-text="$t('header.notifications.viewAll')">
                                            View All Notifications
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- User Dropdown -->
                            <!-- User Dropdown -->
                            <div
                                class="relative"
                                x-data="dropdown({
    placement: 'bottom-end',
    offset: 8,
    subPlacement: 'left-start',
    subOffset: 4,

    getMainItems() {
      return Array.from(this.$refs.menu?.querySelectorAll('[role=menuitem]:not([data-submenu-item])') || []);
    },

    openMenu(focusFirst = true) {
      this.open = true;
      this.subOpen = false;
      this.$nextTick(() => {
        const items = this.getMainItems();
        if (items.length) {
          (focusFirst ? items[0] : items[items.length - 1]).focus();
        }
      });
    },

    closeMenu(returnFocus = true) {
      if (!this.open) return;
      this.open = false;
      this.subOpen = false;
      if (returnFocus) {
        this.$nextTick(() => this.$refs.trigger?.focus());
      }
    },

    toggleMenu() {
      if (this.open) {
        this.closeMenu(false);
      } else {
        this.openMenu(true);
      }
    },

    navigate(e) {
      const items = this.getMainItems();
      const index = items.indexOf(document.activeElement);
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        const next = index < items.length - 1 ? index + 1 : 0;
        items[next]?.focus();
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        const prev = index > 0 ? index - 1 : items.length - 1;
        items[prev]?.focus();
      } else if (e.key === 'Home') {
        e.preventDefault();
        items[0]?.focus();
      } else if (e.key === 'End') {
        e.preventDefault();
        items[items.length - 1]?.focus();
      }
    },

    openSubmenu() {
      this.subOpen = true;
      this.$nextTick(() => {
        const subItems = Array.from(this.$refs.submenu?.querySelectorAll('[role=menuitem]') || []);
        if (subItems.length) subItems[0].focus();
      });
    },

    closeSubmenu() {
      this.subOpen = false;
      this.$nextTick(() => this.$refs.subTrigger?.focus());
    },

    navigateSub(e) {
      const subItems = Array.from(this.$refs.submenu?.querySelectorAll('[role=menuitem]') || []);
      const index = subItems.indexOf(document.activeElement);
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        const next = index < subItems.length - 1 ? index + 1 : 0;
        subItems[next]?.focus();
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        const prev = index > 0 ? index - 1 : subItems.length - 1;
        subItems[prev]?.focus();
      } else if (e.key === 'Home') {
        e.preventDefault();
        subItems[0]?.focus();
      } else if (e.key === 'End') {
        e.preventDefault();
        subItems[subItems.length - 1]?.focus();
      }
    }
  })"
                                @click.outside="closeMenu(false)"
                                @keydown.escape.window="closeMenu(true)">
                                <!-- Trigger Button -->
                                <button
                                    type="button"
                                    x-ref="trigger"
                                    id="user-menu-button"
                                    aria-haspopup="menu"
                                    :aria-expanded="open.toString()"
                                    aria-controls="user-menu"
                                    aria-label="User menu"
                                    @click="toggleMenu()"
                                    @keydown.down.prevent="openMenu(true)"
                                    @keydown.up.prevent="openMenu(false)"
                                    class="dropdown-toggle flex items-center text-gray-700 dark:text-gray-400">
                                    <span class="me-3 h-11 w-11 overflow-hidden rounded-lg">
                                        <img src="/images/user/owner.png" alt="User" class="size-11" />
                                    </span>

                                    <span class="me-1 block text-sm font-medium">Musharof</span>

                                    <svg
                                        class="size-5 text-gray-500 transition-transform duration-200 dark:text-gray-400"
                                        :class="open ? 'rotate-180' : 'rotate-0'"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.792 7.396L10 12.604l5.208-5.208"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu Content -->
                                <div
                                    x-cloak
                                    x-show="open"
                                    x-ref="menu"
                                    id="user-menu"
                                    role="menu"
                                    aria-orientation="vertical"
                                    aria-labelledby="user-menu-button"
                                    tabindex="-1"
                                    @keydown.tab="open = false; subOpen = false"
                                    @keydown.escape.stop="closeMenu(true)"
                                    @keydown="navigate($event)"
                                    x-transition:enter="animate-in fade-in-0 zoom-in-95 duration-100"
                                    x-transition:leave="animate-out fade-out-0 zoom-out-95 fill-mode-forwards duration-75"
                                    class="fixed z-50 flex w-65 flex-col gap-1 rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg outline-none dark:border-gray-800 dark:bg-[#1E2635]">
                                    <!-- User Info Header -->
                                    <div class="px-3 py-2">
                                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            Musharof Chowdhury
                                        </span>
                                        <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">
                                            randomuser@pimjo.com
                                        </span>
                                    </div>

                                    <div class="-mx-3 my-1.5 h-px bg-gray-100 dark:bg-gray-700"></div>

                                    <!-- Edit Profile -->
                                    <a
                                        href="profile.html"
                                        role="menuitem"
                                        tabindex="-1"
                                        class="group/dropdown-menu-item relative flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 outline-hidden transition-colors duration-200 select-none hover:bg-gray-100 hover:text-gray-700 focus:bg-gray-100 focus:text-gray-700 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-gray-300 dark:focus:bg-white/5 dark:focus:text-gray-300">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            class="size-6 text-gray-500 group-hover/dropdown-menu-item:text-gray-700 dark:text-gray-400 dark:group-hover/dropdown-menu-item:text-gray-300">
                                            <path
                                                d="M17.775 19.107v-.261a4.5 4.5 0 00-4.5-4.5h-2.55a4.5 4.5 0 00-4.5 4.5v.261M21.25 12a9.25 9.25 0 11-18.5 0 9.25 9.25 0 0118.5 0zm-6.483-2.732a2.768 2.768 0 11-5.536 0 2.768 2.768 0 015.536 0z"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        <span x-text="$t('userDropdown.editProfile')">Edit profile</span>
                                    </a>

                                    <!-- Account Settings -->
                                    <a
                                        href="profile.html"
                                        role="menuitem"
                                        tabindex="-1"
                                        class="group/dropdown-menu-item relative flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 outline-hidden transition-colors duration-200 select-none hover:bg-gray-100 hover:text-gray-700 focus:bg-gray-100 focus:text-gray-700 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-gray-300 dark:focus:bg-white/5 dark:focus:text-gray-300">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            class="size-6 text-gray-500 group-hover/dropdown-menu-item:text-gray-700 dark:text-gray-400 dark:group-hover/dropdown-menu-item:text-gray-300">
                                            <path
                                                d="M6.775 5.52a1.484 1.484 0 00-2.028.542L3.231 8.688c-.41.71-.166 1.617.543 2.027.99.571.99 1.999 0 2.57a1.484 1.484 0 00-.543 2.027l1.516 2.626c.41.71 1.318.953 2.028.543A1.484 1.484 0 019 19.766c0 .82.664 1.484 1.484 1.484h3.032c.82 0 1.484-.664 1.484-1.484a1.484 1.484 0 012.225-1.285c.71.41 1.617.167 2.027-.543l1.516-2.626c.41-.71.167-1.617-.543-2.027a1.484 1.484 0 010-2.57c.71-.41.953-1.317.543-2.027l-1.516-2.626a1.484 1.484 0 00-2.027-.543 1.483 1.483 0 01-2.225-1.285c0-.82-.664-1.484-1.484-1.484h-3.032c-.82 0-1.484.664-1.484 1.484a1.484 1.484 0 01-2.226 1.285z"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path
                                                d="M15.085 12a3.085 3.085 0 11-6.17 0 3.085 3.085 0 016.17 0z"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        <span x-text="$t('userDropdown.accountSettings')">Account settings</span>
                                    </a>

                                    <!-- Support -->
                                    <a
                                        href="profile.html"
                                        role="menuitem"
                                        tabindex="-1"
                                        class="group/dropdown-menu-item relative flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 outline-hidden transition-colors duration-200 select-none hover:bg-gray-100 hover:text-gray-700 focus:bg-gray-100 focus:text-gray-700 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-gray-300 dark:focus:bg-white/5 dark:focus:text-gray-300">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            class="size-6 text-gray-500 group-hover/dropdown-menu-item:text-gray-700 dark:text-gray-400 dark:group-hover/dropdown-menu-item:text-gray-300">
                                            <path
                                                d="M12 8.67h0"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path
                                                d="M12 11.215v4.224M21.25 12a9.25 9.25 0 11-18.5 0 9.25 9.25 0 0118.5 0z"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        <span x-text="$t('userDropdown.support')">Support</span>
                                    </a>

                                    <!-- Submenu: Language -->
                                    <div
                                        class="relative"
                                        @mouseenter="subOpen = true"
                                        @mouseleave="subOpen = false">
                                        <button
                                            type="button"
                                            x-ref="subTrigger"
                                            id="language-menu-button"
                                            role="menuitem"
                                            aria-haspopup="menu"
                                            :aria-expanded="subOpen.toString()"
                                            aria-controls="language-submenu"
                                            tabindex="-1"
                                            @click="subOpen = !subOpen"
                                            @keydown.right.prevent="openSubmenu()"
                                            @keydown.enter.prevent="openSubmenu()"
                                            class="group/dropdown-menu-sub-trigger relative flex w-full cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 outline-hidden transition-colors duration-200 select-none hover:bg-gray-100 hover:text-gray-700 focus:bg-gray-100 focus:text-gray-700 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-gray-300 dark:focus:bg-white/5 dark:focus:text-gray-300"
                                            :class="{ 'bg-gray-100 dark:bg-white/5': subOpen }">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                class="size-6 text-gray-500 group-hover/dropdown-menu-sub-trigger:text-gray-700 dark:text-gray-400 dark:group-hover/dropdown-menu-sub-trigger:text-gray-300">
                                                <path
                                                    d="M12.001 2.75a9.25 9.25 0 019.25 9.25A9.25 9.25 0 0112 21.25m0-18.5A9.25 9.25 0 002.751 12a9.25 9.25 0 009.25 9.25m0-18.5c2.209 0 4 4.141 4 9.25 0 5.107-1.791 9.25-4 9.25m0-18.5c-2.209 0-3.999 4.141-3.999 9.25 0 5.107 1.79 9.25 3.999 9.25M3.246 9h17.508M3.246 15h17.508"
                                                    stroke="currentColor"
                                                    stroke-width="1.5"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                            <span
                                                class="text-gray-700 dark:text-gray-300"
                                                x-text="$t('userDropdown.language')">Language</span>

                                            <!-- Current Language Badge -->
                                            <span
                                                class="ms-auto me-1 inline-flex h-auto items-center gap-1.5 rounded-md border border-gray-200 bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 dark:border-gray-800 dark:bg-white/3 dark:text-gray-300">
                                                <span
                                                    x-text="$store.i18n && $store.i18n.currentLocale ? $store.i18n.currentLocale.toUpperCase() : 'EN'">EN</span>
                                                <img
                                                    :src="$store.i18n && $store.i18n.currentLang ? $store.i18n.currentLang.flag : '/images/flag/flag-us.svg'"
                                                    :alt="$store.i18n && $store.i18n.currentLang ? $store.i18n.currentLang.name : 'Flag'"
                                                    class="size-3.5 shrink-0 overflow-hidden rounded-full" />
                                            </span>
                                        </button>

                                        <!-- Nested Submenu Content (opens to left of dropdown in LTR, right in RTL) -->
                                        <div
                                            x-cloak
                                            x-show="subOpen"
                                            x-ref="submenu"
                                            id="language-submenu"
                                            role="menu"
                                            aria-orientation="vertical"
                                            aria-labelledby="language-menu-button"
                                            tabindex="-1"
                                            @keydown.tab="open = false; subOpen = false"
                                            @keydown.left.prevent="closeSubmenu()"
                                            @keydown.escape.stop="closeSubmenu()"
                                            @keydown="navigateSub($event)"
                                            x-transition:enter="animate-in fade-in-0 zoom-in-95 duration-100"
                                            x-transition:leave="animate-out fade-out-0 zoom-out-95 fill-mode-forwards duration-75"
                                            class="fixed z-50 flex w-56 flex-col gap-1 rounded-2xl border border-gray-200 bg-white p-2 shadow-theme-lg outline-none dark:border-gray-800 dark:bg-[#1E2635]">
                                            <template
                                                x-for="language in ($store.i18n ? $store.i18n.locales : [])"
                                                :key="language.code">
                                                <button
                                                    type="button"
                                                    role="menuitem"
                                                    tabindex="-1"
                                                    data-submenu-item="true"
                                                    @click.stop="$store.i18n.setLocale(language.code); subOpen = false; closeMenu(true)"
                                                    class="group/dropdown-menu-item relative flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-start text-sm font-medium outline-hidden transition-colors duration-200 select-none hover:bg-gray-100 dark:hover:bg-white/5"
                                                    :class="$store.i18n && $store.i18n.currentLocale === language.code
              ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
              : 'text-gray-700 dark:text-gray-300'">
                                                    <span class="flex items-center gap-2">
                                                        <span
                                                            class="size-1.5 shrink-0 rounded-full transition-opacity"
                                                            :class="$store.i18n && $store.i18n.currentLocale === language.code
                  ? 'bg-brand-500 opacity-100 dark:bg-brand-400'
                  : 'opacity-0'"></span>
                                                        <img
                                                            :src="language.flag"
                                                            :alt="language.name"
                                                            class="size-5 shrink-0 overflow-hidden rounded-full" />
                                                        <span class="truncate" x-text="language.name"></span>
                                                    </span>

                                                    <template x-if="language.badge">
                                                        <span
                                                            class="rounded bg-amber-50 px-1.5 py-0.5 text-xs font-semibold text-amber-600 dark:bg-amber-500/15 dark:text-amber-400"
                                                            x-text="language.badge"></span>
                                                    </template>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <div class="-mx-3 my-1.5 h-px bg-gray-100 dark:bg-gray-700"></div>

                                    <!-- Sign Out (Destructive) -->
                                    <a
                                        href="signin.html"
                                        role="menuitem"
                                        tabindex="-1"
                                        class="group/dropdown-menu-item relative flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-red-500 outline-hidden transition-colors duration-200 select-none hover:bg-red-50 hover:text-red-600 focus:bg-red-50 focus:text-red-600 dark:text-red-400 dark:hover:bg-red-500/10 dark:hover:text-red-400 dark:focus:bg-red-500/10 dark:focus:text-red-400">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            class="size-5 text-red-500 dark:text-red-400">
                                            <path
                                                d="M4 12h7.75M8 8l-3.998 4 3.997 4M9.75 4.996V4.25a1.5 1.5 0 011.5-1.5h6a1.5 1.5 0 011.5 1.5v15.5a1.5 1.5 0 01-1.5 1.5h-6a1.5 1.5 0 01-1.5-1.5V19"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        <span x-text="$t('userDropdown.signOut')">Sign out</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
                <!-- ===== Header End ===== -->
                <div
                    class="mx-auto max-w-(--breakpoint-2xl) p-4 pb-20 md:p-6 md:pb-6">
                    <div class="grid grid-cols-12 gap-4 md:gap-6">
                        <div class="col-span-12 space-y-6 xl:col-span-7">
                            <!-- Ecommerce Metrics Start -->
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
                                <!-- Metric Item Start -->
                                <div
                                    class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-white/90 [&>svg]:size-6">
                                        <svg
                                            class="size-6 text-gray-800 dark:text-white/90"
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none">
                                            <path
                                                d="M14.109 5.104a2.947 2.947 0 11.001 5.39m1.687 2.727c3.802.224 5.024 2.788 5.416 4.47.186.797-.47 1.458-1.289 1.458H17.59m-5.839-11.35a2.947 2.947 0 11-5.894 0 2.947 2.947 0 015.894 0zM8.75 13.205c4.234 0 5.554 2.726 5.964 4.486.186.797-.47 1.458-1.29 1.458H4.076c-.818 0-1.475-.662-1.29-1.458.411-1.76 1.73-4.486 5.964-4.486z"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>

                                    <div class="mt-5 flex items-end justify-between">
                                        <div>
                                            <span
                                                class="text-sm text-gray-500 dark:text-gray-400">
                                                Penyewa
                                            </span>
                                            <h4
                                                class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">
                                                3,782
                                            </h4>
                                        </div>
                                        <span
                                            class="inline-flex h-6 w-fit shrink-0 items-center justify-center gap-1 rounded-lg bg-green-50 px-2.5 py-0.5 text-sm font-medium whitespace-nowrap text-green-600 transition-colors select-none [text-shadow:0_4px_4px_var(--color-green-200)] dark:bg-green-500/15 dark:text-green-500 dark:[text-shadow:0_4px_4px_rgba(18,183,106,0.20)]">
                                            <svg
                                                class="size-3.5 fill-current"
                                                width="13"
                                                height="12"
                                                viewBox="0 0 13 12"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M6.065 1.624a.748.748 0 01.558-.25h.001c.192 0 .384.073.531.22l3 2.998a.75.75 0 11-1.06 1.06l-1.722-1.72v6.193a.75.75 0 01-1.5 0v-6.19L4.155 5.654a.75.75 0 01-1.06-1.061l2.97-2.968z"
                                                    fill="currentColor" />
                                            </svg>
                                            11.01%
                                        </span>
                                    </div>
                                </div>
                                <!-- Metric Item End -->

                                <!-- Metric Item Start -->
                                <div
                                    class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-white/90 [&>svg]:size-6">
                                        <svg
                                            class="size-6 text-gray-800 dark:text-white/90"
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                            fill="none">
                                            <path
                                                d="M12 21.072V11.029m0 0c-.23 0-.46-.053-.67-.159m.67.159c.23 0 .46-.053.671-.159m0 0a1.5 1.5 0 01-1.341 0m1.341 0l7.55-3.774M11.33 10.87L3.78 7.096m16.441 0a1.499 1.499 0 00-.592-.533L12.67 3.084a1.5 1.5 0 00-1.341 0L4.372 6.563c-.247.123-.45.309-.592.533m16.441 0a1.5 1.5 0 01.237.808v8.19a1.5 1.5 0 01-.83 1.341l-6.957 3.479a1.5 1.5 0 01-1.341 0l-6.958-3.479a1.5 1.5 0 01-.829-1.342V7.904c0-.292.085-.571.237-.808"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <div class="mt-5 flex items-end justify-between">
                                        <div>
                                            <span
                                                class="text-sm text-gray-500 dark:text-gray-400"
                                                x-text="$t('ecommerce.metrics.orders')">
                                                Orders
                                            </span>
                                            <h4
                                                class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">
                                                5,359
                                            </h4>
                                        </div>

                                        <span
                                            class="inline-flex h-6 w-fit shrink-0 items-center justify-center gap-1 rounded-lg bg-red-50 px-2.5 py-0.5 text-sm font-medium whitespace-nowrap text-red-600 transition-colors select-none [text-shadow:0_4px_4px_var(--color-red-200)] dark:bg-red-500/15 dark:text-red-500 dark:[text-shadow:0_4px_4px_rgba(240,68,56,0.20)]">
                                            <svg
                                                class="size-3.5 fill-current text-red-500"
                                                width="12"
                                                height="12"
                                                viewBox="0 0 12 12"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M5.315 10.376c.137.153.336.25.558.25h.001a.748.748 0 00.531-.22l3-2.998a.75.75 0 10-1.06-1.06l-1.722 1.72V1.875a.75.75 0 10-1.5 0v6.19L3.405 6.346a.75.75 0 00-1.06 1.061l2.97 2.968z"
                                                    fill="currentColor" />
                                            </svg>
                                            9.05%
                                        </span>
                                    </div>
                                </div>
                                <!-- Metric Item End -->
                            </div>
                            <!-- Ecommerce Metrics End -->

                            <!-- Monthly Sales Chart Start -->
                            <div
                                class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-5 sm:px-6 sm:pt-6 sm:pb-5 dark:border-gray-800 dark:bg-white/3">
                                <div class="flex items-center justify-between">
                                    <h3
                                        class="text-lg font-semibold text-gray-800 dark:text-white/90"
                                        x-text="$t('ecommerce.monthlySales.title')">
                                        Monthly Sales
                                    </h3>
                                    <div
                                        x-data="dropdown({ placement: 'bottom-end' })"
                                        @click.outside="open = false"
                                        @keydown.escape.window="open = false"
                                        class="relative h-fit">
                                        <button
                                            x-ref="trigger"
                                            type="button"
                                            @click="toggle"
                                            class="inline-flex size-8 shrink-0 items-center justify-center rounded-[10px] border-none bg-transparent text-gray-700 transition-all outline-none select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white"
                                            :class="open ? 'bg-gray-50 text-gray-800 dark:bg-gray-700/50 dark:text-white' : ''"
                                            aria-haspopup="true"
                                            :aria-expanded="open">
                                            <svg
                                                class="size-5"
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="1" />
                                                <circle cx="19" cy="12" r="1" />
                                                <circle cx="5" cy="12" r="1" />
                                            </svg>
                                        </button>
                                        <div
                                            x-ref="dropdown"
                                            x-cloak
                                            x-show="open"
                                            x-transition:enter="animate-in fade-in-0 zoom-in-95 duration-100"
                                            x-transition:leave="animate-out fade-out-0 zoom-out-95 fill-mode-forwards duration-75"
                                            class="fixed z-40 w-40 space-y-1 rounded-2xl border border-gray-200 bg-white p-2 shadow-theme-lg outline-none dark:border-gray-800 dark:bg-[#1E2635]">
                                            <button
                                                type="button"
                                                @click="open = false"
                                                class="text-theme-xs flex w-full rounded-lg px-3 py-2 text-left font-normal text-gray-500 hover:bg-gray-100 hover:text-gray-700 rtl:text-right dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                                                x-text="$t('common.viewMore')">
                                                View More
                                            </button>
                                            <button
                                                type="button"
                                                @click="open = false"
                                                class="text-theme-xs flex w-full rounded-lg px-3 py-2 text-left font-normal text-red-500 hover:bg-red-50 hover:text-red-600 rtl:text-right dark:text-red-400 dark:hover:bg-red-500/10 dark:hover:text-red-300"
                                                x-text="$t('common.delete')">
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="custom-scrollbar max-w-full overflow-x-auto">
                                    <div id="monthlySalesChart" class="min-w-162.5 xl:min-w-full"></div>
                                </div>
                            </div>
                            <!-- Monthly Sales Chart End -->
                        </div>

                        <div class="col-span-12 xl:col-span-5">
                            <!-- Monthly Target Start -->
                            <div
                                class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-white/3">
                                <div
                                    class="shadow-default flex flex-1 flex-col justify-between rounded-2xl bg-white px-5 pt-5 pb-5 sm:px-6 sm:pt-6 sm:pb-11 dark:bg-gray-900">
                                    <div class="flex justify-between">
                                        <div>
                                            <h3
                                                class="text-lg font-semibold text-gray-800 dark:text-white/90"
                                                x-text="$t('ecommerce.monthlyTarget.title')">
                                                Monthly Target
                                            </h3>
                                            <p
                                                class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400"
                                                x-text="$t('ecommerce.monthlyTarget.subtitle')">
                                                Target you’ve set for each month
                                            </p>
                                        </div>

                                        <div
                                            x-data="dropdown({ placement: 'bottom-end' })"
                                            @click.outside="open = false"
                                            @keydown.escape.window="open = false"
                                            class="relative h-fit">
                                            <button
                                                x-ref="trigger"
                                                type="button"
                                                @click="toggle"
                                                class="inline-flex size-8 shrink-0 items-center justify-center rounded-[10px] border-none bg-transparent text-gray-700 transition-all outline-none select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white"
                                                :class="open ? 'bg-gray-50 text-gray-800 dark:bg-gray-700/50 dark:text-white' : ''"
                                                aria-haspopup="true"
                                                :aria-expanded="open">
                                                <svg
                                                    class="size-5"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="24"
                                                    height="24"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="19" cy="12" r="1" />
                                                    <circle cx="5" cy="12" r="1" />
                                                </svg>
                                            </button>
                                            <div
                                                x-ref="dropdown"
                                                x-cloak
                                                x-show="open"
                                                x-transition:enter="animate-in fade-in-0 zoom-in-95 duration-100"
                                                x-transition:leave="animate-out fade-out-0 zoom-out-95 fill-mode-forwards duration-75"
                                                class="fixed z-40 w-40 space-y-1 rounded-2xl border border-gray-200 bg-white p-2 shadow-theme-lg outline-none dark:border-gray-800 dark:bg-[#1E2635]">
                                                <button
                                                    type="button"
                                                    @click="open = false"
                                                    class="text-theme-xs flex w-full rounded-lg px-3 py-2 text-left font-normal text-gray-500 hover:bg-gray-100 hover:text-gray-700 rtl:text-right dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                                                    x-text="$t('common.viewMore')">
                                                    View More
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="open = false"
                                                    class="text-theme-xs flex w-full rounded-lg px-3 py-2 text-left font-normal text-red-500 hover:bg-red-50 hover:text-red-600 rtl:text-right dark:text-red-400 dark:hover:bg-red-500/10 dark:hover:text-red-300"
                                                    x-text="$t('common.delete')">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="relative">
                                            <div class="max-h-45 overflow-hidden">
                                                <div
                                                    id="monthlyTargetChart"
                                                    class="h-full [&_.apexcharts-datalabels-group]:translate-y-0! [&_.apexcharts-datalabels-group_.apexcharts-text]:fill-gray-800! [&_.apexcharts-datalabels-group_.apexcharts-text]:font-semibold! dark:[&_.apexcharts-datalabels-group_.apexcharts-text]:fill-white/90!"></div>
                                            </div>

                                            <span
                                                class="absolute bottom-2.5 left-1/2 -translate-x-1/2 rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-500">
                                                +10%
                                            </span>
                                        </div>
                                        <p
                                            class="mx-auto mt-4.5 w-full max-w-95 text-center text-sm text-gray-500 sm:text-base dark:text-gray-400"
                                            x-text="$t('ecommerce.monthlyTarget.earned', { amount: '$3287' })">
                                            You earn $3287 today, it's higher than last month. Keep up your good work!
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-center gap-5 px-6 py-3.5 sm:gap-8 sm:py-5">
                                    <div>
                                        <p
                                            class="mb-1 text-center text-xs text-gray-500 sm:text-sm dark:text-gray-400"
                                            x-text="$t('ecommerce.monthlyTarget.target')">
                                            Target
                                        </p>
                                        <p
                                            class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 sm:text-lg dark:text-white/90">
                                            $20K
                                            <svg
                                                class="text-red-500"
                                                width="12"
                                                height="12"
                                                viewBox="0 0 12 12"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M5.315 10.376c.137.153.336.25.558.25h.001a.748.748 0 00.531-.22l3-2.998a.75.75 0 10-1.06-1.06l-1.722 1.72V1.875a.75.75 0 10-1.5 0v6.19L3.405 6.346a.75.75 0 00-1.06 1.061l2.97 2.968z"
                                                    fill="currentColor" />
                                            </svg>
                                        </p>
                                    </div>

                                    <div class="h-7 w-px bg-gray-200 dark:bg-gray-800"></div>

                                    <div>
                                        <p
                                            class="mb-1 text-center text-xs text-gray-500 sm:text-sm dark:text-gray-400"
                                            x-text="$t('ecommerce.monthlyTarget.revenue')">
                                            Revenue
                                        </p>
                                        <p
                                            class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 sm:text-lg dark:text-white/90">
                                            $70K
                                            <svg
                                                class="text-green-500"
                                                width="13"
                                                height="12"
                                                viewBox="0 0 13 12"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M6.065 1.624a.748.748 0 01.558-.25h.001c.192 0 .384.073.531.22l3 2.998a.75.75 0 11-1.06 1.06l-1.722-1.72v6.193a.75.75 0 01-1.5 0v-6.19L4.155 5.654a.75.75 0 01-1.06-1.061l2.97-2.968z"
                                                    fill="currentColor" />
                                            </svg>
                                        </p>
                                    </div>

                                    <div class="h-7 w-px bg-gray-200 dark:bg-gray-800"></div>

                                    <div>
                                        <p
                                            class="mb-1 text-center text-xs text-gray-500 sm:text-sm dark:text-gray-400"
                                            x-text="$t('ecommerce.monthlyTarget.today')">
                                            Today
                                        </p>
                                        <p
                                            class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 sm:text-lg dark:text-white/90">
                                            $30K
                                            <svg
                                                class="text-green-500"
                                                width="13"
                                                height="12"
                                                viewBox="0 0 13 12"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M6.065 1.624a.748.748 0 01.558-.25h.001c.192 0 .384.073.531.22l3 2.998a.75.75 0 11-1.06 1.06l-1.722-1.72v6.193a.75.75 0 01-1.5 0v-6.19L4.155 5.654a.75.75 0 01-1.06-1.061l2.97-2.968z"
                                                    fill="currentColor" />
                                            </svg>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- Monthly Target End -->
                        </div>

                        <div class="col-span-12 xl:col-span-5">
                            <!-- Demographic Card Start -->
                            <div>
                                <div
                                    class="h-full rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/3">
                                    <div class="flex justify-between">
                                        <div>
                                            <h3
                                                class="text-lg font-semibold text-gray-800 dark:text-white/90"
                                                x-text="$t('ecommerce.demographic.title')">
                                                Customers Demographic
                                            </h3>
                                            <p
                                                class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400"
                                                x-text="$t('ecommerce.demographic.subtitle')">
                                                Number of customer based on country
                                            </p>
                                        </div>

                                        <div
                                            x-data="dropdown({ placement: 'bottom-end' })"
                                            @click.outside="open = false"
                                            @keydown.escape.window="open = false"
                                            class="relative h-fit">
                                            <button
                                                x-ref="trigger"
                                                type="button"
                                                @click="toggle"
                                                class="inline-flex size-8 shrink-0 items-center justify-center rounded-[10px] border-none bg-transparent text-gray-700 transition-all outline-none select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white"
                                                :class="open ? 'bg-gray-50 text-gray-800 dark:bg-gray-700/50 dark:text-white' : ''"
                                                aria-haspopup="true"
                                                :aria-expanded="open">
                                                <svg
                                                    class="size-5"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="24"
                                                    height="24"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="19" cy="12" r="1" />
                                                    <circle cx="5" cy="12" r="1" />
                                                </svg>
                                            </button>
                                            <div
                                                x-ref="dropdown"
                                                x-cloak
                                                x-show="open"
                                                x-transition:enter="animate-in fade-in-0 zoom-in-95 duration-100"
                                                x-transition:leave="animate-out fade-out-0 zoom-out-95 fill-mode-forwards duration-75"
                                                class="fixed z-40 w-40 space-y-1 rounded-2xl border border-gray-200 bg-white p-2 shadow-theme-lg outline-none dark:border-gray-800 dark:bg-[#1E2635]">
                                                <button
                                                    type="button"
                                                    @click="open = false"
                                                    class="text-theme-xs flex w-full rounded-lg px-3 py-2 text-left font-normal text-gray-500 hover:bg-gray-100 hover:text-gray-700 rtl:text-right dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                                                    x-text="$t('common.viewMore')">
                                                    View More
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="open = false"
                                                    class="text-theme-xs flex w-full rounded-lg px-3 py-2 text-left font-normal text-red-500 hover:bg-red-50 hover:text-red-600 rtl:text-right dark:text-red-400 dark:hover:bg-red-500/10 dark:hover:text-red-300"
                                                    x-text="$t('common.delete')">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="my-6 overflow-hidden rounded-2xl border border-gray-200 bg-gray-50 px-4 py-6 sm:px-6 dark:border-gray-800 dark:bg-gray-900">
                                        <div
                                            id="mapOne"
                                            class="mapOne map-btn -mx-4 -my-6 h-53 w-63 2xsm:w-76.75 xsm:w-89.5 sm:-mx-6 md:w-167 lg:w-158.5 xl:w-98.25 2xl:w-138.5"></div>
                                    </div>

                                    <div class="flex flex-col gap-5">
                                        <!-- USA -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="relative size-8 shrink-0 overflow-hidden rounded-lg">
                                                    <img
                                                        src="./images/flag/usa.png"
                                                        alt="usa"
                                                        class="h-8 w-8 object-cover" />
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-sm font-semibold text-gray-800 dark:text-white/90"
                                                        x-text="$t('ecommerce.demographic.usa')">
                                                        USA
                                                    </p>
                                                    <span
                                                        class="block text-xs font-normal text-gray-500 dark:text-gray-400"
                                                        x-text="$t('ecommerce.demographic.customers', { count: '2,379' })">
                                                        2,379 Customers
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-center">
                                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">40.99%</p>
                                            </div>
                                        </div>

                                        <!-- France -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="relative size-8 shrink-0 overflow-hidden rounded-lg">
                                                    <img
                                                        src="./images/flag/france.png"
                                                        alt="france"
                                                        class="h-8 w-8 object-cover" />
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-sm font-semibold text-gray-800 dark:text-white/90"
                                                        x-text="$t('ecommerce.demographic.france')">
                                                        France
                                                    </p>
                                                    <span
                                                        class="block text-xs font-normal text-gray-500 dark:text-gray-400"
                                                        x-text="$t('ecommerce.demographic.customers', { count: '589' })">
                                                        589 Customers
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-center">
                                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">59.01%</p>
                                            </div>
                                        </div>

                                        <!-- Yemen -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="relative size-8 shrink-0 overflow-hidden rounded-lg">
                                                    <img
                                                        src="./images/flag/yemen.png"
                                                        alt="yemen"
                                                        class="h-8 w-8 object-cover" />
                                                </div>
                                                <div>
                                                    <p
                                                        class="text-sm font-semibold text-gray-800 dark:text-white/90"
                                                        x-text="$t('ecommerce.demographic.yemen')">
                                                        Yemen
                                                    </p>
                                                    <span
                                                        class="block text-xs font-normal text-gray-500 dark:text-gray-400"
                                                        x-text="$t('ecommerce.demographic.customers', { count: '412' })">
                                                        412 Customers
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-center">
                                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">32.40%</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Demographic Card End -->
                        </div>

                        <div class="col-span-12 xl:col-span-7">
                            <!-- laporan tagihan Start -->
                            <div
                                class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 pt-4 pb-3 sm:px-6 dark:border-gray-800 dark:bg-white/3">
                                <div
                                    class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <h3
                                            class="text-lg font-semibold text-gray-800 dark:text-white/90">
                                            laporan tagihan
                                        </h3>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button
                                            type="button"
                                            class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-gray-300 bg-transparent px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs transition-all outline-none select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px disabled:pointer-events-none disabled:border-gray-200 disabled:bg-white disabled:text-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white dark:disabled:border-gray-800 dark:disabled:bg-gray-900 dark:disabled:text-gray-600">
                                            <svg
                                                class="size-5"
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="20"
                                                height="20"
                                                viewBox="0 0 20 20"
                                                fill="none">
                                                <path
                                                    d="M14.653 5.905a2.57 2.57 0 00-5.141 0m5.141 0a2.57 2.57 0 01-5.141 0m5.141 0h3.055m-8.196 0h-7.22m3.055 8.192a2.57 2.57 0 015.141 0m-5.141 0a2.57 2.57 0 005.141 0m-5.141 0H2.292m8.196 0h7.22"
                                                    stroke="currentColor"
                                                    stroke-width="1.5"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            <span x-text="$t('common.filter')">Filter</span>
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-gray-300 bg-transparent px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs transition-all outline-none select-none hover:bg-gray-50 hover:text-gray-800 focus-visible:ring-3 focus-visible:ring-gray-300/50 focus-visible:outline-hidden active:translate-y-px disabled:pointer-events-none disabled:border-gray-200 disabled:bg-white disabled:text-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50 dark:hover:text-white dark:disabled:border-gray-800 dark:disabled:bg-gray-900 dark:disabled:text-gray-600">
                                            <span x-text="$t('common.seeAll')">See all</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="max-w-full overflow-x-auto">
                                    <table class="min-w-full">
                                        <thead class="border-y border-gray-100 dark:border-gray-800">
                                            <tr>
                                                <th
                                                    class="py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.products')">
                                                    Products
                                                </th>
                                                <th
                                                    class="py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.category')">
                                                    Category
                                                </th>
                                                <th
                                                    class="py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.price')">
                                                    Price
                                                </th>
                                                <th
                                                    class="py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.status')">
                                                    Status
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                            <!-- Order 1 -->
                                            <tr>
                                                <td class="py-3">
                                                    <div class="flex items-center gap-3">
                                                        <div class="h-12.5 w-12.5 overflow-hidden rounded-md">
                                                            <img
                                                                src="./images/product/product-01.jpg"
                                                                class="h-12.5 w-12.5 object-cover"
                                                                alt="MacBook Pro 13”" />
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                                MacBook Pro 13”
                                                            </p>
                                                            <span
                                                                class="text-xs text-gray-500 dark:text-gray-400"
                                                                x-text="$t('ecommerce.recentOrders.variants', { count: 2 })">
                                                                2 Variants
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="py-3 text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.categories.laptop')">
                                                    Laptop
                                                </td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">$2399.00</td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">
                                                    <span
                                                        class="inline-flex h-5.5 w-fit shrink-0 items-center justify-center gap-1 rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium whitespace-nowrap text-green-600 transition-colors select-none [text-shadow:0_4px_4px_var(--color-green-200)] dark:bg-green-500/15 dark:text-green-500 dark:[text-shadow:0_4px_4px_rgba(18,183,106,0.20)]"
                                                        x-text="$t('ecommerce.recentOrders.statuses.delivered')">
                                                        Delivered
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Order 2 -->
                                            <tr>
                                                <td class="py-3">
                                                    <div class="flex items-center gap-3">
                                                        <div class="h-12.5 w-12.5 overflow-hidden rounded-md">
                                                            <img
                                                                src="./images/product/product-02.jpg"
                                                                class="h-12.5 w-12.5 object-cover"
                                                                alt="Apple Watch Ultra" />
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                                Apple Watch Ultra
                                                            </p>
                                                            <span
                                                                class="text-xs text-gray-500 dark:text-gray-400"
                                                                x-text="$t('ecommerce.recentOrders.variants', { count: 1 })">
                                                                1 Variant
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="py-3 text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.categories.watch')">
                                                    Watch
                                                </td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">$879.00</td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">
                                                    <span
                                                        class="inline-flex h-5.5 w-fit shrink-0 items-center justify-center gap-1 rounded-lg bg-amber-50 px-2 py-0.5 text-xs font-medium whitespace-nowrap text-amber-600 transition-colors select-none [text-shadow:0_4px_4px_rgba(254,223,137,0.60)] dark:bg-amber-500/15 dark:text-orange-400 dark:[text-shadow:0_4px_4px_rgba(247,144,9,0.20)]"
                                                        x-text="$t('ecommerce.recentOrders.statuses.pending')">
                                                        Pending
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Order 3 -->
                                            <tr>
                                                <td class="py-3">
                                                    <div class="flex items-center gap-3">
                                                        <div class="h-12.5 w-12.5 overflow-hidden rounded-md">
                                                            <img
                                                                src="./images/product/product-03.jpg"
                                                                class="h-12.5 w-12.5 object-cover"
                                                                alt="iPhone 15 Pro Max" />
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                                iPhone 15 Pro Max
                                                            </p>
                                                            <span
                                                                class="text-xs text-gray-500 dark:text-gray-400"
                                                                x-text="$t('ecommerce.recentOrders.variants', { count: 2 })">
                                                                2 Variants
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="py-3 text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.categories.smartphone')">
                                                    SmartPhone
                                                </td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">$1869.00</td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">
                                                    <span
                                                        class="inline-flex h-5.5 w-fit shrink-0 items-center justify-center gap-1 rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium whitespace-nowrap text-green-600 transition-colors select-none [text-shadow:0_4px_4px_var(--color-green-200)] dark:bg-green-500/15 dark:text-green-500 dark:[text-shadow:0_4px_4px_rgba(18,183,106,0.20)]"
                                                        x-text="$t('ecommerce.recentOrders.statuses.delivered')">
                                                        Delivered
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Order 4 -->
                                            <tr>
                                                <td class="py-3">
                                                    <div class="flex items-center gap-3">
                                                        <div class="h-12.5 w-12.5 overflow-hidden rounded-md">
                                                            <img
                                                                src="./images/product/product-04.jpg"
                                                                class="h-12.5 w-12.5 object-cover"
                                                                alt="iPad Pro 3rd Gen" />
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                                iPad Pro 3rd Gen
                                                            </p>
                                                            <span
                                                                class="text-xs text-gray-500 dark:text-gray-400"
                                                                x-text="$t('ecommerce.recentOrders.variants', { count: 2 })">
                                                                2 Variants
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="py-3 text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.categories.electronics')">
                                                    Electronics
                                                </td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">$1699.00</td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">
                                                    <span
                                                        class="inline-flex h-5.5 w-fit shrink-0 items-center justify-center gap-1 rounded-lg bg-red-50 px-2 py-0.5 text-xs font-medium whitespace-nowrap text-red-600 transition-colors select-none [text-shadow:0_4px_4px_var(--color-red-200)] dark:bg-red-500/15 dark:text-red-500 dark:[text-shadow:0_4px_4px_rgba(240,68,56,0.20)]"
                                                        x-text="$t('ecommerce.recentOrders.statuses.canceled')">
                                                        Canceled
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Order 5 -->
                                            <tr>
                                                <td class="py-3">
                                                    <div class="flex items-center gap-3">
                                                        <div class="h-12.5 w-12.5 overflow-hidden rounded-md">
                                                            <img
                                                                src="./images/product/product-05.jpg"
                                                                class="h-12.5 w-12.5 object-cover"
                                                                alt="AirPods Pro 2nd Gen" />
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                                AirPods Pro 2nd Gen
                                                            </p>
                                                            <span
                                                                class="text-xs text-gray-500 dark:text-gray-400"
                                                                x-text="$t('ecommerce.recentOrders.variants', { count: 1 })">
                                                                1 Variant
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="py-3 text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="$t('ecommerce.recentOrders.categories.accessories')">
                                                    Accessories
                                                </td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">$240.00</td>
                                                <td class="py-3 text-sm text-gray-500 dark:text-gray-400">
                                                    <span
                                                        class="inline-flex h-5.5 w-fit shrink-0 items-center justify-center gap-1 rounded-lg bg-green-50 px-2 py-0.5 text-xs font-medium whitespace-nowrap text-green-600 transition-colors select-none [text-shadow:0_4px_4px_var(--color-green-200)] dark:bg-green-500/15 dark:text-green-500 dark:[text-shadow:0_4px_4px_rgba(18,183,106,0.20)]"
                                                        x-text="$t('ecommerce.recentOrders.statuses.delivered')">
                                                        Delivered
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- laporan tagihan End -->
                        </div>
                    </div>
                </div>
            </main>
            <!-- ===== Main Content End ===== -->
        </div>
        <!-- ===== Content Area End ===== -->
    </div>
    <!-- ===== Page Wrapper End ===== -->
    <script defer src="assets/js/bundle.js"></script>
</body>

</html>