<?php
$this->addExtension('keysys','http://www.key-systems.net/epp/keysys-1.0');
$this->addExtension('query','http://www.key-systems.net/epp/query-1.0');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppUpdateDomainRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppUpdateDomainRequest', 'Metaregistrar\EPP\eppUpdateDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppWhoisPrivacyRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppWhoisPrivacyRequest', 'Metaregistrar\EPP\eppUpdateDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppTrusteeRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppTrusteeRequest', 'Metaregistrar\EPP\eppUpdateDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppRenewalmodeRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppRenewalmodeRequest', 'Metaregistrar\EPP\eppUpdateDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppTransfermodeRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppTransfermodeRequest', 'Metaregistrar\EPP\eppUpdateDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppTransferDomainRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppTransferDomainRequest', 'Metaregistrar\EPP\eppTransferResponse');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppCreateContactRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppCreateContactRequest', 'Metaregistrar\EPP\rrpproxyEppCreateContactResponse');

include_once(dirname(__FILE__) . '/eppResponses/rrpproxyEppCreateContactResponse.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppCreateContactRequest', 'Metaregistrar\EPP\rrpproxyEppCreateContactResponse');

include_once(dirname(__FILE__) . '/eppResponses/rrpproxyEppInfoContactResponse.php');
$this->addCommandResponse('Metaregistrar\EPP\eppInfoContactRequest', 'Metaregistrar\EPP\rrpproxyEppInfoContactResponse');

include_once(dirname(__FILE__) . '/eppResponses/rrpproxyEppPollResponse.php');
$this->addCommandResponse('Metaregistrar\EPP\eppPollRequest', 'Metaregistrar\EPP\rrpproxyEppPollResponse');

include_once(dirname(__FILE__) . '/eppRequests/rrpproxyEppQueryDomainsRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppQueryDomainsRequest', 'Metaregistrar\EPP\rrpproxyEppQueryDomainsResponse');


include_once(dirname(__FILE__) . '/eppResponses/rrpproxyEppQueryDomainsResponse.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppQueryDomainsRequest', 'Metaregistrar\EPP\rrpproxyEppQueryDomainsResponse');

include_once(dirname(__FILE__) . '/eppResponses/rrpproxyEppQueryDomainResponse.php');
$this->addCommandResponse('Metaregistrar\EPP\rrpproxyEppQueryDomainsRequest', 'Metaregistrar\EPP\rrpproxyEppQueryDomainResponse');
