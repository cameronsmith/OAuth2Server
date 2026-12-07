<?php

$router = FastRoute\simpleDispatcher(function (FastRoute\RouteCollector $r) {
    /* Password Grant */
    $r->addRoute('POST', '/password', ['App\Controllers\PasswordController', 'authorize']);

    /*
     * Authorization Grant
     *
     * GET /auth-code and GET /implicit are deliberately not routed. They issue codes/tokens on behalf of a user, so
     * they must only be exposed behind a login and consent step. See the README.
     */
    $r->addRoute('POST', '/auth-code', ['App\Controllers\AuthCodeController', 'provideToken']);

    /* Client  Grant */
    $r->addRoute('POST', '/client', ['App\Controllers\ClientController', 'authorize']);

    /* Refresh Grant */
    $r->addRoute('POST', '/refresh', ['App\Controllers\RefreshController', 'authorize']);
});

return $router;