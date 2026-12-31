<?php namespace Anomaly\UsersModule\Http\Controller\Admin;

use Anomaly\Streams\Platform\Http\Controller\AdminController;
use Anomaly\Streams\Platform\Support\Authorizer;
use Anomaly\UsersModule\Role\Contract\RoleInterface;
use Anomaly\UsersModule\Role\Contract\RoleRepositoryInterface;
use Anomaly\UsersModule\Role\Form\RoleFormBuilder;
use Anomaly\UsersModule\Role\Permission\PermissionFormBuilder;
use Anomaly\UsersModule\Role\Table\RolePermissionTableBuilder;
use Anomaly\UsersModule\Role\Table\RoleTableBuilder;
use Anomaly\UsersModule\Support\PermissionGuard;
use Anomaly\UsersModule\User\Contract\UserInterface;

/**
 * Class RolesController
 *
 * @link          http://pyrocms.com/
 * @author        PyroCMS, Inc. <support@pyrocms.com>
 * @author        Ryan Thompson <ryan@pyrocms.com>
 */
class RolesController extends AdminController
{

    /**
     * Return an index of existing roles.
     *
     * @param  RoleTableBuilder $form
     * @return \Illuminate\View\View|\Symfony\Component\HttpFoundation\Response
     */
    public function index(RoleTableBuilder $form)
    {
        return $form->render();
    }

    /**
     * Return a form for a new role.
     *
     * @param  RoleFormBuilder $form
     * @return \Illuminate\View\View|\Symfony\Component\HttpFoundation\Response
     */
    public function create(RoleFormBuilder $form)
    {
        return $form->render();
    }

    /**
     * Return a form for an existing role.
     *
     * @param  RoleFormBuilder                                                  $form
     * @param                                                                   $id
     * @return \Illuminate\View\View|\Symfony\Component\HttpFoundation\Response
     */
    public function edit(RoleFormBuilder $form, $id)
    {
        return $form->render($id);
    }

    /**
     * Return the form for editing permissions.
     *
     * @param  Authorizer              $authorizer
     * @param  RoleRepositoryInterface $roles
     * @param  PermissionFormBuilder   $form
     * @param                          $id
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function permissions(
        Authorizer $authorizer,
        RoleRepositoryInterface $roles,
        PermissionFormBuilder $form,
        $id
    ) {
        if (!$authorizer->authorize('anomaly.module.users::users.manage_permissions')) {
            abort(403);
        }

        /* @var RoleInterface|null $role */
        if (!$role = $roles->find($id)) {
            abort(404);
        }

        if ($role->getSlug() === 'admin') {
            $this->messages->warning('anomaly.module.users::warning.modify_admin_permissions');

            return $this->redirect->to('admin/users/roles');
        }

        /* @var UserInterface|null $actor */
        $actor = app('auth')->user();

        if (!PermissionGuard::canManageRolePermissions($actor, $role)) {
            abort(403);
        }

        return $form->render($id);
    }
}
