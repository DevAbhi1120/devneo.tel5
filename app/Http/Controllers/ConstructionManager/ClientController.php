<?php

namespace App\Http\Controllers\ConstructionManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Clients;
use App\Http\Traits\ClientTrait;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClientExport;



class ClientController extends Controller
{
    use ClientTrait;
    public function index(){
        $user_id=Auth::user()->id;
        $clients = Clients::with('project')->orderBy('id','DESC')->paginate(20);

        return view('construction_manager.client.index',compact('clients'));
    }

    public function DownloadClientList(){
        $client = Clients::orderBy('id', 'desc')->get();
        if (!$client) {
            abort(401, "Client list not found");
        }
        $fileName   = 'client_list_data' . '.xlsx';
        return Excel::download(new ClientExport($client), $fileName);
    }

    public function create(){
        return view('construction_manager.client.create');
    }

    public function store(Request $request){
        
        $this->validate($request, [
            'client_name'            => 'required',
            'client_abn'             => 'required|numeric|digits:11|unique:clients,client_abn',
            'client_phone'           => 'required|numeric|digits:9|unique:clients,client_phone',
            'client_representative'  => 'required|string',
            'client_rep_email'       => 'required|email|unique:clients,client_rep_email',
            'client_address'         => 'required',
            'client_logo'            => 'mimes:png,jpg,jpeg',
        ]);
        if($request->hasFile('client_logo')) {
            $fileName                    = time().'_'.$request->client_logo->getClientOriginalName();
            $path                        = $request->file('client_logo')->store('public/client_logo');
            $client_logo                 = basename($path);
        }
        $data = [
                    'client_name'=>Str::title($request->client_name),
                    'client_abn'=>$request->client_abn,
                    'client_phone'=>$request->client_phone,
                    'client_representative'=>Str::title($request->client_representative),
                    'client_rep_email'=>$request->client_rep_email,
                    'client_address'=>$request->client_address,
                    'client_logo'=>$client_logo ?? '',
                    'internal_note'=>$request->internal_note ?? '',
                    'created_by'=>Auth::user()->id,
                    'updated_by'=>Auth::user()->id,
                ];
        $client = Clients::create($data);
        if($client){
            return redirect()->route('construction.manager.client.index')
                        ->with('success','Client Added successfully');
        }
    }
    

    public function edit($id){
        $client = Clients::find($id);
        if($client){
            return view('construction_manager.client.edit',compact('client'));
        }else{
            abort(404, "Client not found");
        }
    }

    public function update(Request $request,$id){
        $this->validate($request, [
            'client_name'            => 'required',
            'client_abn'             => 'required|numeric|digits:11|unique:clients,client_abn,'.$id,
            'client_phone'           => 'required|numeric|digits:9|unique:clients,client_phone,'.$id,
            'client_representative'  => 'required|string',
            'client_rep_email'       => 'required|email|unique:clients,client_rep_email,'.$id,
            'client_address'         => 'required',
            'client_logo'            => 'mimes:png,jpg,jpeg',
        ]);

        $client = Clients::find($id);
        if($client){
            if($request->hasFile('client_logo')) {
                $file = 'client_logo/'.$client->client_logo;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->client_logo->getClientOriginalName();
                $path                        = $request->file('client_logo')->store('public/client_logo');
                $client_logo                 = basename($path);
            }
            $client_logo = $client->client_logo;
            $data = [
                        'client_name'=>Str::title($request->client_name),
                        'client_abn'=>$request->client_abn,
                        'client_phone'=>$request->client_phone,
                        'client_representative'=>Str::title($request->client_representative),
                        'client_rep_email'=>$request->client_rep_email,
                        'client_address'=>$request->client_address,
                        'client_logo'=>$client_logo ?? '',
                        'internal_note'=>$request->internal_note ?? '',
                        'created_by'=>Auth::user()->id,
                        'updated_by'=>Auth::user()->id,
                    ];
            $client = $client->update($data);
            if($client){
                return redirect()->route('construction.manager.client.index')
                            ->with('success','Client Update successfully');
            }
        }else{
            abort(404, "Client not found");
        }
        
    }

    public function StatusUpdate(Request $request,$id){
        $client = Clients::find($id);
        if($client){
            $status = $request->status;
            $update = ['status'=>$status];
            $client->update($update);
            $response = ['success'=>true];
        }else{
            $response = ['success'=>false];
        }
        return $response;
    }

    public function show(Request $request,$id){
        $client = Clients::find($id);
        if($client){
            return view('construction_manager.client.show',compact('client'));
        }else{
            abort(404, "Client not found");
        }
    }
    public function delete(Request $request,$id){
        $client = Clients::with('project')->find($id);
        if($client){
            if($client->project->count() == 0){
                $file = 'client_logo/'.$client->client_logo;
                Storage::disk('public')->delete($file);
                $client->delete();
                return redirect()->route('construction.manager.client.index')
                ->with('success','Client Deleted successfully');
            }else{
                return redirect()->route('construction.manager.client.index')
                ->with('error','You cannot delete this client because this client has already been assigned to the project');
            }
        }
        else{
            abort(404, "Client not found");
        }
    }
}
