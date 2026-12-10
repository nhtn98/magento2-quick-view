<?php
/**
 * Magemagic_QuickView
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\QuickView\Controller\Product;

use Magemagic\QuickView\Block\Product\View as QuickViewBlock;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\RawFactory;
use Magento\Framework\View\LayoutInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

/**
 * Returns the Quick View modal content (HTML partial) for a given product id.
 */
class View implements HttpGetActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly RawFactory $rawFactory,
        private readonly LayoutInterface $layout,
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $result = $this->rawFactory->create();
        $result->setHeader('Content-Type', 'text/html; charset=UTF-8');

        if (!$this->scopeConfig->isSetFlag('magemagic_quickview/general/enabled', ScopeInterface::SCOPE_STORE)) {
            return $result->setContents('');
        }

        $productId = (int)$this->request->getParam('id');
        if ($productId <= 0) {
            return $result->setContents('');
        }

        /** @var QuickViewBlock $block */
        $block = $this->layout->createBlock(QuickViewBlock::class)
            ->setTemplate('Magemagic_QuickView::product/view.phtml')
            ->setData('product_id', $productId);

        return $result->setContents($block->toHtml());
    }
}
