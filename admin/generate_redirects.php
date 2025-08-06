<?php
/**
 * This is a utility script to help create redirects for the admin pages to the new tabbed interface
 * It can be run locally to generate the redirect code for each admin page
 */

$adminFiles = [
    'news_add.php' => [
        'tab' => 'news',
        'action' => 'add'
    ],
    'news_edit.php' => [
        'tab' => 'news',
        'action' => 'edit',
        'params' => ['id']
    ],
    'news_delete.php' => [
        'tab' => 'news',
        'action' => 'delete',
        'params' => ['id']
    ],
    'live_add.php' => [
        'tab' => 'live',
        'action' => 'add'
    ],
    'live_edit.php' => [
        'tab' => 'live',
        'action' => 'edit',
        'params' => ['id']
    ],
    'live_delete.php' => [
        'tab' => 'live',
        'action' => 'delete',
        'params' => ['id']
    ],
    'members.php' => [
        'tab' => 'members'
    ],
    'holidays_add.php' => [
        'tab' => 'holidays',
        'action' => 'add'
    ],
    'holidays_edit.php' => [
        'tab' => 'holidays',
        'action' => 'edit',
        'params' => ['id']
    ],
    'holidays_delete.php' => [
        'tab' => 'holidays',
        'action' => 'delete',
        'params' => ['id']
    ],
    'holidays_sync.php' => [
        'tab' => 'holidays',
        'action' => 'sync'
    ],
    'events_add.php' => [
        'tab' => 'events',
        'action' => 'add'
    ],
    'events_edit.php' => [
        'tab' => 'events',
        'action' => 'edit',
        'params' => ['id']
    ],
    'events_delete.php' => [
        'tab' => 'events',
        'action' => 'delete',
        'params' => ['id']
    ],
    'featured_media.php' => [
        'tab' => 'media',
        'action' => 'featured'
    ]
];

// Generate redirect code for each file
foreach ($adminFiles as $filename => $config) {
    $redirectCode = '<?php
session_start();
require_once \'../config/db.php\';
require_once \'../includes/auth.php\';

// Check if the user is logged in
if (!isLoggedIn()) {
    header(\'Location: login.php\');
    exit();
}

// Redirect to the new tabbed interface';

    if (isset($config['params']) && !empty($config['params'])) {
        $redirectCode .= '
// Preserve query parameters
$params = [];';
        
        foreach ($config['params'] as $param) {
            $redirectCode .= '
if (isset($_GET[\''.$param.'\'])) {
    $params[] = \''.$param.'=\' . urlencode($_GET[\''.$param.'\']);
}';
        }
        
        $redirectCode .= '
// Add any other GET parameters that might be needed
foreach ($_GET as $key => $value) {
    if (!in_array($key, [\''.implode('\', \'', $config['params']).'\'])) {
        $params[] = $key . \'=\' . urlencode($value);
    }
}';
        
        $redirectCode .= '

// Construct the redirect URL
$redirectURL = \'index.php?tab='.$config['tab'].'\'';
        
        if (isset($config['action'])) {
            $redirectCode .= ' . \'&action='.$config['action'].'\'';
        }
        
        $redirectCode .= ';
if (!empty($params)) {
    $redirectURL .= \'&\' . implode(\'&\', $params);
}

header(\'Location: \' . $redirectURL);
exit();
?>';
    } else {
        $redirectCode .= '
header(\'Location: index.php?tab='.$config['tab'].'\'';
        
        if (isset($config['action'])) {
            $redirectCode .= ' . \'&action='.$config['action'].'\'';
        }
        
        $redirectCode .= ');
exit();
?>';
    }
    
    echo "=== $filename ===\n";
    echo $redirectCode . "\n\n";
}
?>
