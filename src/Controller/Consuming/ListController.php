<?php

namespace App\Controller\Consuming;

use App\Helper\RestHelper;
use App\Service\ConsumingService;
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
    public function __construct(private ConsumingService $consumingService)
    {
    }

    #[Route('/consuming', name: 'app_consuming_list', methods: ['GET'])]
    #[OA\Get(
        path: '/consuming',
        summary: 'Список расходов по потреблению',
        tags: ['Consuming'],
        parameters: [

            new OA\QueryParameter(
                name: 'object',
                required: false,
                description: 'ID объекта или массив ID объектов',
                schema: new OA\Schema(
                    oneOf: [
                        new OA\Schema(type: 'integer'),
                        new OA\Schema(
                            type: 'array',
                            items: new OA\Items(type: 'integer')
                        )
                    ]
                )
            ),

            new OA\QueryParameter(
                name: 'expense',
                required: false,
                description: 'ID статьи расходов или массив ID',
                schema: new OA\Schema(
                    oneOf: [
                        new OA\Schema(type: 'integer'),
                        new OA\Schema(
                            type: 'array',
                            items: new OA\Items(type: 'integer')
                        )
                    ]
                )
            ),

            new OA\QueryParameter(
                name: 'dateFrom',
                required: false,
                description: 'Дата "с" (UNIX timestamp)',
                schema: new OA\Schema(type: 'integer', example: 1768000000)
            ),

            new OA\QueryParameter(
                name: 'dateTo',
                required: false,
                description: 'Дата "по" (UNIX timestamp)',
                schema: new OA\Schema(type: 'integer', example: 1769000000)
            ),
        ],
        responses: [

            new OA\Response(
                response: 200,
                description: 'Список потреблений',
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
                                        property: 'object',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'name', type: 'string', example: 'TOYOTA'),
                                            new OA\Property(property: 'number', type: 'string', example: '123AA12'),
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

                                    new OA\Property(property: 'date', type: 'integer', example: 1200000),
                                    new OA\Property(property: 'created', type: 'integer', example: 1768810131),
                                    new OA\Property(property: 'edited', type: 'integer', example: 1768810245),
                                    new OA\Property(property: 'cost', type: 'number', example: 1200),
                                ]
                            )
                        ),

                        new OA\Property(
                            property: 'page',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'index', type: 'integer', example: 1),
                                new OA\Property(property: 'size', type: 'integer', example: 25),
                            ]
                        ),

                        new OA\Property(property: 'total', type: 'integer', example: 1),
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
    public function index(Request $request): JsonResponse
    {
        $pageSize = $request->get('pageSize');
        $pageIndex = $request->get('pageIndex');
        $objectId = $request->get('object');
        $expenseId = $request->get('expense');
        $dateFrom = $request->get('dateFrom');
        $dateTo = $request->get('dateTo');
        list($orderBy, $orderType) = RestHelper::getSortField($request->get('order'));

        $result = $this->consumingService->list($this->getUser()->getCompany(), $orderBy, $orderType, $pageIndex, $pageSize, $objectId, $expenseId, $dateFrom, $dateTo);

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
