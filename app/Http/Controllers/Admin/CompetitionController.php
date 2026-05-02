<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompetitionController extends Controller
{
    public function index(): View
    {
        return view('admin.competitions.index', [
            'competitions' => Competition::query()
                ->withCount('users')
                ->withSum('zikarEntries', 'count')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.competitions.create', [
            'competition' => new Competition([
                'type' => Competition::TYPE_ZIKAR,
                'is_enabled' => true,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonth()->toDateString(),
                'last_day_of_join' => now()->addWeek()->toDateString(),
            ]),
            'types' => Competition::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $creator = User::query()->where('is_admin', true)->first() ?? User::query()->first();
        if ($creator === null) {
            $creator = User::query()->create([
                'name' => 'Admin',
                'phone' => '0000000000',
                'email' => 'admin@example.com',
                'password' => 'password',
                'is_admin' => true,
            ]);
        }

        Competition::query()->create([
            ...$data,
            'created_by' => $creator->id,
            'is_enabled' => $request->boolean('is_enabled'),
        ]);

        return redirect()
            ->route('admin.competitions.index')
            ->with('status', 'Competition created.');
    }

    public function edit(Competition $competition): View
    {
        return view('admin.competitions.edit', [
            'competition' => $competition,
            'types' => Competition::TYPES,
        ]);
    }

    public function update(Request $request, Competition $competition): RedirectResponse
    {
        $competition->fill([
            ...$this->validatedData($request),
            'is_enabled' => $request->boolean('is_enabled'),
        ])->save();

        return redirect()
            ->route('admin.competitions.index')
            ->with('status', 'Competition updated.');
    }

    public function destroy(Competition $competition): RedirectResponse
    {
        $competition->delete();

        return redirect()
            ->route('admin.competitions.index')
            ->with('status', 'Competition deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'string', Rule::in(Competition::ENABLED_TYPES)],
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'sub_title' => ['nullable', 'string', 'max:255'],
            'background_image' => ['nullable', 'string', 'max:2048'],
            'about' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'last_day_of_join' => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:end_date'],
            'total_goal' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'daily_goal' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);
    }
}
