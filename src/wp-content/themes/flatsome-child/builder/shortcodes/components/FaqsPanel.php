<?php

function FaqsPanel($atts)
{
    extract(shortcode_atts(array(
        'class' => '',
        'title' => '',
    ), $atts));
    ob_start();
?>
<div class="FaqsPanel <?php echo $class; ?>">
    <?php
    $faqs = [];
    if (have_rows('list_faqs', 'option')) {
        while (have_rows('list_faqs', 'option')) {
            the_row();
            $faqs[] = [
                'question' => get_sub_field('question'),
                'answer' => get_sub_field('answer')
            ];
        }
    }

    if (!empty($faqs)) : ?>
    <div class="FaqsContainer">
        <!-- Left Column: List of Questions -->
        <div class="FaqsLeft">
            <?php foreach ($faqs as $index => $faq) : ?>
                <div class="FaqQuestionItem <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                    <span class="faq-toggle-icon"></span>
                    <span class="faq-question-text"><?php echo esc_html($faq['question']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Right Column: Answer Panel -->
        <div class="FaqsRight">
            <?php foreach ($faqs as $index => $faq) : ?>
                <div class="FaqAnswerItem <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                    <div class="faq-answer-content">
                        <?php echo $faq['answer']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php

    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}

add_shortcode('FaqsPanel', 'FaqsPanel');