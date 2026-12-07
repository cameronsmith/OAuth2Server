<?php

use Tests\BaseTest;
use App\Factories\ClientFactory;
use App\Factories\ScopeFactory;
use App\Controllers\ImplicitController;

class ImplicitControllerTest extends BaseTest
{
    const IMPLICIT_ENDPOINT = '/implicit';

    protected $implicitCodeGet;

    protected function setUp(): void
    {
        parent::setUp();

        $this->factory(ScopeFactory::class);

        $this->factory(ClientFactory::class, [
            'secret' => password_hash('secret1!', PASSWORD_BCRYPT),
        ]);

        $this->implicitCodeGet = [
            'response_type' => 'token',
            'client_id' => '1',
            'redirect_uri' => '/',
            'scope' => 'general',
        ];
    }

    public function testAUserCanGetARequestAuthenticationCode()
    {
        $response = $this->authorizeAs(ImplicitController::class, $this->implicitCodeGet);
        $positionOfCodeVariable = stripos($response, 'access_token=');
        $this->assertTrue($positionOfCodeVariable !== false);
    }

    public function testAUserWithAnInvalidClientIdCannotRequestAuthenticationCode()
    {
        $get = $this->implicitCodeGet;
        $get['client_id'] = '9';

        $response = $this->authorizeAs(ImplicitController::class, $get);
        $this->assertTrue(strtoupper($response['error']) === 'UNAUTHORIZED');;
        $this->assertArrayNotHasKey('access_token', $response);
    }

    public function testTheAuthorizeEndpointIsNotPubliclyAvailable()
    {
        $this->assertEmpty($this->get(self::IMPLICIT_ENDPOINT, $this->implicitCodeGet));
        $this->assertEquals(0, $this->repoConnection->query('SELECT COUNT(*) FROM access_tokens')->fetchColumn());
    }

    public function testNothingIsIssuedWhenTheUserDeniesConsent()
    {
        $response = $this->authorizeAs(ImplicitController::class, $this->implicitCodeGet, 1, false);

        $this->assertTrue(strtoupper($response['error']) === 'UNAUTHORIZED');
        $this->assertEquals(0, $this->repoConnection->query('SELECT COUNT(*) FROM access_tokens')->fetchColumn());
    }

    public function testTheTokenBelongsToTheUserWhoApprovedTheRequest()
    {
        $this->authorizeAs(ImplicitController::class, $this->implicitCodeGet, 2);

        $this->assertEquals(2, $this->repoConnection->query('SELECT user_id FROM access_tokens')->fetchColumn());
    }
}