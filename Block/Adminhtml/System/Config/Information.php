<?php

declare(strict_types=1);

namespace BlueGlobe\Base\Block\Adminhtml\System\Config;

use Magento\Backend\Block\Template;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Data\Form\Element\Renderer\RendererInterface;

/**
 * Renders the BlueGlobe logo and contact information
 */
class Information extends Template implements RendererInterface
{
    /**
     * @var string
     */
    protected $_template = 'BlueGlobe_Base::system/config/information.phtml';

    public function render(AbstractElement $element): string
    {
        return $this->toHtml();
    }
}
