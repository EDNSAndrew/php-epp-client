<?php
namespace Metaregistrar\EPP;

/**
 * Class rrpproxyEppQueryDomainResponse
 * @package Metaregistrar\EPP
 *
 * This class handles the response for a domain query in the RRPproxy EPP extension.
 * It provides access to the domain:infData domain list and all other query values.
 */
class rrpproxyEppQueryDomainResponse extends eppResponse {

    /**
     * Get a list of all domains in the response
     *
     * @return array|null Array of domain information objects or null if none found
     */
    public function getDomains() : ?array {
        $domains = null;
        $xpath = $this->xPath();
        $result = $xpath->query('/epp:epp/epp:response/epp:resData/query:resList/domain:infData');
        foreach ($result as $domain) {
            $domainInfo = new \stdClass();
            $domainInfo->name = $xpath->evaluate('string(domain:name)', $domain);
            $domainInfo->roid = $xpath->evaluate('string(domain:roid)', $domain);
            $domainInfo->clID = $xpath->evaluate('string(domain:clID)', $domain);
            $domainInfo->crID = $xpath->evaluate('string(domain:crID)', $domain);
            $domainInfo->crDate = $xpath->evaluate('string(domain:crDate)', $domain);
            $domainInfo->upID = $xpath->evaluate('string(domain:upID)', $domain);
            $domainInfo->upDate = $xpath->evaluate('string(domain:upDate)', $domain);
            $domainInfo->exDate = $xpath->evaluate('string(domain:exDate)', $domain);
            $domains[] = $domainInfo;
        }
        return $domains;
    }

    /**
     * Get the first index of the result list
     *
     * @return int|null First index or null if not found
     */
    public function getFirst() : ?int {
        $first = $this->queryPath('/epp:epp/epp:response/epp:resData/query:resList/query:first');
        return $first !== null ? intval($first) : null;
    }

    /**
     * Get the last index of the result list
     *
     * @return int|null Last index or null if not found
     */
    public function getLast() : ?int {
        $last = $this->queryPath('/epp:epp/epp:response/epp:resData/query:resList/query:last');
        return $last !== null ? intval($last) : null;
    }

    /**
     * Get the limit of results per page
     *
     * @return int|null Limit or null if not found
     */
    public function getLimit() : ?int {
        $limit = $this->queryPath('/epp:epp/epp:response/epp:resData/query:resList/query:limit');
        return $limit !== null ? intval($limit) : null;
    }

    /**
     * Get the count of results in the current response
     *
     * @return int|null Count or null if not found
     */
    public function getCount() : ?int {
        $count = $this->queryPath('/epp:epp/epp:response/epp:resData/query:resList/query:count');
        return $count !== null ? intval($count) : null;
    }

    /**
     * Get the total number of results available
     *
     * @return int|null Total or null if not found
     */
    public function getTotal() : ?int {
        $total = $this->queryPath('/epp:epp/epp:response/epp:resData/query:resList/query:total');
        return $total !== null ? intval($total) : null;
    }

    /**
     * Check if there are more results available
     *
     * @return bool True if there are more results available
     */
    public function hasMore() : bool {
        $count = $this->getCount();
        $total = $this->getTotal();
        return ($count !== null && $total !== null && $count < $total);
    }

    /**
     * Get a specific domain by name
     *
     * @param string $domainName The domain name to find
     * @return object|null Domain information object or null if not found
     */
    public function getDomain(string $domainName) : ?object {
        $domains = $this->getDomains();
        if ($domains) {
            foreach ($domains as $domain) {
                if ($domain->name === $domainName) {
                    return $domain;
                }
            }
        }
        return null;
    }
}
