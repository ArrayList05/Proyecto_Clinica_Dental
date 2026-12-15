<?php

return [
    'allowed_origins' => array_filter(array_map(
        'trim',
        explode(',', env(
            'FRONTEND_ORIGINS',
            'http://127.0.0.1:5500,http://localhost:5500,http://127.0.0.1:3000,http://localhost:3000'
        ))
    )),
];
