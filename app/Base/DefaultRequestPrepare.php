<?php

namespace App\Base;

class DefaultRequestPrepare
{
    /**
     * Prepare request jika dibutuhkan
     */
    public function prepare(&$controller, &$request, $isListRequest = false): bool
    {
        if ($isListRequest) {
            $controller->buildParams();
        } else {
            $controller->setParams([
                'input'=>$request->all(),
                'query'=>$request->query(),
                'route'=>$request->route()->parameters
            ]);
        }
        
        return true;
    }
}
