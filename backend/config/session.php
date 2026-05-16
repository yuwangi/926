<?php

return [
    // session name
    'name'           => 'PHPSESSID',
    // session store type
    'type'           => 'file',
    // session store path
    'store'          => null,
    // session expire time
    'expire'         => 1440,
    // session prefix
    'prefix'         => 'think',
    // var_session_id
    'var_session_id' => '',
    // session domain
    'domain'         => '',
    // session secure
    'secure'         => false,
    // session httponly
    'httponly'       => true,
    // session samesite: strict, lax, none
    'samesite'       => 'Lax',
    // session save path (important for permissions)
    'path'           => '',
];
