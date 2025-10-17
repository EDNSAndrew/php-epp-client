<?php

namespace Metaregistrar\EPP;

/**
 * Represents a specific response class for handling EPP poll responses
 * in the RRPproxy system. This class extends the base eppPollResponse class.
 */
class rrpproxyEppPollResponse extends eppPollResponse
{
    /**
     * Namespaces required to process poll messages.
     */
    public const array DEFAULT_NAMESPACES = [
        'urn:ietf:params:xml:ns:domain-1.0' => 'domain',
        'urn:ietf:params:xml:ns:contact-1.0' => 'contact',
        'urn:ietf:params:xml:ns:host-1.0' => 'host'
    ];
    /**
     * Constructor method for initializing the instance with an optional original request.
     *
     * @param string|null $originalrequest The original request to initialize with, if provided.
     * @param string|null $xml The XML response to parse, if provided.
     *
     * @return void
     */
    function __construct($originalrequest = null, ?string $xml = null) {
        parent::__construct($originalrequest, $xml);
        $this->setXpath(self::DEFAULT_NAMESPACES);
    }

    /**
     * Retrieves the PAN result from the parsed query path.
     *
     * @return int|null The PAN result as an integer, or null if not found.
     */
    public function getPanResult() : ?int {
        if($this->getObjectType() == eppPollResponse::OBJ_TYPE_CONTACT) {
            return $this->queryPath('/epp:epp/epp:response/epp:resData/'.$this->getObjectType().':panData/'.$this->getObjectType().':id/@paResult');
        }
        return $this->queryPath('/epp:epp/epp:response/epp:resData/'.$this->getObjectType().':panData/'.$this->getObjectType().':name/@paResult');
    }

    /**
     * Retrieves the pan date value from the specified query path.
     *
     * @return string|null The pan date if found, or null if not present.
     */
    public function getPanDate() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:resData/'.$this->getObjectType().':panData/'.$this->getObjectType().':paDate');
    }

    /**
     * Retrieves information from the specified query path related to keysys.
     *
     * @return string|null Returns the retrieved keysys information as a string, or null if no information is available.
     */
    public function getKeysysInfo() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:info');
    }

    /**
     * Retrieves the job ID from the poll message.
     *
     * @return int|null The job ID as an integer, or null if not found.
     */
    public function getJobId() : ?int {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:jobid');
    }

    /**
     * Retrieves the owner change status from the parsed query path.
     *
     * @return string|null The owner change status as a string, or null if not found.
     */
    public function getOwnerchangeStatus() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:ownerchange_status');
    }

    /**
     * Retrieves the value of the losing registrant from the specified query path.
     *
     * @return string|null The losing registrant if found, or null if not present.
     */
    public function getLosingRegistrant() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:losing_registrant');
    }

    /**
     * Retrieves the value of the gaining registrant from the specified query path.
     *
     * @return string|null The gaining registrant if found, or null if not present.
     */
    public function getGainingRegistrant() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:gaining_registrant');
    }

    /**
     * Retrieves the reason value from the specified query path.
     *
     * @return string|null The reason if found, or null if not present.
     */
    public function getReason() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:reason');
    }

    /**
     * Retrieves the renewal period value from the specified query path.
     *
     * @return string|null The renewal period if found, or null if not present.
     */
    public function getRenewalPeriod() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:period');
    }

    /**
     * Retrieves the value of the autorenew status from the specified query path.
     *
     * @return int|null The autorenew status if found, or null if not present.
     */
    public function getAutorenew() : ?int {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:autorenew');
    }

    /**
     * Retrieves the value of the current registrar from the specified query path.
     *
     * @return string|null The current registrar if found, or null if not present.
     */
    public function getCurrentRegistrar() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:currentRegistrar');
    }

    /**
     * Retrieves the value of the requesting registrar from the specified query path.
     *
     * @return string|null The requesting registrar if found, or null if not present.
     */
    public function getRequestingRegistrar() : ?string {
        return $this->queryPath('/epp:epp/epp:response/epp:extension/keysys:poll/keysys:data/epp:requestingRegistrar');
    }
}