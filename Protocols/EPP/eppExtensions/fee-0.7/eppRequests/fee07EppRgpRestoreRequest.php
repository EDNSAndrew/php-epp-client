<?php
namespace Metaregistrar\EPP;
/**
 * <extension>
 * <rgp:update xmlns:rgp="urn:ietf:params:xml:ns:rgp-1.0">
 * <rgp:restore op="request"/>
 * </rgp:update>
 * <fee:update xmlns:fee="urn:ietf:params:xml:ns:fee-0.7">
 * <fee:currency>USD</fee:currency>
 * <fee:fee>10000.0000</fee:fee>
 * </fee:update>
 * </extension>
 */

use Metaregistrar\EPP\eppRgpRestoreResponse;

/**
 * Class fee07EppRgpRestoreRequest
 * @package Metaregistrar\EPP
 */
class fee07EppRgpRestoreRequest extends eppRgpRestoreRequest {

    function __construct(eppDomain $objectname, $amount, $currency = null, $addinfo = null, $removeinfo = null, $updateinfo = null) {
        parent::__construct($objectname, $addinfo, $removeinfo, $updateinfo);
        $this->addFee($amount, $currency);
    }

    function __destruct() {
        parent::__destruct();
    }

    /**
     * Adds a fee element to the EPP command, including optional currency and required amount details.
     *
     * @param float       $amount   The fee amount to be added.
     * @param string|null $currency The optional currency in which the fee is specified (e.g., USD). If null, no currency is added.
     *
     * @return void
     */
    public function addFee($amount, $currency = null) {
        if (!$this->extension) {
            $this->extension = $this->createElement('extension');
            $this->getCommand()->appendChild($this->extension);
        }

        $restore = $this->createElement('fee:update');
        $restore->setAttribute('xmlns:fee', 'urn:ietf:params:xml:ns:fee-0.7');

        if(!is_null($currency)) {
            $cEl = $this->createElement('fee:currency', strtoupper($currency));
            $restore->appendChild($cEl);
        }

        $amountEl = $this->createElement('fee:fee', floatval($amount));
        $restore->appendChild($amountEl);

        // Put session id at the end of the EPP command chain
        $this->addSessionId();
    }
}