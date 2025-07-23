<?php

namespace Metaregistrar\EPP;

use Metaregistrar\EPP\eppResponse;

class rrpproxyEppQueryDomainsResponse extends eppResponse {


    public function getDomains() : ?array {
//        return $this->queryPath('/epp:epp/epp:response/epp:resData/query:resList/*');
    }
}
