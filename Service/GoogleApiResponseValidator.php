<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Service;

class GoogleApiResponseValidator
{
    protected const ACCEPTED_STATUSES = ['OK', 'ZERO_RESULTS'];

    public function __construct(
        protected \Psr\Log\LoggerInterface $logger
    ) {
    }

    public function validate(?\stdClass $response, \Magento\Framework\Phrase $failureMessage): \stdClass
    {
        if ($response === null) {
            throw new \Magento\Framework\Exception\LocalizedException($failureMessage);
        }

        $status = $response->status ?? null;

        if (in_array($status, self::ACCEPTED_STATUSES, true)) {
            return $response;
        }

        $this->logger->error(sprintf('%s, Google API status: %s, message: %s', $failureMessage->getText(), $status ?? 'none', $response->error_message ?? 'none'));

        throw new \Magento\Framework\Exception\LocalizedException($failureMessage);
    }
}
