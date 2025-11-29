<?php

if (!function_exists('formatDateTime')) {
    function formatDateTime($dateTime, $format = 'd M, Y H:i:s')
    {
        return \Carbon\Carbon::parse($dateTime)->format($format);
    }
}

if (!function_exists('getDistinctModuleNamesFromPermissionArray')) {
    function getDistinctModuleNamesFromPermissionArray($permissions)
    {
        $permissionArray = [];

        foreach ($permissions as $permission) {
            array_push($permissionArray, (explode('-', $permission->name)[0]));
        }

        return array_unique($permissionArray);
    }
}

if (!function_exists('getModuleDisplayName')) {
    function getModuleDisplayName($name)
    {
        return Str::title(Str::snake($name, ' '));
    }
}

if (!function_exists('getFieldDisplayName')) {
    function getFieldDisplayName($name)
    {
        return Str::title(str_replace('_', ' ', ucwords($name)));
    }
}