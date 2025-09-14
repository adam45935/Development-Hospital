<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSingleServiceRequest;
use App\Interfaces\Services\SingleServiceRepositoryInterface;
use App\App\Http\Controllers\Dashboard\Request;
use Illuminate\Http\Request as HttpRequest;

class SingleServiceControllerController extends Controller
{
    private $SingleService;

    public function __construct(SingleServiceRepositoryInterface $SingleService)
    {
        $this->SingleService = $SingleService;
    }
    public function index()
    {
        return $this->SingleService->index();

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(StoreSingleServiceRequest $request)
    {
         return $this->SingleService->store($request);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSingleServiceRequest $request)
    {
        return $this->SingleService->update($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HttpRequest $request)
    {
        return $this->SingleService->destroy($request);
    }
}
