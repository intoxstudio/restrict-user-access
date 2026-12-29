<?php

namespace RestrictUserAccess\Membership\Automator;

class LoginStateTraitAutomator extends AbstractAutomator
{
    protected $type = AbstractAutomator::TYPE_TRAIT;

    protected $name = 'login';

    public function get_title()
    {
        return __('Login State', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function get_description()
    {
        return __('Include visitor for as long as they are', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function add_callback(): void
    {
        add_filter(
            'rua/user_levels',
            function ($level_ids, $user) {
                $logged_in_id = get_current_user_id();
                if ($user->get_id() !== $logged_in_id) {
                    return $level_ids;
                }

                foreach ($this->get_level_data() as $level_id => $states) {
                    if ($logged_in_id > 0) {
                        $state = 'login';
                    } else {
                        $state = 'logout';
                    }
                    if (in_array($state, $states, true)) {
                        $level_ids[] = $level_id;
                    }
                }
                return $level_ids;
            },
            10,
            2,
        );
    }

    /**
     * @inheritDoc
     * @return mixed[]
     */
    public function search_content($term, $page, $limit): array
    {
        $list = [];
        foreach ($this->get_states() as $id => $state) {
            if (!empty($term) && stripos($state, $term) === false) {
                continue;
            }
            $list[$id] = $state;
        }
        return $list;
    }

    /**
     * @inheritDoc
     */
    public function get_content_title($selected_value)
    {
        $states = $this->get_states();
        return $states[$selected_value] ?? null;
    }

    private function get_states(): array
    {
        return [
            'login'  => __('Logged-in', 'restrict-user-access'),
            'logout' => __('Not logged-in', 'restrict-user-access'),
        ];
    }
}
