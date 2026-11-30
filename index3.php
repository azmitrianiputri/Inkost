<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>InKost Dashboard</title>
    <link rel="icon" href="../../favicon.ico">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="bg-gray-50 dark:bg-gray-900">
    <!-- ===== Page Wrapper Start ===== -->
    <div class="flex h-screen overflow-hidden">
        <!-- ===== Sidebar Start ===== -->
        <a class="sr-only" href="#main-content">skip to the main content</a>

        <!-- Sidebar Backdrop (Mobile) -->
        <div id="sidebar-backdrop" class="fixed inset-0 z-99 hidden bg-gray-900/50 backdrop-blur-xs xl:hidden" aria-hidden="true"></div>

        <aside id="sidebar" class="sidebar fixed top-0 left-0 z-9999 flex h-screen w-72.5 -translate-x-full flex-col border-r border-gray-200 bg-white px-5 transition-all duration-300 xl:static xl:translate-x-0 rtl:right-0 rtl:left-auto rtl:border-r-0 rtl:border-l dark:border-gray-800 dark:bg-black" aria-label="sidebar navigation">
            <!-- SIDEBAR HEADER -->
            <div id="sidebar-header" class="sidebar-header flex items-center justify-between gap-2 pt-5 pb-8">
                <a href="index.html">
                    <span class="sr-only">homepage</span>
                    <span id="logo-full" class="logo">
                        <img class="h-10 w-37.5 dark:hidden" src="./images/logo/logo.svg" alt="Logo" />
                        <img class="hidden h-10 w-37.5 dark:block" src="./images/logo/logo-dark.svg" alt="Logo" />
                    </span>

                    <img id="logo-icon" class="logo-icon hidden size-8" src="./images/logo/logo-icon.svg" alt="Logo" />
                </a>
            </div>
            <!-- END SIDEBAR HEADER -->

            <div class="no-scrollbar flex flex-1 flex-col overflow-y-auto duration-300 ease-linear">
                <!-- Sidebar Menu -->
                <nav aria-label="sidebar navigation">
                    <!-- Menu Group -->
                    <div>
                        <h3 class="mb-4 text-xs leading-5 text-gray-400 uppercase">
                            <span class="menu-group-title">MENU</span>
                            <svg class="menu-group-icon mx-auto hidden fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"></svg>
                        </h3>

                        <!-- Menu Item Dashboard -->
                        <ul class="mb-6 flex flex-col gap-1">
                            <li>
                                <a href="#" id="menu-dashboard-btn" aria-controls="menu-dashboard" aria-expanded="true"
                                    class="group menu-item menu-item-active">
                                    <svg class="menu-item-icon-active" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z" fill="currentColor" />
                                    </svg>
                                    <span class="menu-item-text">Dashboard</span>
                                </a>
                            </li>

                            <!-- Menu Item Forms -->
                            <li>
                                <a
                                    href="#"
                                    id="menu-forms-btn"
                                    aria-controls="menu-forms"
                                    aria-expanded="false"
                                    class="group menu-item menu-item-inactive">
                                    <svg
                                        class="menu-item-icon-inactive"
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

                                    <span class="menu-item-text">Forms</span>

                                    <svg
                                        class="menu-item-arrow menu-item-arrow-inactive"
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
                                <div id="menu-forms" aria-labelledby="menu-forms-btn" class="hidden">
                                    <ul class="menu-dropdown mt-2 flex flex-col gap-1 pl-9 rtl:pr-9 rtl:pl-0">
                                        <li>
                                            <a
                                                href="#"
                                                data-page="penyewa"
                                                class="group menu-dropdown-item menu-dropdown-item-inactive">
                                                Data Penyewa
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                href="#"
                                                data-page="sewa"
                                                class="group menu-dropdown-item menu-dropdown-item-inactive">
                                                Data Sewa
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                href="#"
                                                data-page="kamarLantai"
                                                class="group menu-dropdown-item menu-dropdown-item-inactive">
                                                Data Kamar dan Lantai
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                href="#"
                                                data-page="fasilitas"
                                                class="group menu-dropdown-item menu-dropdown-item-inactive">
                                                Data Fasilitas
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Dropdown Menu End -->
                            </li>
                        </ul>
                    </div>

                    <!-- Menu Group TRANSACTION -->
                    <div>
                        <h3 class="mb-4 text-xs leading-5 text-gray-400 uppercase">
                            <span class="menu-group-title">TRANSACTION</span>
                            <svg
                                class="menu-group-icon mx-auto hidden fill-current"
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
                            <!-- Tagihan -->
                            <li>
                                <a
                                    href="#"
                                    data-page="tagihan"
                                    class="group menu-item tx-link menu-item-inactive">
                                    <svg
                                        class="menu-item-icon-inactive"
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
                                    <span class="menu-item-text">Tagihan</span>
                                </a>
                            </li>

                            <!-- Pembayaran -->
                            <li>
                                <a
                                    href="#"
                                    data-page="pembayaran"
                                    class="group menu-item tx-link menu-item-inactive">
                                    <svg
                                        class="menu-item-icon-inactive"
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
                                    <span class="menu-item-text">Pembayaran</span>
                                </a>
                            </li>

                            <!-- Pengeluaran -->
                            <li>
                                <a
                                    href="#"
                                    data-page="pengeluaran"
                                    class="group menu-item tx-link menu-item-inactive">
                                    <svg
                                        class="menu-item-icon-inactive"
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
                                    <span class="menu-item-text">Pengeluaran</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- END MENU GROUP TRANSACTION -->

                    <!-- Menu Group JURNAL-->
                    <div>
                        <h3 class="mb-4 text-xs leading-5 text-gray-400 uppercase">
                            <span class="menu-group-title">JURNAL</span>
                            <svg
                                class="menu-group-icon mx-auto hidden fill-current"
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
                            <!-- Data Jurnal -->
                            <li>
                                <a
                                    href="#"
                                    data-page="tagihan"
                                    class="group menu-item tx-link menu-item-inactive">
                                    <svg
                                        class="menu-item-icon-inactive"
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
                                    <span class="menu-item-text">Data Jurnal</span>
                                </a>
                            </li>

                            <!-- Laporan Keuangan -->
                            <li>
                                <a
                                    href="#"
                                    data-page="pembayaran"
                                    class="group menu-item tx-link menu-item-inactive">
                                    <svg
                                        class="menu-item-icon-inactive"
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
                                    <span class="menu-item-text">Laporan Keuangan</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- END MENU GROUP JURNAL -->

                    <!-- Menu Group PROFIL -->
                    <div>
                        <h3 class="mb-4 text-xs leading-5 text-gray-400 uppercase">
                            <span class="menu-group-title">PROFIL</span>
                            <svg
                                class="menu-group-icon mx-auto hidden fill-current"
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
                            <!-- User Profile -->
                            <li>
                                <a
                                    href="#"
                                    data-page="profile"
                                    class="group menu-item tx-link menu-item-inactive">
                                    <svg
                                        class="menu-item-icon-inactive"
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
                                    <span class="menu-item-text">User Profile</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- END MENU GROUP PROFIL -->
                </nav>
                <!-- Sidebar Menu -->
            </div>
        </aside>
        <!-- ===== Sidebar End ===== -->

        <!-- ===== Content Area Start ===== -->
        <div class="relative flex flex-1 flex-col overflow-x-hidden overflow-y-auto">
            <!-- ===== Header Start ===== -->
            <header class="sticky top-0 z-30 flex w-full items-center justify-between border-b border-gray-200 bg-white px-4 py-3 sm:px-6 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center gap-3">
                    <span class="text-base font-semibold text-gray-800 dark:text-white">InKost Dashboard</span>
                </div>

                <!-- Area kanan header -->
                <div class="flex items-center gap-3">
                    <!-- Dark / Light Mode Toggle Button -->
                    <button
                        id="theme-toggle"
                        type="button"
                        aria-label="Toggle Dark and Light Mode"
                        class="inline-flex size-10 shrink-0 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 lg:size-11 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white">
                        <!-- Sun Icon (tampil saat Dark Mode aktif -> klik untuk Light Mode) -->
                        <svg
                            id="icon-sun"
                            class="hidden size-5 dark:block"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2" />
                            <path d="M12 20v2" />
                            <path d="m4.93 4.93 1.41 1.41" />
                            <path d="m17.66 17.66 1.41 1.41" />
                            <path d="M2 12h2" />
                            <path d="M20 12h2" />
                            <path d="m6.34 17.66-1.41 1.41" />
                            <path d="m19.07 4.93-1.41 1.41" />
                        </svg>

                        <!-- Moon Icon (tampil saat Light Mode aktif -> klik untuk Dark Mode) -->
                        <svg
                            id="icon-moon"
                            class="block size-5 dark:hidden"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                        </svg>
                    </button>
                    <span class="me-1 block text-sm font-medium">Admin</span>
                </div>
            </header>
            <!-- ===== Header End ===== -->

            <!-- ===== Main Content Start ===== -->
            <main id="main-content" class="flex-1 p-4 md:p-6">
                <!-- Konten halaman aktif akan tampil di sini -->
            </main>
            <!-- ===== Main Content End ===== -->
        </div>
        <!-- ===== Content Area End ===== -->
    </div>
    <!-- ===== Page Wrapper End ===== -->

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const body = document.body;
            const preloader = document.getElementById("preloader");
            const sidebar = document.getElementById("sidebar");
            const backdrop = document.getElementById("sidebar-backdrop");

            // 1. Dark mode (sama seperti x-init awal)
            const savedDark = JSON.parse(localStorage.getItem("darkMode")) ?? false;
            if (savedDark) {
                body.classList.add("dark", "bg-gray-900");
            }

            // 2. Preloader (sama seperti x-init awal, 500ms)
            setTimeout(() => {
                if (preloader) {
                    preloader.style.opacity = "0";
                    setTimeout(() => preloader.classList.add("hidden"), 300);
                }
            }, 500);

            // 3. Helper toggle dropdown (Dashboard & Forms)
            function setupDropdown(btnId, menuId, defaultOpen = false) {
                const btn = document.getElementById(btnId);
                const menu = document.getElementById(menuId);
                const arrow = btn.querySelector(".menu-item-arrow");
                const icon = btn.querySelector("svg:first-child");

                function setOpen(open) {
                    btn.setAttribute("aria-expanded", String(open));
                    menu.classList.toggle("hidden", !open);

                    if (open) {
                        btn.classList.remove("menu-item-inactive");
                        btn.classList.add("menu-item-active");
                        arrow.classList.remove("menu-item-arrow-inactive");
                        arrow.classList.add("menu-item-arrow-active");
                        if (icon) {
                            icon.classList.remove("menu-item-icon-inactive");
                            icon.classList.add("menu-item-icon-active");
                        }
                    } else {
                        btn.classList.remove("menu-item-active");
                        btn.classList.add("menu-item-inactive");
                        arrow.classList.remove("menu-item-arrow-active");
                        arrow.classList.add("menu-item-arrow-inactive");
                        if (icon) {
                            icon.classList.remove("menu-item-icon-active");
                            icon.classList.add("menu-item-icon-inactive");
                        }
                    }
                }

                setOpen(defaultOpen);

                btn.addEventListener("click", (e) => {
                    e.preventDefault();
                    const isOpen = btn.getAttribute("aria-expanded") === "true";
                    setOpen(!isOpen);
                });
            }

            // setupDropdown("menu-dashboard-btn", "menu-dashboard", true);
            setupDropdown("menu-forms-btn", "menu-forms", false);

            // 4. Dropdown item active state
            const dropdownLinks = document.querySelectorAll("#menu-forms .menu-dropdown-item");
            dropdownLinks.forEach((link) => {
                link.addEventListener("click", (e) => {
                    if (link.getAttribute("href") === "#") e.preventDefault();
                    dropdownLinks.forEach((item) => {
                        item.classList.remove("menu-dropdown-item-active");
                        item.classList.add("menu-dropdown-item-inactive");
                    });
                    link.classList.remove("menu-dropdown-item-inactive");
                    link.classList.add("menu-dropdown-item-active");
                });
            });

            // 5. Transaction menu active state (terpisah tiap item)
            const txLinks = document.querySelectorAll(".tx-link");
            txLinks.forEach((link) => {
                link.addEventListener("click", (e) => {
                    e.preventDefault();
                    txLinks.forEach((item) => {
                        item.classList.remove("menu-item-active");
                        item.classList.add("menu-item-inactive");
                        const svg = item.querySelector("svg");
                        if (svg) {
                            svg.classList.remove("menu-item-icon-active");
                            svg.classList.add("menu-item-icon-inactive");
                        }
                    });

                    link.classList.remove("menu-item-inactive");
                    link.classList.add("menu-item-active");
                    const svg = link.querySelector("svg");
                    if (svg) {
                        svg.classList.remove("menu-item-icon-inactive");
                        svg.classList.add("menu-item-icon-active");
                    }
                });
            });

            // 6. Tutup sidebar di mobile kalau klik backdrop atau luar sidebar
            if (backdrop) {
                backdrop.addEventListener("click", () => {
                    sidebar.classList.add("-translate-x-full");
                    backdrop.classList.add("hidden");
                });
            }

            const themeToggleBtn = document.getElementById('theme-toggle');

            themeToggleBtn.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            });
        });
    </script>
</body>

</html>