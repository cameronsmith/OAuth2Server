<?php namespace App\Repositories;

use League\OAuth2\Server\Repositories\ClientRepositoryInterface;
use App\Entities\ClientEntity;
use App\Repositories\RepositoryConnection;

class ClientRepository implements ClientRepositoryInterface
{
    protected $repoConnection;

    /**
     * ClientRepository constructor.
     *
     * @param \App\Repositories\RepositoryConnection $repoConnection
     */
    public function __construct(RepositoryConnection $repoConnection)
    {
        $this->repoConnection = $repoConnection;
    }

    /**
     * {@inheritdoc}
     */
    public function getClientEntity($clientIdentifier): ?ClientEntity
    {
        $client = $this->findClient($clientIdentifier);

        if (!$client) {
            return null;
        }

        $clientEntity = new ClientEntity();
        $clientEntity->setIdentifier($clientIdentifier);
        $clientEntity->setName($client['name']);
        $clientEntity->setRedirectUri($client['redirect_uri']);
        $clientEntity->setConfidential($client['is_confidential']);

        return $clientEntity;
    }

    /**
     * {@inheritdoc}
     */
    public function validateClient($clientIdentifier, $clientSecret, $grantType): bool
    {
        $client = $this->findClient($clientIdentifier);

        if (!$client) {
            return false;
        }

        return !$client['is_confidential'] || password_verify((string) $clientSecret, $client['secret']);
    }

    /**
     * Find a client's record.
     *
     * @param string $clientIdentifier
     * @return array|bool
     */
    protected function findClient($clientIdentifier)
    {
        $stmt = $this->repoConnection->prepare('SELECT * FROM clients WHERE id = :id');
        $stmt->execute([
            'id' => $clientIdentifier
        ]);

        return $stmt->fetch();
    }
}
