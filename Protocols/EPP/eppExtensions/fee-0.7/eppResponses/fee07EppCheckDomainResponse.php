<?php
namespace Metaregistrar\EPP;
/**
<?xml version="1.0" encoding="utf-8" standalone="no"?>
<epp xmlns="urn:ietf:params:xml:ns:epp-1.0">
<response>
<result code="1000">
<msg>Command completed successfully</msg>
</result>
<resData>
<domain:chkData
xmlns:domain="urn:ietf:params:xml:ns:domain-1.0">
<domain:cd>
<domain:name avail="1">example.com</domain:name>
</domain:cd>
<domain:cd>
<domain:name avail="1">example.net</domain:name>
</domain:cd>
<domain:cd>
<domain:name avail="1">example.xyz</domain:name>
</domain:cd>
</domain:chkData>
</resData>
<extension>
<fee:chkData
xmlns:fee="urn:ietf:params:xml:ns:fee-0.7">
<fee:cd avail="1">
<fee:name>example.com</fee:name>
<fee:currency>USD</fee:currency>
<fee:class>Premium</fee:class>
<fee:command>create</fee:command>
<fee:period unit="y">2</fee:period>
<fee:fee
description="Registration Fee"
refundable="1">10.00</fee:fee>
</fee:command>
<fee:command name="renew">
<fee:period unit="y">1</fee:period>
<fee:fee
description="Renewal Fee"
refundable="1"
grace-period="P5D">5.00</fee:fee>
</fee:command>
<fee:command name="transfer">
<fee:period unit="y">1</fee:period>
<fee:fee
description="Transfer Fee"
refundable="1"
grace-period="P5D">5.00</fee:fee>
</fee:command>
<fee:command name="restore">
<fee:fee
description="Redemption Fee">5.00</fee:fee>
</fee:command>
</fee:cd>
<fee:cd avail="1">
<fee:objID>example.net</fee:objID>
<fee:command name="create">
<fee:period unit="y">2</fee:period>
<fee:fee
description="Registration Fee"
refundable="1"
grace-period="P5D">10.00</fee:fee>
</fee:command>
<fee:command name="renew">
<fee:period unit="y">1</fee:period>
<fee:fee
description="Renewal Fee"
refundable="1"
grace-period="P5D">5.00</fee:fee>
</fee:command>
<fee:command name="transfer">
<fee:period unit="y">1</fee:period>
<fee:fee
description="Transfer Fee"
refundable="1"
grace-period="P5D">5.00</fee:fee>
</fee:command>
<fee:command name="restore">
<fee:fee
description="Redemption Fee">5.00</fee:fee>
</fee:command>
</fee:cd>
<fee:cd avail="0">
<fee:objID>example.xyz</fee:objID>
<fee:command name="create">
<fee:period unit="y">2</fee:period>
<fee:reason>Only 1 year registration periods are
valid.</fee:reason>
</fee:command>
</fee:cd>
</fee:chkData>
</extension>
<trID>
<clTRID>ABC-12345</clTRID>
<svTRID>54322-XYZ</svTRID>
</trID>
</response>
</epp>
 */


/**
 * Class fee07EppCheckdomainResponse
 * @package Metaregistrar\EPP
 */
class fee07EppCheckdomainResponse extends eppCheckDomainResponse {
    function __construct() {
        parent::__construct();
    }

    /**
     * Retrieves an array containing fee-related data with detailed information.
     *
     * This method gathers various elements related to fees, including name, currency,
     * command type, class, period information, whether it is refundable, and a description.
     * The data is returned as an associative array.
     *
     * @return array Returns an associative array with keys like 'name', 'currency',
     *               'command', 'class', 'period', 'period_unit', 'refundable', and 'description'.
     */
    public function getFees() {

        $fees = [
            'name'          => $this->getName(),
            'currency'      => $this->getFeeCurrency(),
            'command'       => $this->getFeeCommand(),
            'class'         => $this->getFeeClass(),
            'amount'        => $this->getFeeAmount(),
            'period'        => $this->getFeePeriod(),
            'period_unit'   => $this->getFeePeriodUnit(),
            'refundable'    => $this->getFeeRefundable(),
            'description'   => $this->getFeeDescription(),
        ];

        return $fees;
    }

    /**
     * Retrieves the fee currency from the XML response using the registered namespace.
     *
     * This method employs an XPath query to find the fee:currency node within
     * the fee:chkData structure. If the node is located, its value is returned.
     * Otherwise, null is returned.
     *
     * @return string|null Returns the value of the fee currency if present, or null if not found.
     */
    public function getFeeCurrency() {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:currency');
        if ($result->length > 0) {
            return $result[0]->nodeValue;
        }
        return null;
    }

    /**
     * Fetches the fee class from the XML response using the registered namespace.
     *
     * This method utilizes an XPath query to locate the fee:class node within
     * the fee:chkData structure. If the node is found, its value is returned.
     * Otherwise, the method will return null.
     *
     * @return string|null Returns the value of the fee class if found, or null if not present.
     */
    public function getFeeClass() {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:class');
        if ($result->length > 0) {
            return $result[0]->nodeValue;
        }
        return null;
    }

    /**
     * Retrieves the command element value from the fee data in the specified XML structure.
     *
     * This method performs an XPath query to extract the value of the `fee:command` element
     * located within the EPP response extension containing fee information. The namespace
     * for the fee data is registered in the XPath context prior to the query execution.
     *
     * @return string|null The value of the command element if found, or null if not present.
     */
    public function getFeeCommand()
    {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:command');
        if ($result->length > 0) {
            return $result[0]->nodeValue;
        }
        return null;
    }

    /**
     * Retrieves the fee period value from the specified XML structure.
     *
     * This method uses an XPath query to locate the `fee:period` element within the EPP response
     * extension containing fee data. The namespace for the fee data is registered in the XPath
     * context before executing the query, and the numeric value of the fee period is returned.
     *
     * @return int|null The fee period as an integer if found, or null if not present.
     */
    public function getFeePeriod()
    {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:period');
        if ($result->length > 0) {
            return intval($result[0]->nodeValue);
        }
        return null;
    }

    /**
     * Retrieves the unit attribute value for the fee period from the specified XML structure.
     *
     * This method uses an XPath query to locate the `@unit` attribute within the fee period
     * element in the EPP response extension containing fee data. The namespace for the fee
     * data is registered within the XPath context before executing the query.
     *
     * @return string|null The value of the unit attribute if found, or null if not present.
     */
    public function getFeePeriodUnit()
    {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:period/@unit');
        if ($result->length > 0) {
            return $result[0]->nodeValue;
        }
        return null;
    }

    /**
     * Retrieves the value of the "refundable" attribute from the XML response.
     *
     * This method uses an XPath query to extract the "refundable" attribute
     * from the specified XML namespace and structure. If the attribute
     * is found, its value is returned. If the attribute is not present,
     * the method returns null.
     *
     * @return string|null The value of the "refundable" attribute, or null if not found.
     */
    public function getFeeRefundable()
    {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:fee/@refundable');
        if ($result->length > 0) {
            return $result[0]->nodeValue;
        }
        return null;
    }

    /**
     * Retrieves the description attribute of the fee element from an XML response.
     *
     * This method uses an XPath object to query the XML document for the fee
     * description attribute under the fee namespace. If the query results in
     * one or more nodes, the method returns the value of the first matching node.
     * If no matching nodes are found, it returns null.
     *
     * @return string|null The fee description if found, or null if not.
     */
    public function getFeeDescription()
    {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:fee/@description');
        if ($result->length > 0) {
            return $result[0]->nodeValue;
        }
        return null;
    }

    /**
     * Retrieves the name value from the XML response using XPath.
     *
     * This method registers a specific namespace for fee elements in the XML and
     * queries the XML document for the `fee:name` node under the specified path.
     * If a matching node is found, its value is returned.
     *
     * @return string|null Returns the name value if found, or null if not present.
     */
    public function getName()
    {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:name');
        if ($result->length > 0) {
            return $result[0]->nodeValue;
        }
    }

    /**
     * Retrieves the fee amount from the XML response using the registered namespace.
     *
     * This method executes an XPath query to locate the fee:fee node within
     * the fee:chkData structure. If the node is found, its value is converted to a float
     * and returned.
     *
     * @return float|null Returns the fee amount as a float if found, or null if not present.
     */
    public function getFeeAmount()
    {
        $xpath = $this->xPath();
        $xpath->registerNamespace('fee', 'urn:ietf:params:xml:ns:fee-0.7');
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/fee:chkData/fee:cd/fee:fee');
        if ($result->length > 0) {
            return floatval($result[0]->nodeValue);
        }
    }
}