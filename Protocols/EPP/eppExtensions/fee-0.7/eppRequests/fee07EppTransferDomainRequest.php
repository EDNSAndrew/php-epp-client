<?php
namespace Metaregistrar\EPP;
/**
 * <extension>
 * <fee:transfer xmlns:fee="urn:ietf:params:xml:ns:fee-0.7">
 * <fee:currency>USD</fee:currency>
 * <fee:fee>10000.0000</fee:fee>
 * </fee:transfer>
 * </extension>
 */

/**
 * Class fee07EppTransferDomainRequest
 * @package Metaregistrar\EPP
 */
class fee07EppTransferDomainRequest extends rrpproxyEppTransferDomainRequest {

    function __construct($operation, $object, $amount, $currency = null, $usecdata = true) {
        parent::__construct($operation, $object, $usecdata);
        $this->addFee($amount, $currency);
    }

    function __destruct() {
        parent::__destruct();
    }

    /**
     * Adds a fee element to the EPP command with the specified amount and currency.
     *
     * @param float       $amount   The fee amount to be added.
     * @param string|null $currency The currency of the fee (optional). If provided, it will be converted to uppercase.
     *
     * @return void
     */
    public function addFee($amount, $currency = null) {
        if (!$this->extension) {
            $this->extension = $this->createElement('extension');
            $this->getCommand()->appendChild($this->extension);
        }

        $transfer = $this->createElement('fee:transfer');
        $transfer->setAttribute('xmlns:fee', 'urn:ietf:params:xml:ns:fee-0.7');

        if(!is_null($currency)) {
            $cEl = $this->createElement('fee:currency', strtoupper($currency));
            $transfer->appendChild($cEl);
        }

        $amountEl = $this->createElement('fee:fee', floatval($amount));
        $transfer->appendChild($amountEl);

        // Put session id at the end of the EPP command chain
        $this->addSessionId();
    }
}