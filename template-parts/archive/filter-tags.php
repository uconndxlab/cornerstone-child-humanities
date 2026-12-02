<?php

defined('ABSPATH') || exit;

$tags = $args['tags'] ?? [];
$selected_tags = $args['selected_tags'] ?? [];




?>

<div class="archive-filter tags">
 <span class="archive-dropdown-label tags">
          Tags
      </span>

  <details class="archive-dropdown tags">


    <summary class="archive-dropdown-toggle tags">

            <span class="archive-dropdown-label tags">
               All Tags
            </span>

    </summary>

    <div class="archive-dropdown-menu tags">

      <fieldset>

        <legend>Filter by tags</legend>



        <?php foreach($tags as $tag): ?>

          <label class="archive-dropdown-option tags">

            <input
              type="checkbox"
              name="essay_tag[]"
              value="<?= esc_attr($tag->name) ?>"

            >

            <span><?= esc_html($tag->name) ?></span>

          </label>

        <?php endforeach; ?>

      </fieldset>

      <button
        type="button"
        class="archive-dropdown-clear tags"
      >
        Clear selection
      </button>

    </div>

  </details>

</div>