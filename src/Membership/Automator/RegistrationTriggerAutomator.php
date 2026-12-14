<?php

namespace RestrictUserAccess\Membership\Automator;

class RegistrationTriggerAutomator extends AbstractAutomator
{
    protected $type = AbstractAutomator::TYPE_TRIGGER;

    protected $name = 'user_registration';

    public function get_title()
    {
        return __('Registration', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function get_description()
    {
        return __('Add membership when user completes registration', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function add_callback(): void
    {
        add_action(
            'user_register',
            function ($user_id): void {
                $user = rua_get_user($user_id);
                foreach ($this->get_level_data() as $level_id => $values) {
                    $user->add_level($level_id);
                }
            }
        );
    }

    /**
     * @inheritDoc
     */
    public function search_enabled(): bool
    {
        return false;
    }

    /**
     * @inheritDoc
     */
    public function search_content($term, $page, $limit): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function get_content_title($selected_value): null
    {
        return null;
    }
}
