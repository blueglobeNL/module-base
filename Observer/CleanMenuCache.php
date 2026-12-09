<?php

declare(strict_types=1);

namespace BlueGlobe\Base\Observer;

use Magento\Backend\Block\Menu;
use Magento\Framework\App\CacheInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Cleans the cached admin menu so a changed "Enable BlueGlobe Sidebar Menu" setting applies immediately
 */
class CleanMenuCache implements ObserverInterface
{
    public function __construct(
        private readonly CacheInterface $cache
    ) {
    }

    public function execute(Observer $observer): void
    {
        $this->cache->clean([Menu::CACHE_TAGS]);
    }
}
