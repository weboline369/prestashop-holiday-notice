<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

class WebolineHolidayNotice extends Module
{
    // Niveau 1 : toutes les cles de configuration sont centralisees ici.
    // Niveau 2 : cela evite les fautes de frappe entre installation, formulaire et affichage.
    private const CONFIG_ENABLED = 'weboline_HOLIDAY_ENABLED';
    private const CONFIG_START_AT = 'weboline_HOLIDAY_START_AT';
    private const CONFIG_END_AT = 'weboline_HOLIDAY_END_AT';
    private const CONFIG_MESSAGE = 'weboline_HOLIDAY_MESSAGE';
    private const CONFIG_BACKGROUND_COLOR = 'weboline_HOLIDAY_BACKGROUND_COLOR';
    private const CONFIG_TEXT_COLOR = 'weboline_HOLIDAY_TEXT_COLOR';

    private const DEFAULT_BACKGROUND_COLOR = '#FFFFFF';
    private const DEFAULT_TEXT_COLOR = '#4BB3FD';
    private const DATE_FORMAT = 'Y-m-d H:i:s';

    // Niveau 1 : diffusion de l'etat du module vers des sites distants (mode pull).
    // Niveau 2 : notice.json est un fichier statique public, les consommateurs viennent le chercher ; le module n'effectue jamais d'appel externe.
    private const NOTICE_FEED_FILENAME = 'notice.json';
    private const NOTICE_FEED_FORMAT = '1';
    private const NOTICE_FEED_MAX_MESSAGE_LENGTH = 10000;

    // Niveau 1 : hooks que le module doit connaitre.
    // Niveau 2 : displayFooter rend la modal, displayHeader charge les assets, les autres restent pour compatibilite historique.
    private const DISPLAY_HOOKS = [
        'displayNavFullWidth',
        'displayBanner',
        'displayTop',
        'displayFooterBefore',
        'displayFooter',
        'displayHeader',
    ];

    private bool $modalRendered = false;

    public function __construct()
    {
        // Niveau 1 : metadonnees lues par le gestionnaire de modules PrestaShop.
        // Niveau 2 : le nom technique doit rester identique au nom du dossier module.
        $this->name = 'webolineholidaynotice';
        $this->tab = 'front_office_features';
        $this->version = '1.3.3';
        $this->author = 'WEBOLINE';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = [
            'min' => '8.2.1',
            'max' => _PS_VERSION_,
        ];

        parent::__construct();

        $this->displayName = $this->l('Weboline - Avis de congés');
        $this->description = $this->l('Affiche automatiquement un bandeau d\'information pendant une période de congés ou de fermeture temporaire.');
    }

    public function install(): bool
    {
        // Niveau 1 : l'installation doit tout preparer en une seule chaine verifiee.
        // Niveau 2 : si une etape echoue, PrestaShop recoit false et annule l'installation.
        return parent::install()
            && $this->registerDisplayHooks()
            && $this->installConfiguration()
            && $this->seedPublicNotice();
    }

    public function uninstall(): bool
    {
        return $this->deleteConfiguration() && parent::uninstall();
    }

    public function getContent(): string
    {
        $output = '';

        // Niveau 1 : utile apres une mise a jour du module deja installe.
        // Niveau 2 : si un nouveau hook a ete ajoute dans une version, on l'enregistre en ouvrant la configuration.
        $output .= $this->ensureDisplayHooksAreRegistered();

        // Niveau 1 : reparation douce du flux public pour les boutiques migrees depuis une version anterieure.
        // Niveau 2 : si notice.json est absent ou desynchronise, il est regenere a l'ouverture de la page de configuration.
        $output .= $this->ensurePublicNoticeIsUpToDate();

        if (Tools::isSubmit('submitWebolineHolidayNotice')) {
            $output .= $this->processConfigurationForm();
        }

        return $output . $this->renderConfigurationForm();
    }

    /**
     * @param array<string, mixed> $params
     */
    public function hookDisplayNavFullWidth(array $params): string
    {
        // Niveau 1 : ancien emplacement du bandeau, garde pour ne pas casser les installations existantes.
        // Niveau 2 : depuis la 1.1.0, la modal est rendue uniquement dans displayFooter.
        return '';
    }

    /**
     * Fallback hook for themes that do not execute displayNavFullWidth.
     *
     * @param array<string, mixed> $params
     */
    public function hookDisplayBanner(array $params): string
    {
        // Niveau 1 : hook de repli historique.
        // Niveau 2 : il ne doit plus afficher de HTML pour eviter un doublon avec la modal.
        return '';
    }

    /**
     * Fallback hook for themes that do not execute displayNavFullWidth or displayBanner.
     *
     * @param array<string, mixed> $params
     */
    public function hookDisplayTop(array $params): string
    {
        // Niveau 1 : hook de repli historique.
        // Niveau 2 : il reste enregistre mais silencieux depuis le passage en modal.
        return '';
    }

    /**
     * @param array<string, mixed> $params
     */
    public function hookDisplayFooter(array $params): string
    {
        // Niveau 1 : displayFooter est place en fin de page, ideal pour injecter une modal.
        // Niveau 2 : le rendu reste conditionnel, donc aucun HTML n'est genere hors periode ou hors accueil.
        return $this->renderModal();
    }

    /**
     * @param array<string, mixed> $params
     */
    public function hookDisplayFooterBefore(array $params): string
    {
        // Niveau 1 : certains themes, dont GRAVOLINE, appellent displayFooterBefore sans displayFooter.
        // Niveau 2 : le garde-fou de renderModal empeche un doublon si les deux hooks sont presents.
        return $this->renderModal();
    }

    /**
     * @param array<string, mixed> $params
     */
    public function hookDisplayHeader(array $params): void
    {
        // Niveau 1 : displayHeader sert uniquement a charger CSS/JS.
        // Niveau 2 : les assets sont charges pendant la periode active ; le HTML reste limite a l'accueil dans renderModal().
        if (!$this->shouldDisplayNotice()) {
            return;
        }

        // Niveau 1 : securite de compatibilite avec les controleurs front.
        // Niveau 2 : certains contextes PrestaShop peuvent ne pas exposer registerStylesheet/registerJavascript.
        if (!isset($this->context->controller) || !method_exists($this->context->controller, 'registerStylesheet')) {
            return;
        }

        $this->context->controller->registerStylesheet(
            'module-' . $this->name . '-front',
            'modules/' . $this->name . '/views/css/front.css',
            [
                'media' => 'all',
                'priority' => 150,
            ]
        );

        if (!method_exists($this->context->controller, 'registerJavascript')) {
            return;
        }

        $this->context->controller->registerJavascript(
            'module-' . $this->name . '-front',
            'modules/' . $this->name . '/views/js/front.js',
            [
                'position' => 'bottom',
                'priority' => 150,
            ]
        );
    }

    private function installConfiguration(): bool
    {
        // Niveau 1 : valeurs par defaut creees a l'installation.
        // Niveau 2 : le module est desactive par defaut pour ne rien afficher sans action marchand.
        return Configuration::updateValue(self::CONFIG_ENABLED, '0')
            && Configuration::updateValue(self::CONFIG_START_AT, '')
            && Configuration::updateValue(self::CONFIG_END_AT, '')
            && Configuration::updateValue(self::CONFIG_MESSAGE, $this->getDefaultMessage(), true)
            && Configuration::updateValue(self::CONFIG_BACKGROUND_COLOR, self::DEFAULT_BACKGROUND_COLOR)
            && Configuration::updateValue(self::CONFIG_TEXT_COLOR, self::DEFAULT_TEXT_COLOR);
    }

    private function registerDisplayHooks(): bool
    {
        // Niveau 1 : inscription aux hooks PrestaShop.
        // Niveau 2 : un hook non inscrit ne declenchera jamais la methode hookDisplay...
        foreach (self::DISPLAY_HOOKS as $hookName) {
            if (!$this->registerHook($hookName)) {
                return false;
            }
        }

        return true;
    }

    private function ensureDisplayHooksAreRegistered(): string
    {
        $registeredMissingHook = false;

        // Niveau 1 : mise a niveau douce pour les boutiques deja installees.
        // Niveau 2 : evite de demander une desinstallation/reinstallation apres ajout d'un hook.
        foreach (self::DISPLAY_HOOKS as $hookName) {
            if ($this->isRegisteredInHook($hookName)) {
                continue;
            }

            if (!$this->registerHook($hookName)) {
                return $this->displayError(sprintf(
                    $this->l('Impossible d\'enregistrer le hook %s.'),
                    $hookName
                ));
            }

            $registeredMissingHook = true;
        }

        if (!$registeredMissingHook) {
            return '';
        }

        return $this->displayConfirmation($this->l('Les hooks front-office manquants ont été enregistrés.'));
    }

    private function deleteConfiguration(): bool
    {
        // Niveau 1 : nettoyage a la desinstallation.
        // Niveau 2 : aucune table SQL n'existe, seules les cles Configuration sont supprimees.
        $this->deletePublicNoticeFile();

        return Configuration::deleteByName(self::CONFIG_ENABLED)
            && Configuration::deleteByName(self::CONFIG_START_AT)
            && Configuration::deleteByName(self::CONFIG_END_AT)
            && Configuration::deleteByName(self::CONFIG_MESSAGE)
            && Configuration::deleteByName(self::CONFIG_BACKGROUND_COLOR)
            && Configuration::deleteByName(self::CONFIG_TEXT_COLOR);
    }

    private function processConfigurationForm(): string
    {
        // Niveau 1 : pipeline de soumission BO.
        // Niveau 2 : lire, valider, puis enregistrer seulement si tout est correct.
        $values = $this->getSubmittedConfigurationValues();
        $errors = $this->validateConfigurationValues($values);

        if ($errors !== []) {
            return $this->displayError(implode('<br>', $errors));
        }

        if (!$this->saveConfigurationValues($values)) {
            return $this->displayError($this->l('Une erreur est survenue pendant l\'enregistrement de la configuration.'));
        }

        // Niveau 1 : le flux public doit toujours reflechir la configuration enregistree.
        // Niveau 2 : si l'ecriture du fichier echoue, le marchand est averti mais la configuration reste valide.
        if (!$this->publishPublicNotice()) {
            return $this->displayError($this->l('La configuration a été enregistrée, mais la mise à jour du flux public a échoué. Vérifiez les permissions du dossier du module.'));
        }

        return $this->displayConfirmation($this->l('Paramètres mis à jour.'));
    }

    private function renderConfigurationForm(): string
    {
        // Niveau 1 : HelperForm genere une page de configuration PrestaShop classique.
        // Niveau 2 : cela evite un controleur Symfony pour un besoin volontairement simple.
        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $helper->module = $this;
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = (int) Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG');
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitWebolineHolidayNotice';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false)
            . '&configure=' . $this->name
            . '&tab_module=' . $this->tab
            . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars = [
            'fields_value' => $this->getConfigurationFormValues(),
            'languages' => $this->getHelperFormLanguages(),
            'id_language' => $this->context->language->id,
        ];

        return $helper->generateForm([$this->getConfigurationForm()]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getHelperFormLanguages(): array
    {
        // Niveau 1 : HelperForm attend un indicateur is_default pour chaque langue.
        // Niveau 2 : Language::getLanguages(false) ne le fournit pas toujours, ce qui declenche un warning PHP dans son template.
        $defaultLanguageId = (int) Configuration::get('PS_LANG_DEFAULT');
        $languages = Language::getLanguages(false);

        foreach ($languages as &$language) {
            $language['is_default'] = (int) ($language['id_lang'] ?? 0) === $defaultLanguageId;
        }
        unset($language);

        return $languages;
    }

    /**
     * @return array<string, mixed>
     */
    private function getConfigurationForm(): array
    {
        // Niveau 1 : definition declarative des champs du formulaire BO.
        // Niveau 2 : les noms des champs sont les memes constantes que les cles Configuration.
        return [
            'form' => [
                'legend' => [
                    'title' => $this->l('Paramètres du bandeau'),
                    'icon' => 'icon-info',
                ],
                'input' => [
                    [
                        'type' => 'switch',
                        'label' => $this->l('Afficher le bandeau'),
                        'name' => self::CONFIG_ENABLED,
                        'is_bool' => true,
                        'values' => [
                            [
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Oui'),
                            ],
                            [
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Non'),
                            ],
                        ],
                    ],
                    [
                        'type' => 'datetime',
                        'label' => $this->l('Début d\'affichage'),
                        'name' => self::CONFIG_START_AT,
                        'desc' => $this->l('Les dates sont interprétées dans le fuseau horaire configuré pour la boutique.'),
                        'required' => true,
                    ],
                    [
                        'type' => 'datetime',
                        'label' => $this->l('Fin d\'affichage'),
                        'name' => self::CONFIG_END_AT,
                        'desc' => $this->l('Les dates sont interprétées dans le fuseau horaire configuré pour la boutique.'),
                        'required' => true,
                    ],
                    [
                        'type' => 'textarea',
                        'label' => $this->l('Message'),
                        'name' => self::CONFIG_MESSAGE,
                        'autoload_rte' => true,
                        'rows' => 5,
                        'cols' => 60,
                        'required' => true,
                    ],
                    [
                        'type' => 'color',
                        'label' => $this->l('Couleur de fond'),
                        'name' => self::CONFIG_BACKGROUND_COLOR,
                        'required' => true,
                    ],
                    [
                        'type' => 'color',
                        'label' => $this->l('Couleur du texte'),
                        'name' => self::CONFIG_TEXT_COLOR,
                        'required' => true,
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Enregistrer'),
                ],
            ],
        ];
    }

    /**
     * @return array<string, string|int>
     */
    private function getConfigurationFormValues(): array
    {
        // Niveau 1 : valeurs affichees quand on ouvre le formulaire.
        // Niveau 2 : les couleurs repassent par une validation pour eviter d'afficher un style invalide.
        return [
            self::CONFIG_ENABLED => (int) Configuration::get(self::CONFIG_ENABLED),
            self::CONFIG_START_AT => (string) Configuration::get(self::CONFIG_START_AT),
            self::CONFIG_END_AT => (string) Configuration::get(self::CONFIG_END_AT),
            self::CONFIG_MESSAGE => (string) Configuration::get(self::CONFIG_MESSAGE),
            self::CONFIG_BACKGROUND_COLOR => $this->getConfiguredColor(self::CONFIG_BACKGROUND_COLOR, self::DEFAULT_BACKGROUND_COLOR),
            self::CONFIG_TEXT_COLOR => $this->getConfiguredColor(self::CONFIG_TEXT_COLOR, self::DEFAULT_TEXT_COLOR),
        ];
    }

    /**
     * @return array<string, string|int>
     */
    private function getSubmittedConfigurationValues(): array
    {
        $message = (string) Tools::getValue(self::CONFIG_MESSAGE, '');

        // Niveau 1 : lecture des donnees postees par le formulaire.
        // Niveau 2 : le message est assaini des maintenant, avant toute sauvegarde.
        return [
            self::CONFIG_ENABLED => (int) Tools::getValue(self::CONFIG_ENABLED, 0),
            self::CONFIG_START_AT => trim((string) Tools::getValue(self::CONFIG_START_AT, '')),
            self::CONFIG_END_AT => trim((string) Tools::getValue(self::CONFIG_END_AT, '')),
            self::CONFIG_MESSAGE => $this->sanitizeMessage($message),
            self::CONFIG_BACKGROUND_COLOR => strtoupper(trim((string) Tools::getValue(self::CONFIG_BACKGROUND_COLOR, ''))),
            self::CONFIG_TEXT_COLOR => strtoupper(trim((string) Tools::getValue(self::CONFIG_TEXT_COLOR, ''))),
        ];
    }

    /**
     * @param array<string, string|int> $values
     *
     * @return array<int, string>
     */
    private function validateConfigurationValues(array $values): array
    {
        $errors = [];

        // Niveau 1 : validation stricte avant enregistrement.
        // Niveau 2 : en cas d'erreur, aucune valeur n'est sauvegardee partiellement.
        if (!in_array((int) $values[self::CONFIG_ENABLED], [0, 1], true)) {
            $errors[] = $this->l('La valeur d\'activation est invalide.');
        }

        if (!$this->isValidDate((string) $values[self::CONFIG_START_AT])) {
            $errors[] = $this->l('La date de début est invalide.');
        }

        if (!$this->isValidDate((string) $values[self::CONFIG_END_AT])) {
            $errors[] = $this->l('La date de fin est invalide.');
        }

        if ($this->isValidDate((string) $values[self::CONFIG_START_AT]) && $this->isValidDate((string) $values[self::CONFIG_END_AT])) {
            $startAt = $this->createDateTime((string) $values[self::CONFIG_START_AT]);
            $endAt = $this->createDateTime((string) $values[self::CONFIG_END_AT]);

            if ($startAt === null || $endAt === null || $endAt < $startAt) {
                $errors[] = $this->l('La date de fin doit être postérieure ou égale à la date de début.');
            }
        }

        if ((string) $values[self::CONFIG_MESSAGE] === '') {
            $errors[] = $this->l('Le message ne peut pas être vide.');
        }

        if (!$this->isValidHexColor((string) $values[self::CONFIG_BACKGROUND_COLOR])) {
            $errors[] = $this->l('La couleur de fond doit respecter le format #RRGGBB.');
        }

        if (!$this->isValidHexColor((string) $values[self::CONFIG_TEXT_COLOR])) {
            $errors[] = $this->l('La couleur du texte doit respecter le format #RRGGBB.');
        }

        return $errors;
    }

    /**
     * @param array<string, string|int> $values
     */
    private function saveConfigurationValues(array $values): bool
    {
        // Niveau 1 : sauvegarde dans la table Configuration native de PrestaShop.
        // Niveau 2 : le troisieme argument true autorise le HTML deja nettoye pour le message.
        return Configuration::updateValue(self::CONFIG_ENABLED, (string) (int) $values[self::CONFIG_ENABLED])
            && Configuration::updateValue(self::CONFIG_START_AT, (string) $values[self::CONFIG_START_AT])
            && Configuration::updateValue(self::CONFIG_END_AT, (string) $values[self::CONFIG_END_AT])
            && Configuration::updateValue(self::CONFIG_MESSAGE, (string) $values[self::CONFIG_MESSAGE], true)
            && Configuration::updateValue(self::CONFIG_BACKGROUND_COLOR, (string) $values[self::CONFIG_BACKGROUND_COLOR])
            && Configuration::updateValue(self::CONFIG_TEXT_COLOR, (string) $values[self::CONFIG_TEXT_COLOR]);
    }

    private function shouldDisplayNotice(): bool
    {
        // Niveau 1 : condition metier commune a tous les affichages.
        // Niveau 2 : si une configuration est incomplete ou incoherente, on n'affiche rien.
        if ((bool) Configuration::get(self::CONFIG_ENABLED) !== true) {
            return false;
        }

        $startAt = $this->createDateTime((string) Configuration::get(self::CONFIG_START_AT));
        $endAt = $this->createDateTime((string) Configuration::get(self::CONFIG_END_AT));

        if ($startAt === null || $endAt === null || $endAt < $startAt) {
            return false;
        }

        $now = new DateTimeImmutable('now', $this->getShopTimeZone());

        // Niveau 1 : bornes inclusives.
        // Niveau 2 : le message apparait exactement a la date de debut et reste visible exactement a la date de fin.
        return $now >= $startAt && $now <= $endAt;
    }

    private function shouldDisplayModal(): bool
    {
        // Niveau 1 : la modal est volontairement limitee a la page d'accueil.
        // Niveau 2 : les pages produit, panier et tunnel de commande restent libres de cette interruption.
        return $this->shouldDisplayNotice() && $this->isHomePage();
    }

    private function isHomePage(): bool
    {
        // Niveau 1 : detection de la page d'accueil dans les contextes PrestaShop courants.
        // Niveau 2 : on teste plusieurs proprietes car elles varient selon les themes/controlleurs.
        if (!isset($this->context->controller)) {
            return false;
        }

        $controller = $this->context->controller;

        if (isset($controller->php_self) && (string) $controller->php_self === 'index') {
            return true;
        }

        if (isset($controller->controller_name) && strtolower((string) $controller->controller_name) === 'index') {
            return true;
        }

        return strtolower((string) Tools::getValue('controller', '')) === 'index';
    }

    private function renderModal(): string
    {
        // Niveau 1 : rendu Smarty de la modal.
        // Niveau 2 : le garde-fou modalRendered evite un double affichage si plusieurs hooks appellent cette methode.
        if ($this->modalRendered || !$this->shouldDisplayModal()) {
            return '';
        }

        $this->modalRendered = true;

        $this->context->smarty->assign([
            'weboline_holiday_message' => (string) Configuration::get(self::CONFIG_MESSAGE),
            'weboline_holiday_start_at' => $this->getFormattedDisplayDate((string) Configuration::get(self::CONFIG_START_AT)),
            'weboline_holiday_end_at' => $this->getFormattedDisplayDate((string) Configuration::get(self::CONFIG_END_AT)),
            'weboline_holiday_background_color' => $this->getConfiguredColor(self::CONFIG_BACKGROUND_COLOR, self::DEFAULT_BACKGROUND_COLOR),
            'weboline_holiday_text_color' => $this->getConfiguredColor(self::CONFIG_TEXT_COLOR, self::DEFAULT_TEXT_COLOR),
            'weboline_holiday_session_key' => $this->getModalSessionKey(),
        ]);

        return $this->fetch('module:' . $this->name . '/views/templates/hook/holiday-notice.tpl');
    }

    private function createDateTime(string $value): ?DateTimeImmutable
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        // Niveau 1 : parsing strict du format attendu par le module.
        // Niveau 2 : le prefixe "!" initialise les champs non fournis et evite des surprises liees a l'heure courante.
        $date = DateTimeImmutable::createFromFormat('!' . self::DATE_FORMAT, $value, $this->getShopTimeZone());
        $errors = DateTimeImmutable::getLastErrors();

        if (!$date instanceof DateTimeImmutable) {
            return null;
        }

        if (is_array($errors) && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            return null;
        }

        if ($date->format(self::DATE_FORMAT) !== $value) {
            return null;
        }

        return $date;
    }

    private function isValidDate(string $value): bool
    {
        return $this->createDateTime($value) instanceof DateTimeImmutable;
    }

    private function getShopTimeZone(): DateTimeZone
    {
        // Niveau 1 : le fuseau horaire vient de PrestaShop, pas du serveur.
        // Niveau 2 : UTC est seulement un filet de securite si la configuration boutique est absente ou invalide.
        $timezone = (string) Configuration::get('PS_TIMEZONE');

        if ($timezone === '') {
            $timezone = 'UTC';
        }

        try {
            return new DateTimeZone($timezone);
        } catch (Exception $exception) {
            return new DateTimeZone('UTC');
        }
    }

    private function isValidHexColor(string $value): bool
    {
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $value) === 1;
    }

    private function getConfiguredColor(string $key, string $fallback): string
    {
        $value = strtoupper((string) Configuration::get($key));

        // Niveau 1 : defense cote affichage.
        // Niveau 2 : meme si une valeur invalide arrive en base, le CSS recoit une couleur sure.
        if (!$this->isValidHexColor($value)) {
            return $fallback;
        }

        return $value;
    }

    private function getFormattedDisplayDate(string $value): string
    {
        // Niveau 1 : format lisible pour la periode affichee dans la modal.
        // Niveau 2 : on repart du parseur strict pour ne jamais afficher une date invalide.
        $date = $this->createDateTime($value);

        if (!$date instanceof DateTimeImmutable) {
            return '';
        }

        return $date->format('d/m/Y');
    }

    private function getDefaultMessage(): string
    {
        return 'Congés d\'été : les commandes restent possibles pendant notre fermeture. Leur traitement reprendra à partir de la date indiquée.';
    }

    private function getModalSessionKey(): string
    {
        // Niveau 1 : cle sessionStorage utilisee par le JS pour ne pas rouvrir la modal dans la session.
        // Niveau 2 : le hash change si la periode ou le message change, ce qui permet de revoir une nouvelle annonce.
        return 'webolineholidaynotice_' . md5(implode('|', [
            (string) Configuration::get(self::CONFIG_START_AT),
            (string) Configuration::get(self::CONFIG_END_AT),
            (string) Configuration::get(self::CONFIG_MESSAGE),
        ]));
    }

    private function seedPublicNotice(): bool
    {
        // Niveau 1 : creation du fichier htaccess et du flux initial a l'installation.
        // Niveau 2 : si le fichier est deja present, publishPublicNotice() le regenere simplement.
        if (!$this->installPublicNoticeHtaccess()) {
            return false;
        }

        return $this->publishPublicNotice();
    }

    private function installPublicNoticeHtaccess(): bool
    {
        // Niveau 1 : le htaccess ajoute l'en-tete CORS uniquement sur notice.json.
        // Niveau 2 : FilesMatch limite la portee au flux public, le reste du dossier du module garde le comportement Apache du repertoire modules/.
        $htaccessPath = $this->getLocalPath() . '.htaccess';

        if (file_exists($htaccessPath)) {
            return true;
        }

        $content = '<IfModule mod_headers.c>' . PHP_EOL
            . '    <FilesMatch "^(notice\.json)$">' . PHP_EOL
            . '        Header set Access-Control-Allow-Origin "*"' . PHP_EOL
            . '        Header set Cache-Control "no-store"' . PHP_EOL
            . '    </FilesMatch>' . PHP_EOL
            . '</IfModule>' . PHP_EOL;

        return file_put_contents($htaccessPath, $content) !== false;
    }

    private function ensurePublicNoticeIsUpToDate(): string
    {
        // Niveau 1 : self-healing apres une montee de version du module.
        // Niveau 2 : un flux absent ou desynchronise est regenere sans attendre une sauvegarde manuelle du formulaire.
        if ($this->isPublicNoticeUpToDate()) {
            return '';
        }

        if (!$this->installPublicNoticeHtaccess() || !$this->publishPublicNotice()) {
            return $this->displayError($this->l('La mise à jour du flux public a échoué. Vérifiez les permissions du dossier du module.'));
        }

        return $this->displayConfirmation($this->l('Le flux public notice.json a été régénéré.'));
    }

    private function isPublicNoticeUpToDate(): bool
    {
        $feedPath = $this->getLocalPath() . self::NOTICE_FEED_FILENAME;

        if (!is_file($feedPath)) {
            return false;
        }

        $payload = @file_get_contents($feedPath);

        if (!is_string($payload) || $payload === '') {
            return false;
        }

        $decoded = json_decode($payload, true);

        if (!is_array($decoded) || ($decoded['format'] ?? null) !== self::NOTICE_FEED_FORMAT) {
            return false;
        }

        $expected = $this->buildPublicNoticePayload();

        // Niveau 1 : generated_at change a chaque generation et ne doit pas declencher une regeneration.
        // Niveau 2 : seule la donnee metier compte pour la comparaison, pas l'horodatage d'ecriture.
        unset($decoded['generated_at'], $expected['generated_at']);

        return $decoded === $expected;
    }

    private function publishPublicNotice(): bool
    {
        // Niveau 1 : ecriture atomique du flux public a la racine du dossier du module.
        // Niveau 2 : on ecrit dans un fichier temporaire puis on renomme, afin que les consommateurs ne lisent jamais un JSON partiellement ecrit.
        $payload = json_encode(
            $this->buildPublicNoticePayload(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        if ($payload === false) {
            return false;
        }

        $feedPath = $this->getLocalPath() . self::NOTICE_FEED_FILENAME;
        $temporaryPath = $feedPath . '.tmp';

        if (file_put_contents($temporaryPath, $payload . PHP_EOL) === false) {
            return false;
        }

        if (!rename($temporaryPath, $feedPath)) {
            unlink($temporaryPath);

            return false;
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPublicNoticePayload(): array
    {
        // Niveau 1 : donnees deja publiques sur la page d'accueil, aucune donnee client ni secret.
        // Niveau 2 : la comparaison avec l'heure courante reste a la charge du consommateur, comme pour shouldDisplayNotice().
        return [
            'format' => self::NOTICE_FEED_FORMAT,
            'module' => $this->name,
            'version' => (string) $this->version,
            'enabled' => (bool) Configuration::get(self::CONFIG_ENABLED),
            'start_at' => (string) Configuration::get(self::CONFIG_START_AT),
            'end_at' => (string) Configuration::get(self::CONFIG_END_AT),
            'message' => mb_substr((string) Configuration::get(self::CONFIG_MESSAGE), 0, self::NOTICE_FEED_MAX_MESSAGE_LENGTH),
            'background_color' => $this->getConfiguredColor(self::CONFIG_BACKGROUND_COLOR, self::DEFAULT_BACKGROUND_COLOR),
            'text_color' => $this->getConfiguredColor(self::CONFIG_TEXT_COLOR, self::DEFAULT_TEXT_COLOR),
            'timezone' => $this->getShopTimeZone()->getName(),
            'generated_at' => (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format(DATE_ATOM),
        ];
    }

    private function deletePublicNoticeFile(): bool
    {
        // Niveau 1 : nettoyage du flux public a la desinstallation.
        // Niveau 2 : le htaccess est conserve s'il ne date pas du module ; un fichier non supprime n'echoue pas la desinstallation, un flux residuel ne revele rien de neuf.
        $removed = true;

        $feedPath = $this->getLocalPath() . self::NOTICE_FEED_FILENAME;

        if (is_file($feedPath) && !unlink($feedPath)) {
            $removed = false;
        }

        $htaccessPath = $this->getLocalPath() . '.htaccess';

        if (is_file($htaccessPath)) {
            $htaccessContent = (string) file_get_contents($htaccessPath);

            if (strpos($htaccessContent, self::NOTICE_FEED_FILENAME) !== false && !unlink($htaccessPath)) {
                $removed = false;
            }
        }

        return $removed;
    }

    public function getLocalPath(): string
    {
        // Niveau 1 : chemin disque du dossier du module avec separateur final.
        // Niveau 2 : local_path est fourni par le coeur ; le fallback evite tout appel si le contexte n'est pas encore initialise.
        $localPath = (string) $this->local_path;

        if ($localPath !== '') {
            return $localPath;
        }

        // Niveau 1 : ? ? ne protege pas d'une constante non definie en PHP 8, d'ou le test defined().
        // Niveau 2 : si le contexte n'est pas initialise, le chemin reste le meilleur effort possible.
        $moduleDir = defined('_PS_MODULE_DIR_') ? (string) _PS_MODULE_DIR_ : '';

        return rtrim($moduleDir . $this->name, '/') . '/';
    }

    private function sanitizeMessage(string $message): string
    {
        $allowedTags = '<p><br><strong><b><em><i><a>';

        // Niveau 1 : on garde uniquement une mise en forme simple.
        // Niveau 2 : les attributs evenementiels et les liens javascript/data/vbscript sont retires avant purification.
        $message = strip_tags($message, $allowedTags);
        $message = preg_replace('/\s(on[a-z]+)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $message) ?? '';
        $message = preg_replace('/\s(href)\s*=\s*([\'"]?)\s*(javascript|data|vbscript):[^\'"\s>]*/i', ' href="#"', $message) ?? '';

        // Niveau 1 : derniere passe de nettoyage par PrestaShop avant stockage.
        // Niveau 2 : le template peut ensuite utiliser nofilter car cette valeur a deja ete assainie.
        return Tools::purifyHTML($message);
    }
}
