<?php
#
# Load the fee-0.7 specific additions
# SOURCE: https://datatracker.ietf.org/doc/html/draft-brown-epp-fees-07
#
include_once(dirname(__FILE__) . '/eppRequests/fee07EppCheckDomainRequest.php');
include_once(dirname(__FILE__) . '/eppResponses/fee07EppCheckDomainResponse.php');
$this->addCommandResponse('Metaregistrar\EPP\fee07EppCheckDomainRequest', 'Metaregistrar\EPP\fee07EppCheckDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/fee07EppCreateDomainRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\fee07EppCreateDomainRequest', 'Metaregistrar\EPP\eppCreateDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/fee07EppInfoDomainRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\fee07EppInfoDomainRequest', 'Metaregistrar\EPP\eppInfoDomainResponse');

include_once(dirname(__FILE__) . '/eppRequests/fee07EppRenewDomainRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\fee07EppRenewDomainRequest', 'Metaregistrar\EPP\eppRenewResponse');

include_once(dirname(__FILE__) . '/../rgp-1.0/eppRequests/eppRgpRestoreRequest.php');
include_once(dirname(__FILE__) . '/eppRequests/fee07EppRgpRestoreRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\fee07EppRgpRestoreRequest', 'Metaregistrar\EPP\eppRgpRestoreResponse');

include_once(dirname(__FILE__) . '/../keysys-1.0/eppRequests/rrpproxyEppTransferDomainRequest.php');
include_once(dirname(__FILE__) . '/eppRequests/fee07EppTransferDomainRequest.php');
$this->addCommandResponse('Metaregistrar\EPP\fee07EppTransferDomainRequest', 'Metaregistrar\EPP\eppTransferResponse');