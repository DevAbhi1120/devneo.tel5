<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Forecasts,MonthlyForecastRevenues,Projects};
use Carbon\Carbon;

class ForecastController extends Controller
{
    #@==== Show All forecast listing ====@#
    public function index(){
        $allSetup=Forecasts::with('project')->get();
        return view('admin.forecast.setup_list',compact('allSetup'));
    }

    #@==== Show Create Forecast page ====@#
    public function createSetup(){
        $projects=Projects::get();
        return view('admin.forecast.create',compact('projects'));
    }

    #@==== Update Budget value with change contract value ====@#
    public function updateBudgetvalue(Request $request){
        $project_id = $request->input('project_id');
        $project_data=Projects::where('id',$project_id)->first();
        if($project_data){
            $contract_value=$project_data->contract_value;
            if($contract_value){
                $margin=$project_data->assign_profit_margin;
                $budget_value = $contract_value * 100 / (100 + $margin);
            }else{
                $budget_value=0;
            }
        }
        $rounded_budget_value = round($budget_value, 2);
        $data['budget_value']=$rounded_budget_value;
        $data['contract_value']=$contract_value;
        return response()->json($data);
    }

    #@====Store Forecast data ====@#
    public function store(Request $request){

        $forecastData['description_id']=$request->description;
        $forecastData['contract_value']=$request->contract_value;
        $forecastData['budget_value']=$request->budget_value;
        $forecastData['total_percentage'] = str_replace('$', '', $request->total_percent);
        $forecastData['total'] = str_replace('$', '', $request->grand_total);
        $forecastData['status']="1";
        $create=Forecasts::create($forecastData);
        if($create){
            $revenues=$request->invoice;
            foreach($revenues as $key => $revenue){
                $monthData['year']=Carbon::now()->format('Y');
                $monthData['forecast_id']=$create->id;
                $monthData['month']=$revenue['month'];
                $monthData['forecast_claim']=$revenue['claim'];
                $monthData['forecast_claim_value']=$revenue['selectedVal'];
                $monthData['actual_month_claim']='';
                $monthData['forecast_actual_difference']='';
                MonthlyForecastRevenues::create($monthData);
            }
            return redirect()->route('admin.forcast.set_up.list')
            ->with('success','Forecast created successfully');
        }else{
            return redirect()->back()
            ->with('error','Something went wrong');
        }
    }

    #@==== Forecast Report ====@#
    public function report(Request $request){
        $forecast_id=$request->id;
        $allForecast=Forecasts::with(['monthRevenues','project'])->where('id',$forecast_id)->first();
        return view('admin.forecast.report_list',compact('allForecast'));
    }

    #@==== Forecast Store Report ====@#
    public function reportStore(Request $request){
        $forecast_id=$request->forecast_id;
        $forecastModel=Forecasts::find($forecast_id);
        $forecastData['total_actual_claim']=$request->total_actual_claim;
        $forecastData['total']=$request->total;
        $update=$forecastModel->update($forecastData);
        if($update){
            $revenues=$request->invoice;
            foreach($revenues as $key => $revenue){
                $monthRevenue=MonthlyForecastRevenues::find($revenue['id']);
                $monthData['actual_month_claim']=$revenue['month_claim'];
                $monthData['forecast_actual_difference']=$revenue['difference'];
                $monthRevenue->update($monthData);
            }
            return redirect()->route('admin.forcast.set_up.list')
            ->with('success','Forecast created successfully');
        }
    }

    #@==== Show Forecast View ====@#
    public function show(Request $request){
        $forecast_id=decrypt($request['id']);
        $forecastData=Forecasts::select('forecasts.*','project.project_name as project_name')
        ->leftJoin('projects as project','project.id','=','forecasts.description_id')
        ->find($forecast_id);
        return view('admin.forecast.view_forecast',compact('forecastData'));
    }

    #@==== Edit Forecast Setup ====@#
    public function editSetup(Request $request){
        $setup_id=decrypt($request['id']);
        $setupData=Forecasts::find($setup_id);
        $projects=Projects::get();
        return view('admin.forecast.edit_forecast_setup',compact('setupData','projects'));
    }

    #@==== Update Forecast Report ====@#
    public function update(Request $request,$id){
        $setup=Forecasts::find($id);
        $setup->description_id=$request->description;
        $setup->contract_value=$request->contract_value;
        $setup->budget_value=$request->budget_value;
        $setup->total_percentage= str_replace('$', '', $request->total_percent);
        $setup->total= str_replace('$', '', $request->grand_total);
        $setup->status="1";
        $setup->save();
        if ($setup) {
            MonthlyForecastRevenues::where('forecast_id', $setup->id)->delete();
            $revenues = $request->invoice;
            foreach ($revenues as $key => $revenue) {
                $monthData['year'] = Carbon::now()->format('Y');
                $monthData['forecast_id'] = $setup->id;
                $monthData['month'] = $revenue['month'];
                $monthData['forecast_claim'] = $revenue['claim'];
                $monthData['forecast_claim_value'] = $revenue['selectedVal'];
                $monthData['actual_month_claim'] = ''; 
                $monthData['forecast_actual_difference'] = ''; 
                MonthlyForecastRevenues::create($monthData);
            }
            return redirect()->route('admin.forcast.set_up.list')->with('success', 'Forecast updated successfully');
        } else {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
}
