<?php namespace Anomaly\UsersModule\Role\Permission;

use Anomaly\Streams\Platform\Addon\Addon;
use Anomaly\Streams\Platform\Message\MessageBag;
use Anomaly\Streams\Platform\Ui\Breadcrumb\BreadcrumbCollection;
use Anomaly\Streams\Platform\Ui\Form\FormBuilder;
use Anomaly\UsersModule\Role\Contract\RoleRepositoryInterface;
use Anomaly\UsersModule\Support\PermissionGuard;
use Anomaly\UsersModule\User\Contract\UserInterface;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Routing\Redirector;

/**
 * Class PermissionFormBuilder
 *
 * @link          http://pyrocms.com/
 * @author        PyroCMS, Inc. <support@pyrocms.com>
 * @author        Ryan Thompson <ryan@pyrocms.com>
 */
class PermissionFormBuilder extends FormBuilder
{

    /**
     * The addon to modify
     * permissions for.
     *
     * @var null|Addon
     */
    protected $addon = null;

    /**
     * No model needed.
     *
     * @var bool
     */
    protected $model = false;

    /**
     * Disable saving.
     *
     * @var bool
     */
    protected $save = false;

    /**
     * The form actions.
     *
     * @var array
     */
    protected $actions = [
        'save' => [
            'href' => 'admin/users/permissions/{request.route.parameters.id}',
        ],
    ];

    /**
     * The form options.
     *
     * @var array
     */
    protected $options = [
        'breadcrumb' => false,
        'permission' => 'anomaly.module.users::users.manage_permissions',
    ];

    /**
     * Fired when builder is ready to build.
     *
     * @param  RoleRepositoryInterface $roles
     * @param  BreadcrumbCollection    $breadcrumbs
     * @param  MessageBag              $messages
     * @param  Redirector              $redirect
     * @return \Illuminate\Http\RedirectResponse
     */
    public function onReady(
        RoleRepositoryInterface $roles,
        BreadcrumbCollection $breadcrumbs,
        MessageBag $messages,
        Redirector $redirect,
        Guard $auth
    ) {
        $this->setEntry($role = $roles->find($this->getEntry()));

        if (!$role) {
            abort(404);
        }

        if ($role->getSlug() === 'admin') {

            $messages->warning('anomaly.module.users::warning.modify_admin_permissions');

            $this->setFormResponse($redirect->to('admin/users/roles'));

            return;
        }

        /* @var UserInterface|null $actor */
        $actor = $auth->user();

        if (!PermissionGuard::canManageRolePermissions($actor, $role)) {
            abort(403);
        }

        $breadcrumbs->add($role->getName(), 'admin/users/roles/edit/' . $role->getId());
        $breadcrumbs->add(
            'anomaly.module.users::breadcrumb.permissions',
            'admin/users/roles/permissions/' . $role->getId()
        );
    }

    /**
     * If nothing is posted then only permissions the acting user is
     * allowed to manage are cleared; higher unowned permissions remain.
     *
     * @param RoleRepositoryInterface $roles
     * @param Guard                   $auth
     */
    public function onPost(RoleRepositoryInterface $roles, Guard $auth)
    {
        if (!$this->hasPostData() && $entry = $this->getEntry()) {
            /* @var UserInterface|null $actor */
            $actor = $auth->user();

            if (!PermissionGuard::canManageRolePermissions($actor, $entry)) {
                abort(403);
            }

            $filtered = PermissionGuard::filterPermissions(
                $actor,
                (array) $entry->getPermissions(),
                []
            );

            $roles->save($entry->setAttribute('permissions', $filtered));
        }
    }

    /**
     * Get the addon.
     *
     * @return null|Addon
     */
    public function getAddon()
    {
        return $this->addon;
    }

    /**
     * Set the addon.
     *
     * @param  Addon $addon
     * @return $this
     */
    public function setAddon(Addon $addon)
    {
        $this->addon = $addon;

        return $this;
    }
}
