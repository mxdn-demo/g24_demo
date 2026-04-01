<?php

namespace App\Security;

use App\Entity\Company;
use App\Helper\CompanyHelper;
use App\Repository\TokenRepository;
use App\Service\RightsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

/**
 * @see https://symfony.com/doc/current/security/custom_authenticator.html
 */
class TokenAuthenticator extends AbstractAuthenticator
{
    public const IGNORE_ROUTES = ['app_login', 'app_company_edit_sign','app_company_edit_country', 'nelmio_api_doc.swagger_ui', 'app_company_edit', 'app_company_get', 'app_user_logout', 'app_user_forgot', 'app_user_register'];
    const IGNORE_ROUTES_2 = ['app_login', 'nelmio_api_doc.swagger_ui'];

    private $noCheckCompany = false;

    public function __construct(private TokenRepository $tokenRepository, private RightsService $rightsService)
    {
    }

    /**
     * Called on every request to decide if this authenticator should be
     * used for the request. Returning `false` will cause this authenticator
     * to be skipped.
     */
    public function supports(Request $request): ?bool
    {
        if (in_array($request->attributes->get('_route'), self::IGNORE_ROUTES_2)) {
            return false;
        }
        if (in_array($request->attributes->get('_route'), self::IGNORE_ROUTES)) {
            $this->noCheckCompany = true;
        }
        return true; //$request->headers->has('AUTHORIZATION');
    }

    public function authenticate(Request $request): Passport
    {
        // $apiToken = $request->headers->get('X-AUTH-TOKEN');
        // if (null === $apiToken) {
        // The token header was empty, authentication fails with HTTP Status
        // Code 401 "Unauthorized"
        // throw new CustomUserMessageAuthenticationException('No API token provided');
        // }

        // implement your own logic to get the user identifier from `$apiToken`
        // e.g. by looking up a user in the database using its API key
        // $userIdentifier = /** ... */;

        // return new SelfValidatingPassport(new UserBadge($userIdentifier));
        $token = trim(str_ireplace("Bearer ", "", $request->headers->get('AUTHORIZATION')));
        if (!$token) {
            $token = $request->get('token', '');
        }

        return new SelfValidatingPassport(new UserBadge($token, function($token) {
            return $this->tokenRepository->findUserByToken($token);
        }));
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        if (!$this->noCheckCompany) {
            //проверяем данные по компании
            /** @var Company $company */
            $company = $token->getUser()->getCompany();
            $need = CompanyHelper::checkRequiredData($company);
            if ($need !== null) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Complete registration',
                    'need' => $need
                ], Response::HTTP_FAILED_DEPENDENCY);
            }
        }
        $this->rightsService->init($token->getUser()); //сразу загружаем права
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        $data = [
            'message' => 'Invalid authorization token',
            'success' => false
        ];

        return new JsonResponse($data, Response::HTTP_UNAUTHORIZED);
    }

    // public function start(Request $request, ?AuthenticationException $authException = null): Response
    // {
    //     /*
    //      * If you would like this class to control what happens when an anonymous user accesses a
    //      * protected page (e.g. redirect to /login), uncomment this method and make this class
    //      * implement Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface.
    //      *
    //      * For more details, see https://symfony.com/doc/current/security/experimental_authenticators.html#configuring-the-authentication-entry-point
    //      */
    // }
}
