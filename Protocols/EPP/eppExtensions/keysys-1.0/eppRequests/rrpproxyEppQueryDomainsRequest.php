<?php
namespace Metaregistrar\EPP;

/**
 * <epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
 * <command>
 * <info>
 * <query:list xmlns:query="http://www.key-systems.net/epp/query-1.0">
 * <domain:info xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
 * <domain:name>example*.com</domain:name>
 * </domain:info>
 * <query:wide>true</query:wide>
 * </query:list>
 * </info>
 * <clTRID>ABC-12345</clTRID>
 * </command>
 * </epp>
 */

class rrpproxyEppQueryDomainsRequest extends eppRequest {

    function __construct(string $search, bool $wide = true) {
        parent::__construct();
        $this->addQuery($search, $wide);
        parent::addSessionId();
    }

    private function addQuery(string $search, bool $wide): void
    {
//        $cmd = $this->createElement('command');
        $info = $this->createElement('info');

        // Create query:list element with namespace
        $queryList = $this->createElementNS('http://www.key-systems.net/epp/query-1.0', 'query:list');

        // Create domain:info element with namespace
        $domainInfo = $this->createElementNS('urn:ietf:params:xml:ns:domain-1.0', 'domain:info');

        // Create and add domain:name element
        $domainName = $this->createElementNS('urn:ietf:params:xml:ns:domain-1.0', 'domain:name', $search);
        $domainInfo->appendChild($domainName);

        // Create and add query:wide element
        $queryWide = $this->createElementNS('http://www.key-systems.net/epp/query-1.0', 'query:wide', $wide ? 'true' : 'false');

        // Build the structure
        $queryList->appendChild($domainInfo);
        $queryList->appendChild($queryWide);
        $info->appendChild($queryList);
//        $cmd->appendChild($info);

        // Add clTRID
//        $clTRID = $this->createElement('clTRID', 'ABC-12345');
//        $cmd->appendChild($clTRID);

        $this->getCommand()->appendChild($info);
    }
}