<?php
/**
 * Magemagic_QuickView
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\QuickView\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * How the Quick View trigger is rendered on each product item.
 */
class ButtonDisplay implements OptionSourceInterface
{
    public const ICON = 'icon';
    public const TEXT = 'text';
    public const ICON_TEXT = 'icon_text';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::ICON, 'label' => __('Eye icon (top-right of image)')],
            ['value' => self::TEXT, 'label' => __('Text button (centered on image)')],
            ['value' => self::ICON_TEXT, 'label' => __('Icon + text')],
        ];
    }
}
