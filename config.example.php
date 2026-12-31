<?php
/**
 * Engineering Excellence — site configuration.
 * Copy to config.php and edit these values after uploading. Nothing else needs to change.
 */
return [
    // Public address of this subdomain (no trailing slash)
    'site_url'   => 'https://excellence.thefinalleap.top',

    // Main brand site
    'main_url'   => 'https://thefinalleap.top',
    'brand'      => 'The Final Leap',
    'product'    => 'Engineering Excellence',

    // Live product demo
    'demo_url'   => 'https://engg-excellence.onrender.com/',

    // Images are served from the main site. To self-host, copy them into
    // assets/img/ and change this to '/assets/img/'.
    'img_base'   => 'https://thefinalleap.top/assets/img/',

    // Contact details shown on the page
    'email'      => 'support@thefinalleap.top',
    'phone'      => '+91 20 3502 7964',
    'phone_href' => '+912035027964',
    'hours'      => 'Mon–Sat, 9 AM–7 PM IST',

    // Lead form ("Book a discovery call")
    'lead_to'    => 'support@thefinalleap.top',     // where enquiries are emailed
    'mail_from'  => 'no-reply@thefinalleap.top',    // must be a mailbox on your domain in cPanel
    'send_email' => true,                           // send each enquiry by email
    'save_leads' => true,                           // also append each enquiry to leads.csv
    // Folder for leads.csv. Empty = a folder named engineering-excellence-leads one level
    // ABOVE this site's folder (not reachable from the web), falling back to storage/.
    'leads_dir'  => '',

    // Optional Google Analytics 4 measurement ID, e.g. 'G-XXXXXXX'. Leave empty to disable.
    'ga_id'      => '',
];
