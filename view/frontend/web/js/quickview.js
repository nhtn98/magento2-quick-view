/**
 * Magemagic_QuickView
 */
define([
    'jquery',
    'Magento_Ui/js/modal/modal',
    'Magento_Customer/js/customer-data',
    'mage/translate'
], function ($, modal, customerData, $t) {
    'use strict';

    var EYE_SVG = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"' +
        ' stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' +
        '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>';

    return function (config) {
        var ajaxUrl = config.url,
            buttonText = config.buttonText || $t('Quick View'),
            display = config.display || 'icon',
            $content = null,
            built = false;

        /**
         * Lazily create a single reusable modal.
         */
        function ensureModal() {
            if (built) {
                return;
            }
            $content = $('<div class="magemagic-qv-modal-content" aria-live="polite"></div>');
            $('body').append($content);
            modal({
                type: 'popup',
                modalClass: 'magemagic-qv-modal',
                responsive: true,
                clickableOverlay: true,
                buttons: []
            }, $content);
            bindCartSubmit();
            built = true;
        }

        /**
         * Load a product into the modal and open it.
         */
        function openFor(productId) {
            ensureModal();
            $content.html('<div class="magemagic-qv-loading">' + $t('Loading...') + '</div>');
            $content.modal('openModal');

            $.ajax({
                url: ajaxUrl,
                data: {id: productId},
                method: 'GET',
                cache: false
            }).done(function (html) {
                $content.html(
                    $.trim(html) || '<div class="magemagic-qv-empty">' + $t('Product not available.') + '</div>'
                );
            }).fail(function () {
                $content.html('<div class="magemagic-qv-empty">' + $t('Could not load the product.') + '</div>');
            });
        }

        /**
         * Ajax add to cart from inside the modal; updates the mini cart.
         */
        function bindCartSubmit() {
            $content.on('submit', 'form.magemagic-qv-cart[data-magemagic-qv-ajax]', function (e) {
                e.preventDefault();

                var $form = $(this),
                    $button = $form.find('.magemagic-qv-add'),
                    $message = $form.siblings('.magemagic-qv-message');

                $button.prop('disabled', true).addClass('is-loading');
                $message.removeClass('is-success is-error').text('');

                $.ajax({
                    url: $form.attr('action'),
                    data: $form.serialize(),
                    method: 'post',
                    dataType: 'json',
                    cache: false
                }).done(function () {
                    customerData.invalidate(['cart', 'messages']);
                    customerData.reload(['cart', 'messages'], true);
                    $message.addClass('is-success').text($t('Added to your cart.'));
                }).fail(function () {
                    $message.addClass('is-error').text($t('Could not add this product to the cart.'));
                }).always(function () {
                    $button.prop('disabled', false).removeClass('is-loading');
                });
            });
        }

        /**
         * Read the product id from a Luma product item.
         */
        function productIdFrom($item) {
            var $priceBox = $item.find('.price-box[data-product-id]').first();

            if ($priceBox.length) {
                return $priceBox.attr('data-product-id');
            }

            var $input = $item.find('input[name="product"]').first();

            return $input.length ? $input.val() : null;
        }

        /**
         * Build the trigger element for the configured display mode.
         */
        function buildButton(productId) {
            var $btn = $('<button/>', {
                'type': 'button',
                'class': 'magemagic-qv-btn magemagic-qv-btn--' + display,
                'data-product-id': productId,
                'title': buttonText,
                'aria-label': buttonText
            });

            if (display === 'icon' || display === 'icon_text') {
                $btn.append($('<span class="magemagic-qv-btn__icon"/>').html(EYE_SVG));
            }
            if (display === 'text' || display === 'icon_text') {
                $btn.append($('<span class="magemagic-qv-btn__text"/>').text(buttonText));
            }

            return $btn;
        }

        /**
         * Inject the Quick View trigger into each product item that lacks one.
         */
        function addButtons() {
            $('.product-item-info').each(function () {
                var $item = $(this);

                if ($item.find('.magemagic-qv-btn').length) {
                    return;
                }

                var productId = productIdFrom($item);

                if (!productId) {
                    return;
                }

                $item.addClass('magemagic-qv-host').append(buildButton(productId));
            });
        }

        $(document).on('click', '.magemagic-qv-btn', function (e) {
            e.preventDefault();
            var productId = $(this).attr('data-product-id');

            if (productId) {
                openFor(productId);
            }
        });

        addButtons();

        // Re-inject buttons when the list is re-rendered (e.g. ajax layered navigation).
        if (window.MutationObserver) {
            var scheduled = false,
                observer = new MutationObserver(function () {
                    if (scheduled) {
                        return;
                    }
                    scheduled = true;
                    window.setTimeout(function () {
                        scheduled = false;
                        addButtons();
                    }, 200);
                });

            observer.observe(document.body, {childList: true, subtree: true});
        }
    };
});
