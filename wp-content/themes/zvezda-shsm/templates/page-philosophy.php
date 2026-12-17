<?php

/**
 * Template Name: Философия
 * Template Post Type: page
 */
get_header();
get_template_part('template-parts/sections/page-banner');

$goals_image = zvezda_inner_page_field('philosophy_goals_image', []);
$goals_image_alt = zvezda_inner_page_field('philosophy_goals_image_alt', '');
if ($goals_image_alt === '' && is_array($goals_image)) $goals_image_alt = $goals_image['alt'] ?? '';

$method_image = zvezda_inner_page_field('philosophy_method_image', []);
$method_image_alt = zvezda_inner_page_field('philosophy_method_image_alt', '');
if ($method_image_alt === '' && is_array($method_image)) $method_image_alt = $method_image['alt'] ?? '';

$priority_icons = [
  // Футбольное мастерство — футбольный мяч
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7l3 2 0 4-3 2-3-2V9z"></path><path d="M12 7l0-4M15 9l4-2M15 13l4 2M9 13l-4 2M9 9L5 7M12 15v6"></path></svg>',

  // Характер и дисциплина — щит с галочкой
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.6-3 8.2-7 10-4-1.8-7-5.4-7-10V6z"></path><path d="M9 12l2 2 4-4"></path></svg>',

  // Команда и результат — три человека
  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"></circle><path d="M5 20v-1a7 7 0 0114 0v1"></path><path d="M5 9a2.5 2.5 0 100-5M2 19v-1a5 5 0 013-4.6"></path><path d="M19 4a2.5 2.5 0 110 5M22 19v-1a5 5 0 00-3-4.6"></path></svg>',
];
?>
<section class="section philosophy-section philosophy-section-light">
  <div class="wrap reveal">
    <div class="kicker"><?php echo esc_html(zvezda_inner_page_field('philosophy_priorities_kicker', 'Наши приоритеты')); ?></div>
    <h2><?php echo esc_html(zvezda_inner_page_field('philosophy_priorities_title', 'На чём строится работа школы')); ?></h2>
    <div class="grid g3 philosophy-priorities">
      <?php for ($i = 1; $i <= 3; $i++) :
        $title = zvezda_inner_page_field("philosophy_priority_{$i}_title", '');
        $text = zvezda_inner_page_field("philosophy_priority_{$i}_text", '');
        if ($title === '' && $text === '') continue;
      ?>
        <div class="card">
          <div class="ico"><?php echo $priority_icons[$i - 1]; ?></div>
          <h3><?php echo esc_html($title); ?></h3>
          <p><?php echo esc_html($text); ?></p>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<section class="section philosophy-section philosophy-section-dark">
  <div class="wrap split reveal <?php echo (is_array($goals_image) && !empty($goals_image['ID'])) ? 'has-image' : ''; ?>">
    <div class="prose">
      <div class="kicker"><?php echo esc_html(zvezda_inner_page_field('philosophy_goals_kicker', 'Цели школы')); ?></div>
      <h2><?php echo esc_html(zvezda_inner_page_field('philosophy_goals_title', 'Что мы делаем')); ?></h2>
      <p>На сочетании современных методик футбольной подготовки, систематических тренировок, соревновательного опыта и индивидуального подхода к развитию каждого ребёнка.</p>
      <p>Наш принцип: каждый ребёнок важен, каждый шаг вперёд имеет значение, каждая победа начинается с работы над собой.</p>
      <h3>Наши цели</h3>
      <p>Главная цель ФК «Звезда ШСМ» — создание качественной системы подготовки юных футболистов, которая открывает детям возможности для спортивного роста и дальнейшего развития в футболе.</p>
      <h3>Мы стремимся</h3>
      <ul class="checklist">
        <li>Развивать футбольные таланты — выявлять способности детей, совершенствовать их технические, физические и тактические навыки.</li>
        <li>Создавать условия для спортивного роста — обеспечивать регулярные тренировки, участие в соревнованиях, турнирах и учебно-тренировочных сборах.</li>
        <li>Готовить перспективных футболистов — помогать наиболее мотивированным и способным воспитанникам двигаться к более высокому уровню футбольной подготовки.</li>
        <li>Популяризировать детский футбол — привлекать детей к регулярным занятиям спортом, формировать интерес к футболу и здоровому образу жизни.</li>
        <li>Развивать клубные традиции — создавать сильное футбольное сообщество, в котором ценятся командный дух, взаимное уважение и стремление к результату.</li>
      </ul>
      <p>Мы верим, что большие футбольные достижения начинаются с первых тренировок, правильной подготовки и желания становиться лучше каждый день.</p>
    </div>
    <?php if (!empty($goals_image['ID'])) : ?>
      <?php echo wp_get_attachment_image((int) $goals_image['ID'], 'large', false, ['alt' => $goals_image_alt, 'loading' => 'lazy']); ?>
    <?php endif; ?>
  </div>
</section>

<?php
get_template_part('template-parts/sections/signup');
get_footer();
