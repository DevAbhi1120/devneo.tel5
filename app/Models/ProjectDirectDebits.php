<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Storage;





class ProjectDirectDebits extends Model

{

    use HasFactory;

    protected $fillable = [

        'supplier',

        'detail',

        'payment_date',

        'end_date',

        'value',

        'value_ex_gst',

        'total_amount',

        'recurring_type',

        'notes',

        'created_by',

        'updated_by'

    ];



    protected $appends = ['category_data','document'];

    public function getDocumentAttribute(){

        if (request()->is('api/*')) {

            $document               = ProjectDirectDebitDocuments::where('debit_id',$this->id)->first();

            if($document){

                $fileName           = 'cashflow/direct_debit/' . $document->file_path;

                $url                = Storage::url($fileName);

                return url($url);

            }

            return '';

        }else{

            return '';

        }

    }



    public function getRecurringTypeAttribute($value){

        if (request()->is('api/*')) {

            $types = [

                1 => 'Weekly',

                2 => 'Fortnightly',

                3 => 'Monthly',

                4 => 'Quarterly',

                5 => 'Annually',

            ];



            return $types[$value] ?? null; // Return the corresponding name or null if not found

        } else {

            return $value; // If not an API request, return the original value

        }

    }





    public function getSupplierAttribute($value){

        if (request()->is('api/*')) {

            $supplier = SupplierCategories::find($value);

            if($supplier){

                return $supplier->name;

            }

        }else{

            return $value;

        }

    }



    public function documents(){

        return $this->hasMany(ProjectDirectDebitDocuments::class, 'debit_id', 'id');

    }



    public function getCategoryDataAttribute(){

        $category_data  = ProjectDirectDebitDataCategories::where('debit_id',$this->id)->get();


        $items          = [];

        foreach ($category_data as $key => $row) {

            $type = $row->type;



            if ($type == 1) {

                $plant = ProjectPlants::find($row->category_id);



                if ($plant) {

                    $items[] = [

                                    'id'            => $plant->id,

                                    'label'         => $plant->plant_id,

                                    'value'         => $row->price,

                                    'price'         => $row->price,

                                    'category_id'   => $row->category_id,

                                    'type'          => 1,

                                    'code_id'       => $row->code_id,

                                    'code_name'     => $row->code_name,

                                    'code_type'     => $row->code_type,

                                    'project_id'    => $row->project_id,

                                    'job_id'        => $row->job_id,

                                    'job_code'      => $row->job_code

                                ];

                }

            } elseif ($type == 2) {

                $material = ProjectMaterials::find($row->category_id);



                if ($material) {

                    $items[] = [

                                    'id'            => $material->id,

                                    'label'         => $material->item,

                                    'value'         => $row->price,

                                    'price'         => $row->price,

                                    'category_id'   => $row->category_id,

                                    'type'          => 2,

                                    'code_id'       => $row->code_id,

                                    'code_name'     => $row->code_name,

                                    'code_type'     => $row->code_type,

                                    'project_id'    => $row->project_id,

                                    'job_id'        => $row->job_id,

                                    'job_code'      => $row->job_code

                                ];

                }

            } elseif ($type == 3) {

                $sub_contractor = SubContractors::find($row->category_id);



                if ($sub_contractor) {

                    $items[] = [

                                    'id'            => $sub_contractor->id,

                                    'label'         => $sub_contractor->business_name,

                                    'value'         => $row->price,

                                    'price'         => $row->price,

                                    'category_id'   => $row->category_id,

                                    'type'          => 3,

                                    'code_id'       => $row->code_id,

                                    'code_name'     => $row->code_name,

                                    'code_type'     => $row->code_type,

                                    'project_id'    => $row->project_id,

                                    'job_id'        => $row->job_id,

                                    'job_code'      => $row->job_code

                                ];

                }

            }

        }

        return $items;



    }



    public function supplier_name(){

        return $this->belongsTo(Supplier::class,'supplier','id');

    }

}

