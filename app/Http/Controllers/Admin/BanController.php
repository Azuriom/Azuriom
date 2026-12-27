<?php

namespace Azuriom\Http\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Http\Requests\BanRequest;
use Azuriom\Models\Ban;
use Azuriom\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.bans.index', [
            'bans' => Ban::withTrashed()->with(['user', 'author', 'remover'])->paginate(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(BanRequest $request, User $user)
    {
        abort_if($user->isDeleted() || $user->is($request->user()), 404);
        abort_if($user->isAdmin(), 401);

        $this->validateTarget($request->user(), $user);

        Ban::create([
            'user_id' => $user->id,
            'reason' => $request->input('reason'),
        ]);

        return to_route('admin.users.edit', $user)
            ->with('success', trans('admin.users.status.banned'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws \LogicException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(Request $request, User $user, Ban $ban)
    {
        abort_if(! $ban->user()->is($user), 404);

        // A non-admin user promoted after being banned can be unbanned
        $this->validateTarget($request->user(), $user);

        $ban->removeBan();

        return to_route('admin.users.edit', $user)
            ->with('success', trans('admin.users.status.unbanned'));
    }

    /**
     * Ensure a user can manage the specified target.
     * This is consistent with UserController::validateTarget().
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateTarget(User $user, User $target): void
    {
        // Role power defines the hierarchy for users:
        // - Admin roles bypass this hierarchy as they have ALL permissions
        // - Other users can ban users up to their own power level (including roles with equal power)
        if ($user->role->power < $target->role->power && ! $user->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => trans('admin.users.unauthorized'),
            ]);
        }
    }
}
