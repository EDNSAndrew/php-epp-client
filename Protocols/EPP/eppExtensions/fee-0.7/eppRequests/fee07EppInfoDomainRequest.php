<?php
namespace Metaregistrar\EPP;
/**
 * <extension>
 * <fee:info xmlns:fee="urn:ietf:params:xml:ns:fee-0.7">
 * <fee:currency>USD</fee:currency>
 * <fee:command>create</fee:command>
 * <fee:period unit="y">1</fee:period>
 * </fee:info>
 * </extension>
 */


/**
 * Class fee07EppInfoDomainequest
 * @package Metaregistrar\EPP
 */
class fee07EppInfoDomainRequest extends eppInfoDomainRequest {

    function __construct($infodomain, $hosts = null, $amount, $currency = null, $command = null, $period = 1, $period_unit = 'y', $namespacesinroot = true, $usecdata = true) {
        parent::__construct($infodomain, $hosts, $namespacesinroot, $usecdata);
        $this->addFee($amount, $currency, $command, $period, $period_unit);
    }

    function __destruct() {
        parent::__destruct();
    }

    /**
     * Adds fee-related details to the EPP command XML structure.
     * This method supports specifying currency, command, period, and period unit for fee information.
     *
     * @param float       $amount      The fee amount to be added.
     * @param string|null $currency    Optional currency in which the fee is denominated, e.g., "USD".
     * @param string|null $command     Optional command type for which the fee is applicable (e.g., "create"). Defaults to "create".
     * @param int         $period      The duration for which the fee applies. Defaults to 1.
     * @param string      $period_unit The unit of the period (e.g., "y" for years, "m" for months). Defaults to "y".
     *
     * @return void
     */
    public function addFee($amount, $currency = null, $command = null, $period = 1, $period_unit='y') {
        if (!$this->extension) {
            $this->extension = $this->createElement('extension');
            $this->getCommand()->appendChild($this->extension);
        }

        $info = $this->createElement('fee:info');
        $info->setAttribute('xmlns:fee', 'urn:ietf:params:xml:ns:fee-0.7');

        if(!is_null($currency)) {
            $cEl = $this->createElement('fee:currency', strtoupper($currency));
            $info->appendChild($cEl);
        }

        // Use default of create if no command provided
        if(is_null($command)) {
            $command = 'create';
        }
        $cmdEl = $this->createElement('fee:command', strtolower($command));
        $info->appendChild($cmdEl);

        $pEl = $this->createElement('fee:period', $period);
        $pEl->setAttribute('unit', strtolower($period_unit));
        $info->appendChild($pEl);

        $this->extension->appendChild($info);

        // Put session id at the end of the EPP command chain
        $this->addSessionId();
    }
}