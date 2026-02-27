<?php

namespace App\Http\Controllers\Contract;
use App\Http\Controllers\Controller;
use App\Models\Clients;
use App\Http\Traits\ClientTrait;

class ClientController extends Controller
{
    use ClientTrait;
    public function index(){
        $clients = Clients::with('project')->orderBy('id','DESC')->paginate(20);
        return view('contract.client.index',compact('clients'));
    }
}
