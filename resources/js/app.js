import '@fontsource/ubuntu/400.css';
import '@fontsource/ubuntu/500.css';
import '@fontsource/ubuntu/700.css';
import '@tabler/icons-webfont/dist/tabler-icons.min.css';
import $ from 'jquery';
import * as bootstrap from 'bootstrap';
import { AppShell } from './modules/app-shell';

/**
 * Mengekspos library inti yang dibutuhkan modul jQuery dan komponen Bootstrap.
 */
window.$ = window.jQuery = $;
window.bootstrap = bootstrap;

$(function () {
    AppShell.init();
});
