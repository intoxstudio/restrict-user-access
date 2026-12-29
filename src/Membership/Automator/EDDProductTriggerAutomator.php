<?php

namespace RestrictUserAccess\Membership\Automator;

use RestrictUserAccess\Support\Utility\Str;

class EDDProductTriggerAutomator extends AbstractAutomator
{
    protected $type = AbstractAutomator::TYPE_TRIGGER;

    protected $name = 'edd_product';

    public function get_title()
    {
        return __('Easy Digital Downloads Purchase', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function get_description()
    {
        return __('Add membership when user purchases', 'restrict-user-access');
    }

    /**
     * @inheritDoc
     */
    public function can_enable(): bool
    {
        return defined('EDD_VERSION');
    }

    /**
     * @inheritDoc
     */
    public function add_callback(): void
    {
        add_action('edd_complete_purchase', function ($payment_id): void {
            /** @phpstan-ignore class.notFound */
            $payment = new \EDD_Payment($payment_id);
            if (empty($payment->user_id)) {
                return;
            }

            $user = rua_get_user($payment->user_id);

            $product_ids = [];
            foreach ($payment->downloads as $item) {
                $product_ids[$item['id']] = 1;
            }

            foreach ($this->get_level_data() as $level_id => $level_product_ids) {
                foreach ($level_product_ids as $level_product_id) {
                    if (!isset($product_ids[$level_product_id])) {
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
        });
    }

    /**
     * @inheritDoc
     * @return mixed[]
     */
    public function search_content($term, $page, $limit): array
    {
        $params = [
            'post_type'              => 'download',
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
