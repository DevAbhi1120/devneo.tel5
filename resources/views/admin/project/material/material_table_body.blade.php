<?php
use App\Models\Projects;
?>
@forelse($materials as $material)
    <tr>
        <?php
        $category_name = '';
        if ($material->category_id != '') {
            $category = \App\Models\DiaryProductCategories::find($material->category_id);
            $category_name = $category['name'];
        }
        $diary_product_name = '';
        if ($material->item !== '' && is_numeric($material->item)) {
            $category = \App\Models\DiaryProducts::find($material->item);
            $diary_product_name = $category['name'];
        }
        ?>
        <td>{{ $diary_product_name ?? '' }}</td>
        <td>{{ $category_name ?? '' }}</td>
        <td>{{ $material->supplier_item->name ?? '' }}</td>
        <td>{{ $material->material_unit ?? '' }}</td>
        <td>{{ '$'. $material->rate ?? '' }}</td>
        <td>{{ $material->is_docket == 1 ? 'YES' : 'NO' }}</td>
        <td>
            <input type="checkbox" class="plant_add_to_diary" {{ $material->add_to_diary == 1 ? 'checked' : '' }}
                disabled>
            <label for="add_to_diary_{{ $material->id }}" class="form-label"></label>
        </td>
        <td>
            <a href="{{ route('admin.project.material.edit', [$material->id, $material['project_id']]) }}" class="btn btn-sm"
                title="Edit">
                <i class="fa fa-pencil"></i>
            </a>
            <a href="{{ route('admin.project.material.delete', $material->id) }}" class="btn btn-sm" title="Edit">
                <i class='fa fa-trash'></i>
            </a>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center">No labour records found.</td>
    </tr>
@endforelse
