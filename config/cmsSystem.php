<?php

// load module config
$module = json_decode(
    file_get_contents(base_path('app/MainCms/config/_module.json')),
    true
);

$interfaces = [];
$alias = [];
$class = [];
foreach ($module as $key => $value) {
    // interface
    if (isset($module[$key]['binding']['interfaces'])) {
        foreach ($module[$key]['binding']['interfaces'] as $keySub => $valSub) {
            $interfaces[$keySub] = $valSub;
        }
    }

    // alias
    if (isset($module[$key]['binding']['alias'])) {
        foreach ($module[$key]['binding']['alias'] as $keySub => $valSub) {
            $alias[$keySub] = $valSub;
        }
    }

    // class
    if (isset($module[$key]['binding']['class'])) {
        foreach ($module[$key]['binding']['class'] as $keySub => $valSub) {
            $class[$keySub] = $valSub;
        }
    }
}

$modules = [];
foreach ($module as $key => $value) {
    if ($module[$key]['active']) {
        // api
        if (isset($module[$key]['api'])) {
            foreach ($module[$key]['api'] as $keyApi => $valueApi) {
                $modules['api'][$keyApi] = $valueApi;
            }
        }

        // index url
        if (isset($module[$key]['index_url'])) {
            foreach ($module[$key]['index_url'] as $keyUrl => $valueUrl) {
                $modules['index_url'][$keyUrl] = $valueUrl;
            }
        }

        // template
        if (isset($module[$key]['template'])) {
            foreach ($module[$key]['template'] as $keyTemplate => $valueTemplate) {
                $modules['template'][$keyTemplate] = $valueTemplate;
            }
        }

        // widget
        if (isset($module[$key]['widget'])) {
            foreach ($module[$key]['widget'] as $keyUrl => $valueUrl) {
                $modules['widget'][$keyUrl] = $valueUrl;
            }
        }

        // widget set
        if (isset($module[$key]['widget_set'])) {
            foreach ($module[$key]['widget_set'] as $keyUrl => $valueUrl) {
                $modules['widget_set'][$keyUrl] = $valueUrl;
            }
        }

        // menu
        if (isset($module[$key]['menu'])) {
            foreach ($module[$key]['menu'] as $keyUrl => $valueUrl) {
                $modules['menu'][$keyUrl] = $valueUrl;
            }
        }
    }
}

return [
    'binding' => [
        'alias' => $alias,
        'interfaces' => $interfaces,
        'class' => $class
    ],
    'lang' => [
        base_path('app/MainCms/lang'),
        lang_path(),
    ],
    'views' => [
        base_path('app/MainCms/resources/views'),
        resource_path('views'),
    ],
    'modules' => $modules,
];