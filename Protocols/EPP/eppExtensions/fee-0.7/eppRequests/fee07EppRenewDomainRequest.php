<?php
namespace Metaregistrar\EPP;
/**
<extension>
<fee:renew xmlns:fee="urn:ietf:params:xml:ns:fee-0.7">
<fee:currency>USD</fee:currency>
<fee:fee>10000.0000</fee:fee>
</fee:renew>
</extension>
 */

/**
 * Class fee07EppRenewDomainRequest
 * @package Metaregistrar\EPP
 */
class fee07EppRenewDomainRequest extends eppRenewRequest {

    function __construct($createinfo, $expdate = null, $amount = null, $currency = null, $forcehostattr = false, $namespacesinroot = true, $usecdata = true) {
        parent::__construct($createinfo, $expdate, $forcehostattr, $namespacesinroot, $usecdata);
        $this->addFee($amount, $currency);
    }

    function __destruct() {
        parent::__destruct();
    }

    /**
     * Adds a fee element to the EPP command with the specified amount and optional currency.
     *
     * @param float|int   $amount   The fee amount to be added.
     * @param string|null $currency The optional currency code for the fee. If provided, the currency will be added to the fee element.
     *
     * @return void
     */
    public function addFee($amount = null, $currency = null) {
        if (!$amount) {
            return;
        }
        if (!$this->extension) {
            $this->extension = $this->createElement('extension');
            $this->getCommand()->appendChild($this->extension);
        }

        $renew = $this->createElement('fee:renew');
        $renew->setAttribute('xmlns:fee', 'urn:ietf:params:xml:ns:fee-0.7');

        if(!is_null($currency)) {
            $cEl = $this->createElement('fee:currency', strtoupper($currency));
            $renew->appendChild($cEl);
        }

        $amountEl = $this->createElement('fee:fee', floatval($amount));
        $renew->appendChild($amountEl);

        $this->extension->appendChild($renew);

        // Put session id at the end of the EPP command chain
        $this->addSessionId();
    }
}