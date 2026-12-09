<?php

namespace BlueGlobe\Base\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Registry;

class Data extends AbstractHelper
{

    protected $_storeManager;

    public function __construct(
        Context $context,
        Registry $registry,
        StoreManagerInterface $storeManager
    )
    {
        $this->scopeConfig = $context->getScopeConfig();
        $this->_storeManager = $storeManager;
        $this->registry = $registry;
        parent::__construct($context);
    }

    public function isEnabled()
    {
        //$active = $this->scopeConfig->getValue('ext/general/active', ScopeInterface::SCOPE_STORE);
        //if ($active) {
        return true;
        //}
        //return false;
    }

    public function getStoreId()
    {
        return $this->_storeManager->getStore()->getId();
    }
}