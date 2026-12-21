<?php

namespace RestrictUserAccess\Membership\Automator;

use RestrictUserAccess\Support\Utility\Str;

class UserRoleTriggerAutomator extends AbstractAutomator
{
    protected $type = AbstractAutomator::TYPE_TRIGGER;

    protected $name = 'user_role';

    public function get_title()
    {
        return __('User Role', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function get_description()
    {
        return __('Add membership when user gets role', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function add_callback(): void
    {
        add_action(
            'set_user_role',
            function ($user_id, $role, $old_roles): void {
                $user = rua_get_user($user_id);
                foreach ($this->get_level_data() as $level_id => $level_roles) {
                    if (!in_array($role, $level_roles, true)) {
                        continue;
                    }

                    $user->add_level($level_id);
                }
            },
            10,
            3,
        );
    }

    /**
     * @inheritDoc
     * @return mixed[]
     */
    public function search_content($term, $page, $limit): array
    {
        $roles = get_editable_roles();
        uasort($roles, static fn ($a, $b): int => $a['name'] <=> $b['name']);

        $i = 0;
        $offset = ($page - 1) * $limit;
        $list = [];
        foreach ($roles as $id => $role) {
            if (!Str::empty($term) && stripos($role['name'], $term) === false) {
                continue;
            }
            $i++;
            if ($i <= $offset) {
                continue;
            }
            if ($i > ($limit + $offset)) {
                break;
            }
            $list[$id] = $role['name'];
        }
        return $list;
    }

    /**
     * @inheritDoc
     */
    public function get_content_title($selected_value)
    {
        $roles = get_editable_roles();
        return $roles[$selected_value]['name'] ?? null;
    }
}
