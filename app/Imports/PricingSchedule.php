<?php

namespace App\Imports;



use App\Models\{Projects,ProjectCodeCategories,ProjectPricingSchedules};

use Illuminate\Support\Collection;

use Illuminate\Support\Facades\Validator;

use Maatwebsite\Excel\Concerns\ToCollection;

use Maatwebsite\Excel\Concerns\WithHeadingRow;



class PricingSchedule implements ToCollection, WithHeadingRow

{

    private $project_id;

    private $errors;

    private $step;





    public function __construct($project_id,$step)

    {

        $this->model        = new ProjectPricingSchedules();

        $this->project_id   = $project_id;

        $this->step         = $step;

        $this->errors       = [];

    }



    public function collection(Collection $rows)
    {
        $code_names = ProjectCodeCategories::pluck('code_name')->toArray();
        $code_name  = implode(',', $code_names);
        
        $rules = [

                    'item'      => 'required',

                    'unit'      => 'required',

                    'quantity'       => 'required',

                    'unit_rate'      => 'required',

                    'amount'    => 'required',

                    // 'code'      => 'required|exists:project_code_categories,code_name|in:'.$code_name,

                ];

        $rowIndex   = 1;

        $hasErrors  = false;

        $sheets     = [];

        foreach ($rows as $row) 
        {
            $validator = Validator::make($row->toArray(), $rules);
            if ($validator->fails()) {

                $hasErrors      = true;

                $errors         = $validator->errors()->all();

                $errorString    = implode(", ", $errors);

                $this->errors[] = "Row $rowIndex: $errorString";

            } else {
                $sheets[] = $row;
            }
            
            $rowIndex++;
            
        }
        
        if ($hasErrors == false) 
        {
            $count   = $this->model->where('project_id',$this->project_id)->count();
            
            $project = Projects::find($this->project_id);
            
            $data    = ['step'=>  ($count > 0 ? $project->step : $this->step)];

            $project->update($data);

            $this->model->where('project_id', $this->project_id)->delete();
            
            foreach($sheets as $item){
                $codes = ProjectCodeCategories::select('project_code_categories.id')->where('project_code_categories.code_name',$item['code'])->get();
                $this->model->create([

                    'project_id'        => $this->project_id,

                    'item'              => $item['item'],

                    'code_id'           => $codes[0]->id,

                    'description'       => $item['description'],

                    'unit'              => $item['unit'],

                    'qty'               => $item['quantity'],

                    'rate'              => $item['unit_rate'],

                    'amount'            => $item['amount'],

                    'code'              => $item['code'],

                ]);

            }

        }

    }

    

    public function getErrors(): array

    {

        $errors = [];

        foreach ($this->errors as $error) {

            $errors[] = $error;

        }

        return $errors;

    }

    

}

