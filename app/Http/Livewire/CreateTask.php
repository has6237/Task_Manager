<?php

namespace App\Http\Livewire;
use Livewire\Component;
use App\Models\Task;

class CreateTask extends Component
{
    public $task_content = '';

    protected $rules = [
    'task_content' => 'required|min:3|max:255'
];


protected $messages = [
        'task_content.required' => 'Task is required.',
        'task_content.min' => 'Task must be at least 3 characters.',
        'task_content.max' => 'Task must not exceed 255 characters.',
    ];

    public function save() {
        $this->validate();
        Task::create([
            'user_id' => auth()->id(),
            'task_content' => $this->task_content
        ]);
        $this->reset(); 
    }


    public function render()
    {
        return view('livewire.create-task', [
            'tasks' => Task::where('user_id', auth()->id())->where('is_done', false)->latest()->get(),
        ]);
    }

    public function markAsDone($id) {
        $task = Task::findOrFail($id);

        if((int)auth()->id() !== (int)$task->user_id) {
            abort(403);
        }

        $task->update([
            'is_done' => true,
        ]);

    }


    public function delete($id)
    {
        $task = Task::findOrFail($id);
if((int)auth()->id() !== (int)$task->user_id) {
            abort(403);
        }
        $task->delete();
    }
}
