<?php
#
# Load the fee-0.7 specific additions
# SOURCE: https://datatracker.ietf.org/doc/html/draft-brown-epp-fees-07
#
include_once(dirname(__FILE__) . '/eppRequests/fee07EppCheckDomainRequest.php');
include_once(dirname(__FILE__) . '/eppResponses/fee07EppCheckDomainResponse.php');
$this->addCommandResponse('Metaregistrar\EPP\fee07EppCheckDomainRequest', 'Metaregistrar\EPP\fee07EppCheckDomainResponse');
