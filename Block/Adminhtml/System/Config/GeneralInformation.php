<?php

declare(strict_types=1);

namespace BlueGlobe\Base\Block\Adminhtml\System\Config;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Data\Form\Element\Renderer\RendererInterface;
use Magento\Framework\Module\ModuleListInterface;

/**
 * Renders BlueGlobe contact information and the installed BlueGlobe_* modules
 */
class GeneralInformation extends Template implements RendererInterface
{
    /**
     * @var string
     */
    protected $_template = 'BlueGlobe_Base::system/config/general_information.phtml';

    public function __construct(
        Context $context,
        private readonly ModuleListInterface $moduleList,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function render(AbstractElement $element): string
    {
        return $this->toHtml();
    }

    public function getContactInformation(): array
    {
        return [
            'Company' => 'BlueGlobe',
            'Address' => 'Torenallee 42-44 (gebouw Gerard), 5617 BD Eindhoven',
            'Phone' => '+31 6 17 066 227',
            'Website' => 'https://www.blueglobe.nl/',
            'Contact' => 'https://www.blueglobe.nl/contact/',
            'Chamber of Commerce' => '91804639',
            'VAT Number' => 'NL865777196B01',
        ];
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
