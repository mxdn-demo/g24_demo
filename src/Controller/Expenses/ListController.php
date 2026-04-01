<?php

namespace App\Controller\Expenses;

use App\Helper\RestHelper;
use App\Service\DepotService;
use App\Service\ExtenseItemService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;

final class ListController extends AbstractController
{
    public function __construct(private ExtenseItemService $extenseItemService)
    {
    }

    #[Route('/expenses', name: 'app_expenses_list', methods: ['GET'])]
    #[OA\Get(
        path: '/expenses',
        summary: 'Список статей расходов',
        tags: ['Expenses'],
        parameters: [

            new OA\QueryParameter(
                name: 'active',
                required: false,
                description: 'Фильтр по активности (1 — активные, 0 — неактивные)',
                schema: new OA\Schema(type: 'integer', enum: [0, 1])
            ),

            new OA\QueryParameter(
                name: 'query',
                required: false,
                description: 'Поиск по названию',
                schema: new OA\Schema(type: 'string')
            ),

            new OA\QueryParameter(
                name: 'pageIndex',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),

            new OA\QueryParameter(
                name: 'pageSize',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 25)
            ),

            new OA\QueryParameter(
                name: 'order',
                required: false,
                description: 'Сортировка, например: +id, -id',
                schema: new OA\Schema(type: 'string', example: '-id')
            ),
        ],
        responses: [

            new OA\Response(
                response: 200,
                description: 'Список статей расходов',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [

                        new OA\Property(property: 'success', type: 'boolean', example: true),

                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 3),
                                    new OA\Property(property: 'name', type: 'string', example: 'топливо'),
                                    new OA\Property(property: 'active', type: 'boolean', example: true),
                                    new OA\Property(property: 'description', type: 'string', example: 'бензин и дизель'),
                                    new OA\Property(property: 'created', type: 'integer', example: 1768562649),
                                    new OA\Property(property: 'edited', type: 'integer', example: 1768562649),
                                ]
                            )
                        ),

                        new OA\Property(
                            property: 'page',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'index', type: 'string', example: '1'),
                                new OA\Property(property: 'size', type: 'string', example: '25'),
                            ]
                        ),

                        new OA\Property(property: 'total', type: 'integer', example: 3),
                    ]
                )
            ),

            new OA\Response(
                response: 400,
                description: 'Bad request',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Error'),
                    ]
                )
            ),

            new OA\Response(response: 401, description: 'Unauthorized',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Error'),
                    ]
                )),
            new OA\Response(response: 403, description: 'Forbidden',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Error'),
                    ]
                )),
            new OA\Response(response: 404, description: 'Not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Error'),
                    ]
                )),
            new OA\Response(response: 424, description: 'Failed dependency',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Error'),
                        new OA\Property(
                            property: 'need',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'confidential', type: 'boolean', example: false),
                                new OA\Property(property: 'offer', type: 'boolean', example: false),
                                new OA\Property(property: 'country', type: 'boolean', example: false),
                            ]
                        ),
                    ]
                )),
            new OA\Response(response: 500, description: 'Server error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Error'),
                    ]
                )),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $query = $request->get('query');
        $pageSize = $request->get('pageSize');
        $pageIndex = $request->get('pageIndex');
        $active = $request->get('active');
        list($orderBy, $orderType) = RestHelper::getSortField($request->get('order'));

        $result = $this->extenseItemService->list($this->getUser()->getCompany(), $query, $orderBy, $orderType, $pageIndex, $pageSize, $active);

        return $this->json([
            'success' => true,
            'items' => $result->getItems(),
            'page' => [
                'index' => $result->getPageIndex(),
                'size' => $result->getPageSize()
            ],
            'total' => $result->getTotalSize()
        ]);
    }
}
