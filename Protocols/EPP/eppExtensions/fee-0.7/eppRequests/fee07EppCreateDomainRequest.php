<?php
namespace Metaregistrar\EPP;
/**
<extension>
<fee:create xmlns:fee="urn:ietf:params:xml:ns:fee-0.7">
<fee:currency>USD</fee:currency>
<fee:fee>10000.0000</fee:fee>
</fee:create>
</extension>
 */

/**
 * Class fee07EppCreateDomainRequest
 * @package Metaregistrar\EPP
 */
class fee07EppCreateDomainRequest extends eppCreateDomainRequest {
    function __construct($createinfo, $amount, $currency = null, $forcehostattr = false, $namespacesinroot = true, $usecdata = true) {
        parent::__construct($createinfo, $forcehostattr, $namespacesinroot, $usecdata);
        $this->addFee($amount, $currency);
    }

    function __destruct() {
        parent::__destruct();
    }

    public function addFee($amount, $currency = null) {
        if (!$this->extension) {
            $this->extension = $this->createElement('extension');
            $this->getCommand()->appendChild($this->extension);
        }
        $create = $this->createElement('fee:create');
        $create->setAttribute('xmlns:fee', 'urn:ietf:params:xml:ns:fee-0.7');

        if(!is_null($currency)) {
            $cEl = $this->createElement('fee:currency', strtoupper($currency));
            $create->appendChild($cEl);
        }

        $amountEl = $this->createElement('fee:fee', floatval($amount));
        $create->appendChild($amountEl);

        $this->extension->appendChild($create);

        // Put session id at the end of the EPP command chain
        $this->addSessionId();
    }
}