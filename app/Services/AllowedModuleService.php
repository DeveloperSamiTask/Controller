<?php

namespace App\Services;

use App\Models\Module;

class AllowedModuleService
{
    public function getModules()
    {
        $kiosksAllowed = explode(',', auth()->user()->kiosks_allowed);

        return Module::whereIn('id', function ($query) use ($kiosksAllowed) {
            $query->select('module_id')
                ->from('kiosks')
                ->whereIn('id', $kiosksAllowed)
                ->groupBy('module_id');
        })->select('id', 'name')->get();
    }
}
