<?php
namespace App\Http\Controllers;
use App\Models\{Bike, Listing};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\{DB, Gate, Storage};
use Illuminate\Validation\ValidationException;

/** Task 4: publish, edit, delete and mark-as-sold for the logged-in owner (FR-6, FR-7, FR-8). */
class ListingController extends Controller
{
    private function rules(bool $creating): array
    {
        $rules = [
            'brand'       => ['required', 'string', 'max:60'],
            'model'       => ['required', 'string', 'max:80'],
            'year'        => ['required', 'integer', 'between:1980,' . (date('Y') + 1)],
            'mileage'     => ['required', 'integer', 'between:0,500000'],
            'engine_cc'   => ['nullable', 'integer', 'between:50,2500'],
            'condition'   => ['required', 'in:new,excellent,good,fair'],
            'location'    => ['required', 'string', 'max:80'],
            'price'       => ['required', 'numeric', 'between:1,100000000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'images'      => ['nullable', 'array', 'max:' . config('bikemate.max_images', 5)],
            'images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_images'   => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];
        if ($creating) $rules['type'] = ['required', 'in:sale,rent'];
        return $rules;
    }

    public function create(Request $request)
    {
        return view('listings.create', ['type' => $request->query('type') === 'rent' ? 'rent' : 'sale']);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $user = $request->user();

        $listing = DB::transaction(function () use ($data, $user) {
            $bike = Bike::create(Arr::only($data, ['brand', 'model', 'year', 'mileage', 'engine_cc', 'condition', 'location']) + ['owner_id' => $user->id]);
            return $bike->listings()->create([
                'type'        => $data['type'],
                'price'       => $data['price'],
                'description' => $data['description'] ?? null,
                // New listings wait for admin approval unless moderation is switched off in config/bikemate.php
                'status'      => (config('bikemate.moderation', true) && ! $user->isAdmin()) ? 'pending' : 'active',
            ]);
        });

        $this->storeImages($listing->bike, $request->file('images', []));
        if ($data['type'] === 'rent' && $user->role === 'user') $user->update(['role' => 'provider']);

        $msg = $listing->status === 'pending'
            ? 'Your listing was submitted and will appear once an administrator approves it.'
            : 'Your listing is live.';
        return redirect()->route('dashboard')->with('ok', $msg);
    }

    public function edit(Listing $listing)
    {
        Gate::authorize('update', $listing);
        $listing->load('bike.images');
        return view('listings.edit', ['listing' => $listing]);
    }

    public function update(Request $request, Listing $listing)
    {
        Gate::authorize('update', $listing);
        $data = $request->validate($this->rules(false));
        $bike = $listing->bike;

        // Photos: remove the ticked ones, then make sure the total stays within the limit
        $remove = $bike->images()->whereIn('id', $data['remove_images'] ?? [])->get();
        $remaining = $bike->images()->count() - $remove->count();
        $new = $request->file('images', []);
        if ($remaining + count($new) > config('bikemate.max_images', 5)) {
            throw ValidationException::withMessages(['images' => 'A listing can have at most ' . config('bikemate.max_images', 5) . ' photos.']);
        }

        DB::transaction(function () use ($bike, $listing, $data) {
            $bike->update(Arr::only($data, ['brand', 'model', 'year', 'mileage', 'engine_cc', 'condition', 'location']));
            $listing->update([
                'price'       => $data['price'],
                'description' => $data['description'] ?? null,
                // A rejected listing goes back to review after the owner fixes it
                'status'      => $listing->status === 'rejected' && config('bikemate.moderation', true) ? 'pending' : $listing->status,
            ]);
        });

        foreach ($remove as $img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }
        $this->storeImages($bike, $new);

        return redirect()->route('dashboard')->with('ok', 'Listing updated.');
    }

    public function destroy(Listing $listing)
    {
        Gate::authorize('delete', $listing);
        if ($listing->hasUpcomingBookings()) {
            return back()->with('err', 'This bike has upcoming confirmed bookings. Cancel them before deleting the listing.');
        }
        $listing->remove();
        return redirect()->route('dashboard')->with('ok', 'Listing deleted.');
    }

    public function sold(Listing $listing)
    {
        Gate::authorize('update', $listing);
        if ($listing->type !== 'sale' || $listing->status !== 'active') {
            return back()->with('err', 'Only active sale listings can be marked as sold.');
        }
        $listing->update(['status' => 'sold']);
        return back()->with('ok', 'Marked as sold.');
    }

    private function storeImages(Bike $bike, array $files): void
    {
        foreach ($files as $file) {
            $bike->images()->create(['image_path' => $file->store('bikes', 'public')]);
        }
    }
}
