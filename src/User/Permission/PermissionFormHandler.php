<?php namespace Anomaly\UsersModule\User\Permission;

use Anomaly\UsersModule\Support\PermissionGuard;
use Anomaly\UsersModule\User\Contract\UserInterface;
use Anomaly\UsersModule\User\Contract\UserRepositoryInterface;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Routing\Redirector;

/**
 * Class PermissionFormHandler
 *
 * @link          http://pyrocms.com/
 * @author        PyroCMS, Inc. <support@pyrocms.com>
 * @author        Ryan Thompson <ryan@pyrocms.com>
 */
class PermissionFormHandler
{

    /**
     * Handle the form.
     *
     * @param PermissionFormBuilder   $builder
     * @param UserRepositoryInterface $users
     * @param Redirector              $redirect
     * @param Guard                   $auth
     */
    public function handle(
        PermissionFormBuilder $builder,
        UserRepositoryInterface $users,
        Redirector $redirect,
        Guard $auth
    ) {
        /* @var UserInterface $user */
        $user = $builder->getEntry();
        /* @var UserInterface|null $actor */
        $actor = $auth->user();

        if (!$user || !PermissionGuard::canManageUserPermissions($actor, $user)) {
            abort(403);
        }

        $submitted = array_filter(array_flatten($builder->getFormInput()));
        $filtered  = PermissionGuard::filterPermissions(
            $actor,
            (array) $user->getPermissions(),
            $submitted
        );

        $users->save($user->setAttribute('permissions', $filtered));

        $builder->setFormResponse($redirect->refresh());
    }

}
