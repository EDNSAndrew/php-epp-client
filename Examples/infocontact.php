<?php
require('../autoloader.php');

use Metaregistrar\EPP\eppConnection;
use Metaregistrar\EPP\eppContactHandle;
use Metaregistrar\EPP\eppException;
use Metaregistrar\EPP\eppInfoContactRequest;

/*
 * This script retrieves all information for a specific domain name
 */


if ($argc <= 1) {
    echo "Usage: infocontact.php <contactID>\n";
    echo "Please enter a contact to retrieve\n\n";
    die();
}
$contactID = $argv[1];

echo "Retrieving info on " . $contactID . "\n";
try {
    // Please enter your own settings file here under before using this example
    if ($conn = eppConnection::create('settings.ini')) {
        // Connect to the EPP server
        if ($conn->login()) {
            $result = infocontact($conn, $contactID);
            $conn->logout();
        }
    }
} catch (eppException $e) {
    echo "ERROR: " . $e->getMessage() . "\n\n";
}

/**
 * @param $conn eppConnection
 * @param $contactID
 *
 * @return string
 */
function infocontact($conn, $contactID) {
    try {
        $info = new eppInfoContactRequest(new eppContactHandle($contactID));
        if ($response = $conn->request($info)) {
            $c = $response->getContact();
            echo "Info contact for " . $response->getContactId() . ":\n";
            echo "Created on " . $response->getContactCreateDate() . "\n";
            echo "Last update on ".($response->getContactUpdateDate() ?? 'NONE')."\n";
            echo "Name: ".$response->getContactName()."\n";
            echo "Org: ".$response->getContactCompanyname()."\n";
            echo "Email: ".$response->getContactEmail()."\n";
            echo "Phone: ".$response->getContactVoice()."\n";
            echo "Fax: ".$response->getContactFax()."\n";
            echo "Address: ".$response->getContactStreet()."\n";
            echo "Postal code: ".$response->getContactZipcode()."\n";
            echo "City: ".$response->getContactCity()."\n";
            echo "State:  ".$response->getContactProvince()."\n";
            echo "Country: ".$response->getContactCountrycode()."\n";
            echo "Validated: ".$response->getValidated()."\n";
            echo "Verified: ".$response->getVerified()."\n";
            echo "Verification Requested: ".$response->getVerificationRequested()."\n";
            echo "Status:";
            foreach ($response->getContactStatus() as $status) {
                echo "  ".$status."\n";
            }
        } else {
            echo "ERROR2\n";
            return false;
        }
    } catch(eppException $e) {
        echo "ERROR: " . $e->getMessage() . "\n\n";
        return false;
    }
}