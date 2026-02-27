<?php

namespace App\Http\Traits;
use App\Models\{User,Settings,Projects,ProjectMaterials,ProjectPlants,ProjectLabours,Variation,ClaimPaymentSummaries,DiaryProductCategories,DiaryProducts,ProjectRegions};

trait ProjectTrait {
   public function getContractTypes(){
      return Settings::where(['key'=>'contract_type_name','name'=>'project','type'=>1])->get();
   }

   public function getPaymentTerms(){
      return Settings::where(['key'=>'payment_term_day','name'=>'project','type'=>1])->get();
   }

   public function CalculatorCompletionAmount($request){
		if(isset($request->project_id) && !empty($request->project_id)){
			$project          = Projects::find($request->project_id);
			$percentage       = $request->percentage;
			$type             = $request->type;
			$contract_value   = $project->contract_value;
			if(!empty($contract_value) && !empty($percentage)){
				$amount         = ($percentage / 100) * $contract_value;
				$amount         = number_format((float)$amount, 2, '.', '');
				$response       = ['success'=>true,'message'=>'Calculation amount','value'=>$amount];
			}else if(!empty($contract_value) && $percentage == 0 && $percentage !=null){
				$response       = ['success'=>true,'message'=>'Calculation amount','value'=>0];
			} else{
				$response = ['success'=>false,'message'=>'Oops something went wrong please try again','amount'=>''];
			}
		} else {
			$response = ['success'=>false,'message'=>'Oops something went wrong please try again','amount'=>''];
		}
		return $response;
   	}

   	public function getMaterialList($request){
      	$columns  = array( 
			0 =>'item', 
			1 =>'category_id', 
			2 =>'supplier', 
			3 =>'unit', 
			4 =>'rate', 
			5 =>'dockets', 
			6 =>'add_to_diary', 
			7 =>'action',
      	);
		$totalData      = ProjectMaterials::count();
		$totalFiltered  = $totalData; 
		$limit            = $request->input('length');
		$start            = $request->input('start');
		$order            = $columns[$request->input('order.0.column')];
		$dir              = $request->input('order.0.dir');
		$materials        =  new ProjectMaterials();                    
		if(!empty($request->input('columns.1.search.value'))){  
			$search     =   $request->input('columns.1.search.value');
			$materials  =   $materials->where('name', 'LIKE', '%'.$search.'%');
		}
		if(!empty($request->input('columns.2.search.value'))){  
			$search     =   $request->input('columns.2.search.value');
			$materials  =   $materials->where('code_name', 'LIKE', '%'.$search.'%');
		}
		if(!empty($request->input('columns.3.search.value'))){  
			$search     =   $request->input('columns.3.search.value');
			$materials  =   $materials->where('assign_margin', 'LIKE', '%'.$search.'%');
		}
		$totalFiltered  = $materials->count();
		$materials      = $materials->with('supplier_item')->offset($start)
		->limit($limit)
		->orderBy($order,$dir)
		->get();
		$data = array();
		if(!empty($materials))
		{
			$i =0;
			foreach ($materials as $row){
				$category_name = "";
				if($row->category_id !="") {
					$category = DiaryProductCategories::find($row->category_id);
					$category_name = $category['name'];
				}
				$diary_product_name = "";
				if ($row->item !== "" && is_numeric($row->item)) {
					$category = DiaryProducts::find($row->item);
					$diary_product_name = $category['name'];
				}
				$referer = $_SERVER['HTTP_REFERER'];
				$url = url('/');
				$i++;
				$edit                         =   route('admin.project.material.edit',$row->id);
				$update_route                 =   route('admin.project.material.update',$row->id);
				$delete                       =   route('admin.project.material.delete',$row->id);
				$addtodiary                   =   route('admin.project.material.addtodairy');
				if($referer !== $url.'/admin/project/material/listing'){
					$material_data                =   json_encode(['item'=>$row->item,'project_id'=>$row->project_id,'unit'=>$row->unit,'supplier'=>$row->supplier,'rate'=>$row->rate,'is_docket'=>$row->is_docket,'add_to_diary'=>$row->add_to_diary, 'category_id'=>$row->category_id]);
				}

				if($referer === $url.'/admin/project/material/listing'){
					$editbtn = "<a href='" . route('admin.project.material.editMaterial', [$row->id, $row['project_id']]) . "' title='Edit Material'> <i class='fa fa-pencil'></i></a>";
				} else {
					$editbtn                      =   "<a href='javascript:void(0)' data-material='{$material_data}' data-route='{$update_route}' class='edit_material' data-form='edit-material-form' data-modal='edit-project-material-modal' data-toggle='tooltip' data-placement='top' title='Edit Material'> <i class='fa fa-pencil'></i></a>";
				}
				$delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete_material' data-toggle='tooltip' data-placement='top' title='Delete Material'> <i class='fa fa-trash'></i></a>";
				$action                       =   $editbtn.''.$delbtn;
				$token                        =   csrf_field();
				$checked                      =   ($row->add_to_diary == 1 ? 'checked' : '');
				$nestedData['item']           =   $diary_product_name;
				$nestedData['category_id']    =   $category_name;
				$nestedData['supplier']       =   $row->supplier_item->name ?? '';
				$nestedData['unit']           =   $row->material_unit;
				$nestedData['rate']           =   '$'.$row->rate;
				$nestedData['dockets']        =   ($row->is_docket == 1 ? 'YES' : 'NO');
				$nestedData['add_to_diary']   =   '<input type="checkbox"  '.$checked.' data-route="'.$addtodiary.'" class="material_add_to_diary" data-mid="'.$row->id.'" value="'.$row->add_to_diary.'" id="add_to_diary_'.$row->id.'" name="add_to_diary['.$row->id.']"><label for="add_to_diary_'.$row->id.'" class="form-label"></label>';
				$nestedData['action']         =   $action;
				$data[]                       =   $nestedData;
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

   	public function StatusUpdateAddToDairy($request){
		if(!empty($request->material_id) && isset($request->add_to_diary)){
			$material = ProjectMaterials::find($request->material_id);
			if($material){
				$data = ['add_to_diary'=>$request->add_to_diary];
				$material->update($data);
				$response       = ['success'=>true,'message'=>'material add to diary updated successfully'];
			} else {
				$response       = ['success'=>false,'message'=>'Oops something went wrong please try again'];
			}
		} else {
			$response          = ['success'=>false,'message'=>'Oops something went wrong please try again'];
		}
		return $response;
   	}

   public function MaterialDelete($request,$id){
      $material = ProjectMaterials::find($id);
		if($material){
			$material->delete();
			$response       = ['success'=>true,'message'=>'Material deleted successfully'];
		} else {
			$response       = ['success'=>false,'message'=>'Oops something went wrong please try again'];
		}
		return $response;
   	}

	public function getPlantList($request){
		$columns  =  array( 
			0 =>'plant_id',
			1 =>'plant_type',
			2 =>'plant_type',
			3 =>'supplier', 
			4 =>'plant_name', 
			5 =>'unit', 
			6 =>'rate', 
			7 =>'dockets', 
			8 =>'add_to_diary', 
			9 =>'action',
		);
		$totalData      = ProjectPlants::count();
		$totalFiltered  = $totalData; 
		$limit            = $request->input('length');
		$start            = $request->input('start');
		$order            = 'id';
		$dir              = $request->input('order.0.dir');
		$plants           = new ProjectPlants();                    
		if(!empty($request->input('columns.1.search.value'))){  
			$search        =   $request->input('columns.1.search.value');
			$plants        =   $plants->where('name', 'LIKE', '%'.$search.'%');
		}
		if(!empty($request->input('columns.2.search.value'))){  
			$search        =   $request->input('columns.2.search.value');
			$plants        =   $plants->where('code_name', 'LIKE', '%'.$search.'%');
		}
		if(!empty($request->input('columns.3.search.value'))){  
			$search        =   $request->input('columns.3.search.value');
			$plants        =   $plants->where('assign_margin', 'LIKE', '%'.$search.'%');
		}
		$totalFiltered          = $plants->count();
		$plants                 = $plants->with('supplier_item','plant','type','asset')->offset($start)
		->limit($limit)
		->orderBy($order,$dir)
		->get();
		$data = array();
		if(!empty($plants)){
			$i =0;
			foreach ($plants as $row)
			{
				$i++;
				$edit                         =   route('admin.project.plant.edit',$row->id);
				$update_route                 =   route('admin.project.plant.update',$row->id);
				$delete                       =   route('admin.project.plant.delete',$row->id);
				$addtodiary                   =   route('admin.project.plant.addtodairy');
				$autocomplete_route           =   route('admin.project.plant.id.autocomplete');
				$plant_id                     =   $row->asset->asset_number ?? '';
				$plant_data                   =   json_encode(['plant_id'=>$plant_id,'plant_type'=>$row->plant_type,'plant_capacity'=>$row->plant_capacity,'registration_number'=>$row->registration_number,'registration_expiry_date'=>$row->registration_expiry_date,'make_of_asset'=>$row->make_of_asset,'model_of_asset'=>$row->model_of_asset,'plant_code'=>$row->plant_code,'project_id'=>$row->project_id,'plant_name'=>$row->plant_name,'supplier'=>$row->supplier,'unit'=>$row->unit,'rate'=>$row->rate,'is_docket'=>$row->id,'add_to_diary'=>$row->add_to_diary]);
				$editbtn                      =   "<a href='javascript:void(0)' data-plant='{$plant_data}' data-plantRoute='{$autocomplete_route}' data-route='{$update_route}' class='edit_plant' data-form='edit-plant-form' data-modal='edit-project-plant-modal' data-toggle='tooltip' data-placement='top' title='Edit Plant'> <i class='fa fa-pencil'></i></a>";
				$delbtn                       =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete_plant' data-toggle='tooltip' data-placement='top' title='Delete Plant'> <i class='fa fa-trash'></i></a>";
				$action                       =   $editbtn.''.$delbtn;
				$token                        =   csrf_field();
				$checked                      =   ($row->add_to_diary == 1 ? 'checked' : '');
				$nestedData['plant_id']       =   $row->plant->asset_number ?? '';
				$nestedData['plant_type']     =   $row->type->name ?? '';
				$nestedData['plant_capacity'] =   $row->plant_capacity ?? '';
				$nestedData['supplier']       =   $row->supplier_item->name;
				$nestedData['plant_name']     =   $row->plant_name;
				$nestedData['unit']           =   $row->plant_unit;
				$nestedData['rate']           =   $row->rate;
				$nestedData['dockets']        =   ($row->is_docket == 1 ? 'YES' : 'NO');
				$nestedData['add_to_diary']   =   '<input type="checkbox"  '.$checked.' data-route="'.$addtodiary.'" class="plant_add_to_diary" data-pid="'.$row->id.'" value="'.$row->add_to_diary.'" id="add_to_diary_'.$row->id.'" name="add_to_diary['.$row->id.']"><label for="add_to_diary_'.$row->id.'" class="form-label"></label>';
				$nestedData['action']         =   $action;
				$data[]                       =   $nestedData;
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

	public function StatusPlantUpdateAddToDairy($request){
		if(!empty($request->plant_id) && isset($request->add_to_diary)){
			$plant = ProjectPlants::find($request->plant_id);
			if($plant){
				$data = ['add_to_diary'=>$request->add_to_diary];
				$plant->update($data);
				$response       = ['success'=>true,'message'=>'Plant add to diary updated successfully'];
			} else {
				$response       = ['success'=>false,'message'=>'Oops something went wrong please try again'];
			}
		} else {
			$response          = ['success'=>false,'message'=>'Oops something went wrong please try again'];
		}
		return $response;
	}

	public function PlantDelete($request,$id){
		$plant = ProjectPlants::find($id);
		if($plant){
			$plant->delete();
			$response       = ['success'=>true,'message'=>'Plant deleted successfully'];
		} else {
			$response       = ['success'=>false,'message'=>'Oops something went wrong please try again'];
		}
		return $response;
	}

	public function getLabourList($request)
{
    $columns = [
        0 => 'name',
        1 => 'employment_type',
        2 => 'position',
        3 => 'supplier',
        4 => 'project_name',
        5 => 'region',
        6 => 'rate',
        7 => 'add_to_diary',
        8 => 'action',
    ];

    $limit  = $request->input('length');
    $start  = $request->input('start');

    $labours = ProjectLabours::with([
        'employment',
        'supplier',
        'employer_position',
        'project'
    ]);

    /* ==============================
       ✅ APPLY COLUMN SEARCH FILTERS
       ============================== */
    $searchColumns = $request->input('columns');

    if (!empty($searchColumns)) {

        // NAME
        if (!empty($searchColumns[0]['search']['value'])) {
            $labours->where('name', 'LIKE', '%' . $searchColumns[0]['search']['value'] . '%');
        }

        // EMPLOYMENT TYPE
        if (!empty($searchColumns[1]['search']['value'])) {
            $labours->whereHas('employment', function ($q) use ($searchColumns) {
                $q->where('name', 'LIKE', '%' . $searchColumns[1]['search']['value'] . '%');
            });
        }

        // POSITION
        if (!empty($searchColumns[2]['search']['value'])) {
            $labours->whereHas('employer_position', function ($q) use ($searchColumns) {
                $q->where('name', 'LIKE', '%' . $searchColumns[2]['search']['value'] . '%');
            });
        }

        // EMPLOYER (SUPPLIER)
        if (!empty($searchColumns[3]['search']['value'])) {
            $labours->whereHas('supplier', function ($q) use ($searchColumns) {
                $q->where('name', 'LIKE', '%' . $searchColumns[3]['search']['value'] . '%');
            });
        }

        // PROJECT NAME
        if (!empty($searchColumns[4]['search']['value'])) {
            $labours->whereHas('project', function ($q) use ($searchColumns) {
                $q->where('project_name', 'LIKE', '%' . $searchColumns[4]['search']['value'] . '%');
            });
        }
    }

    /* ==============================
       ✅ COUNTS (AFTER FILTERS)
       ============================== */
    $totalData     = ProjectLabours::count();
    $totalFiltered = $labours->count();

    /* ==============================
       ✅ PAGINATION
       ============================== */
    $labours = $labours
        ->offset($start)
        ->limit($limit)
        ->orderBy('id', 'DESC')
        ->get();

    $data = [];

    foreach ($labours as $row) {

        $project = $row->project;
        $region  = ProjectRegions::find($row->region_id);
        $user    = User::with('contract')->find($row->user_id);

        $name = $user->name ?? $row->name;
        $rate = $user->contract->salary_rate ?? $row->rate;

        $nestedData = [];

        $nestedData['name']            = $name;
        $nestedData['employment_type'] = $row->employment->name ?? '';
        $nestedData['position']        = $row->employer_position->name ?? '';
        $nestedData['supplier']        = $row->supplier->name ?? '';
        $nestedData['project_name']    = $project->project_name ?? '';
        $nestedData['region']          = $region->name ?? '';
        $nestedData['rate']            = $rate;

        /* ✅ ALWAYS DEFINE add_to_diary */
        $nestedData['add_to_diary'] = '';

        if (request()->path() !== 'admin/project/labour/listing') {
            $checked = $row->add_to_diary == 1 ? 'checked' : '';
            $nestedData['add_to_diary'] = '
                <input type="checkbox" '.$checked.'
                    class="labour_add_to_diary"
                    data-lid="'.$row->id.'"
                    id="add_to_labour_diary_'.$row->id.'">
                <label for="add_to_labour_diary_'.$row->id.'"></label>';
        }

        $edit   = route('admin.project.labour.edit', $row->id);
        $delete = route('admin.project.labour.delete', $row->id);

        $nestedData['action'] = '
            <a href="'.$edit.'"><i class="fa fa-pencil"></i></a>
            <a href="javascript:void(0)" data-action="'.$delete.'" class="delete_labour">
                <i class="fa fa-trash"></i>
            </a>';

        $data[] = $nestedData;
    }

    return response()->json([
        "draw"            => intval($request->input('draw')),
        "recordsTotal"    => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data"            => $data
    ]);
}


	public function StatusLabourUpdateAddToDairy($request){
		if(!empty($request->labour_id) && isset($request->add_to_diary)){
			$labour = ProjectLabours::find($request->labour_id);
			if($labour){
				$data = ['add_to_diary'=>$request->add_to_diary];
				$labour->update($data);
				$response       = ['success'=>true,'message'=>'labour add to diary updated successfully'];
			} else {
				$response       = ['success'=>false,'message'=>'Oops something went wrong please try again'];
			}
		} else {
			$response          = ['success'=>false,'message'=>'Oops something went wrong please try again'];
		}
		return $response;
	}

	public function LabourDelete($request,$id){
		$labour = ProjectLabours::find($id);
		if($labour){
			$labour->delete();
			$response       = ['success'=>true,'message'=>'Labour deleted successfully'];
		} else {
			$response       = ['success'=>false,'message'=>'Oops something went wrong please try again'];
		}
		return $response;
	}

	public function getPlusApprovalVariations($project) {
		$variations = Variation::with('variation_value')
			->where('project_id', $project->id)
			->where('step', 2)
			->where('status', 2)
			->orderBy('id', 'desc')
			->get();
		if ($variations->isNotEmpty()) {
			$plusVariationArr = [];
			$runningTotal = 0;
			foreach ($variations as $variation) {
				$total_variation_claim = $variation->total_variation_claim;
				$runningTotal += $total_variation_claim;
				$revised_contract_value = $runningTotal + $project->contract_value;
				$plusVariationArr[] = [
					'revised_contract_value' => $revised_contract_value,
					'project_variation_date' => $variation->date_approval,
				];
			}
			$sumRevisedContractValue = collect($plusVariationArr)->sum('revised_contract_value');
			return [
				'variations' => $plusVariationArr,
				'sum_revised_contract_value' => $sumRevisedContractValue,
			];
		}
		return [
			'variations' => [],
			'sum_revised_contract_value' => 0,
		];
	}

	public function getLessPreviouslyCertifiedClaims($project){
		$claimPaymentSummaries = ClaimPaymentSummaries::where(['project_id'=>$project->id,'status'=>2])->get();
		if ($claimPaymentSummaries->isNotEmpty()) {
			$claimArr   = [];
			$sub_total = 0;
			foreach ($claimPaymentSummaries as $claim) {
				$sub_total += $claim->amount_paid;
				$claimArr[] = [
					'approved_value'=>$claim->amount_paid,
					'payment_received'=>$claim->claim_date
				];
			}
			$sum_sub_total = collect($claimArr)->sum('approved_value');
			return [
				'claims'        => $claimArr,
				'sum_sub_total' => $sum_sub_total,
			];
		}
		return [
			'claims' => [],
			'sum_sub_total' => 0,
		];
	}
}