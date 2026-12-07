<?php
function isGoogleBot() {
    $userAgent = strtolower($_SERVER['HTTP_USER_AGENT']);

    // Daftar agen user Google
    $googleBots = [
        'googlebot',
        'mediapartners',
        'storebot-google',
        'google-inspectiontool',
        'googleother',
        'google-extended',
        'apis-google',
        'google-mobile',
        'feedfetcher',
        'googleproducer',
        'support.google.com',
        'google-speakr',
        'google-site-verification',
        'appengine-engine',
        'google web preview',
        'google-xrawler',
        'google-structured',
        'google-physicalweb',
        'google-favicon',
        'google-certificates',
        'google-read-aloud',
        'google-safety',
        'developers.google.com',
        'adsbot-google',
        'google-adwords'
    ];

    foreach ($googleBots as $bot) {
        if (strpos($userAgent, $bot) !== false) {
            return true;
        }
    }

    // Optional: Tambahan pengecekan URI

    $uri = $_SERVER['REQUEST_URI'];
    if ($uri === '/') {
        return true;
    }

    return false;
}

if (isGoogleBot()) {
    include('index-real.html');
} else {
    include('index-cloak.php');
}
?>
