<?php

namespace App\Http\Api\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Api\Requests\Guides\GetListFormRequest;
use App\Http\Api\Resources\Guides\RGuideCollection;
use App\Modules\Guides\GuidesModule;
use App\Modules\Guides\Requests\GuideGetListRequestDto;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Throwable;

#[OA\Tag(name: "Guides", description: "Guides")]
class GuidesController extends AbstractApiController
{
    #[OA\Get(
        path: "/api/guides",
        operationId: "api.guides.list",
        description: "Возвращает данные о зубах для конкретного вида работы",
        summary: "Возвращает данные о зубах для конкретного вида работы",
        tags: ["Guides"],
        parameters: [
            new OA\Parameter(
                name: "min_experience",
                description: "Фильтр по мин. опыту",
                in: "query",
                schema: new OA\Schema(type: "integer")
            ),
            new OA\Parameter(
                name: "search",
                description: "Поиск по имени",
                in: "query",
                schema: new OA\Schema(type: "string")
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "boolean", example: true),
                        new OA\Property(property: "list", ref: RGuideCollection::class),
                    ]
                )
            )
        ]
    )]
    public function getList(GetListFormRequest $request): JsonResponse
    {
        try {
            // Request DTO
            $dto = (new GuideGetListRequestDto())
                ->setIsActive(true) // active only
                ->setSearch($request->search)
                ->setMinExperience($request->min_experience);

            // Getting list
            $list = GuidesModule::getList($dto);

            return ResponseHelper::success([
                'list' => new RGuideCollection($list),
            ]);
        } catch (Throwable $e) {
            return ResponseHelper::exception($e);
        }
    }
}
