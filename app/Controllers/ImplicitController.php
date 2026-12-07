<?php namespace App\Controllers;

use League\OAuth2\Server\Grant\ImplicitGrant;
use App\Entities\UserEntity;
use League\OAuth2\Server\Exception\OAuthServerException;
use Exception;
use App\Exceptions\ImplicitException;

class ImplicitController extends ApiController
{
    /**
     * Authorize a user + client with an implicit grant.
     *
     * The caller must have authenticated the user and asked for their consent.
     *
     * @param UserEntity $user
     * @param bool $approved
     * @return \Psr\Http\Message\ResponseInterface|string
     * @throws ImplicitException
     */
    public function authorize(UserEntity $user, $approved) {
        $authorizationServer = $this->getAuthorizationServer();

        $authorizationServer->enableGrantType(
            new ImplicitGrant(new \DateInterval(getenv('ACCESS_TOKEN_EXPIRE')))
        );

        try {
            $authRequest = $authorizationServer->validateAuthorizationRequest($this->request);

            $authRequest->setUser($user);

            $authRequest->setAuthorizationApproved($approved);

            return $authorizationServer->completeAuthorizationRequest($authRequest, $this->response);
        } catch (OAuthServerException $exception) {
            return $this->respondUnauthorized();
        } catch (Exception $exception) {
            throw new ImplicitException($exception->getMessage());
        }
    }
}