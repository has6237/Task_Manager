<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mark as Done
        </h2>
    </x-slot>
@section('styles')
<link rel="stylesheet" href="{{ asset('css/done-task.css') }}">
@endsection
<div class="bodyDiv">
    @foreach ($tasks as $task)
        <div class="taskCard" wire:key="{{ $task->id }}">
        <p>{{ $task->created_at->diffForHumans() }}</p>
        <h3>{{ $task->task_content }}</h3>
        <button class="deleteButton" wire:click="delete({{ $task->id }})">Delete</button>
        </div>
    @endforeach
</div>
