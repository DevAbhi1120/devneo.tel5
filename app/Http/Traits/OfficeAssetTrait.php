<?php
namespace App\Http\Traits;
use App\Models\{User,OfficeAssets};
use Illuminate\Support\Facades\Storage;
trait OfficeAssetTrait {
    public static function getAttachmentUrl($file){
		$url                 = '';
		$fileName            = 'attachment/'.$file;
		if(!Storage::exists($fileName)) {
			$url = Storage::url($fileName); 
		}
		return $url;
    }

    public function datatbale($request){
      $columns = array( 
			0 =>'asset_type', 
			1 =>'asset_id', 
			2 =>'status', 
			3 =>'status', 
			4 =>'comments', 
			5 =>'action', 
		);
        $totalData      = OfficeAssets::count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $timesheet        = OfficeAssets::where('user_id',Auth::user()->id);  
        $assetTypeFilter = $request->input('columns.1.search.value');
        if (!empty($assetTypeFilter)) {
            $timesheet->where('asset_type', 'LIKE', '%' . $assetTypeFilter . '%');
        }
        $assetIdFilter = $request->input('columns.2.search.value');
        if (!empty($assetIdFilter)) {
            $timesheet->where('asset_id', 'LIKE', '%' . $assetIdFilter . '%');
        }
        $statusFilter = $request->input('columns.3.search.value');
        if (!empty($statusFilter)) {
            $timesheet->where('status', $statusFilter);
        }
        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->get();
        $data = array();
        if(!empty($timesheet)){
			$i =0;
			foreach ($timesheet as $row){
				$i++;
				$edit                         =   route('timesheet.user.edit',$row->id);
				$update_route                 =   route('timesheet.user.update',$row->id);
				$delete                       =   route('timesheet.user.delete',$row->id);
				$url                          =   route('timesheet.list.index');
				$show                         =   route('timesheet.user.show',$row->id);
				$show                         =   "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
				$editbtn                      =   "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
				$delbtn                       =   "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
				if($row->status == 0){
					$action                       =   $editbtn.''.$show.''.$delbtn;
				} else if($row->status == 3){
					$action                       =   $editbtn.''.$show;
				} else if($row->status == 1){
					$action                       =   $show;
				} else{
					$action                       =   '';
				}
				$token                        	  =   csrf_field();
				$user                             =   User::with('contract')->find($row->user_id);
				$date                             =   \Carbon\Carbon::parse($row->created_at)->format('d/m/Y');
				$nestedData['timesheet_submitted']=   isset($date) && $date ? date('d-m-Y',strtotime($date)) : '';
				$nestedData['employer_name']      =   $user->name ?? '';
				$nestedData['timesheet_date']     =   isset($date) && $date ? date('d-m-Y',strtotime($date)) : '';
				$nestedData['comments']           =   $row->details->comment ?? '';
				$nestedData['status']             =   ($row->status == 0 || $row->status == 3) ? '<span class="pending">TO BE APPROVED</span>' : '<span class="approved">APPROVED</span>';
				$nestedData['action']             =   $action;
				$data[]                           =   $nestedData;
			}
        }
        $json_data = array(
			"draw"            => intval($request->input('draw')),  
			"recordsTotal"    => intval($totalData),  
			"recordsFiltered" => intval($totalFiltered), 
			"data"            => $data   
		);
        return json_encode($json_data,true); 
    }
}