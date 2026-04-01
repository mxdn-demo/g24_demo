<?php

namespace App\Controller\Consuming;

use App\Dto\Consuming\EditItem;
use App\Exception\FieldsEmpty;
use App\Service\ConsumingService;
use App\Service\DepotService;
use App\Service\ExtenseItemService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use OpenApi\Attributes as OA;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class EditController extends AbstractController
{
    public function __construct(private ConsumingService $consumingService, private SerializerInterface $serializer, private ValidatorInterface $validator)
    {
    }

    #[Route('/consuming/{consumingId}', name: 'app_consuming_edit', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/consuming/{consumingId}',
        summary: 'Изменение записи расхода',
        tags: ['Consuming'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'object',
                        type: 'integer',
                        example: 1,
                        description: 'ID объекта'
                    ),
                    new OA\Property(
                        property: 'expense',
                        type: 'integer',
                        example: 1,
                        description: 'ID статьи расходов'
                    ),
                    new OA\Property(
                        property: 'date',
                        type: 'integer',
                        example: 1768800000,
                        description: 'Дата расхода (UNIX timestamp)'
                    ),
                    new OA\Property(
                        property: 'cost',
                        type: 'number',
                        example: 1200,
                        description: 'Сумма расхода'
                    ),
                ]
            )
        ),
        responses: [

            new OA\Response(
                response: 200,
                description: 'Расход изменен',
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
        /** @var EditItem $dto */
        $dto = $this->serializer->deserialize(
            $request->getContent(),
            EditItem::class,
            'json'
        );

        $dto->id = $consumingId;

        $errors = $this->validator->validate($dto);
        if ($errors->count() > 0) {
            $fieldErrors = [];
            foreach ($errors as $error) {
                $fieldErrors[] = $error->getPropertyPath();
            }
            throw new FieldsEmpty($fieldErrors);
        }

        $result = $this->consumingService->edit($this->getUser()->getCompany(), $dto);

        return $this->json([
            'success' => true,
            'item' => $result->__toJson()
        ]);
    }
}
