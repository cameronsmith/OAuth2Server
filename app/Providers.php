<?php namespace App;

class Providers
{
    const APP = [
        'Psr\Http\Message\ServerRequestInterface' => 'Slim\Psr7\Request',
        'Psr\Http\Message\ResponseInterface' => 'Slim\Psr7\Response',
    ];
}