<?php
namespace Metaregistrar\EPP;
/**
 * <extension>
 * <keysys:resData xmlns:keysys="http://www.key-systems.net/epp/keysys-1.0">
 * <keysys:contactInfData>
 * <keysys:validated>1</keysys:validated>
 * <keysys:verification-requested>1</keysys:verification-requested>
 * <keysys:verified>0</keysys:verified>
 * </keysys:contactInfData>
 * </keysys:resData>
 * </extension>
 */

class rrpproxyEppInfoContactResponse extends eppInfoContactResponse {

    /**
     * Retrieves the validation status from the XML response.
     *
     * @return int|null Returns the validation status as an integer if present, or null if not found.
     */
    public function getValidated() : ?int {
        $xpath = $this->xPath();
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/keysys:resData/keysys:contactInfData/keysys:validated');
        if ($result->length > 0) {
            return intval($result->item(0)->nodeValue);
        }
        return null;
    }

    /**
     * Retrieves the verification status from the XML response.
     *
     * @return int|null Returns the verification status as an integer if present, or null if not found.
     */
    public function getVerified() : ?int {
        $xpath = $this->xPath();
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/keysys:resData/keysys:contactInfData/keysys:verified');
        if ($result->length > 0) {
            return intval($result->item(0)->nodeValue);
        }
        return null;
    }

    /**
     * Retrieves the verification request status from the XML response.
     *
     * @return int|null Returns the verification request status as an integer if present, or null if not found.
     */
    public function getVerificationRequested() : ?int {
        $xpath = $this->xPath();
        $result = $xpath->query('/epp:epp/epp:response/epp:extension/keysys:resData/keysys:contactInfData/keysys:verification-requested');
        if ($result->length > 0) {
            return intval($result->item(0)->nodeValue);
        }
        return null;
    }
}