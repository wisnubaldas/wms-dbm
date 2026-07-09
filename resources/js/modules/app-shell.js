import $ from 'jquery';

/**
 * Mengelola interaksi dasar shell Modernize tanpa client-side routing.
 */
const AppShell = (function ($) {
    const DOM = {
        sidebarToggle: '[data-sidebar-toggle]',
        mainWrapper: '#main-wrapper',
        desktopBreakpoint: 1300,
        themeToggle: '#themeToggle',
        htmlElement: 'html'
    };

    /**
     * Membuka atau menutup sidebar pada viewport kecil.
     *
     * @param {Event} event - Event klik dari tombol sidebar.
     * @returns {void}
     */
    const toggleSidebar = function (event) {
        event.preventDefault();
        const isDesktop = window.innerWidth >= DOM.desktopBreakpoint;

        if (isDesktop) {
            const nextType = $('body').attr('data-sidebartype') === 'full' ? 'mini-sidebar' : 'full';
            $('body').attr('data-sidebartype', nextType);
            $('[data-sidebar-toggle]').attr('aria-expanded', nextType === 'full');
            return;
        }

        const isOpen = !$(DOM.mainWrapper).hasClass('show-sidebar');
        $(DOM.mainWrapper).toggleClass('show-sidebar', isOpen);
        $('body').toggleClass('sidebar-lock', isOpen);
        $('[data-sidebar-toggle]').attr('aria-expanded', isOpen);
    };

    const syncSidebar = function () {
        if (window.innerWidth >= DOM.desktopBreakpoint) {
            $(DOM.mainWrapper).removeClass('show-sidebar');
            $('body').removeClass('sidebar-lock');
        }
    };

    /**
     * Memperbarui ikon tema berdasarkan state.
     *
     * @param {string} theme - 'dark' atau 'light'
     * @returns {void}
     */
    const updateThemeIcon = function (theme) {
        const toggleBtn = $(DOM.themeToggle);
        if (!toggleBtn.length) return;
        
        const lightIcon = toggleBtn.find('.light-icon');
        const darkIcon = toggleBtn.find('.dark-icon');
        
        if (theme === 'dark') {
            lightIcon.removeClass('d-none');
            darkIcon.addClass('d-none');
        } else {
            darkIcon.removeClass('d-none');
            lightIcon.addClass('d-none');
        }
    };

    /**
     * Menangani pergantian tema dark/light
     *
     * @param {Event} event - Event klik dari tombol tema
     * @returns {void}
     */
    const toggleTheme = function (event) {
        if (event) event.preventDefault();
        
        const html = $(DOM.htmlElement);
        const currentTheme = html.attr('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        html.attr('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme);
    };

    /**
     * Menginisialisasi tema dari LocalStorage saat dimuat
     *
     * @returns {void}
     */
    const initTheme = function () {
        const html = $(DOM.htmlElement);
        const savedTheme = localStorage.getItem('theme');
        
        if (savedTheme) {
            html.attr('data-bs-theme', savedTheme);
        }
        
        updateThemeIcon(html.attr('data-bs-theme') || 'light');
    };

    /**
     * Mendaftarkan seluruh event shell aplikasi.
     *
     * @returns {void}
     */
    const bindEvents = function () {
        $(document).on('click', DOM.sidebarToggle, toggleSidebar);
        $(document).on('click', DOM.themeToggle, toggleTheme);
        $(window).on('resize', syncSidebar);
        $(document).on('keydown', function (event) {
            if (event.key === 'Escape' && $(DOM.mainWrapper).hasClass('show-sidebar')) {
                $(DOM.mainWrapper).removeClass('show-sidebar');
                $('body').removeClass('sidebar-lock');
                $('[data-sidebar-toggle]').attr('aria-expanded', false);
            }
        });
    };

    const handlePreloader = function () {
        if (document.readyState === 'complete') {
            $('.preloader').fadeOut();
        } else {
            $(window).on('load', function () {
                $('.preloader').fadeOut();
            });
        }
    };

    return {
        /**
         * Menginisialisasi interaksi shell aplikasi.
         *
         * @returns {void}
         */
        init: function () {
            handlePreloader();
            initTheme();
            bindEvents();
        },
    };
})($);

export { AppShell };
