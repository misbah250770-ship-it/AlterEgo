<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\AlterEgoNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'allowTeacherReg' => (bool) Setting::getValue('allow_teacher_registration', '1'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'account_type' => ['nullable', Rule::in(['student', 'teacher'])],
        ]);

        $allowTeacher = (bool) Setting::getValue('allow_teacher_registration', '1');
        $wantsTeacher = $allowTeacher && $request->input('account_type') === 'teacher';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $wantsTeacher ? 'teacher' : 'student',
            'teacher_status' => $wantsTeacher ? 'pending' : 'none',
            'locale' => app()->getLocale(),
        ]);

        if ($wantsTeacher) {
            User::where('role', 'admin')->each(function (User $admin) use ($user) {
                $admin->notify(new AlterEgoNotification(
                    kind: 'course',
                    titleId: 'Pengajuan Guru Baru',
                    titleEn: 'New Teacher Application',
                    messageId: "{$user->name} mengajukan diri sebagai pengajar di AlterEgo.",
                    messageEn: "{$user->name} applied to become a teacher on AlterEgo.",
                    url: route('admin.dashboard'),
                ));
            });
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
