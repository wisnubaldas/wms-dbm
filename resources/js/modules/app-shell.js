import $ from 'jquery';

/**
 * Mengelola interaksi dasar shell Modernize tanpa client-side routing.
 */
const AppShell = (function ($) {
    const DOM = {
        sidebarToggle: '[data-sidebar-toggle]',
        mainWrapper: '#main-wrapper',
        desktopBreakpoint: 1300,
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
     * Mendaftarkan seluruh event shell aplikasi.
     *
     * @returns {void}
     */
    const bindEvents = function () {
        $(document).on('click', DOM.sidebarToggle, toggleSidebar);
        $(window).on('resize', syncSidebar);
        $(document).on('keydown', function (event) {
            if (event.key === 'Escape' && $(DOM.mainWrapper).hasClass('show-sidebar')) {
                $(DOM.mainWrapper).removeClass('show-sidebar');
                $('body').removeClass('sidebar-lock');
                $('[data-sidebar-toggle]').attr('aria-expanded', false);
            }
        });
    };

    return {
        /**
         * Menginisialisasi interaksi shell aplikasi.
         *
         * @returns {void}
         */
        init: function () {
            bindEvents();
        },
    };
})($);

export { AppShell };
