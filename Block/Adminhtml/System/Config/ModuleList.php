<?php

declare(strict_types=1);

namespace BlueGlobe\Base\Block\Adminhtml\System\Config;

use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Module\ModuleListInterface;

/**
 * Renders the installed BlueGlobe_* modules as a full-width row in a config group
 */
class ModuleList extends Field
{
    /**
     * @var string
     */
    protected $_template = 'BlueGlobe_Base::system/config/modules.phtml';

    public function __construct(
        Context $context,
        private readonly ModuleListInterface $moduleList,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function render(AbstractElement $element): string
    {
        return '<tr id="row_' . $this->escapeHtmlAttr($element->getHtmlId()) . '">'
            . '<td colspan="4">' . $this->toHtml() . '</td></tr>';
    }

    /**
     * @return array<string, string> module name => setup version
     */
    public function getBlueGlobeModules(): array
    {
        $modules = [];

        foreach ($this->moduleList->getAll() as $name => $module) {
            if (str_starts_with($name, 'BlueGlobe_')) {
                $modules[$name] = (string)($module['setup_version'] ?? '');
            }
        }

        ksort($modules);

        return $modules;
    }
}
