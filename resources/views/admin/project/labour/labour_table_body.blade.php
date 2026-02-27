<?php
    use App\Models\Projects;       
?>
@forelse($labours as $labour)
<tr>
    <?php
        $user = \App\Models\User::with('contract')->find($labour->user_id);
        if ($user) {
            $name = $user->name;
            $rate = $user->contract->salary_rate ?? $labour->rate;
        } else {
            $name = $labour->name;
            $rate = $labour->rate;
        }

        $labourName = \App\Models\ProjectRegions::find($labour->region_id);
        $labourName = $labourName ? $labourName->name : "Unknown";
        $project = \App\Models\Projects::find($labour->project_id);
    ?>
    <td>{{ $name }}</td>
    <td>{{ $labour->employment->name ?? '' }}</td>
    <td>{{ $labour->employer_position->name ?? '' }}</td>
    <td>{{ $labour->supplier->name ?? '' }}</td>
    <td>{{ $project->project_name ?? '' }}</td>
    <td>{{ $labourName }}</td>
    <td>{{ $rate }}</td>
    <td>
        <input type="checkbox" 
            class="plant_add_to_diary"
            {{ $labour->add_to_diary == 1 ? 'checked' : '' }}
            disabled>
        <label for="add_to_diary_{{ $labour->id }}" class="form-label"></label>
    </td>
    <td>
        <a href="{{ route('admin.project.labour.editLabour', [$labour->id, $labour['project_id']]) }}" class="btn btn-sm" title="Edit">
            <i class="fa fa-pencil"></i>
        </a>
        <a href="{{ route('admin.project.labour.delete', $labour->id) }}" class="btn btn-sm" title="Edit">
            <i class='fa fa-trash'></i>
        </a>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center">No labour records found.</td>
</tr>
@endforelse
