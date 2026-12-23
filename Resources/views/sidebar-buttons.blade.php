{{--
    FreeScout 1.8.256 shows New Conversation and Mailbox Settings above the folders. 1.8.254 had them in the bar
    below the folders: settings first, then the buttons of other modules, then New Conversation. This is printed
    right after that bar and moves them back while the page is still being built, so nothing jumps and scripts
    that look for the buttons in .sidebar-buttons find them. On 1.8.255 there is no such group and nothing happens.
--}}
<script{!! \Helper::cspNonceAttr() !!}>
(function () {
    var bars = document.querySelectorAll('.sidebar-buttons');
    var bar = bars[bars.length - 1];
    var group = bar && bar.parentNode.querySelector('.sidebar-new-group');
    if (!group) {
        return;
    }

    function restyle(button) {
        button.classList.remove('btn-primary', 'btn-sm');
        button.classList.add('btn-trans');
    }

    var settings = group.querySelector('.sidebar-new-settings');
    if (settings) {
        var toggle = settings.querySelector('.dropdown-toggle');
        var menu = settings.querySelector('.dropdown-menu');
        var caret = document.createElement('b');
        var clear = bar.querySelector('.folder-clear-action');
        restyle(toggle);
        caret.className = 'caret';
        toggle.appendChild(document.createTextNode(' '));
        toggle.appendChild(caret);
        menu.classList.remove('dropdown-menu-right');
        settings.classList.remove('sidebar-new-settings');
        settings.removeAttribute('data-placement');
        bar.insertBefore(settings, clear ? clear.nextSibling : bar.firstChild);
        bar.classList.add('has-settings');
    }

    var create = group.querySelector('.sidebar-new-conv');
    if (create) {
        restyle(create);
        create.classList.remove('sidebar-new-conv');
        create.removeAttribute('data-placement');
        bar.appendChild(create);
    }

    group.parentNode.removeChild(group);
})();
</script>
