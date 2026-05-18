<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Helpers\ActivityLogger;

class TaskController extends Controller
{
    /**
     * Show the task management page.
     */
    public function index()
    {
        try {
            $user = Auth::user();

            $query = Task::where('status', '!=', 'deleted')
                ->orderBy('updated_at', 'desc');

            // If user is NOT admin → only show tasks assigned to them
            if (!$user->roles->pluck('name')->contains('admin')) {
                $query->whereHas('metas', function ($q) use ($user) {
                    $q->where('meta_key', 'assigned_to')
                        ->where('meta_value', $user->id);
                });
            }

            $tasks = $query->with('metas')->get();

            return view('task.index', compact('tasks'));
        } catch (\Exception $e) {
            Log::error('Error loading task management page: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show form to create a new task.
     */
    public function create()
    {
        try {
            // Fetch all users except admins
            $assignableUsers = User::where('status', '!=', 'deleted')->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'admin');
            })->with('brokers')->get();
            $task = null;
            return view('task.form', compact('task', 'assignableUsers'));
        } catch (\Exception $e) {
            Log::error('Error loading task create form: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title'        => 'required|string|max:255',
                'description'  => 'nullable|string|max:1000',
                'deadline'     => 'nullable|date',
                'assigned_to'  => 'required|exists:users,id',
                'status'       => 'required|in:pending,completed',
                'notes'        => 'nullable|string|max:2000',
                'brokers' => 'nullable|array',
                'brokers.*' => 'exists:brokers,id',
                'documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3048',
                'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3048',
            ]);

            $userId = Auth::id() ?? 0;

            $task = Task::create([
                'uid'        => (string) Str::ulid(),
                'title'      => $validated['title'],
                'status'     => $validated['status'], // ✅ dropdown value
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            // Save all meta fields dynamically
            foreach ($validated as $key => $value) {
                if (!in_array($key, ['title', 'status'])) {
                    $this->updateOrRemoveMeta($task, $key, $value, $userId);
                }
            }

            // Save who assigned the task
            $this->updateOrRemoveMeta($task, 'assigned_by', $userId, $userId);
            $this->updateOrRemoveMeta($task, 'brokers', $validated['brokers'] ?? null, $userId);

            // ✅ Save uploaded documents
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $filename = 'doc_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path('storage/tasks/docs');

                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }

                    $file->move($destinationPath, $filename);

                    // Save as meta
                    $task->setMeta('task_document', 'tasks/docs/' . $filename);
                }
            }

            // Save file if uploaded
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $userId = auth()->id(); // Or use $request->assigned_to if preferred
                $filename = 'doc_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('storage/tasks/docs');

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                $file->move($destinationPath, $filename);

                // Save as meta
                $task->setMeta('task_document', 'tasks/docs/' . $filename);
            }

            ActivityLogger::log('create_task', 'Created new task: ' . $task->title);

            return redirect()->route('task.index')->with('status', [
                'type' => 'success',
                'message' => 'Task created successfully!',
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating task: ' . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show form to edit a task.
     */
    public function edit($taskUid)
    {
        try {
            $task = Task::where('uid', $taskUid)->with('metas')->firstOrFail();

            $assignableUsers = User::whereDoesntHave('roles', function ($q) {
                $q->where('name', 'admin');
            })->with('brokers')->get();

            return view('task.form', compact('task', 'assignableUsers'));
        } catch (\Exception $e) {
            Log::error("Error loading edit form for task UID {$taskUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update an existing task.
     */
    public function update(Request $request, $taskUid)
    {
        try {
            $task = Task::where('uid', $taskUid)->firstOrFail();

            $validated = $request->validate([
                'title'        => 'required|string|max:255',
                'description'  => 'nullable|string|max:1000',
                'deadline'     => 'nullable|date',
                'assigned_to'  => 'required|exists:users,id',
                'status'       => 'required|in:pending,completed',
                'notes'        => 'nullable|string|max:2000',
                'brokers' => 'nullable|array',
                'brokers.*' => 'exists:brokers,id',
                'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
            ]);

            $userId = Auth::id() ?? 0;

            $task->update([
                'title'      => $validated['title'],
                'status'     => $validated['status'], // ✅ allow updates
                'updated_by' => $userId,
            ]);

            foreach ($validated as $key => $value) {
                if (!in_array($key, ['title', 'status'])) {
                    $this->updateOrRemoveMeta($task, $key, $value, $userId);
                }
            }

            // Update assigned_by if changed
            $this->updateOrRemoveMeta($task, 'assigned_by', $userId, $userId);
            $this->updateOrRemoveMeta($task, 'brokers', $validated['brokers'] ?? null, $userId);

            if ($request->hasFile('attachment')) {
                // Delete old file if exists
                $oldFile = public_path('storage/' . $task->getMeta('task_document'));
                if (File::exists($oldFile)) {
                    File::delete($oldFile);
                }

                $file = $request->file('attachment');
                $userId = auth()->id();
                $filename = 'doc_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('storage/tasks/docs');

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                $file->move($destinationPath, $filename);

                // Save as meta
                $task->setMeta('task_document', 'tasks/docs/' . $filename);
            }
            
            ActivityLogger::log('update_task', 'Updated task: ' . $task->title);

            return redirect()->route('task.index')->with('status', [
                'type' => 'success',
                'message' => 'Task updated successfully!',
            ]);
        } catch (\Exception $e) {
            Log::error("Error updating task UID {$taskUid}: " . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Soft delete a task.
     */
    public function destroy($taskUid)
    {
        try {
            $task = Task::where('uid', $taskUid)->first();

            if (!$task) {
                return response()->json([
                    'success' => false,
                    'message' => 'Task not found'
                ], 404);
            }

            $task->status = 'deleted';
            $task->save();

            ActivityLogger::log('delete_task', 'Soft deleted task: ' . $task->title);

            return redirect()->route('task.index')->with('status', [
                'type' => 'success',
                'message' => 'Task deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error("Error deleting task UID {$taskUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show finish form
     */
    public function finish($taskUid)
    {
        try {
            $task = Task::where('uid', $taskUid)->firstOrFail();

            // Only allow assigned user or admin
            if (!Auth::user()->hasRole('admin') && $task->getMeta('assigned_to') != Auth::id()) {
                abort(403, 'Unauthorized');
            }

            // status options
            $statusOptions = [
                'completed' => 'Completed',
                'not_fully_completed' => 'Not Fully Completed'
            ];

            return view('task.finish', compact('task', 'statusOptions'));
        } catch (\Exception $e) {
            Log::error("Error showing finish form for task UID {$taskUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => 'Something went wrong while loading the finish form.',
            ]);
        }
    }

    /**
     * Update finish form
     */
    public function finishUpdate(Request $request, $taskUid)
    {
        try {
            $task = Task::where('uid', $taskUid)->firstOrFail();

            $validated = $request->validate([
                'status' => 'required|in:completed,not_fully_completed',
                'notes'  => 'nullable|string|max:2000',
            ]);

            $userId = Auth::id();

            $task->update([
                'status'     => $validated['status'],
                'updated_by' => $userId,
            ]);

            $this->updateOrRemoveMeta($task, 'notes', $validated['notes'] ?? null, $userId);

            ActivityLogger::log('complete_task', 'Finished task: ' . $task->title . ' - Status: ' . $validated['status']);

            return redirect()->route('task.index')->with('status', [
                'type' => 'success',
                'message' => 'Task finished successfully!',
            ]);
        } catch (\Exception $e) {
            Log::error("Error updating finish form for task UID {$taskUid}: " . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => 'Something went wrong while finishing the task.',
            ]);
        }
    }

    /**
     * Helper method to update or remove meta if empty.
     */
    private function updateOrRemoveMeta(Task $task, string $key, $value = null, int $userId = 0)
    {
        if (!empty($value)) {
            // Convert array values to integers if it's an array
            if (is_array($value)) {
                $value = array_map(fn($v) => (int) $v, $value);
                $value = json_encode($value);
            }

            // Find if meta already exists
            $meta = $task->metas()->where('meta_key', $key)->first();

            if ($meta) {
                // Update existing meta
                $meta->update([
                    'meta_value' => $value,
                    'status'     => 'active',
                    'updated_by' => $userId,
                ]);
            } else {
                // Create new meta with proper created_by and updated_by
                $task->metas()->create([
                    'meta_key'   => $key,
                    'meta_value' => $value,
                    'status'     => 'active',
                    'created_by' => $userId,
                    'updated_by' => $userId,
                    'ref_parent' => $task->id, // make sure this column exists in your migration
                ]);
            }
        } else {
            // Delete if value is empty
            $task->metas()->where('meta_key', $key)->delete();
        }
    }
}