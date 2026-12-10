<?php
/**
 * Magemagic_QuickView
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\QuickView\Block\Product;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\Type;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Template;
use Magento\Review\Model\ReviewSummary;
use Magento\Store\Model\ScopeInterface;

/**
 * Renders the product summary shown inside the Quick View modal.
 */
class View extends Template
{
    private const XML_PATH = 'magemagic_quickview/modal/';

    /** @var ProductInterface|null|false */
    private $product = false;

    public function __construct(
        Template\Context $context,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly FormKey $formKey,
        private readonly ReviewSummary $reviewSummary,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Load and cache the requested product.
     */
    public function getProduct(): ?ProductInterface
    {
        if ($this->product === false) {
            $id = (int)$this->getData('product_id');
            try {
                $this->product = $id > 0 ? $this->productRepository->getById($id) : null;
            } catch (NoSuchEntityException $e) {
                $this->product = null;
            }
        }

        return $this->product ?: null;
    }

    public function getProductName(): string
    {
        $product = $this->getProduct();

        return $product ? (string)$product->getName() : '';
    }

    public function getProductUrl(): string
    {
        $product = $this->getProduct();

        return $product ? (string)$product->getProductUrl() : '#';
    }

    /**
     * Full-size base image URL (empty when the product has no image).
     */
    public function getImageUrl(): string
    {
        $product = $this->getProduct();
        if (!$product) {
            return '';
        }

        $image = $product->getImage();
        if (!$image || $image === 'no_selection') {
            return '';
        }

        $mediaUrl = $this->_storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl . 'catalog/product' . $image;
    }

    /* ---------------------------------------------------------------------
     * Optional information (toggled from admin → Quick View → Modal Content)
     * ------------------------------------------------------------------- */

    public function isShowSku(): bool
    {
        return $this->getFlag('show_sku');
    }

    public function getSku(): string
    {
        $product = $this->getProduct();

        return $product ? (string)$product->getSku() : '';
    }

    public function isShowStock(): bool
    {
        return $this->getFlag('show_stock');
    }

    public function isInStock(): bool
    {
        $product = $this->getProduct();

        return $product ? (bool)$product->isAvailable() : false;
    }

    public function isShowRating(): bool
    {
        return $this->getFlag('show_rating');
    }

    /**
     * Rating percentage (0–100), or null when the product has no reviews.
     */
    public function getRatingSummary(): ?int
    {
        $product = $this->getProduct();
        if (!$product) {
            return null;
        }

        if ($product->getRatingSummary() === null) {
            $this->reviewSummary->appendSummaryDataToObject(
                $product,
                (int)$this->_storeManager->getStore()->getId()
            );
        }

        $summary = $product->getRatingSummary();

        return $summary !== null ? (int)$summary : null;
    }

    public function getReviewsCount(): int
    {
        $product = $this->getProduct();

        return $product ? (int)$product->getReviewsCount() : 0;
    }

    public function isShowShortDescription(): bool
    {
        return $this->getFlag('show_short_description');
    }

    public function getShortDescription(): string
    {
        if (!$this->isShowShortDescription()) {
            return '';
        }

        $product = $this->getProduct();

        return $product ? (string)$product->getShortDescription() : '';
    }

    public function isShowDescription(): bool
    {
        return $this->getFlag('show_description');
    }

    public function getDescription(): string
    {
        if (!$this->isShowDescription()) {
            return '';
        }

        $product = $this->getProduct();

        return $product ? (string)$product->getDescription() : '';
    }

    /* ---------------------------------------------------------------------
     * Pricing
     * ------------------------------------------------------------------- */

    public function getFinalPriceHtml(): string
    {
        $product = $this->getProduct();
        if (!$product) {
            return '';
        }

        return $this->priceCurrency->format((float)$product->getFinalPrice(), false);
    }

    public function getRegularPriceHtml(): string
    {
        $product = $this->getProduct();
        if (!$product) {
            return '';
        }

        return $this->priceCurrency->format((float)$product->getPrice(), false);
    }

    public function hasDiscount(): bool
    {
        $product = $this->getProduct();
        if (!$product) {
            return false;
        }

        return (float)$product->getFinalPrice() < (float)$product->getPrice();
    }

    /* ---------------------------------------------------------------------
     * Add to cart
     * ------------------------------------------------------------------- */

    public function isAjaxAddToCart(): bool
    {
        return $this->getFlag('ajax_add_to_cart');
    }

    /**
     * Whether the product can be added to cart straight from the modal.
     */
    public function canAddToCart(): bool
    {
        $product = $this->getProduct();
        if (!$product) {
            return false;
        }

        $simpleTypes = [Type::TYPE_SIMPLE, Type::TYPE_VIRTUAL, 'downloadable'];

        return in_array($product->getTypeId(), $simpleTypes, true) && $product->isSaleable();
    }

    public function getAddToCartUrl(): string
    {
        return $this->getUrl('checkout/cart/add', ['_secure' => $this->getRequest()->isSecure()]);
    }

    public function getFormKey(): string
    {
        return $this->formKey->getFormKey();
    }

    private function getFlag(string $key): bool
    {
        return $this->_scopeConfig->isSetFlag(self::XML_PATH . $key, ScopeInterface::SCOPE_STORE);
    }
}
