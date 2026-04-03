<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('candidate.profile.edit', [
            'user' => auth()->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $data = $request->validated();

        if ($request->hasFile('cv')) {
            if ($user->cv_path) {
                Storage::disk('local')->delete($user->cv_path);
            }

            $cvPath = $request->file('cv')->store('cvs/' . $user->id, 'local');
            $data['cv_path'] = $cvPath;
            $data['cv_original_name'] = $request->file('cv')->getClientOriginalName();
        }

        if (isset($data['skills']) && is_string($data['skills'])) {
            $data['skills'] = array_map('trim', explode(',', $data['skills']));
        }

        $data['profile_completed'] = $this->isProfileComplete($user, $data);

        $user->update($data);

        return redirect()->route('candidate.profile.edit')
            ->with('status', 'Profile updated successfully!');
    }

    protected function isProfileComplete($user, array $data): bool
    {
        $requiredFields = ['name', 'email', 'phone', 'location'];

        foreach ($requiredFields as $field) {
            if (empty($data[$field] ?? $user->$field)) {
                return false;
            }
        }

        $hasCv = !empty($data['cv_path'] ?? $user->cv_path);

        return $hasCv;
    }

    public function downloadCv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $user = auth()->user();

        if (!$user->cv_path || !Storage::disk('local')->exists($user->cv_path)) {
            abort(404, 'CV not found');
        }

        return Storage::disk('local')->download(
            $user->cv_path,
            $user->cv_original_name ?? 'cv.pdf'
        );
    }

    public function deleteCv(): RedirectResponse
    {
        $user = auth()->user();

        if ($user->cv_path) {
            Storage::disk('local')->delete($user->cv_path);
            $user->update([
                'cv_path' => null,
                'cv_original_name' => null,
                'profile_completed' => false,
            ]);
        }

        return redirect()->route('candidate.profile.edit')
            ->with('status', 'CV deleted successfully.');
    }
}
