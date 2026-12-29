<?php

namespace RestrictUserAccess\Membership\Automator;

use RestrictUserAccess\Support\Utility\Arr;
use RestrictUserAccess\Support\Utility\Str;

class BPMemberTypeTraitAutomator extends AbstractAutomator
{
    protected $type = AbstractAutomator::TYPE_TRAIT;

    protected $name = 'bp_member_type';

    public function get_title()
    {
        return __('BuddyPress Member Type', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function get_description()
    {
        return __('Include visitor for as long as they have Member Type', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function can_enable(): bool
    {
        return function_exists('BP_VERSION');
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
                if ($logged_in_id === 0 || $user->get_id() !== $logged_in_id) {
                    return $level_ids;
                }

                /** @phpstan-ignore function.notFound */
                $member_types = bp_get_member_type($user->get_id(), false);
                if (Arr::empty($member_types)) {
                    return $level_ids;
                }

                foreach ($this->get_level_data() as $level_id => $level_member_types) {
                    if (array_intersect($level_member_types, $member_types) === []) {
                        continue;
                    }

                    $level_ids[] = $level_id;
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
        $types = $this->get_types();
        asort($types);

        $i = 0;
        $offset = ($page - 1) * $limit;
        $list = [];
        foreach ($types as $id => $type) {
            if (!Str::empty($term) && stripos($type, $term) === false) {
                continue;
            }
            $i++;
            if ($i <= $offset) {
                continue;
            }
            if ($i > ($limit + $offset)) {
                break;
            }
            $list[$id] = $type;
        }
        return $list;
    }

    /**
     * @inheritDoc
     */
    public function get_content_title($selected_value)
    {
        $types = $this->get_types();
        return $types[$selected_value] ?? null;
    }

    private function get_types(): array
    {
        $types = [];
        /** @phpstan-ignore function.notFound */
        foreach (bp_get_member_types([], 'objects') as $type) {
            $types[$type->name] = $type->labels['singular_name'] ?: $type->name;
        }
        return $types;
    }
}
