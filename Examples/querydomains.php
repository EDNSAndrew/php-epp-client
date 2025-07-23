<?php

require('../autoloader.php');

use Metaregistrar\EPP\rrpproxyEppConnection;
use Metaregistrar\EPP\rrpproxyEppQueryDomainsRequest;


/*
 * This script retrieves a list of domain names matching the provided search string.
 */


if ($argc <= 1) {
    echo "Usage: querydomains.php <searchstring> [<wide>]\n";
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
    $request = new rrpproxyEppQueryDomainsRequest($search, $wide);
    if ($response = $conn->request($request)) {
        echo "Domain List:\n";
        echo "===========\n";

        // Get domains from the response
        $domains = $response->getDomains();

        if ($domains) {
            // Display each domain
            foreach ($domains as $domain) {
                echo "Domain: {$domain->name}\n";
                echo "  ROID: {$domain->roid}\n";
                echo "  Client ID: {$domain->clID}\n";
                echo "  Created by: {$domain->crID} on {$domain->crDate}\n";
                echo "  Updated by: {$domain->upID} on {$domain->upDate}\n";
                echo "  Expires: {$domain->exDate}\n";
                echo "----------\n";
            }

            // Display pagination information
            echo "\nPagination Info:\n";
            echo "  First: " . $response->getFirst() . "\n";
            echo "  Last: " . $response->getLast() . "\n";
            echo "  Limit: " . $response->getLimit() . "\n";
            echo "  Count: " . $response->getCount() . "\n";
            echo "  Total: " . $response->getTotal() . "\n";
            echo "  Has more: " . ($response->hasMore() ? "Yes" : "No") . "\n";
        } else {
            echo "No domains found matching '{$search}'.\n";
        }

        return $response;
    } else {
        echo "ERROR: Failed to get response from server\n";
    }
    return null;
}
