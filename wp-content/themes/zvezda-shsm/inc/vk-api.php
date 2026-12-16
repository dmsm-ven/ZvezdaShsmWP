<?php
/**
 * VK wall photo gallery.
 *
 * Configure ZVEZDA_VK_ACCESS_TOKEN in wp-config.php (never commit the token).
 * The token must be a VK user or service token allowed to call wall.get.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('zvezda_vk_get_wall_photos')) {
    /**
     * Return the newest 16 photos attached to posts on the club's VK wall.
     *
     * @return array<int, array{url:string,width:int,height:int,photo_id:string}>
     */
    function zvezda_vk_get_wall_photos()
    {
        $cache_key = 'zvezda_vk_wall_photos_v1';
        $cached = get_transient($cache_key);

        if (is_array($cached)) {
            return $cached;
        }

        $stale_key = $cache_key . '_stale';
        $token = defined('ZVEZDA_VK_ACCESS_TOKEN') ? trim((string) ZVEZDA_VK_ACCESS_TOKEN) : '';

        if ($token === '') {
            $stale = get_transient($stale_key);
            return is_array($stale) ? $stale : [];
        }

        $photos = [];
        $offset = 0;
        $max_pages = 5;
        $posts_per_page = 100;

        for ($page = 0; $page < $max_pages && count($photos) < 16; $page++) {
            $response = wp_remote_get('https://api.vk.com/method/wall.get', [
                'timeout' => 12,
                'redirection' => 3,
                'headers' => ['Accept' => 'application/json'],
                'body' => [],
            ]);

            // Build the request with query arguments separately to keep the token server-side.
            if (is_wp_error($response)) {
                break;
            }

            $url = add_query_arg([
                'domain' => 'fc.zvezdaspb',
                'count' => $posts_per_page,
                'offset' => $offset,
                'filter' => 'owner',
                'access_token' => $token,
                'v' => '5.199',
            ], 'https://api.vk.com/method/wall.get');

            $response = wp_remote_get($url, [
                'timeout' => 12,
                'redirection' => 3,
                'headers' => ['Accept' => 'application/json'],
            ]);

            if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
                break;
            }

            $payload = json_decode(wp_remote_retrieve_body($response), true);
            if (!is_array($payload) || !empty($payload['error']) || empty($payload['response']['items']) || !is_array($payload['response']['items'])) {
                break;
            }

            $items = $payload['response']['items'];

            foreach ($items as $post) {
                if (empty($post['attachments']) || !is_array($post['attachments'])) {
                    continue;
                }

                foreach ($post['attachments'] as $attachment) {
                    if (($attachment['type'] ?? '') !== 'photo' || empty($attachment['photo']['sizes']) || !is_array($attachment['photo']['sizes'])) {
                        continue;
                    }

                    $sizes = $attachment['photo']['sizes'];
                    usort($sizes, static function ($a, $b) {
                        return ((int) ($a['width'] ?? 0) * (int) ($a['height'] ?? 0))
                            <=> ((int) ($b['width'] ?? 0) * (int) ($b['height'] ?? 0));
                    });

                    $chosen = null;
                    foreach ($sizes as $size) {
                        if (empty($size['url'])) {
                            continue;
                        }
                        $chosen = $size;
                        if ((int) ($size['width'] ?? 0) >= 1280 || (int) ($size['height'] ?? 0) >= 1280) {
                            break;
                        }
                    }

                    if (!$chosen || !wp_http_validate_url($chosen['url'])) {
                        continue;
                    }

                    $photo = $attachment['photo'];
                    $photos[] = [
                        'url' => esc_url_raw($chosen['url']),
                        'width' => absint($chosen['width'] ?? 0),
                        'height' => absint($chosen['height'] ?? 0),
                        'photo_id' => absint($photo['owner_id'] ?? 0) . '_' . absint($photo['id'] ?? 0),
                        'date' => absint($post['date'] ?? 0),
                    ];

                    if (count($photos) >= 16) {
                        break 2;
                    }
                }
            }

            $offset += count($items);
            if (count($items) < $posts_per_page) {
                break;
            }
        }

        // wall.get returns posts newest-first; retain that order and cap at 16.
        $photos = array_slice($photos, 0, 16);

        if ($photos) {
            set_transient($cache_key, $photos, 30 * MINUTE_IN_SECONDS);
            set_transient($stale_key, $photos, 7 * DAY_IN_SECONDS);
            return $photos;
        }

        $stale = get_transient($stale_key);
        return is_array($stale) ? $stale : [];
    }
}

if (!function_exists('zvezda_vk_render_wall_gallery')) {
    /**
     * Render VK photos with the same gallery classes as the former Gutenberg block.
     */
    function zvezda_vk_render_wall_gallery()
    {
        $photos = zvezda_vk_get_wall_photos();

        if (!$photos) {
            if (current_user_can('manage_options')) {
                echo '<p class="media-gallery-empty">Фотографии VK пока недоступны. Проверьте VK access token в wp-config.php.</p>';
            }
            return;
        }

        echo '<figure class="wp-block-gallery has-nested-images columns-default is-cropped wp-block-gallery-1 is-layout-flex wp-block-gallery-is-layout-flex">';

        foreach ($photos as $photo) {
            $width = (int) $photo['width'];
            $height = (int) $photo['height'];
            $dimensions = $width > 0 && $height > 0
                ? ' width="' . esc_attr((string) $width) . '" height="' . esc_attr((string) $height) . '"'
                : '';

            echo '<figure class="wp-block-image size-large">';
            echo '<img src="' . esc_url($photo['url']) . '"' . $dimensions
                . ' alt="" class="vk-wall-photo" loading="lazy" decoding="async"'
                . ' data-vk-photo-id="' . esc_attr($photo['photo_id']) . '">';
            echo '</figure>';
        }

        echo '</figure>';
    }
}
