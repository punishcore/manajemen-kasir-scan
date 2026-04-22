<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockLogStoreRequest;
use App\Http\Requests\StockLogUpdateRequest;
use App\Http\Resources\StockLogCollection;
use App\Http\Resources\StockLogResource;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class StockLogController extends Controller
{
    public function index(Request $request): StockLogCollection
    {
        $stockLogs = StockLog::all();

        return new StockLogCollection($stockLogs);
    }

    public function store(StockLogStoreRequest $request): StockLogResource
    {
        $stockLog = StockLog::create($request->validated());

        return new StockLogResource($stockLog);
    }

    public function show(Request $request, StockLog $stockLog): StockLogResource
    {
        return new StockLogResource($stockLog);
    }

    public function update(StockLogUpdateRequest $request, StockLog $stockLog): StockLogResource
    {
        $stockLog->update($request->validated());

        return new StockLogResource($stockLog);
    }

    public function destroy(Request $request, StockLog $stockLog): Response
    {
        $stockLog->delete();

        return response()->noContent();
    }
}
