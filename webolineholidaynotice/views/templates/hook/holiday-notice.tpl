{*
* Weboline - Avis de conges
*}
<div class="weboline-holiday-modal" data-weboline-holiday-modal style="--weboline-holiday-background-color: {$weboline_holiday_background_color|escape:'html':'UTF-8'}; --weboline-holiday-text-color: {$weboline_holiday_text_color|escape:'html':'UTF-8'};">
    <div class="weboline-holiday-modal__backdrop" data-weboline-holiday-close></div>
    <div class="weboline-holiday-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="weboline-holiday-modal-title" aria-describedby="weboline-holiday-modal-content">
        <div class="weboline-holiday-modal__badge" aria-hidden="true">
            <span></span>
        </div>
        <h2 class="weboline-holiday-modal__title" id="weboline-holiday-modal-title">
            {l s='Information congés' mod='webolineholidaynotice'}
        </h2>
        <div class="weboline-holiday-modal__content" id="weboline-holiday-modal-content">
            {$weboline_holiday_message nofilter}
        </div>
        <button class="weboline-holiday-modal__button" type="button" data-weboline-holiday-close>
            {l s="J'ai compris" mod='webolineholidaynotice'}
        </button>
    </div>
</div>
