<?php declare(strict_types=1);
/**
 *                       ######
 *                       ######
 * ############    ####( ######  #####. ######  ############   ############
 * #############  #####( ######  #####. ######  #############  #############
 *        ######  #####( ######  #####. ######  #####  ######  #####  ######
 * ###### ######  #####( ######  #####. ######  #####  #####   #####  ######
 * ###### ######  #####( ######  #####. ######  #####          #####  ######
 * #############  #############  #############  #############  #####  ######
 *  ############   ############  #############   ############  #####  ######
 *                                      ######
 *                               #############
 *                               ############
 *
 * Adyen Webhook Module for PHP
 *
 * Copyright (c) 2026 Adyen N.V.
 * This file is open source and available under the MIT license.
 * See the LICENSE file for more info.
 *
 */

namespace Adyen\Webhook\Test\Unit\Receiver;

use Adyen\Webhook\EventCodes;
use Adyen\Webhook\Receiver\HmacSignature;
use PHPUnit\Framework\TestCase;

class HmacSignatureTest extends TestCase
{
    /**
     * @var HmacSignature
     */
    private $hmacSignature;

    protected function setUp(): void
    {
        $this->hmacSignature = new HmacSignature();
    }

    public static function hmacSupportedEventCodesProvider(): array
    {
        return [
            EventCodes::AUTHORISATION => [EventCodes::AUTHORISATION],
            EventCodes::EXPIRE => [EventCodes::EXPIRE],
            EventCodes::MANUAL_REVIEW_REJECT => [EventCodes::MANUAL_REVIEW_REJECT],
            EventCodes::ORDER_CLOSED => [EventCodes::ORDER_CLOSED],
        ];
    }

    /**
     * @dataProvider hmacSupportedEventCodesProvider
     */
    public function testIsHmacSupportedEventCodeReturnsTrue(string $eventCode)
    {
        $this->assertTrue($this->hmacSignature->isHmacSupportedEventCode(['eventCode' => $eventCode]));
    }

    public static function hmacUnsupportedEventCodesProvider(): array
    {
        return [
            'token lifecycle event' => [['eventCode' => EventCodes::RECURRING_TOKEN_CREATED]],
            'unknown event code' => [['eventCode' => 'UNKNOWN_EVENT_CODE']],
            'missing event code' => [[]],
        ];
    }

    /**
     * @dataProvider hmacUnsupportedEventCodesProvider
     */
    public function testIsHmacSupportedEventCodeReturnsFalse(array $notification)
    {
        $this->assertFalse($this->hmacSignature->isHmacSupportedEventCode($notification));
    }
}
