<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

class WebolineHolidayNotice extends Module
{
    private const CONFIG_ENABLED = 'weboline_HOLIDAY_ENABLED';
    private const CONFIG_START_AT = 'weboline_HOLIDAY_START_AT';
    private const CONFIG_END_AT = 'weboline_HOLIDAY_END_AT';
    private const CONFIG_MESSAGE = 'weboline_HOLIDAY_MESSAGE';
    private const CONFIG_BACKGROUND_COLOR = 'weboline_HOLIDAY_BACKGROUND_COLOR';
    private const CONFIG_TEXT_COLOR = 'weboline_HOLIDAY_TEXT_COLOR';

    private const DEFAULT_BACKGROUND_COLOR = '#FFFFFF';
    private const DEFAULT_TEXT_COLOR = '#4BB3FD';
    private const DATE_FORMAT = 'Y-m-d H:i:s';
    private const DISPLAY_HOOKS = [
        'displayNavFullWidth',
        'displayBanner',
        'displayTop',
        'displayFooter',
        'displayHeader',
    ];

    private bool $modalRendered = false;

    public function __construct()
    {
        $this->name = 'webolineholidaynotice';
        $this->tab = 'front_office_features';
        $this->version = '1.1.0';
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
        return parent::install()
            && $this->registerDisplayHooks()
            && $this->installConfiguration();
    }

    public function uninstall(): bool
    {
        return $this->deleteConfiguration() && parent::uninstall();
    }

    public function getContent(): string
    {
        $output = '';
        $output .= $this->ensureDisplayHooksAreRegistered();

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
        return '';
    }

    /**
     * Fallback hook for themes that do not execute displayNavFullWidth.
     *
     * @param array<string, mixed> $params
     */
    public function hookDisplayBanner(array $params): string
    {
        return '';
    }

    /**
     * Fallback hook for themes that do not execute displayNavFullWidth or displayBanner.
     *
     * @param array<string, mixed> $params
     */
    public function hookDisplayTop(array $params): string
    {
        return '';
    }

    /**
     * @param array<string, mixed> $params
     */
    public function hookDisplayFooter(array $params): string
    {
        return $this->renderModal();
    }

    /**
     * @param array<string, mixed> $params
     */
    public function hookDisplayHeader(array $params): void
    {
        if (!$this->shouldDisplayModal()) {
            return;
        }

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
        return Configuration::updateValue(self::CONFIG_ENABLED, '0')
            && Configuration::updateValue(self::CONFIG_START_AT, '')
            && Configuration::updateValue(self::CONFIG_END_AT, '')
            && Configuration::updateValue(self::CONFIG_MESSAGE, $this->getDefaultMessage(), true)
            && Configuration::updateValue(self::CONFIG_BACKGROUND_COLOR, self::DEFAULT_BACKGROUND_COLOR)
            && Configuration::updateValue(self::CONFIG_TEXT_COLOR, self::DEFAULT_TEXT_COLOR);
    }

    private function registerDisplayHooks(): bool
    {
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
        return Configuration::deleteByName(self::CONFIG_ENABLED)
            && Configuration::deleteByName(self::CONFIG_START_AT)
            && Configuration::deleteByName(self::CONFIG_END_AT)
            && Configuration::deleteByName(self::CONFIG_MESSAGE)
            && Configuration::deleteByName(self::CONFIG_BACKGROUND_COLOR)
            && Configuration::deleteByName(self::CONFIG_TEXT_COLOR);
    }

    private function processConfigurationForm(): string
    {
        $values = $this->getSubmittedConfigurationValues();
        $errors = $this->validateConfigurationValues($values);

        if ($errors !== []) {
            return $this->displayError(implode('<br>', $errors));
        }

        if (!$this->saveConfigurationValues($values)) {
            return $this->displayError($this->l('Une erreur est survenue pendant l\'enregistrement de la configuration.'));
        }

        return $this->displayConfirmation($this->l('Paramètres mis à jour.'));
    }

    private function renderConfigurationForm(): string
    {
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
            'languages' => Language::getLanguages(false),
            'id_language' => $this->context->language->id,
        ];

        return $helper->generateForm([$this->getConfigurationForm()]);
    }

    /**
     * @return array<string, mixed>
     */
    private function getConfigurationForm(): array
    {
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
        return Configuration::updateValue(self::CONFIG_ENABLED, (string) (int) $values[self::CONFIG_ENABLED])
            && Configuration::updateValue(self::CONFIG_START_AT, (string) $values[self::CONFIG_START_AT])
            && Configuration::updateValue(self::CONFIG_END_AT, (string) $values[self::CONFIG_END_AT])
            && Configuration::updateValue(self::CONFIG_MESSAGE, (string) $values[self::CONFIG_MESSAGE], true)
            && Configuration::updateValue(self::CONFIG_BACKGROUND_COLOR, (string) $values[self::CONFIG_BACKGROUND_COLOR])
            && Configuration::updateValue(self::CONFIG_TEXT_COLOR, (string) $values[self::CONFIG_TEXT_COLOR]);
    }

    private function shouldDisplayNotice(): bool
    {
        if ((bool) Configuration::get(self::CONFIG_ENABLED) !== true) {
            return false;
        }

        $startAt = $this->createDateTime((string) Configuration::get(self::CONFIG_START_AT));
        $endAt = $this->createDateTime((string) Configuration::get(self::CONFIG_END_AT));

        if ($startAt === null || $endAt === null || $endAt < $startAt) {
            return false;
        }

        $now = new DateTimeImmutable('now', $this->getShopTimeZone());

        return $now >= $startAt && $now <= $endAt;
    }

    private function shouldDisplayModal(): bool
    {
        return $this->shouldDisplayNotice() && $this->isHomePage();
    }

    private function isHomePage(): bool
    {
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
        if ($this->modalRendered || !$this->shouldDisplayModal()) {
            return '';
        }

        $this->modalRendered = true;

        $this->context->smarty->assign([
            'weboline_holiday_message' => (string) Configuration::get(self::CONFIG_MESSAGE),
            'weboline_holiday_background_color' => $this->getConfiguredColor(self::CONFIG_BACKGROUND_COLOR, self::DEFAULT_BACKGROUND_COLOR),
            'weboline_holiday_text_color' => $this->getConfiguredColor(self::CONFIG_TEXT_COLOR, self::DEFAULT_TEXT_COLOR),
        ]);

        return $this->fetch('module:' . $this->name . '/views/templates/hook/holiday-notice.tpl');
    }

    private function createDateTime(string $value): ?DateTimeImmutable
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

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

        if (!$this->isValidHexColor($value)) {
            return $fallback;
        }

        return $value;
    }

    private function getDefaultMessage(): string
    {
        return 'Congés d\'été : les commandes restent possibles pendant notre fermeture. Leur traitement reprendra à partir de la date indiquée.';
    }

    private function sanitizeMessage(string $message): string
    {
        $allowedTags = '<p><br><strong><b><em><i><a>';
        $message = strip_tags($message, $allowedTags);
        $message = preg_replace('/\s(on[a-z]+)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $message) ?? '';
        $message = preg_replace('/\s(href)\s*=\s*([\'"]?)\s*(javascript|data|vbscript):[^\'"\s>]*/i', ' href="#"', $message) ?? '';

        // The message is cleaned before storage: PrestaShop removes dangerous HTML,
        // then the module restricts tags/attributes to basic formatting and links.
        return Tools::purifyHTML($message);
    }
}
