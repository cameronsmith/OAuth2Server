<?php namespace App\Repositories;

use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Repositories\ScopeRepositoryInterface;
use App\Entities\ScopeEntity;

class ScopeRepository implements ScopeRepositoryInterface
{
    protected $repoConnection;

    /**
     * RefreshTokenRepository constructor.
     *
     * @param \App\Repositories\RepositoryConnection $repoConnection
     */
    public function __construct(RepositoryConnection $repoConnection)
    {
        $this->repoConnection = $repoConnection;
    }

    /**
     * Get scope requested.
     *
     * @param string $scopeIdentifier
     * @return ScopeEntity|null
     */
    public function getScopeEntityByIdentifier($scopeIdentifier): ?ScopeEntity
    {
        $sql = 'SELECT * FROM scopes WHERE name=:scope';
        $statement = $this->repoConnection->prepare($sql);
        $statement->bindValue('scope', $scopeIdentifier);
        $statement->execute();

        $scopeRecord = $statement->fetch();

        if (!$scopeRecord) {
            return null;
        }

        $scope = new ScopeEntity();
        $scope->setIdentifier($scopeIdentifier);
        return $scope;
    }

    /**
     * Modify scopes on output if needed.
     *
     * If no scope is provided the `general` scope is added.
     *
     * @param array $scopes
     * @param string $grantType
     * @param ClientEntityInterface $clientEntity
     * @param string|null $userIdentifier
     * @param string|null $authCodeId
     * @return array
     */
    public function finalizeScopes(
        array $scopes,
        $grantType,
        ClientEntityInterface $clientEntity,
        $userIdentifier = null,
        $authCodeId = null
    ): array {
        if (empty($scopes)) {
            $scope = new ScopeEntity();
            $scope->setIdentifier('general');
            $scopes[] = $scope;
        }
        return $scopes;
    }

}