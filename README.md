# Magemagic Quick View for Magento 2

Let shoppers preview a product — image, price, short description and **add to cart** —
in a modal popup straight from category and search pages, without leaving the listing.

![Magento](https://img.shields.io/badge/Magento-2.4.x-orange)
![PHP](https://img.shields.io/badge/PHP-8.1%20%7C%208.2%20%7C%208.3-blue)
![License](https://img.shields.io/badge/license-Proprietary-blue)

## Features

- 👁️ **Quick View** trigger on every product in category and search listings —
  an **eye icon in the top-right of the image** by default, or a text button / icon + text
- 🪟 Opens a responsive modal (Magento UI modal) loaded over AJAX
- 🖼️ Shows image, name, price (with strike-through for discounts) and — toggled per field —
  **rating, SKU, stock status, short description and full description**
- 🛒 **Ajax add to cart** from the modal: no page reload, the **mini cart updates** instantly
  (simple / virtual / downloadable products)
- 🔗 Products that need options fall back to a *View Full Details* link
- ⚙️ Admin config: button display & text, show on category / search, and a *Modal Content*
  group to pick exactly which fields appear and whether add-to-cart is ajax
- 🏬 Store-view scoped, output escaped via Magento's `Escaper`
- 🪶 No external libraries — uses Magento's bundled jQuery, UI modal and customer-data

## Requirements

| | |
|---|---|
| Magento | 2.4.x (Open Source / Adobe Commerce) |
| PHP | 8.1, 8.2 or 8.3 |

> Built for Luma and standard Magento themes. The button is injected into
> `.product-item-info`, so themes that keep Luma's product-item markup work out of the box.

## Installation

### Option A — Composer

```bash
composer require magemagic/module-quick-view
bin/magento module:enable Magemagic_QuickView
bin/magento setup:upgrade
bin/magento setup:static-content:deploy -f   # production mode only
bin/magento cache:flush
```

### Option B — Manual

1. Copy the module into `app/code/Magemagic/QuickView`.
2. Run:

```bash
bin/magento module:enable Magemagic_QuickView
bin/magento setup:upgrade
bin/magento cache:flush
```

## Configuration

**Admin → Stores → Configuration → Magemagic → Quick View**

**General**

| Setting | Notes |
|---|---|
| Enable Quick View | Master on/off switch |
| Button Display | *Eye icon (top-right of image)* — default — / *Text button (centered)* / *Icon + text* |
| Button Text | Text for the text button; also the tooltip / accessibility label for the icon |
| Show on Category Pages | Toggle on catalog category listings |
| Show on Search Results | Toggle on search result listings |

**Modal Content**

| Setting | Notes |
|---|---|
| Ajax Add to Cart | Add to cart without reloading and update the mini cart (default: Yes) |
| Show Rating | Star rating + review count (default: Yes) |
| Show SKU | Product SKU (default: No) |
| Show Stock Status | In Stock / Out of Stock (default: Yes) |
| Show Short Description | Product short description (default: Yes) |
| Show Full Description | Full description — can be long (default: No) |

## How it works

1. On category/search pages a small block (`Magemagic\QuickView\Block\Init`) outputs a
   `data-mage-init` hook that boots `view/frontend/web/js/quickview.js`.
2. The JS injects a Quick View button into each `.product-item-info` and, on click,
   requests `quickview/product/view?id=<id>`.
3. The controller (`Magemagic\QuickView\Controller\Product\View`) renders the
   `Magemagic\QuickView\Block\Product\View` block (`product/view.phtml`) and returns the
   HTML, which is shown in a Magento UI modal.

Add to cart uses the standard `checkout/cart/add` form, so it works with Magento's
cart rules, MSI and form key out of the box.

## Notes & limitations

- Add to cart from the modal targets **simple, virtual and downloadable** products.
  Configurable/bundle/grouped products show a *View Full Details* link instead (their
  options are better handled on the full product page) — in-modal swatches are a possible
  future enhancement.
- Ajax add to cart posts to `checkout/cart/add` (which returns JSON for XHR requests) and
  refreshes the `cart` and `messages` customer-data sections, so the mini cart stays in sync.
  Turn it off to fall back to a standard form submit.

## License

[Proprietary](LICENSE) — free to download and use under the Magemagic License Agreement; redistribution is not permitted.
