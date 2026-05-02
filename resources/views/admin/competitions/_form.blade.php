@csrf
@isset($method)
    @method($method)
@endisset

<div class="form-row">
    <label for="type">Type</label>
    <select id="type" name="type" required>
        @foreach ($types as $type)
            <option value="{{ $type }}" @selected(old('type', $competition->type) === $type) @disabled($type !== \App\Models\Competition::TYPE_ZIKAR)>
                {{ ucfirst($type) }}{{ $type !== \App\Models\Competition::TYPE_ZIKAR ? ' (coming soon)' : '' }}
            </option>
        @endforeach
    </select>
</div>
<div class="form-row">
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $competition->name) }}" required>
</div>
<div class="form-row">
    <label for="title">Title</label>
    <input id="title" name="title" value="{{ old('title', $competition->title) }}" required>
</div>
<div class="form-row">
    <label for="sub_title">Sub Title</label>
    <input id="sub_title" name="sub_title" value="{{ old('sub_title', $competition->sub_title) }}">
</div>
<div class="form-row full">
    <label for="background_image">Background Image</label>
    <input id="background_image" name="background_image" value="{{ old('background_image', $competition->background_image) }}">
</div>
<div class="form-row full">
    <label for="about">About</label>
    <textarea id="about" name="about">{{ old('about', $competition->about) }}</textarea>
</div>
<div class="form-row">
    <label for="start_date">Start Date</label>
    <input id="start_date" name="start_date" type="date" value="{{ old('start_date', optional($competition->start_date)->toDateString()) }}" required>
</div>
<div class="form-row">
    <label for="end_date">End Date</label>
    <input id="end_date" name="end_date" type="date" value="{{ old('end_date', optional($competition->end_date)->toDateString()) }}" required>
</div>
<div class="form-row">
    <label for="last_day_of_join">Last Day Of Join</label>
    <input id="last_day_of_join" name="last_day_of_join" type="date" value="{{ old('last_day_of_join', optional($competition->last_day_of_join)->toDateString()) }}" required>
</div>
<div class="form-row">
    <label for="daily_goal">Daily Goal</label>
    <input id="daily_goal" name="daily_goal" type="number" min="1" value="{{ old('daily_goal', $competition->daily_goal) }}" required>
</div>
<div class="form-row">
    <label for="total_goal">Total Goal</label>
    <input id="total_goal" name="total_goal" type="number" min="1" value="{{ old('total_goal', $competition->total_goal) }}" required>
</div>
<label class="check">
    <input name="is_enabled" type="checkbox" value="1" @checked(old('is_enabled', $competition->is_enabled))>
    Enabled
</label>
<div class="form-actions">
    <a class="btn secondary" href="{{ route('admin.competitions.index') }}">Cancel</a>
    <button class="btn" type="submit">{{ $buttonText }}</button>
</div>
