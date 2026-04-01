<?php

namespace App\Controller\Depot;

use App\Service\DepotService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;

final class RemoveController extends AbstractController
{
    public function __construct(private DepotService $depotService)
    {
    }

    #[Route('/depots/{depotId}', name: 'app_depot_remove', methods: ['DELETE'])]
    #[IsGranted('ROLE_COMPANY_ADMIN')]
    #[OA\Delete(
        path: '/depots/{depotId}',
        summary: 'Удалить депо',
        tags: ['Depot'],
        parameters: [
            new OA\PathParameter(
                name: 'depotId',
                description: 'ID депо',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 4)
            )
        ],
        responses: [

            // 200
            new OA\Response(
                response: 200,
                description: 'Депо удалено',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                    ],
                    type: 'object'
                )
            ),

            // 401
            new OA\Response(
                response: 401,
                description: 'Ошибка авторизации',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'success', type: 'boolean', example: false),
                    new OA\Property(property: 'message', type: 'string', example: 'error'),
                ])
            ),

            // 403
            new OA\Response(
                response: 403,
                description: 'Доступ запрещён',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'success', type: 'boolean', example: false),
                    new OA\Property(property: 'message', type: 'string', example: 'error'),
                ])
            ),

            // 404
            new OA\Response(
                response: 404,
                description: 'Депо не найдено',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'success', type: 'boolean', example: false),
                    new OA\Property(property: 'message', type: 'string', example: 'error'),
                ])
            ),

            // 500
            new OA\Response(
                response: 500,
                description: 'Ошибка сервера',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'success', type: 'boolean', example: false),
                    new OA\Property(property: 'message', type: 'string', example: 'error'),
                ])
            ),
        ]
    )]
    public function index($depotId): JsonResponse
    {
        $result = $this->depotService->remove(intval($depotId), $this->getUser()->getCompany());

        return $this->json([
            'success' => $result
        ]);
    }
}
