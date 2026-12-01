$(function () {
    // Client-side confirmation for destructive forms.
    $('[data-confirm]').on('click', function (event) {
        if (!window.confirm($(this).data('confirm'))) event.preventDefault();
    });

    // Keep the selected trip dates in a sensible order.
    $('input[name="start_date"]').on('change', function () {
        const start = $(this).val();
        const endInput = $('input[name="end_date"]');
        endInput.attr('min', start);
        if (endInput.val() && endInput.val() < start) endInput.val(start);
    });
});
