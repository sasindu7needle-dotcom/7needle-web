<?php

$persistentRoot = env('PERSISTENT_STORAGE_PATH') ?: storage_path('app');

return [
    /*
    | Keep this outside the deployed Git checkout in production. Hostinger can
    | then replace the application release without replacing CMS data/media.
    */
    'content_root' => $persistentRoot,
    'media_root' => env('MEDIA_STORAGE_PATH')
        ?: rtrim($persistentRoot, '/\\').DIRECTORY_SEPARATOR.'media',
];
