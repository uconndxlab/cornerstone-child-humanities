<?php

defined('ABSPATH') || exit;

/** @var array $args */
$args = $args ?? [];


$counts = $args['counts'] ?? [];

$stats = [
  [
    'label' => 'Total Entries',
    'value' => $counts['total'] ?? 0,
    'class' => 'total',
  ],
  [
    'label' => 'Published',
    'value' => $counts['published'] ?? 0,
    'class' => 'published',
  ],
  [
    'label' => 'Drafts',
    'value' => $counts['drafts'] ?? 0,
    'class' => 'drafts'
  ]
];

?>

<div class="dashboard-stats">

  <?php foreach($stats as $stat): ?>

    <div class="dashboard-stat <?= esc_attr($stat['class']); ?>">

      <span class="stat-label">
        <?= esc_html($stat['label']) ?>
      </span>

      <strong class="stat-value">
        <?= esc_html($stat['value']) ?>
      </strong>

    </div>

  <?php endforeach; ?>

</div>