<?php
namespace Metaregistrar\EPP;
/**
<?xml version="1.0" encoding="utf-8" standalone="no"?>
<epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
<command>
<check>
<domain:check
xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
<domain:name>example.com</domain:name>
<domain:name>example.net</domain:name>
<domain:name>example.xyz</domain:name>
</domain:check>
</check>
<extension>
<fee:check xmlns:fee="urn:ietf:params:xml:ns:fee-0.7" xsi:schemaLocation="urn:ietf:params:xml:ns:fee-0.7 fee-0.7.xsd">
<fee:domain>
<fee:command name="create">
<fee:period unit="y">2</fee:period>
</fee:command>
</fee:domain>
<fee:domain>
<fee:command name="renew"/>
</fee:domain>
<fee:domain>
<fee:command name="transfer"/>
</fee:domain>
<fee:domain>
<fee:command name="restore"/>
</fee:domain>
</fee:check>
</extension>
<clTRID>ABC-12345</clTRID>
</command>
</epp>
 */

/**
 * Class fee07EppCheckDomainRequest
 * @package Metaregistrar\EPP
 */
class fee07EppCheckDomainRequest extends eppCheckDomainRequest {
    function __construct($checkrequest, $namespacesinroot) {
        parent::__construct($checkrequest, $namespacesinroot);

    }

    /**
     * Adds a fee-related XML element to an EPP request for specified domain operations.
     *
     * @param string      $command The command to perform. Allowed values are 'create', 'delete', 'renew', 'update', 'transfer', 'restore', or 'custom'.
     * @param string      $domain  The domain name on which the command will be executed.
     * @param int|null    $period  The optional registration period for the domain in years.
     * @param string|null $phase   The optional phase of the command, such as sunrise or landrush.
     *
     * @return void
     *
     * @throws eppException If the provided command is not one of the allowed values.
     */
    public function addFee($command, $domain, $period = null, $phase=null) {
        if (!in_array($command,['renew','transfer','restore','create','delete','update','custom'])) {
            throw new eppException('Command must be create, delete, renew, update, transfer, restore, or custom on addFee command');
        }
        $check = $this->createElement('fee:check');
        $check->setAttribute('xmlns:fee','urn:ietf:params:xml:ns:fee-0.7');
        $fdomain = $this->createElement('fee:domain');

        $name = $this->createElement('fee:name', $domain);
        $fdomain->appendChild($name);

        $cmd = $this->createElement('fee:command',$command);
        if ($phase) {
            $cmd->setAttribute('phase',$phase);
        }
        $fdomain->appendChild($cmd);

        if ($period) {
            $per = $this->createElement('fee:period',$period);
            $per->setAttribute('unit','y');
            $fdomain->appendChild($per);
        }
        $check->appendChild($fdomain);
        $this->getExtension()->appendChild($check);
        $this->addSessionId();
    }
}