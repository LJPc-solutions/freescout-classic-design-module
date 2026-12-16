/**
 * LJPc classic design module.
 *
 * FreeScout 1.8.255 puts the notifications bell after the search box in the top bar,
 * and main.js moves it back there whenever the window is resized. The module hides
 * the search box, so the bell goes back to the front of the right-hand menu, where
 * FreeScout 1.8.254 had it. Below 768px FreeScout keeps the bell in the header,
 * that part is left alone.
 *
 * Below the conversation list 1.8.255 separates the totals with a middle dot,
 * 1.8.254 used a vertical bar. The list is loaded again over AJAX when you page,
 * sort or switch folders, so this runs after every AJAX request as well.
 *
 * Empty Trash and Delete All: the module hides the sidebar button of 1.8.255 and shows
 * the one in the heading of the list. main.js binds its click handler once, when the
 * page loads, and paging or sorting replaces the list including that heading. A button
 * in the heading without a handler of its own passes the click on to the hidden sidebar
 * button, which keeps its handler.
 *
 * The leading semicolon keeps this file apart from the file before it in the combined script.
 */
;(function ($) {
    'use strict';

    if (typeof $ === 'undefined') {
        return;
    }

    var DOT_SEPARATOR = ' · ';
    var BAR_SEPARATOR = ' | ';
    var HEADING_BUTTON = '.table-conversations .conv-table-action.mailbox-empty-folder';
    var SIDEBAR_BUTTON = '.sidebar-buttons .folder-clear-action.mailbox-empty-folder';

    function putBellFirst() {
        if ($(window).width() < 768) {
            return;
        }
        var $menu = $('.navbar-right:first');
        var $bell = $menu.children('.web-notifications:first');
        if ($bell.length && $menu.children(':first')[0] !== $bell[0]) {
            $bell.prependTo($menu);
        }
    }

    function restoreTotalsSeparators() {
        $('td.conv-totals').each(function () {
            $(this).contents().each(function () {
                if (this.nodeType === 3 && this.nodeValue.indexOf(DOT_SEPARATOR) !== -1) {
                    this.nodeValue = this.nodeValue.split(DOT_SEPARATOR).join(BAR_SEPARATOR);
                }
            });
        });
    }

    function hasOwnClickHandler(element) {
        var events = $._data(element, 'events');
        return !!(events && events.click && events.click.length);
    }

    $(function () {
        if (!$('body').hasClass('classic-design')) {
            return;
        }
        putBellFirst();
        // Bound after the resize handler of main.js, so this runs after it.
        $(window).on('resize', putBellFirst);

        restoreTotalsSeparators();
        $(document).ajaxComplete(restoreTotalsSeparators);

        $(document).on('click', HEADING_BUTTON, function (e) {
            if (hasOwnClickHandler(this)) {
                return;
            }
            var $sidebarButton = $(SIDEBAR_BUTTON).first();
            if ($sidebarButton.length) {
                e.preventDefault();
                $sidebarButton.trigger('click');
            }
        });
    });
})(window.jQuery);
