<?php
// Esempio. Il vero config.php NON è nel repository: lo genera il workflow di deploy dai secrets.
return [
    'host' => 'sqlXXX.infinityfree.com',
    'name' => 'if0_XXXXXXXX_nomedb',
    'user' => 'if0_XXXXXXXX',
    'pass' => '...',
    'admin_hash' => '...', // password_hash() del token amministrativo
];
