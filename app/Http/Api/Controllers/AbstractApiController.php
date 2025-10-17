<?php

namespace App\Http\Api\Controllers;

use App\Http\Controllers\Controller;
use OpenApi\Attributes as OA;

#[OA\Info(version: "1.0.0", title: "API")]
abstract class AbstractApiController extends Controller
{

}
