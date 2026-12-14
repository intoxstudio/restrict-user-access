<?php

namespace RestrictUserAccess\Membership\Automator;

use RestrictUserAccess\Hook\HookService;
use RestrictUserAccess\Hook\HookSubscriberInterface;

class AutomatorService implements HookSubscriberInterface
{
    private ?\RUA_Collection $level_automators = null;

    public function subscribe(HookService $service): void
    {
        $service->add_action(
            'wpca/loaded',
            $this->process_level_automators(...)
        );
    }

    /**
     * @return \RUA_Collection|AbstractAutomator[]
     */
    public function get_level_automators()
    {
        if ($this->level_automators === null) {
            $automators = [
                new UserRoleTriggerAutomator(),
                new UserRoleTraitAutomator(),
                new LoginStateTraitAutomator(),
                new BPMemberTypeTraitAutomator(),
                new EDDProductTriggerAutomator(),
                new WooProductTriggerAutomator(),
                new GiveWPDonationTriggerAutomator(),
                new RegistrationTriggerAutomator()
            ];

            $this->level_automators = new \RUA_Collection();
            /** @var AbstractAutomator $automator */
            foreach ($automators as $automator) {
                if ($automator->can_enable()) {
                    $this->level_automators->put($automator->get_name(), $automator);
                }
            }
        }
        return $this->level_automators;
    }

    public function process_level_automators(): void
    {
        $legacy_app = \RUA_App::instance();
        $levels = $legacy_app->get_levels();
        $automators = $this->get_level_automators();

        foreach ($levels as $level) {
            try {
                $rua_level = rua_get_level($level);
            } catch (Exception $e) {
                continue;
            }
            if (!$rua_level->is_active()) {
                continue;
            }


            $automators_data = get_post_meta($level->ID, \WPCACore::PREFIX . 'member_automations', true);
            if (empty($automators_data)) {
                continue;
            }

            foreach ($automators_data as $automator_data) {
                if (!isset($automator_data['value'],$automator_data['name'])) {
                    continue;
                }

                if (!$automators->has($automator_data['name'])) {
                    continue;
                }

                $automators->get($automator_data['name'])->queue($rua_level->get_id(), $automator_data['value']);
            }
        }

        foreach ($automators as $automator) {
            if (!empty($automator->get_level_data())) {
                $automator->add_callback();
            }
            if (is_admin()) {
                add_action(
                    'wp_ajax_rua/automator/' . $automator->get_name(),
                    $automator->ajax_print_content(...)
                );
            }
        }
    }
}
