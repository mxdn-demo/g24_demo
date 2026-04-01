<?php

namespace App\Controller\Expenses;

use App\Dto\ExpenseItem\CreateItem;
use App\Exception\FieldsEmpty;
use App\Service\ExtenseItemService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CreateController extends AbstractController
{
    public function __construct(private ExtenseItemService $extenseItemService, private SerializerInterface $serializer, private ValidatorInterface $validator)
    {
    }

    #[Route('/expenses', name: 'app_expense_add', methods: ['POST'])]
    #[IsGranted('ROLE_COMPANY_ADMIN')]
    #[OA\Post(
        path: '/expenses',
        summary: 'Создание статьи расходов',
        tags: ['Expenses'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['name', 'active'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Топливо'
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        nullable: true,
                        example: 'Бензин и дизель'
                    ),
                    new OA\Property(
                        property: 'active',
                        type: 'boolean',
                        example: true
                    ),
                ]
            )
        ),
        responses: [

            new OA\Response(
                response: 200,
                description: 'Статья расходов создана',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'item',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 4),
                                new OA\Property(property: 'name', type: 'string', example: 'Топливо'),
                                new OA\Property(property: 'active', type: 'boolean', example: true),
                                new OA\Property(property: 'description', type: 'string', nullable: true),
                                new OA\Property(property: 'created', type: 'integer', example: 1768563000),
                                new OA\Property(property: 'edited', type: 'integer', example: 1768563000),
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
        $dto = $this->serializer->deserialize(
            $request->getContent(),
            CreateItem::class,
            'json'
        );

        $errors = $this->validator->validate($dto);
        if ($errors->count() > 0) {
            $fieldErrors = [];
            foreach ($errors as $error) {
                $fieldErrors[] = $error->getPropertyPath();
            }
            throw new FieldsEmpty($fieldErrors);
        }

        $result = $this->extenseItemService->create($dto, $this->getUser()->getCompany());

        return $this->json([
            'success' => true,
            'item' => $result->__toJson()
        ]);
    }
}
