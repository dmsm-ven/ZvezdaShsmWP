<?php

/**
 * Основные секции главной страницы из docs/main_page.html.
 * Контент статический; ACF будет подключён отдельным этапом.
 */
?>
<?php
$banner_background = zvezda_home_field('banner_background_image');
$banner_background_id = is_array($banner_background)
  ? absint($banner_background['ID'] ?? 0)
  : (is_numeric($banner_background) ? absint($banner_background) : 0);
$banner_background_url = is_array($banner_background) ? ($banner_background['url'] ?? '') : '';
?>
<section class="hero">
  <?php if ($banner_background_id) : ?>
    <?php echo wp_get_attachment_image($banner_background_id, 'full', false, [
      'class' => 'hero-background',
      'alt' => '',
      'aria-hidden' => 'true',
      'loading' => 'eager',
      'fetchpriority' => 'high',
      'decoding' => 'async',
      'sizes' => '100vw',
    ]); ?>
  <?php elseif ($banner_background_url) : ?>
    <img
      class="hero-background"
      src="<?php echo esc_url($banner_background_url); ?>"
      alt=""
      aria-hidden="true"
      loading="eager"
      fetchpriority="high"
      decoding="async">
  <?php endif; ?>
  <div class="wrap">
    <div class="badge"><i></i>Сезон 2026/27 · круглогодичный набор детей 5–12 лет</div>
    <h1><?php echo esc_html(zvezda_home_field('banner_title', 'Академия')); ?> <span style="white-space:nowrap"><?php echo esc_html(zvezda_setting('club_name')); ?></span> — <em><?php echo esc_html(zvezda_home_field('banner_subtitle', 'совершенствуйся играя')); ?></em></h1>
    <p class="lead"><?php echo nl2br(esc_html(zvezda_home_field('banner_description', 'Играй. Общайся. Расти. Развивайся. Тренеры с лицензиями UEFA, единая методика подготовки и соревнования Московской Федерации Футбола.'))); ?></p>
    <div class="actions">
      <a class="btn btn-hero" href="<?php echo esc_url(home_url('/#signup')); ?>">Записаться на пробную тренировку</a>
      <!-- <a class="btn btn-ghost" href="https://wa.me/<?php echo esc_attr(zvezda_phone_digits()); ?>">Написать в WhatsApp</a> -->
    </div>
    <div class="facts">
      <?php
      for ($i = 1; $i <= 3; $i++) :
        // Do not show a fact when its value is empty.
        $fact_value = zvezda_home_field("banner_fact_{$i}_value", '');
        if (trim((string) $fact_value) === '') {
          continue;
        }

        $fact_text_defaults = [
          1 => 'лицензии UEFA у тренеров',
          2 => 'м. Багратионовская',
          3 => 'первая тренировка',
        ];
        $fact_text = zvezda_home_field("banner_fact_{$i}_text", $fact_text_defaults[$i]);
      ?>
        <div><b><?php echo esc_html($fact_value); ?></b><?php echo esc_html($fact_text); ?></div>
      <?php endfor; ?>
    </div>
  </div>
</section>


<div class="stats">
  <div class="wrap reveal on">
    <?php
    for ($i = 1; $i <= 4; $i++) :
      // Read the ACF values without template fallbacks so an intentionally empty item stays hidden.
      $stat_title = zvezda_home_field("stat_{$i}_title", '');
      $stat_text = zvezda_home_field("stat_{$i}_text", '');

      // Skip the entire statistic when both fields are empty.
      if (trim((string) $stat_title) === '' && trim((string) $stat_text) === '') {
        continue;
      }
    ?>
      <div class="stat"><b><?php echo esc_html($stat_title); ?></b><span><?php echo esc_html($stat_text); ?></span></div>
    <?php endfor; ?>
  </div>
</div>


<section class="section age" id="club">
  <div class="wrap reveal on">
    <div class="kicker"><?php echo esc_html(zvezda_home_field('age_kicker', 'Кого мы ждём')); ?></div>
    <h2><?php echo esc_html(zvezda_home_field('age_title', 'Возрастные группы набора')); ?></h2>
    <p class="sub" style="margin-bottom:32px"><?php echo esc_html(zvezda_home_field('age_subtitle', 'Круглогодичный набор юных футболистов. Группы формируются по годам рождения, программа адаптирована под возраст.')); ?></p>
    <div class="grid g4">
      <?php
      $default_years = ['', '5–6', '7–8', '9–10', '11–12'];
      $default_group_titles = ['', 'Первые шаги в футболе', 'Базовая техника', 'Техника и тактика', 'Соревнования и подготовка'];
      $default_texts = ['', 'Первые шаги в футболе: игра, координация, любовь к мячу', 'Базовая техника, работа с мячом, командные игры', 'Техника, тактические основы, товарищеские матчи', 'Соревнования МФФ, тестирование, подготовка'];

      for ($i = 1; $i <= 4; $i++) :
        // Split only on the em dash; keep the dash inside age ranges such as 5–6.
        $age_heading = trim((string) zvezda_home_field("age_{$i}_years", $default_years[$i]));
        $age_heading_parts = explode('—', $age_heading, 2);
        $age_range = trim($age_heading_parts[0] ?? '');
        $age_group_title = trim($age_heading_parts[1] ?? '');
        if ($age_group_title === '') {
          $age_group_title = $default_group_titles[$i];
        }
        $age_description = zvezda_home_field("age_{$i}_text", $default_texts[$i]);
      ?>
        <div class="card">
          <span class="num"><?php echo esc_html($age_range); ?></span>
          <?php if ($age_group_title !== '') : ?>
            <b class="age-title"><?php echo esc_html($age_group_title); ?></b>
          <?php endif; ?>
          <span class="age-description"><?php echo esc_html($age_description); ?></span>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>


<section class="section adv">
  <div class="wrap reveal">
    <div class="kicker"><?php echo esc_html(zvezda_home_field('benefits_kicker', 'Почему ' . zvezda_setting('club_name'))); ?></div>
    <h2><?php echo esc_html(zvezda_home_field('benefits_title', 'Что получает ваш ребёнок')); ?></h2>
    <p class="sub" style="margin-bottom:32px"><?php echo esc_html(zvezda_home_field('benefits_subtitle', 'В центре философии клуба — игрок. Главная задача школы — обучение и развитие игрока.')); ?></p>
    <div class="grid g2">
      <?php
      for ($i = 1; $i <= 6; $i++) :
        $icon = zvezda_home_field("benefit_{$i}_icon", '');
        $title = zvezda_home_field("benefit_{$i}_title", '');
        $description = zvezda_home_field("benefit_{$i}_text", '');

        // Skip the entire benefit card when all three fields are empty.
        if (trim((string) $icon) === '' && trim((string) $title) === '' && trim((string) $description) === '') {
          continue;
        }
      ?>
        <div class="card">
          <?php if (trim((string) $icon) !== '') : ?>
            <div class="ico"><?php echo wp_kses($icon, ['svg' => ['width' => true, 'height' => true, 'viewBox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true], 'path' => ['d' => true], 'rect' => ['x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true], 'circle' => ['cx' => true, 'cy' => true, 'r' => true], 'line' => ['x1' => true, 'y1' => true, 'x2' => true, 'y2' => true]]); ?></div>
          <?php endif; ?>
          <?php if (trim((string) $title) !== '' || trim((string) $description) !== '') : ?>
            <div>
              <?php if (trim((string) $title) !== '') : ?>
                <h3><?php echo esc_html($title); ?></h3>
              <?php endif; ?>
              <?php if (trim((string) $description) !== '') : ?>
                <p><?php echo esc_html($description); ?></p>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>


<section class="section" id="coaches" style="background:var(--bg-soft)">
  <div class="wrap reveal">
    <div class="kicker">Тренерский штаб</div>
    <h2>Наши тренеры</h2>
    <p class="sub" style="margin-bottom:32px">Тренировочный процесс курирует спортивный директор, тренеры работают по единой методике клуба.</p>
    <?php
    $home_coaches = new WP_Query([
      'post_type' => 'coach',
      'post_status' => 'publish',
      'posts_per_page' => 2,
      'meta_key' => 'coach_show_on_home',
      'meta_value' => '1',
      'orderby' => ['menu_order' => 'ASC', 'date' => 'ASC'],
      'no_found_rows' => true,
    ]);
    ?>
    <?php if ($home_coaches->have_posts()) : ?>
      <div class="grid g2">
        <?php while ($home_coaches->have_posts()) : $home_coaches->the_post();
          $coach_id = get_the_ID();
          $coach_name = function_exists('get_field') ? get_field('coach_full_name', $coach_id) : '';
          $coach_titles = get_post_meta($coach_id, '_coach_titles_list', true);
          if (!is_array($coach_titles)) {
            $legacy_titles = function_exists('get_field') ? get_field('coach_titles', $coach_id) : '';
            $coach_titles = $legacy_titles ? preg_split('/\s*·\s*|\r?\n/', $legacy_titles) : [];
          }
          $coach_titles = array_filter(array_map('trim', $coach_titles));
          $coach_titles_text = implode(' · ', $coach_titles);
          $coach_description = function_exists('get_field') ? get_field('coach_description', $coach_id) : '';
          $coach_experience = function_exists('get_field') ? get_field('coach_experience', $coach_id) : '';
          $coach_image = get_the_post_thumbnail_url($coach_id, 'large');
        ?>
          <article class="coach2">
            <?php if ($coach_image) : ?>
              <img src="<?php echo esc_url($coach_image); ?>" alt="<?php echo esc_attr($coach_name ?: get_the_title()); ?>" loading="lazy">
            <?php endif; ?>
            <div>
              <h3><?php echo esc_html($coach_name ?: get_the_title()); ?></h3>
              <?php if ($coach_titles_text) : ?><div class="role"><?php echo esc_html($coach_titles_text); ?></div><?php endif; ?>
              <?php if ($coach_description) : ?><p><?php echo nl2br(esc_html($coach_description)); ?></p><?php endif; ?>
              <?php if ($coach_experience) : ?><p>Опыт: <?php echo nl2br(esc_html($coach_experience)); ?></p><?php endif; ?>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
      <?php wp_reset_postdata(); ?>
    <?php endif; ?>
    <p class="coaches-more">Полный тренерский штаб — на странице <a href="<?php echo esc_url(home_url('/coaches/')); ?>">«Тренеры»</a>.</p>
  </div>
</section>


<section class="section gallery-section" style="background:var(--bg-soft)">
  <div class="wrap reveal">
    <?php
    $gallery_items = [];
    for ($gallery_index = 1; $gallery_index <= 3; $gallery_index++) {
      $gallery_image = zvezda_home_field("gallery_image_{$gallery_index}");
      if (!$gallery_image || !is_array($gallery_image) || empty($gallery_image['url'])) {
        continue;
      }

      $gallery_alt = zvezda_home_field("gallery_image_{$gallery_index}_alt");
      if ($gallery_alt === '') {
        $gallery_alt = $gallery_image['alt'] ?? '';
      }

      $gallery_items[] = [
        'ID' => !empty($gallery_image['ID']) ? absint($gallery_image['ID']) : 0,
        'url' => $gallery_image['url'],
        'alt' => $gallery_alt,
      ];
    }
    ?>
    <?php if ($gallery_items) : ?>
      <div class="gallery" aria-label="Фотогалерея клуба">
        <?php foreach ($gallery_items as $gallery_index => $gallery_item) :
          $gallery_image_id = !empty($gallery_item['ID']) ? absint($gallery_item['ID']) : 0;
          $gallery_full_url = $gallery_image_id
            ? wp_get_attachment_image_url($gallery_image_id, 'full')
            : $gallery_item['url'];
        ?>
          <a
            class="gallery-item fancybox"
            href="<?php echo esc_url($gallery_full_url ?: $gallery_item['url']); ?>"
            rel="home-gallery"
            aria-label="<?php echo esc_attr($gallery_item['alt'] ?: 'Открыть фотографию ' . ($gallery_index + 1)); ?>">
            <?php if ($gallery_image_id) : ?>
              <?php echo wp_get_attachment_image($gallery_image_id, 'large', false, [
                'alt' => $gallery_item['alt'],
                'loading' => 'lazy',
                'decoding' => 'async',
              ]); ?>
            <?php else : ?>
              <img src="<?php echo esc_url($gallery_item['url']); ?>" alt="<?php echo esc_attr($gallery_item['alt']); ?>" loading="lazy" decoding="async">
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>


<?php get_template_part('template-parts/sections/schedule'); ?>


<?php get_template_part('template-parts/sections/media-videos'); ?>


<section class="section rev">
  <div class="wrap reveal">
    <div class="kicker">Отзывы</div>
    <h2>Что говорят родители</h2>
    <div class="yrating"><span class="stars">★★★★★</span> 4,4 на Яндекс.Картах · 23 оценки · <a href="<?php echo esc_url(zvezda_setting('yandex_reviews_url')); ?>" target="_blank" rel="noopener">читать все</a></div>
    <div class="grid g3">
      <?php
      $home_reviews = new WP_Query([
        'post_type' => 'review',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => ['menu_order' => 'ASC', 'date' => 'ASC'],
        'no_found_rows' => true,
      ]);
      ?>
      <?php if ($home_reviews->have_posts()) : while ($home_reviews->have_posts()) : $home_reviews->the_post();
          $review_id = get_the_ID();
          $review_text = function_exists('get_field') ? get_field('review_text', $review_id) : get_post_meta($review_id, 'review_text', true);
          $review_author = function_exists('get_field') ? get_field('review_author', $review_id) : get_post_meta($review_id, 'review_author', true);
          $review_source = function_exists('get_field') ? get_field('review_source', $review_id) : get_post_meta($review_id, 'review_source', true);
          $review_date = function_exists('get_field') ? get_field('review_date', $review_id) : get_post_meta($review_id, 'review_date', true);
          if (!$review_text) continue;
      ?>
          <div class="card">
            <p><?php echo nl2br(esc_html($review_text)); ?></p>
            <b><?php echo esc_html($review_author ?: get_the_title()); ?></b>
            <?php if ($review_source) : ?><span class="rdate"><?php echo esc_html($review_source); ?></span><?php endif; ?>
            <?php if ($review_date) : ?><span class="rdate"><?php echo esc_html($review_date); ?></span><?php endif; ?>
          </div>
      <?php endwhile;
        wp_reset_postdata();
      endif; ?>
    </div>
  </div>
</section>


<section class="section faq" id="faq">
  <div class="wrap reveal" style="max-width:840px">
    <div class="kicker">Вопросы и ответы</div>
    <h2>Частые вопросы родителей</h2>
    <div class="faq-list" style="margin-top:20px">
      <?php
      $home_faq = new WP_Query([
        'post_type' => 'faq',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => ['menu_order' => 'ASC', 'date' => 'ASC'],
        'no_found_rows' => true,
      ]);
      ?>
      <?php if ($home_faq->have_posts()) : ?>
        <?php $faq_index = 0;
        while ($home_faq->have_posts()) : $home_faq->the_post();
          $faq_answer = function_exists('get_field') ? get_field('faq_answer', get_the_ID()) : get_post_meta(get_the_ID(), 'faq_answer', true);
          if (!$faq_answer) continue;
        ?>
          <details<?php echo $faq_index === 0 ? ' open' : ''; ?>>
            <summary><?php the_title(); ?></summary>
            <div class="a"><?php echo nl2br(esc_html($faq_answer)); ?></div>
            </details>
          <?php $faq_index++;
        endwhile;
        wp_reset_postdata(); ?>
        <?php endif; ?>
    </div>
  </div>
</section>


<section class="section steps-section" style="background:var(--bg-soft)">
  <div class="wrap reveal">
    <div class="kicker">Три простых шага</div>
    <h2>Как записаться</h2>
    <div class="steps" style="margin-top:28px">
      <div class="step">
        <div class="n">1</div>
        <h3>Оставьте заявку</h3>
        <p>Через форму ниже, по телефону или в WhatsApp — как удобнее.</p>
      </div>
      <div class="step">
        <div class="n">2</div>
        <h3>Мы перезвоним</h3>
        <p>Подберём группу по возрасту и удобные дни тренировок.</p>
      </div>
      <div class="step">
        <div class="n">3</div>
        <h3>Приходите на тренировку</h3>
        <p>Первое занятие бесплатно. Спортивная форма и обувь по погоде, приезжайте за 15 минут.</p>
      </div>
    </div>
  </div>
</section>


<?php get_template_part('template-parts/sections/signup'); ?>

<?php get_template_part('template-parts/sections/contacts'); ?>