<?php

namespace App\Controller\Depot;

use App\Helper\RestHelper;
use App\Service\DepotService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;

final class ListController extends AbstractController
{
    public function __construct(private DepotService $depotService)
    {
    }

    #[Route('/depots', name: 'app_depot_list', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    #[OA\Get(
        path: '/depots',
        description: 'Возвращает список депо с необязательными параметрами фильтрации, сортировки и пагинации.',
        summary: 'Получить список депо',
        tags: ['Depot'],
        parameters: [
            new OA\QueryParameter(
                name: 'query',
                description: 'Поисковый запрос',
                required: false,
                schema: new OA\Schema(type: 'string', example: '123')
            ),
            new OA\QueryParameter(
                name: 'pageSize',
                description: 'Размер страницы',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 10)
            ),
            new OA\QueryParameter(
                name: 'pageIndex',
                description: 'Номер страницы',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
            new OA\QueryParameter(
                name: 'order',
                description: 'Порядок сортировки, например: +id или -name',
                required: false,
                schema: new OA\Schema(type: 'string', example: '+id')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ со списком депо',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 4),
                                    new OA\Property(property: 'name', type: 'string', example: 'My depot'),
                                    new OA\Property(
                                        property: 'company',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 5),
                                            new OA\Property(property: 'name', type: 'string', example: 'axenta_glomos company')
                                        ],
                                        type: 'object'
                                    ),
                                    new OA\Property(property: 'created', type: 'integer', example: 1765268190),
                                    new OA\Property(property: 'edited', type: 'integer', example: 1765268190),
                                    new OA\Property(property: 'notifyDayValue', type: 'integer', example: '1'),
                                    new OA\Property(property: 'notifyMileageValue', type: 'integer', example: '1.0'),
                                    new OA\Property(property: 'notifyEngineHoursValue', type: 'float', example: '1')
                                ],
                                type: 'object'
                            )
                        ),
                        new OA\Property(
                            property: 'page',
                            properties: [
                                new OA\Property(property: 'index', type: 'integer', example: 1),
                                new OA\Property(property: 'size', type: 'integer', example: 25)
                            ],
                            type: 'object'
                        ),
                        new OA\Property(property: 'total', type: 'integer', example: 1)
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
        $query = $request->get('query');
        $pageSize = $request->get('pageSize');
        $pageIndex = $request->get('pageIndex');
        list($orderBy, $orderType) = RestHelper::getSortField($request->get('order'));

        $result = $this->depotService->list($query, $orderBy, $orderType, $pageIndex, $pageSize);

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
