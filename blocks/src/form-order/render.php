<?php


if (!defined('ABSPATH')) {
    exit;
}


// echo '<pre>';
// print_r($attributes);
// echo '</pre>';

?>

<section class="forms-order">
    <div class="forms-order__grid">
        <div class="forms-order__grid-left">
            <h2 class="forms-order__title"><?php echo esc_html($attributes['title'] ?? 'Остались вопросы?'); ?></h2>
            <p class="forms-order__subtitle"><?php echo esc_html($attributes['subtitle'] ?? 'Оставьте свои контактные данные и мы свяжемся с вами в ближайшее время'); ?></p>
        </div>
        <div class="forms-order__grid-right">
            <form action="" method="post">
                <div class="forms-order__field field-cont">
                    <label for="name">Имя</label>
                    <input 
                        type="text" 
                        placeholder="Ваше имя"
                        id="name"
                        maxlength="40"
                    />
                </div>
                <div class="forms-order__field field-cont">
                    <label for="tel">Телефон <span class="forms-order__field--required">*</span></label>
                    <input
                        type="tel" 
                        placeholder="+7 (___) ___-__-__"
                        id="tel" 
                        required
                        class="input-tel"
                    />
                </div>
                <div class="forms-order__field">
                    <input 
                        type="submit" 
                        value="<?php echo esc_html($attributes['text-btn'] ?? 'Отправить'); ?>"
                        class="btn forms-order__btn"
                    />
                </div>
            </form>
        </div>
    </div>
</section>