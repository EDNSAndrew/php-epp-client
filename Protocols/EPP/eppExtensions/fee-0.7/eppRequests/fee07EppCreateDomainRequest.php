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
    function __construct($createinfo, $amount = null, $currency = null, $extra = null, $forcehostattr = false, $namespacesinroot = true, $usecdata = true) {
        parent::__construct($createinfo, $forcehostattr, $namespacesinroot, $usecdata);
        if(!is_null($amount)) {
            $this->addFee($amount, $currency);
        }
        if(is_array($extra)) {
            $this->addExtra($extra);
        }

        // Put session id at the end of the EPP command chain
        $this->addSessionId();
    }

    function __destruct() {
        parent::__destruct();
    }

    /**
     * Adds a fee element to the EPP command with the specified amount and optional currency.
     *
     * @param float       $amount   The amount of the fee to be added. This represents the monetary value of the fee.
     * @param string|null $currency Optional. The currency in which the fee is specified, e.g., "USD". If not provided, no currency is added.
     *
     * @return void
     */
    public function addFee($amount = null, $currency = null) {
        if(!$amount && is_null($currency)) {
            return;
        }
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
    }

    /**
     * Adds extra elements to the command's extension by generating a keysys:create XML element
     * and appending provided key-value pairs from the input array.
     *
     * @param array $extra An associative array where keys represent element names
     *                     and values represent their corresponding values.
     *
     * @return void
     */
    public function addExtra(array $extra) {
        if (!$this->extension) {
            $this->extension = $this->createElement('extension');
            $this->getCommand()->appendChild($this->extension);
        }

        $create = $this->createElement('keysys:create');
        $create->setAttribute('xmlns:keysys', 'http://www.key-systems.net/epp/keysys-1.0');
        $domEl = $this->createElement('keysys:domain');

        foreach ($extra as $key => $value) {
            $domEl->appendChild($this->createElement('keysys:' . $key, $value));
        }

        $create->appendChild($domEl);
        $this->extension->appendChild($create);
    }
}