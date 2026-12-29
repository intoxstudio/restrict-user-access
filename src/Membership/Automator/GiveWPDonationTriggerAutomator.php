<?php

namespace RestrictUserAccess\Membership\Automator;

use RestrictUserAccess\Support\Utility\Str;

class GiveWPDonationTriggerAutomator extends AbstractAutomator
{
    protected $type = AbstractAutomator::TYPE_TRIGGER;

    protected $name = 'givewp_donation';

    public function get_title()
    {
        return __('GiveWP Donation', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function get_description()
    {
        return __('Add membership when user donates to', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function can_enable(): bool
    {
        return defined('GIVE_VERSION');
    }

    /**
     * @inheritDoc
     */
    public function add_callback(): void
    {
        add_action(
            'give_update_payment_status',
            function ($payment_id, $status, $old_status): void {
                if ($status !== 'publish') {
                    return;
                }

                /** @phpstan-ignore class.notFound */
                $payment = new \Give_Payment($payment_id);

                $user_id = $payment->user_id;
                if (Str::empty($user_id)) {
                    return;
                }

                $user = rua_get_user($user_id);
                $form_id = $payment->form_id;

                foreach ($this->get_level_data() as $level_id => $level_form_ids) {
                    foreach ($level_form_ids as $level_form_id) {
                        if ($level_form_id !== $form_id) {
                            continue;
                        }

                        if ($user->add_level($level_id)) {
                            $payment->add_note(sprintf(
                                __('Restrict User Access membership created (Level ID: %s)', 'restrict-user-access'),
                                $level_id,
                            ));
                        }
                        break;
                    }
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
        $params = [
            'post_type'              => 'give_forms',
            'post_status'            => ['publish', 'private', 'future', 'draft'],
            'orderby'                => 'title',
            'order'                  => 'ASC',
            'paged'                  => $page,
            'posts_per_page'         => $limit,
            'ignore_sticky_posts'    => true,
            'update_post_term_cache' => false,
            'suppress_filters'       => true,
            'no_found_rows'          => false,
        ];
        if (!Str::empty($term)) {
            $params['s'] = $term;
        }

        $products = [];
        $query = new \WP_Query($params);
        foreach ($query->posts as $product) {
            $products[$product->ID] = $product->post_title;
        }
        return $products;
    }

    /**
     * @inheritDoc
     */
    public function get_content_title($selected_value)
    {
        $post = get_post($selected_value);
        if ($post instanceof \WP_Post) {
            return $post->post_title;
        }
        return null;
    }
}
