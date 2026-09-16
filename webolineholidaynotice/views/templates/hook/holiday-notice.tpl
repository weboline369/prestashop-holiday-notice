{*
* Weboline - Avis de conges
*
* Niveau 1 : template de la modal affichee sur la page d'accueil.
* Niveau 2 : le message utilise nofilter car il a deja ete assaini en PHP avant stockage.
*}
<div class="weboline-holiday-modal" data-weboline-holiday-modal data-weboline-holiday-session-key="{$weboline_holiday_session_key|escape:'html':'UTF-8'}" style="--weboline-holiday-background-color: {$weboline_holiday_background_color|escape:'html':'UTF-8'}; --weboline-holiday-text-color: {$weboline_holiday_text_color|escape:'html':'UTF-8'};">
    {* Niveau 1 : clic sur le fond = fermeture. Niveau 2 : le bouton reste l'action explicite principale. *}
    <div class="weboline-holiday-modal__backdrop" data-weboline-holiday-close></div>
    <div class="weboline-holiday-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="weboline-holiday-modal-title" aria-describedby="weboline-holiday-modal-content">
        {* Niveau 1 : element decoratif. Niveau 2 : aria-hidden evite une annonce inutile par les lecteurs d'ecran. *}
        <div class="weboline-holiday-modal__badge" aria-hidden="true">
            <span></span>
        </div>
        <h2 class="weboline-holiday-modal__title" id="weboline-holiday-modal-title">
            {l s='Information congés' mod='webolineholidaynotice'}
        </h2>
        <p class="weboline-holiday-modal__period">
            {l s='Du' mod='webolineholidaynotice'} {$weboline_holiday_start_at|escape:'html':'UTF-8'} {l s='au' mod='webolineholidaynotice'} {$weboline_holiday_end_at|escape:'html':'UTF-8'} {l s='inclus' mod='webolineholidaynotice'}
        </p>
        <div class="weboline-holiday-modal__content" id="weboline-holiday-modal-content">
            {$weboline_holiday_message nofilter}
        </div>
        <button class="weboline-holiday-modal__button" type="button" data-weboline-holiday-close>
            {l s="J'ai compris" mod='webolineholidaynotice'}
        </button>
    </div>
</div>
