<?php

namespace App\Controller\Expenses;

use App\Service\ExtenseItemService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;

final class RemoveController extends AbstractController
{
    public function __construct(private ExtenseItemService $extenseItemService)
    {
    }

    #[Route('/expenses/{expenseId}', name: 'app_expense_delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_COMPANY_ADMIN')]
    #[OA\Delete(
        path: '/expenses/{expenseId}',
        summary: 'Удаление статьи расходов',
        tags: ['Expenses'],
        parameters: [
            new OA\PathParameter(
                name: 'id',
                required: true,
                description: 'ID статьи расходов',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [

            new OA\Response(
                response: 200,
                description: 'Статья расходов удалена',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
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
    public function index($expenseId): JsonResponse
    {
        $result = $this->extenseItemService->remove($expenseId, $this->getUser()->getCompany());

        return $this->json([
            'success' => true,
            'item' => $result
        ]);

    }
}
