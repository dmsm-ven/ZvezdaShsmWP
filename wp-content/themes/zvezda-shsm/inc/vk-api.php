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
     * Return the requested number of newest photos attached to posts on the club's VK wall.
     *
     * @return array<int, array{url:string,width:int,height:int,photo_id:string}>
     */
    function zvezda_vk_get_wall_photos($limit = null)
    {
        if ($limit === null) {
            $limit = function_exists('zvezda_setting') ? zvezda_setting('vk_gallery_photo_count', 16) : 16;
        }
        $limit = min(32, max(4, absint($limit)));
        $cache_key = 'zvezda_vk_wall_photos_v2_' . $limit;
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

        for ($page = 0; $page < $max_pages && count($photos) < $limit; $page++) {
            // The token is sent only in the server-side API request.
            $response = wp_remote_post('https://api.vk.com/method/wall.get', [
                'timeout' => 12,
                'redirection' => 3,
                'headers' => ['Accept' => 'application/json'],
                'body' => [
                    'domain' => 'fc.zvezdaspb',
                    'count' => $posts_per_page,
                    'offset' => $offset,
                    'filter' => 'owner',
                    'access_token' => $token,
                    'v' => '5.199',
                ],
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

                    if (count($photos) >= $limit) {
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
        $photos = array_slice($photos, 0, $limit);

        if ($photos) {
            $cache_minutes = function_exists('zvezda_setting') ? absint(zvezda_setting('vk_media_cache_minutes', 120)) : 120;
            $cache_minutes = min(1440, max(30, $cache_minutes));
            set_transient($cache_key, $photos, $cache_minutes * MINUTE_IN_SECONDS);
            set_transient($stale_key, $photos, 7 * DAY_IN_SECONDS);
            return $photos;
        }

        $stale = get_transient($stale_key);
        if (is_array($stale)) {
            return $stale;
        }

        // Avoid retrying a failed/empty API response on every page view.
        set_transient($cache_key, [], 5 * MINUTE_IN_SECONDS);
        return [];
    }
}

if (!function_exists('zvezda_vk_render_wall_gallery')) {
    /**
     * Render VK photos with the same gallery classes as the former Gutenberg block.
     */
    function zvezda_vk_render_wall_gallery($limit = null, $gallery_class = '')
    {
        $photos = zvezda_vk_get_wall_photos($limit);

        if (!$photos) {
            if (current_user_can('manage_options')) {
                echo '<p class="media-gallery-empty">Фотографии VK пока недоступны. Проверьте VK access token в wp-config.php.</p>';
            }
            return;
        }

        $gallery_class = $gallery_class !== '' ? ' ' . sanitize_html_class($gallery_class) : '';
        echo '<figure class="wp-block-gallery has-nested-images columns-default is-cropped wp-block-gallery-1 is-layout-flex wp-block-gallery-is-layout-flex' . esc_attr($gallery_class) . '">';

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


if (!function_exists('zvezda_vk_get_wall_videos')) {
    /**
     * Return the newest five video attachments from the club's VK wall.
     *
     * @return array<int, array{player:string,thumbnail:string,title:string,video_id:string,date:int}>
     */
    function zvezda_vk_get_wall_videos()
    {
        $cache_key = 'zvezda_vk_wall_videos_v2';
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

        $videos = [];
        $offset = 0;
        $max_pages = 5;
        $posts_per_page = 100;

        for ($page = 0; $page < $max_pages && count($videos) < 5; $page++) {
            $response = wp_remote_post('https://api.vk.com/method/wall.get', [
                'timeout' => 12,
                'redirection' => 3,
                'headers' => ['Accept' => 'application/json'],
                'body' => [
                    'domain' => 'fc.zvezdaspb',
                    'count' => $posts_per_page,
                    'offset' => $offset,
                    'filter' => 'owner',
                    'access_token' => $token,
                    'v' => '5.199',
                ],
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
                $attachment_groups = [];
                if (!empty($post['attachments']) && is_array($post['attachments'])) {
                    $attachment_groups[] = $post['attachments'];
                }
                if (!empty($post['copy_history']) && is_array($post['copy_history'])) {
                    foreach ($post['copy_history'] as $copied_post) {
                        if (!empty($copied_post['attachments']) && is_array($copied_post['attachments'])) {
                            $attachment_groups[] = $copied_post['attachments'];
                        }
                    }
                }

                foreach ($attachment_groups as $attachments) {
                    foreach ($attachments as $attachment) {
                    $type = $attachment['type'] ?? '';
                    if (!in_array($type, ['video', 'clip'], true) || empty($attachment[$type]) || !is_array($attachment[$type])) {
                        continue;
                    }

                    $video = $attachment[$type];
                    $player = isset($video['player']) ? esc_url_raw($video['player']) : '';

                    // Some wall.get responses omit "player". Public VK videos can still
                    // be embedded through VK's standard video_ext.php endpoint.
                    if ($player === '' && !empty($video['owner_id']) && !empty($video['id'])) {
                        $player = 'https://vk.com/video_ext.php?oid=' . (int) $video['owner_id']
                            . '&id=' . (int) $video['id'];
                        if (!empty($video['access_key'])) {
                            $player .= '&hash=' . rawurlencode((string) $video['access_key']);
                        }
                    }

                    $player_host = $player ? strtolower((string) wp_parse_url($player, PHP_URL_HOST)) : '';
                    // Only embed VK's own player; never output an arbitrary URL from wall data.
                    if (!$player || !in_array($player_host, ['vk.com', 'www.vk.com', 'vkvideo.ru', 'www.vkvideo.ru'], true)) {
                        continue;
                    }

                    $thumbnail = '';
                    $image_sizes = [];

                    if (!empty($video['image']) && is_array($video['image'])) {
                        $image_sizes = $video['image'];
                    } elseif (!empty($video['first_frame']) && is_array($video['first_frame'])) {
                        $image_sizes = $video['first_frame'];
                    }

                    if ($image_sizes) {
                        usort($image_sizes, static function ($a, $b) {
                            return ((int) ($a['width'] ?? 0) * (int) ($a['height'] ?? 0))
                                <=> ((int) ($b['width'] ?? 0) * (int) ($b['height'] ?? 0));
                        });

                        foreach ($image_sizes as $image_size) {
                            if (!empty($image_size['url']) && wp_http_validate_url($image_size['url'])) {
                                $thumbnail = esc_url_raw($image_size['url']);
                            }
                        }
                    }

                    if ($thumbnail === '') {
                        foreach (['photo_800', 'photo_320', 'photo_130'] as $photo_field) {
                            if (!empty($video[$photo_field]) && wp_http_validate_url($video[$photo_field])) {
                                $thumbnail = esc_url_raw($video[$photo_field]);
                                break;
                            }
                        }
                    }

                    if ($thumbnail === '') {
                        continue;
                    }

                    $videos[] = [
                        'player' => $player,
                        'thumbnail' => $thumbnail,
                        'title' => sanitize_text_field($video['title'] ?? 'Видео ФК «Звезда»'),
                        'video_id' => absint($video['owner_id'] ?? 0) . '_' . absint($video['id'] ?? 0),
                        'date' => absint($post['date'] ?? $video['date'] ?? 0),
                    ];

                    if (count($videos) >= 5) {
                        break 3;
                    }
                    }
                }
            }

            $offset += count($items);
            if (count($items) < $posts_per_page) {
                break;
            }
        }

        $videos = array_slice($videos, 0, 5);

        if ($videos) {
            $cache_minutes = function_exists('zvezda_setting') ? absint(zvezda_setting('vk_media_cache_minutes', 120)) : 120;
            $cache_minutes = min(1440, max(30, $cache_minutes));
            set_transient($cache_key, $videos, $cache_minutes * MINUTE_IN_SECONDS);
            set_transient($stale_key, $videos, 7 * DAY_IN_SECONDS);
            return $videos;
        }

        $stale = get_transient($stale_key);
        if (is_array($stale)) {
            return $stale;
        }

        set_transient($cache_key, [], 5 * MINUTE_IN_SECONDS);
        return [];
    }
}
