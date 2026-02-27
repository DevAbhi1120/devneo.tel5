<?php
if (!function_exists('assetv')) {
    function assetv($path)
    {
        $full = public_path($path);

        if (file_exists($full)) {
            return asset($path) . '?v=' . filemtime($full);
        }

        return asset($path);
    }
}
