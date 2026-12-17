<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Controller\Index;

class Index extends \Magento\Framework\App\Action\Action
{
    protected \Magento\Framework\View\Result\PageFactory $pageFactory;

    protected \MageSuite\StoreLocator\Helper\Configuration $configuration;

    protected \Magento\Store\Model\StoreManager $storeManager;

    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $pageFactory,
        \Magento\Store\Model\StoreManager $storeManager,
        \MageSuite\StoreLocator\Helper\Configuration $configuration
    ) {
        parent::__construct($context);
        $this->pageFactory = $pageFactory;
        $this->storeManager = $storeManager;
        $this->configuration = $configuration;
    }

    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        $result = $this->pageFactory->create();

        if (!$this->configuration->isEnabled()) {
            $baseUrl = $this->storeManager->getStore()->getBaseUrl();
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setUrl($baseUrl);

            return $resultRedirect;
        }

        if (!empty($this->configuration->getMetaTitle())) {
            $result->getConfig()->getTitle()->set($this->configuration->getMetaTitle());
        }

        if (!empty($this->configuration->getMetaDescription())) {
            $result->getConfig()->setDescription($this->configuration->getMetaDescription());
        }

        return $result;
    }
}
