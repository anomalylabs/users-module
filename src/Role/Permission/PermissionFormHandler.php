<?php namespace Anomaly\UsersModule\Role\Permission;

use Anomaly\UsersModule\Role\Contract\RoleInterface;
use Anomaly\UsersModule\Role\Contract\RoleRepositoryInterface;
use Anomaly\UsersModule\Support\PermissionGuard;
use Anomaly\UsersModule\User\Contract\UserInterface;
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
     * @param RoleRepositoryInterface $roles
     * @param Redirector              $redirect
     * @param Guard                   $auth
     */
    public function handle(
        PermissionFormBuilder $builder,
        RoleRepositoryInterface $roles,
        Redirector $redirect,
        Guard $auth
    ) {
        /* @var RoleInterface $role */
        $role = $builder->getEntry();
        /* @var UserInterface|null $actor */
        $actor = $auth->user();

        if (!$role || !PermissionGuard::canManageRolePermissions($actor, $role)) {
            abort(403);
        }

        $submitted = array_filter(array_flatten($builder->getFormInput()));
        $filtered  = PermissionGuard::filterPermissions(
            $actor,
            (array) $role->getPermissions(),
            $submitted
        );

        $roles->save($role->setAttribute('permissions', $filtered));

        $builder->setFormResponse($redirect->refresh());
    }
}
