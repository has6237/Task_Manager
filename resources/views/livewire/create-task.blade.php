@section('styles')
<link rel="stylesheet" href="{{ asset('css/create-task.css') }}">
@endsection

<div class="bodyDiv">


<form class="createForm" wire:submit.prevent="save">
 <label for="task_content">Add Task</label>
    <textarea rows="5" wire:model="task_content"></textarea>
    @error('task_content') <span class="error">{{ $message }}</span> @enderror 
    <button type="submit">Save</button>
</form>

@foreach ($tasks as $task)
        <div class="taskCard" wire:key="{{ $task->id }}">
        <p>{{ $task->created_at->diffForHumans() }}</p>
        <h3>{{ $task->task_content }}</h3>
        <div class="buttonGroup">
        <button class="asDoneButton" wire:click="markAsDone({{ $task->id }})">Mark as Done</button>
        <button class="deleteButton" wire:click="delete({{ $task->id }})">Delete</button>
        </div>
        </div>
    @endforeach



</div>
