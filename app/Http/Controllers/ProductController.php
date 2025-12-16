<?php

namespace App\Http\Controllers;

use App\React\Resources\ProductResource;

class ProductController extends BaseResourceController
{
    protected string $resource = ProductResource::class;
}