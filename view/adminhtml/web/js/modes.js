var require = window.top.require;
require(['jquery'], function($) {
    var $modes = $('.cs_stores_availability_mode');

    function activateMode($mode) {
        $modes.removeClass('active');
        $mode.addClass('active');
    }

    $modes.on('click', function() {
        var $input = $(this).find('input');

        if ($input.prop('disabled')) {
            return;
        }

        $input.prop('checked', true);
        activateMode($(this));
    });

    $modes.find('input').on('change', function() {
        activateMode($(this).closest('.cs_stores_availability_mode'));
    });
});
