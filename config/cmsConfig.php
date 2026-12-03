<?php

// load helper
require app_path('Helpers/Helper.php');

// CLIENT ----------------------------------------------------------------------
$client = json_decode(file_get_contents(base_path('app/MainCms/config/client.json')), true);
if (file_exists(base_path('app/MainCms/config/_client.json'))) {
    $tmpClient = json_decode(file_get_contents(base_path('app/MainCms/config/_client.json')), true);
    $client = recuresive_array_merge($client, $tmpClient);
} else {
    file_put_contents(base_path('app/MainCms/config/_client.json'), json_encode($client, JSON_PRETTY_PRINT));
}
// END CLIENT ------------------------------------------------------------------

// SYSTEM ----------------------------------------------------------------------
$system = json_decode(file_get_contents(base_path('app/MainCms/config/system.json')), true);
if (file_exists(base_path('app/MainCms/config/_system.json'))) {
    $tmpSystem = json_decode(file_get_contents(base_path('app/MainCms/config/_system.json')), true);
    $system = recuresive_array_merge($system, $tmpSystem);
} else {
    file_put_contents(base_path('app/MainCms/config/_system.json'), json_encode($system, JSON_PRETTY_PRINT));
}
// END SYSTEM ------------------------------------------------------------------

// MODULE ----------------------------------------------------------------------
$module = json_decode(file_get_contents(base_path('app/MainCms/config/module.json')), true);
if (file_exists(base_path('app/MainCms/config/_module.json'))) {
    $tmpModule = json_decode(file_get_contents(base_path('app/MainCms/config/_module.json')), true);
    $module = recuresive_array_merge($module, $tmpModule);
} else {
    file_put_contents(base_path('app/MainCms/config/_module.json'), json_encode($module, JSON_PRETTY_PRINT));
}
// END MODULE ------------------------------------------------------------------

return [
    'client' => $client,
    'system' => $system,
    'module' => $module,
    'website' => [],
];