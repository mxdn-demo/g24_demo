<?php

namespace App\Controller\Depot;

use App\Dto\Depot\CreateItem;
use App\Exception\FieldsEmpty;
use App\Service\DepotService;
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
    public function __construct(private DepotService $depotService, private SerializerInterface $serializer, private ValidatorInterface $validator)
    {
    }

    #[Route('/depots', name: 'app_depot_create', methods: ['POST'])]
    #[IsGranted('ROLE_COMPANY_ADMIN')]
    #[OA\Post(
        path: '/depots',
        description: 'Создаёт новое депо по переданным данным.',
        summary: 'Создать депо',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: '123214'),
                    new OA\Property(property: 'notifyDayValue', type: 'integer', example: '1'),
                    new OA\Property(property: 'notifyMileageValue', type: 'integer', example: '1.0'),
                    new OA\Property(property: 'notifyEngineHoursValue', type: 'float', example: '1'),
                ],
                type: 'object'
            )
        ),
        tags: ['Depot'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Депо успешно создано',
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
                response: 500,
                description: 'Ошибка при создании депо',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'error')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Ошибка при создании депо',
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

        $result = $this->depotService->create($dto, $this->getUser()->getCompany());

        return $this->json([
            'success' => true,
            'item' => $result->__toJson()
        ]);
    }
}
