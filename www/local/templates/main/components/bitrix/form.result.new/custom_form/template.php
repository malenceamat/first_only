<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>

<?if ($arResult["isFormNote"] == "Y"):?>
    <div class="contact-form">
    <div class="contact-form__head">
        <div class="contact-form__head-title">Связаться</div>
    </div>
    <div class="success">
        <?=$arResult["FORM_NOTE"]?>
    </div>
</div>
<?else:?>
    <div class="contact-form">
    <div class="contact-form__head">
        <div class="contact-form__head-title">Связаться</div>
        <div class="contact-form__head-text">
            Наши сотрудники помогут выполнить подбор услуги и расчет цены с учетом ваших требований
        </div>
    </div>
        <?=$arResult["FORM_ERRORS_TEXT"]?>
        <?=$arResult["FORM_HEADER"]?>
        <div class="contact-form__form">
        <div class="contact-form__form-inputs">
            <div class="input contact-form__input">
                <label class="input__label">
                    <div class="input__label-text">Ваше имя*</div>
                    <?=$arResult["QUESTIONS"]["NAME"]["HTML_CODE"]?>
                    <div class="input__notification">Поле должно содержать не менее 3-х символов</div>
                </label>
            </div>
            <div class="input contact-form__input">
                <label class="input__label">
                    <div class="input__label-text">Компания/Должность*</div>
                    <?=$arResult["QUESTIONS"]["COMPANY"]["HTML_CODE"]?>
                    <div class="input__notification">Поле должно содержать не менее 3-х символов</div>
                </label>
            </div>
            <div class="input contact-form__input">
                <label class="input__label">
                    <div class="input__label-text">Email*</div>
                    <?=$arResult["QUESTIONS"]["EMAIL"]["HTML_CODE"]?>
                    <div class="input__notification">Неверный формат почты</div>
                </label>
            </div>
            <div class="input contact-form__input">
                <label class="input__label">
                    <div class="input__label-text">Номер телефона*</div>
                    <?=$arResult["QUESTIONS"]["PHONE"]["HTML_CODE"]?>
                </label>
            </div>
        </div>
        <div class="contact-form__form-message">
            <div class="input">
                <label class="input__label">
                    <div class="input__label-text">Сообщение</div>
                    <?=$arResult["QUESTIONS"]["MESSAGE"]["HTML_CODE"]?>
                </label>
            </div>
        </div>
        <div class="contact-form__bottom">
            <div class="contact-form__bottom-policy">
                Нажимая «Отправить», Вы подтверждаете согласие на обработку персональных данных
            </div>
            <button class="form-button contact-form__bottom-button" type="submit">
                <div class="form-button__title">Оставить заявку</div>
            </button>
        </div>
    </div>
        <?=$arResult["FORM_FOOTER"]?>
</div>

<?endif;?>
