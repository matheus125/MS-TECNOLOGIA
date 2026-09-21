<?php

return [
    /*
    | internal: one company using the platform;
    | saas: tenant is mandatory for every non-super-admin user;
    | hybrid: the internal tenant and external tenants coexist.
    */
    'mode' => env('TENANCY_MODE', 'hybrid'),

    'modes' => ['internal', 'saas', 'hybrid'],
];
