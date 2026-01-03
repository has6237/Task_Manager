<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Task;

class DoneTask extends Component
{

    public function delete($id)
    {
        $task = Task::findOrFail($id);
if((int)auth()->id() !== (int)$task->user_id) {
            abort(403);
        }
        $task->delete();
    }
    public function render()
    {
        return view('livewire.done-task', [
            'tasks' => Task::where('user_id', auth()->id())->where('is_done', true)->latest()->get(),
        ]);
    }
}
