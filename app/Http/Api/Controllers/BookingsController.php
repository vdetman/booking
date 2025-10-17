<?php

namespace App\Http\Api\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Api\Requests\Bookings\CreateFormRequest;
use App\Http\Api\Requests\Bookings\GetListFormRequest;
use App\Http\Api\Resources\Bookings\RBooking;
use App\Http\Api\Resources\Bookings\RBookingCollection;
use App\Modules\Bookings\BookingsModule;
use App\Modules\Bookings\Exceptions\GuideHasBookingOnThisDateException;
use App\Modules\Bookings\Exceptions\TooManyParticipantsException;
use App\Modules\Bookings\Requests\BookingCreateRequestDto;
use App\Modules\Bookings\Requests\BookingGetListRequestDto;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Throwable;

#[OA\Tag(name: "Bookings", description: "Bookings management")]
class BookingsController extends AbstractApiController
{
    #[OA\Get(
        path: "/api/bookings",
        operationId: "api.bookings.list",
        description: "Получить список бронирований",
        summary: "Получить список бронирований",
        tags: ["Bookings"],
        parameters: [
            new OA\Parameter(
                name: "guide_id",
                description: "Фильтр по ID гида",
                in: "query",
                schema: new OA\Schema(type: "integer")
            ),
            new OA\Parameter(
                name: "date_from",
                description: "Фильтр по дате от",
                in: "query",
                schema: new OA\Schema(type: "string", format: "date")
            ),
            new OA\Parameter(
                name: "date_to",
                description: "Фильтр по дате до",
                in: "query",
                schema: new OA\Schema(type: "string", format: "date")
            ),
            new OA\Parameter(
                name: "search",
                description: "Поиск по названию тура или имени охотника",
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
                        new OA\Property(property: "list", ref: RBookingCollection::class),
                    ]
                )
            )
        ]
    )]
    public function getList(GetListFormRequest $request): JsonResponse
    {
        try {
            // Request DTO
            $dto = (new BookingGetListRequestDto())
                ->setGuideId($request->guide_id)
                ->setDateFrom($request->date_from)
                ->setDateTo($request->date_to)
                ->setSearch($request->search);

            // Getting list
            $list = BookingsModule::getList($dto);

            return ResponseHelper::success([
                'list' => new RBookingCollection($list),
            ]);
        } catch (Throwable $e) {
            return ResponseHelper::exception($e);
        }
    }

    #[OA\Post(
        path: "/api/bookings",
        operationId: "api.bookings.create",
        description: "Создать новое бронирование",
        summary: "Создать новое бронирование",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["tour_name", "hunter_name", "guide_id", "date", "participants_count"],
                properties: [
                    new OA\Property(property: "tour_name", type: "string", example: "Охота на медведя"),
                    new OA\Property(property: "hunter_name", type: "string", example: "Иван Петров"),
                    new OA\Property(property: "guide_id", type: "integer", example: 1),
                    new OA\Property(property: "date", type: "string", format: "date", example: "2025-11-15"),
                    new OA\Property(property: "participants_count", type: "integer", example: 3),
                ]
            )
        ),
        tags: ["Bookings"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Created",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Бронирование успешно создано"),
                        new OA\Property(property: "data", ref: RBooking::class),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: "Ошибка",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "boolean", example: false),
                        new OA\Property(property: "error", type: "string", example: "У гида есть бронь на эту дату"),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Ошибка валидации",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "boolean", example: false),
                        new OA\Property(property: "errors", type: "object", example: ["field" => ["Ошибка в поле"]]),
                    ]
                )
            )
        ],
    )]
    public function create(CreateFormRequest $request): JsonResponse
    {
        try {
            // Request DTO
            $dto = new BookingCreateRequestDto(
                $request->tour_name,
                $request->hunter_name,
                $request->guide_id,
                $request->date,
                $request->participants_count
            );

            // Creating booking
            $booking = BookingsModule::create($dto);

            return ResponseHelper::success([
                'data' => new RBooking($booking),
            ], 'Бронирование успешно создано', 200);
        } catch (TooManyParticipantsException) {
            return ResponseHelper::error(400, 'Макс. кол-во участников: ' . BookingsModule::MAX_PARTICIPANTS_COUNT);
        } catch (GuideHasBookingOnThisDateException) {
            return ResponseHelper::error(400, 'У гида есть бронь на эту дату');
        } catch (Throwable $e) {
            return ResponseHelper::exception($e);
        }
    }
}
