<?php namespace App\Helpers;

use Psr\Http\Message\ServerRequestInterface;

class JsonBody
{
    /**
     * Parse a JSON request body, leaving any other content type untouched.
     *
     * @param ServerRequestInterface $request
     * @return ServerRequestInterface
     */
    public static function parse(ServerRequestInterface $request) {
        if (stripos($request->getHeaderLine('Content-Type'), 'application/json') !== 0) {
            return $request;
        }

        $body = json_decode((string) $request->getBody(), true);

        return $request->withParsedBody(is_array($body) ? $body : null);
    }
}
