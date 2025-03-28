<?php

namespace Metaregistrar\EPP;

/**
 * Represents a specific response class for handling EPP poll responses
 * in the RRPproxy system. This class extends the base eppPollResponse class.
 */
class rrpproxyEppPollResponse extends eppPollResponse
{

    /**
     * Retrieves the PAN result from the parsed query path.
     *
     * @return int|null The PAN result as an integer, or null if not found.
     */
    public function getPanResult() : ?int {
        return $this->queryPath('/epp:epp/epp:response/epp:resData/domain:panData/domain:name/@paResult');
    }

    /**
     * Retrieves information from the specified query path related to keysys.
     *
     * @return string|null Returns the retrieved keysys information as a string, or null if no information is available.
     */
    public function getKeysysInfo() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:info');
    }
}