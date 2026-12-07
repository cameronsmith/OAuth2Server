<?php namespace Tests;

use PHPUnit\Framework\TestCase;
use Tests\CreateApplication;
use Slim\Psr7\Factory\ServerRequestFactory;
use App\Helpers\JsonBody;
use App\Repositories\RepositoryConnection;
use App\Helpers\Path;
use App\Entities\UserEntity;
use Slim\Psr7\Response;

abstract class BaseTest extends TestCase
{
    use CreateApplication;

    const POST = 'POST';
    const GET = 'GET';

    protected $app;
    protected $repoConnection;

    /**
     * Setup test application.
     */
    protected function setUp(): void {
        parent::setUp();

        $this->runMigrations();
        $this->app = $this->getAppInstance();
        $this->repoConnection = $this->makeRepoConnection();
    }

    /**
     * Make a post request to the application.
     *
     * @param $uri
     * @param array $body
     * @param array $headers
     * @return mixed
     */
    public function post($uri, $body = [], $headers = []) {
        $this->createRequest(self::POST, $body, $uri, $headers);
        return json_decode((string) $this->app->run(), true);
    }

    /**
     * Make a get request to the application.
     *
     * @param $uri
     * @param $body
     * @param array $headers
     * @return mixed
     */
    public function get($uri, $body, $headers = []) {

        $request = $this->arrayToUrlRequest($body);
        $uri .= $request;
        $this->createRequest(self::GET, [], $uri, $headers);
        $response = (string) $this->app->run();
        $jsonResponse = json_decode($response, true);

        return (json_last_error() == JSON_ERROR_NONE ? $jsonResponse : $response);
    }

    /**
     * Call a controller's authorize method as a logged in user.
     *
     * These methods have no public route as they require a login and consent step.
     *
     * @param $controller
     * @param array $query
     * @param int $userId
     * @param bool $approved
     * @return array|string The decoded error, or the url the user is redirected to.
     */
    protected function authorizeAs($controller, array $query, $userId = 1, $approved = true) {
        $request = $this->makeRequest(self::GET, '/' . $this->arrayToUrlRequest($query));

        $response = (new $controller($request, new Response(), $this->repoConnection))
            ->authorize(new UserEntity((string) $userId), $approved);

        return is_string($response) ? json_decode($response, true) : $response->getHeaderLine('Location');
    }

    /**
     * Phrase an array to a url request.
     *
     * @param array $array
     * @return string
     */
    protected function arrayToUrlRequest(array $array) {
        $requestVariables = [];
        foreach($array as $key => $value) {
            $requestVariables[] = "$key=$value";
        }

        return '?' . implode('&', $requestVariables);
    }


    /**
     * Create a request.
     *
     * This will override the original request held in the app.
     *
     * @param $method
     * @param array $body
     * @param $uri
     * @param array $headers
     */
    protected function createRequest($method, $body, $uri, $headers = []) {
        $this->app->bindSingleton($this->makeRequest($method, $uri, $body, $headers));
    }

    /**
     * Make a JSON request.
     *
     * @param $method
     * @param $uri
     * @param array $body
     * @param array $headers
     * @return \Psr\Http\Message\ServerRequestInterface
     */
    protected function makeRequest($method, $uri, $body = [], $headers = []) {
        $request = (new ServerRequestFactory())->createServerRequest($method, $uri);

        foreach ($headers + ['Content-Type' => 'application/json'] as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        $request->getBody()->write(json_encode($body));

        return JsonBody::parse($request);
    }

    /**
     * Make a repo connection.
     *
     * @return RepositoryConnection
     */
    protected function makeRepoConnection() {
        return RepositoryConnection::getConnectionInstance([
            'file' => Path::getStoragePath() . DIRECTORY_SEPARATOR . getenv('DB_FILE')
        ]);
    }

    /**
     * From a factory persist.
     *
     * @param $factory
     * @param array $data
     * @return mixed
     */
    protected function factory($factory, array $data = []) {
        return $factory::create($data)->persist($this->repoConnection);
    }
}