<?php

declare(strict_types=1);

namespace M2E\M2ECloudMagentoConnector\Plugin\Order\Magento\Framework\App;

class Config
{
    private \M2E\M2ECloudMagentoConnector\Model\Magento\Config\Mutable $mutableConfig;
    private \M2E\M2ECloudMagentoConnector\Helper\Data\GlobalData $globalDataHelper;

    public function __construct(
        \M2E\M2ECloudMagentoConnector\Model\Magento\Config\Mutable $mutableConfig,
        \M2E\M2ECloudMagentoConnector\Helper\Data\GlobalData $globalDataHelper
    ) {
        $this->mutableConfig = $mutableConfig;
        $this->globalDataHelper = $globalDataHelper;
    }

    /**
     * @param \Magento\Framework\App\Config $subject
     * @param \Closure $proceed
     * @param mixed ...$arguments
     *
     * @return mixed
     */
    public function aroundGetValue($subject, \Closure $proceed, ...$arguments)
    {
        if (!$this->globalDataHelper->getValue('use_mutable_config')) {
            return $proceed(...$arguments);
        }

        $path = $arguments[0] ?? null;
        $scope = $arguments[1] ?? null;
        $scopeCode = $arguments[2] ?? null;

        if (!is_string($path) || !is_string($scope)) {
            return $proceed(...$arguments);
        }

        $overriddenValue = $this->mutableConfig->getValue($path, $scope, $scopeCode);
        if ($overriddenValue !== null) {
            return $overriddenValue;
        }

        return $proceed(...$arguments);
    }
}
