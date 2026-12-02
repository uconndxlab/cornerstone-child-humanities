<?php

defined('ABSPATH') || exit;

$keywords = $args['keywords'] ?? [];
$selected_keywords = $args['selected_keywords'] ?? [];

?>

<div class="archive-filter keyword">
 <span class="archive-dropdown-label keyword">
          Keyword
      </span>

  <details class="archive-dropdown keyword">


    <summary class="archive-dropdown-toggle keyword">

            <span class="archive-dropdown-label keyword">
               All Keywords
            </span>

    </summary>

    <div class="archive-dropdown-menu keyword">

      <fieldset>

        <legend>Filter by keyword</legend>



        <?php foreach($keywords as $keyword): ?>

          <label class="archive-dropdown-option keyword">

            <input
              type="checkbox"
              name="essay_keyword[]"
              value="<?= esc_attr($keyword) ?>"

            >

            <span><?= esc_html($keyword) ?></span>

          </label>

        <?php endforeach; ?>

      </fieldset>

      <button
        type="button"
        class="archive-dropdown-clear keyword"
      >
        Clear selection
      </button>

    </div>

  </details>

</div>