<?php
// This partial is shared by the homepage and the Media page; load VK API helpers here.
require_once get_stylesheet_directory() . '/inc/vk-api.php';

$videos = function_exists('zvezda_vk_get_wall_videos') ? zvezda_vk_get_wall_videos() : [];
$main_video = !empty($videos) ? $videos[0] : null;
?>

<section class="section video-sec media-videos-section">
  <div class="wrap reveal">
    <div class="kicker">Видео</div>
    <h2>Последние видео клуба</h2>
    <p class="sub" style="margin-bottom:28px">Пять последних видеозаписей со страницы ФК «Звезда» ВКонтакте.</p>

    <?php if ($main_video) : ?>
      <div class="media-videos-layout">
        <div class="media-videos-player">
          <iframe
            class="media-videos-iframe"
            src="<?php echo esc_url($main_video['player']); ?>"
            title="<?php echo esc_attr($main_video['title']); ?>"
            allow="autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;"
            allowfullscreen
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>

        <div class="media-videos-current-title" aria-live="polite">
          <?php echo esc_html($main_video['title']); ?>
        </div>

        <?php if (count($videos) > 1) : ?>
          <div class="media-videos-thumbnails" aria-label="Другие видео клуба">
            <?php foreach (array_slice($videos, 1, 4) as $index => $video) : ?>
              <button
                type="button"
                class="media-video-thumb"
                data-player="<?php echo esc_url($video['player']); ?>"
                data-title="<?php echo esc_attr($video['title']); ?>"
                aria-pressed="false">
                <img
                  src="<?php echo esc_url($video['thumbnail']); ?>"
                  alt=""
                  loading="lazy"
                  decoding="async">
                <span><?php echo esc_html($video['title']); ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php elseif (current_user_can('manage_options')) : ?>
      <p class="media-videos-empty">Видео VK пока недоступны. Проверьте VK access token и наличие видеозаписей на стене сообщества.</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($main_video && count($videos) > 1) : ?>
<script>
(function () {
  var section = document.querySelector('.media-videos-section');
  if (!section) return;

  var player = section.querySelector('.media-videos-iframe');
  var currentTitle = section.querySelector('.media-videos-current-title');
  var buttons = section.querySelectorAll('.media-video-thumb');

  buttons.forEach(function (button) {
    button.addEventListener('click', function () {
      var nextPlayer = button.getAttribute('data-player');
      if (!nextPlayer || !player) return;

      player.src = nextPlayer;
      player.title = button.getAttribute('data-title') || 'Видео ФК «Звезда»';

      if (currentTitle) {
        currentTitle.textContent = button.getAttribute('data-title') || '';
      }

      buttons.forEach(function (item) {
        item.classList.remove('is-active');
        item.setAttribute('aria-pressed', 'false');
      });

      button.classList.add('is-active');
      button.setAttribute('aria-pressed', 'true');
    });
  });
})();
</script>
<?php endif; ?>
