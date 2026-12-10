<?php
/**
 * Magemagic_QuickView
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\QuickView\Block;

use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

/**
 * Outputs the data-mage-init hook that boots the Quick View JS on listing pages.
 */
class Init extends Template
{
    private const XML_PATH = 'magemagic_quickview/general/';

    /**
     * Enabled globally and for the current listing context (category / search).
     */
    public function isEnabled(): bool
    {
        if (!$this->getFlag('enabled')) {
            return false;
        }

        $contextFlag = (string)$this->getData('context_flag');

        return $contextFlag === '' || $this->getFlag($contextFlag);
    }

    public function getButtonText(): string
    {
        $text = (string)$this->_scopeConfig->getValue(
            self::XML_PATH . 'button_text',
            ScopeInterface::SCOPE_STORE
        );

        return $text !== '' ? $text : (string)__('Quick View');
    }

    public function getButtonDisplay(): string
    {
        $display = (string)$this->_scopeConfig->getValue(
            self::XML_PATH . 'button_display',
            ScopeInterface::SCOPE_STORE
        );

        return $display !== '' ? $display : 'icon';
    }

    public function getAjaxUrl(): string
    {
        return $this->getUrl('quickview/product/view');
    }

    /**
     * JSON for the data-mage-init attribute.
     */
    public function getJsonInit(): string
    {
        return (string)json_encode([
            'Magemagic_QuickView/js/quickview' => [
                'url' => $this->getAjaxUrl(),
                'buttonText' => $this->getButtonText(),
                'display' => $this->getButtonDisplay(),
            ],
        ]);
    }

    private function getFlag(string $key): bool
    {
        return $this->_scopeConfig->isSetFlag(self::XML_PATH . $key, ScopeInterface::SCOPE_STORE);
    }
}
