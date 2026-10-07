<?php
/**
 * Copyright (C) 2026 thirty bees
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@thirtybees.com so we can send you a copy immediately.
 *
 * @author    thirty bees <modules@thirtybees.com>
 * @copyright 2026 thirty bees
 * @license   Academic Free License (AFL 3.0)
 */

namespace BeesBlogModule;

use Meta;
use PrestaShopException;

if (!defined('_TB_VERSION_')) {
    exit;
}

/**
 * Renders the theme's "page not found" page for blog URLs that do not
 * resolve in the current shop and language.
 *
 * Mirrors core PageNotFoundController: a real 404 status lets search
 * engines drop dead URLs, where the previous redirect to the blog home
 * page looked like a soft 404.
 */
trait NotFoundPageTrait
{
    /**
     * Must be called from initContent(), after parent::initContent(), so the
     * meta tags and page name assigned here are not overwritten
     *
     * @return void
     *
     * @throws PrestaShopException
     */
    protected function displayNotFound()
    {
        header('HTTP/1.1 404 Not Found');
        header('Status: 404 Not Found');

        $this->context->smarty->assign(Meta::getHomeMetas((int) $this->context->language->id, 'pagenotfound'));
        $this->context->smarty->assign('page_name', 'pagenotfound');
        $this->setTemplate(_PS_THEME_DIR_.'404.tpl');
    }

    /**
     * Finds and returns module front template
     *
     * @param string $template Template filename
     *
     * @return string
     */
    public function getTemplatePath($template)
    {
        if (file_exists($template)) {
            return $template;
        }
        return parent::getTemplatePath($template);
    }
}
