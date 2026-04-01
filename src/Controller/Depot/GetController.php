<?php

namespace App\Controller\Depot;

use App\Service\DepotService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;

final class GetController extends AbstractController
{
    public function __construct(private DepotService $depotService)
    {
    }

    #[Route('/depots/{depotId}', name: 'app_depot_get', methods: ['GET'])]
    # [IsGranted('ROLE_COMPANY_ADMIN')]
    #[OA\Get(
        path: '/depots/{depotId}',
        description: 'Возвращает данные депо по его идентификатору.',
        summary: 'Получить депо по ID',
        tags: ['Depot'],
        parameters: [
            new OA\PathParameter(
                name: 'depotId',
                description: 'ID депо',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 5)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Депо найдено',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'item',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 5),
                                new OA\Property(property: 'name', type: 'string', example: '123214'),
                                new OA\Property(
                                    property: 'company',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 5),
                                        new OA\Property(property: 'name', type: 'string', example: 'axenta_glomos company')
                                    ],
                                    type: 'object'
                                ),
                                new OA\Property(property: 'created', type: 'integer', example: 1765366231),
                                new OA\Property(property: 'edited', type: 'integer', example: 1765366231),
                                new OA\Property(property: 'notifyDayValue', type: 'integer', example: '1'),
                                new OA\Property(property: 'notifyMileageValue', type: 'integer', example: '1.0'),
                                new OA\Property(property: 'notifyEngineHoursValue', type: 'float', example: '1')
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Депо не найдено',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Not found')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Ошибка сервера',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error')
                    ],
                    type: 'object'
                )
            )
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $result = $this->depotService->get(intval($request->attributes->get('_route_params')['depotId'] ?? 0));

        return $this->json([
            'success' => true,
            'item' => $result->__toJson()
        ]);
    }
}
