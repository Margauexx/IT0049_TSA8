@csrf

<label for="title">Title</label>
<input id="title" name="title" value="{{ old('title', $task->title ?? '') }}" required maxlength="255">
@error('title') <p>{{ $message }}</p> @enderror

<label for="description">Description</label>
<textarea id="description" name="description" maxlength="2000">{{ old('description', $task->description ?? '') }}</textarea>
@error('description') <p>{{ $message }}</p> @enderror

<label for="due_date">Due date</label>
<input id="due_date" type="date" name="due_date"
    value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
@error('due_date') <p>{{ $message }}</p> @enderror

<label for="status">Status</label>
<select id="status" name="status" required>
    <option value="pending" @selected(old('status', $task->status ?? 'pending') === 'pending')>Pending</option>
    <option value="done" @selected(old('status', $task->status ?? 'pending') === 'done')>Done</option>
</select>
@error('status') <p>{{ $message }}</p> @enderror

<button type="submit">Save Task</button>