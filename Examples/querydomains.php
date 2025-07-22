<?php

require('../autoloader.php');

use Metaregistrar\EPP\eppConnection;
use Metaregistrar\EPP\eppException;
use Metaregistrar\EPP\rrpproxyEppConnection;
use Metaregistrar\EPP\rrpproxyEppQueryDomainsRequest;
use Metaregistrar\EPP\rrpproxyEppQueryDomainsResponse;


/*
 * This script retrieves a list of domain names matching the provided search string.
 */


if ($argc <= 1) {
    echo "Usage: querydomains.php <search string> [<wide>]\n";
    echo "Please enter a domain name search string\n\n";
    die();
}
$search = $argv[1];
$wide = $argv[2] ?? true;

echo "Retrieving info on " . $search . "\n";
try {
    // Please enter your own settings file here under before using this example
    if ($conn = rrpproxyEppConnection::create('')) {
        // Connect to the EPP server
        if ($conn->login()) {
            echo "Logged in. Attempting to list domains...\n";
            $result = listdomains($conn, $search, $wide);
            $conn->logout();
        }
    }
} catch (Exception $e) {
    die("ERROR: " . $e->getMessage() . "\n\n" . $e->getTraceAsString() . "\n\n");
}

function listdomains($conn, $search, $wide = true) {
    $search = new rrpproxyEppQueryDomainsRequest($search, $wide);
    if ($response = $conn->request($search)) {
        echo "GOT RESPONSE:\n";
        var_dump($response);
    } else {
        echo "ERROR2\n";
    }
    return null;
}