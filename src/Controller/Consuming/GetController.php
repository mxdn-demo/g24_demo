<?php

namespace App\Controller\Consuming;

use App\Service\ConsumingService;
use App\Service\ExtenseItemService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;

final class GetController extends AbstractController
{
    public function __construct(private ConsumingService $consumingService)
    {
    }

    #[Route('/consuming/{consumingId}', name: 'app_consuming_get_one', methods: ['GET'])]
    #[OA\Get(
        path: '/consuming/{consumingId}',
        summary: 'Получение записи расхода',
        tags: ['Consuming'],
        responses: [

            new OA\Response(
                response: 200,
                description: 'Расход',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [

                        new OA\Property(property: 'success', type: 'boolean', example: true),

                        new OA\Property(
                            property: 'item',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),

                                new OA\Property(
                                    property: 'company',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                        new OA\Property(property: 'name', type: 'string', example: 'company name'),
                                    ]
                                ),

                                new OA\Property(
                                    property: 'expense',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                        new OA\Property(property: 'name', type: 'string', example: 'Топливо'),
                                    ]
                                ),
                                new OA\Property(
                                    property: 'object',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                        new OA\Property(property: 'name', type: 'string', example: 'TOYOTA'),
                                        new OA\Property(property: 'number', type: 'string', example: '123AA12'),
                                    ]
                                ),
                                new OA\Property(property: 'date', type: 'integer', example: 1200000),
                                new OA\Property(property: 'created', type: 'integer', example: 1768810131),
                                new OA\Property(property: 'edited', type: 'integer', example: 1768810245),
                                new OA\Property(property: 'cost', type: 'number', example: 1200),
                            ]
                        ),
                    ]
                )
            ),

            new OA\Response(
                response: 400,
                description: 'Bad request',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error'),
                    ]
                )
            ),

            new OA\Response(response: 401, description: 'Unauthorized',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error'),
                    ]
                )),
            new OA\Response(response: 403, description: 'Forbidden',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error'),
                    ]
                )),
            new OA\Response(response: 404, description: 'Not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error'),
                    ]
                )),
            new OA\Response(response: 424, description: 'Failed dependency',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error'),
                    ]
                )),
            new OA\Response(response: 500, description: 'Server error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error'),
                    ]
                )),
        ]
    )]
    public function index($consumingId, Request $request): JsonResponse
    {
        $result = $this->consumingService->get( $this->getUser()->getCompany(), $consumingId);

        return $this->json([
            'success' => true,
            'item' => $result->__toJson()
        ]);

    }
}
