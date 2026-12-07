<?php namespace App\Entities;

use League\OAuth2\Server\Entities\AccessTokenEntityInterface;
use League\OAuth2\Server\Entities\Traits\AccessTokenTrait;
use League\OAuth2\Server\Entities\Traits\EntityTrait;
use League\OAuth2\Server\Entities\Traits\TokenEntityTrait;

class AccessTokenEntity implements AccessTokenEntityInterface
{
    use AccessTokenTrait, TokenEntityTrait, EntityTrait;

    /**
     * Get the token's subject.
     *
     * Overrides the trait, which uses the bare client id when there is no user. Client and user ids are both
     * sequential integers, so client 1's token would look like it belonged to user 1.
     *
     * @return string
     */
    private function getSubjectIdentifier(): string
    {
        return $this->getUserIdentifier() ?? 'client:' . $this->getClient()->getIdentifier();
    }
}